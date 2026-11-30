<?php

use App\Core\Authorization\EffectivePermissions;
use App\Modules\Authorization\Models\Permission;
use App\Modules\Authorization\Models\Role;
use App\Modules\SeasonPilgrims\Models\SeasonFamilyGroup;
use App\Modules\SeasonPilgrims\Models\SeasonPilgrim;
use App\Modules\SeasonPilgrims\Models\SeasonPilgrimGroup;
use App\Modules\SeasonPilgrims\Support\SupervisorSheetHeaders;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

beforeEach(function (): void {
    actingAsTenantOwner();
});

/**
 * @param  array<string, mixed>  $fields
 */
function spaPostPilgrimImport(array $fields): \Illuminate\Testing\TestResponse
{
    return test()
        ->withoutMiddleware(ValidateCsrfToken::class)
        ->withHeaders([
            'Origin' => 'http://localhost:5173',
            'Referer' => 'http://localhost:5173/',
            'Accept' => 'application/json',
        ])
        ->post('/api/v1/pilgrims/import', $fields);
}

/**
 * @param  list<array<string, mixed>>  $rows
 */
function supervisorSheetUpload(array $rows): UploadedFile
{
    $spreadsheet = new Spreadsheet;
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('data');
    foreach (SupervisorSheetHeaders::ordered() as $index => $header) {
        $sheet->setCellValue([$index + 1, 1], $header);
    }
    foreach ($rows as $r => $row) {
        foreach (SupervisorSheetHeaders::ordered() as $c => $header) {
            $sheet->setCellValue([$c + 1, $r + 2], $row[$header] ?? null);
        }
    }

    $path = tempnam(sys_get_temp_dir(), 'pilgrim_import_').'.xlsx';
    (new Xlsx($spreadsheet))->save($path);

    return new UploadedFile($path, 'توزيع.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
}

/**
 * @return array<string, mixed>
 */
function supervisorRow(string $booking, string $id, string $name, string $gender, string $bus = ''): array
{
    return [
        SupervisorSheetHeaders::BOOKING => $booking,
        SupervisorSheetHeaders::NATIONAL_ID => $id,
        SupervisorSheetHeaders::PHONE => '5'.substr(preg_replace('/\D/', '', $id) ?? '00000000', -8),
        SupervisorSheetHeaders::CITY => 'الرياض',
        SupervisorSheetHeaders::FULL_NAME => $name,
        SupervisorSheetHeaders::GENDER => $gender,
        SupervisorSheetHeaders::DATE_OF_BIRTH => '1990-01-01',
        SupervisorSheetHeaders::NATIONALITY => 'المملكة العربية السعودية',
        SupervisorSheetHeaders::BUS => $bus,
    ];
}

it('imports supervisor sheet rows into the selected season with family and bus groups', function (): void {
    $season = spActiveSeason();

    $response = spaPostPilgrimImport([
        'season_id' => $season['id'],
        'file' => supervisorSheetUpload([
            supervisorRow('1447001', '1107669176', 'رنام محمد التويجري', 'أنثى', 'باص اسرة التويجري'),
            supervisorRow('1447001', '1118621414', 'صالح محمد التويجري', 'ذكر', 'باص اسرة التويجري'),
            supervisorRow('1447002', '1121152035', 'مروان صالح التويجري', 'ذكر', ''),
        ]),
    ])->assertOk()->json('data');

    expect($response['imported_count'])->toBe(3)
        ->and($response['failed_count'])->toBe(0)
        ->and($response['season_id'])->toBe($season['id']);

    $tenant = auth()->user()->tenant;
    withTenant($tenant, function () use ($season): void {
        expect(SeasonPilgrim::query()->where('season_id', $season['id'])->count())->toBe(3);
        expect(SeasonFamilyGroup::query()->where('season_id', $season['id'])->where('name', '1447001')->count())->toBe(1);
        expect(SeasonPilgrimGroup::query()->where('season_id', $season['id'])->where('name', 'باص اسرة التويجري')->count())->toBe(1);

        expect(
            SeasonPilgrim::query()
                ->where('season_id', $season['id'])
                ->whereHas('familyGroup', fn ($q) => $q->where('name', '1447001'))
                ->count()
        )->toBe(2);

        expect(
            SeasonPilgrim::query()
                ->where('season_id', $season['id'])
                ->whereNull('season_pilgrim_group_id')
                ->count()
        )->toBe(1);
    });
});

it('keeps valid rows when a duplicate registration fails', function (): void {
    $season = spActiveSeason();

    spaPostPilgrimImport([
        'season_id' => $season['id'],
        'file' => supervisorSheetUpload([
            supervisorRow('1', '1999000001', 'حاج أول', 'ذكر', 'مجموعة أ'),
        ]),
    ])->assertOk();

    $again = spaPostPilgrimImport([
        'season_id' => $season['id'],
        'file' => supervisorSheetUpload([
            supervisorRow('1', '1999000001', 'حاج أول', 'ذكر', 'مجموعة أ'),
            supervisorRow('2', '1999000002', 'حاج ثاني', 'أنثى', 'مجموعة أ'),
        ]),
    ])->assertOk()->json('data');

    expect($again['imported_count'])->toBe(1)
        ->and($again['failed_count'])->toBe(1)
        ->and($again['errors'][0]['code'])->toBe('SEASON_PILGRIM_ALREADY_REGISTERED');
});

it('rejects import without permission', function (): void {
    $season = spActiveSeason();
    $tenant = auth()->user()->tenant;
    $user = tenantUser($tenant);

    withTenant($tenant, function () use ($user, $tenant): void {
        $role = Role::factory()->create([
            'name' => 'Viewer only',
            'code' => 'viewer_'.uniqid(),
            'created_by' => $user->id,
        ]);
        $permission = Permission::query()->where('name', 'pilgrims.view')->firstOrFail();
        $pivot = ['tenant_id' => $tenant->id, 'assigned_by' => null, 'created_at' => now()];
        $role->permissions()->sync([$permission->id => $pivot]);
        $user->roles()->sync([$role->id => $pivot]);
    });

    app(EffectivePermissions::class)->forgetUser($user);
    Sanctum::actingAs($user->fresh());

    spaPostPilgrimImport([
        'season_id' => $season['id'],
        'file' => supervisorSheetUpload([
            supervisorRow('1', '1888000001', 'حاج', 'ذكر'),
        ]),
    ])->assertForbidden();
});

it('rejects another tenants season id like a missing season', function (): void {
    $season = spActiveSeason();
    $foreignId = ((int) $season['id']) + 9_000_000;

    spaPostPilgrimImport([
        'season_id' => $foreignId,
        'file' => supervisorSheetUpload([
            supervisorRow('1', '1777000001', 'حاج', 'ذكر'),
        ]),
    ])->assertUnprocessable();
});
