<?php

namespace App\Modules\SeasonPilgrims\Actions\Pilgrims;

use App\Core\Authorization\Events\AuthorizationSecurityEvent;
use App\Core\Authorization\Support\AuthorizationSecurity;
use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\SeasonPilgrims\Actions\FamilyGroups\CreateFamilyGroup;
use App\Modules\SeasonPilgrims\Actions\FamilyGroups\SetFamilyPrimaryMember;
use App\Modules\SeasonPilgrims\Actions\PilgrimGroups\CreatePilgrimGroup;
use App\Modules\SeasonPilgrims\Actions\SeasonPilgrims\RegisterSeasonPilgrim;
use App\Modules\SeasonPilgrims\Actions\SeasonPilgrims\SetSeasonPilgrimFamilyGroup;
use App\Modules\SeasonPilgrims\Enums\IdentityDocumentType;
use App\Modules\SeasonPilgrims\Enums\PilgrimGender;
use App\Modules\SeasonPilgrims\Exceptions\SeasonPilgrimDomainException;
use App\Modules\SeasonPilgrims\Models\Pilgrim;
use App\Modules\SeasonPilgrims\Models\PilgrimIdentityDocument;
use App\Modules\SeasonPilgrims\Models\Season;
use App\Modules\SeasonPilgrims\Models\SeasonFamilyGroup;
use App\Modules\SeasonPilgrims\Models\SeasonPilgrim;
use App\Modules\SeasonPilgrims\Models\SeasonPilgrimGroup;
use App\Modules\SeasonPilgrims\Support\SeasonGuard;
use App\Modules\SeasonPilgrims\Support\SupervisorSheetHeaders;
use App\Modules\SeasonPilgrims\Support\SupervisorSheetNationalityMap;
use App\Modules\SeasonPilgrims\Support\SupervisorSheetPhoneNormalizer;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Throwable;

/**
 * Imports «توزيع الحجاج على المشرفين» into a selected writable season.
 * Valid rows commit independently; failed rows are collected for a report.
 */
final class ImportPilgrimsFromSupervisorSheet
{
    public const MAX_ROWS = 1000;

    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly CreatePilgrim $createPilgrim,
        private readonly UpdatePilgrim $updatePilgrim,
        private readonly AddIdentityDocument $addIdentityDocument,
        private readonly CreateFamilyGroup $createFamilyGroup,
        private readonly CreatePilgrimGroup $createPilgrimGroup,
        private readonly RegisterSeasonPilgrim $registerSeasonPilgrim,
        private readonly SetSeasonPilgrimFamilyGroup $setFamilyGroup,
        private readonly SetFamilyPrimaryMember $setFamilyPrimaryMember,
        private readonly BuildFailedSupervisorSheet $buildFailedSheet,
        private readonly AuthorizationSecurity $security,
    ) {}

    /**
     * @return array{
     *   season_id: int,
     *   imported_count: int,
     *   skipped_count: int,
     *   failed_count: int,
     *   total_rows: int,
     *   failed_rows_xlsx_base64: ?string,
     *   errors: list<array{row: int, code: string, message: string, columns?: list<string>}>
     * }
     */
    public function execute(User $actor, Season $season, UploadedFile $file, Request $request): array
    {
        $tenant = $this->tenantContext->require();

        /** @var Season $season */
        $season = Season::query()->whereKey($season->id)->firstOrFail();
        SeasonGuard::assertWritable($season);

        $rows = $this->parseRows($file);
        if (count($rows) > self::MAX_ROWS) {
            throw new SeasonPilgrimDomainException(
                'تجاوز الملف الحد الأقصى لعدد الصفوف ('.self::MAX_ROWS.').',
                'PILGRIM_IMPORT_TOO_MANY_ROWS',
            );
        }

        /** @var array<string, SeasonFamilyGroup> $familyCache */
        $familyCache = [];
        /** @var array<string, SeasonPilgrimGroup> $busCache */
        $busCache = [];

        $imported = 0;
        $skipped = 0;
        $errors = [];
        /** @var list<array{values: array<string, mixed>, message: string}> $failedForSheet */
        $failedForSheet = [];

        foreach ($rows as $rowNumber => $raw) {
            try {
                $this->importRow($actor, $season, $raw, $request, $familyCache, $busCache);
                $imported++;
            } catch (SeasonPilgrimDomainException $e) {
                if ($e->errorCode() === 'SEASON_PILGRIM_ALREADY_REGISTERED') {
                    $skipped++;

                    continue;
                }

                $values = $this->exportableValues($raw);
                $errors[] = [
                    'row' => $rowNumber,
                    'code' => $e->errorCode(),
                    'message' => $e->getMessage(),
                    'columns' => array_keys($e->errors()),
                ];
                $failedForSheet[] = [
                    'values' => $values,
                    'message' => $e->getMessage(),
                ];
            } catch (Throwable $e) {
                $values = $this->exportableValues($raw);
                $message = 'تعذر استيراد الصف: '.$e->getMessage();
                $errors[] = [
                    'row' => $rowNumber,
                    'code' => 'PILGRIM_IMPORT_ROW_FAILED',
                    'message' => $message,
                    'columns' => [],
                ];
                $failedForSheet[] = [
                    'values' => $values,
                    'message' => $message,
                ];
            }
        }

        $failedBase64 = $failedForSheet !== []
            ? $this->buildFailedSheet->toBase64($failedForSheet)
            : null;

        $this->security->record(AuthorizationSecurityEvent::PILGRIM_IMPORT_COMPLETED, [
            'tenant_id' => $tenant->id,
            'actor_id' => $actor->id,
            'metadata' => [
                'season_id' => $season->id,
                'imported_count' => $imported,
                'skipped_count' => $skipped,
                'failed_count' => count($errors),
                'total_rows' => count($rows),
            ],
        ], $request);

        return [
            'season_id' => (int) $season->id,
            'imported_count' => $imported,
            'skipped_count' => $skipped,
            'failed_count' => count($errors),
            'total_rows' => count($rows),
            'failed_rows_xlsx_base64' => $failedBase64,
            'errors' => $errors,
        ];
    }

    /**
     * @param  array<string, mixed>  $raw
     * @return array<string, string>
     */
    private function exportableValues(array $raw): array
    {
        $out = [];
        foreach (SupervisorSheetHeaders::ordered() as $header) {
            $value = $raw[$header] ?? null;
            if ($value === null || $value === '') {
                $out[$header] = '';

                continue;
            }
            if (is_numeric($value) && $header === SupervisorSheetHeaders::DATE_OF_BIRTH) {
                $normalized = $this->normalizeDate($value);
                $out[$header] = $normalized ?? (string) $value;

                continue;
            }
            $out[$header] = trim((string) $value);
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $raw
     * @param  array<string, SeasonFamilyGroup>  $familyCache
     * @param  array<string, SeasonPilgrimGroup>  $busCache
     */
    private function importRow(
        User $actor,
        Season $season,
        array $raw,
        Request $request,
        array &$familyCache,
        array &$busCache,
    ): void {
        $parsed = $this->normalizeRow($raw);

        DB::transaction(function () use ($actor, $season, $parsed, $request, &$familyCache, &$busCache): void {
            [$pilgrim, $documentId] = $this->resolvePilgrim($actor, $parsed, $request);

            $family = $this->ensureFamily($actor, $season, $parsed['booking'], $request, $familyCache);
            $busGroup = $parsed['bus'] !== null
                ? $this->ensureBusGroup($actor, $season, $parsed['bus'], $request, $busCache)
                : null;

            $seasonPilgrim = $this->registerSeasonPilgrim->execute($actor, $season, [
                'pilgrim_id' => $pilgrim->id,
                'pilgrim_identity_document_id' => $documentId,
                'season_pilgrim_group_id' => $busGroup?->id,
            ], $request);

            $this->setFamilyGroup->execute($actor, $seasonPilgrim, $family->id, $request);

            $hasPrimary = SeasonPilgrim::query()
                ->where('season_family_group_id', $family->id)
                ->where('is_family_primary', true)
                ->exists();

            if (! $hasPrimary) {
                $this->setFamilyPrimaryMember->execute($actor, $family, (int) $seasonPilgrim->id, $request);
            }
        });
    }

    /**
     * @param  array{
     *   booking: string,
     *   national_id: string,
     *   phone: ?string,
     *   city: ?string,
     *   full_name: string,
     *   gender: ?string,
     *   date_of_birth: ?string,
     *   nationality: ?string,
     *   issuing_country: string,
     *   bus: ?string
     * }  $parsed
     * @return array{0: Pilgrim, 1: int}
     */
    private function resolvePilgrim(User $actor, array $parsed, Request $request): array
    {
        $normalizedId = PilgrimIdentityDocument::normalizeNumber($parsed['national_id']);

        /** @var PilgrimIdentityDocument|null $existingDoc */
        $existingDoc = PilgrimIdentityDocument::query()
            ->where('document_type', IdentityDocumentType::NationalId->value)
            ->where('issuing_country', $parsed['issuing_country'])
            ->where('normalized_number', $normalizedId)
            ->first();

        if ($existingDoc !== null) {
            /** @var Pilgrim $pilgrim */
            $pilgrim = Pilgrim::query()->whereKey($existingDoc->pilgrim_id)->firstOrFail();

            if (trim($pilgrim->full_name) !== $parsed['full_name']) {
                throw new SeasonPilgrimDomainException(
                    'رقم الهوية مرتبط بحاج باسم مختلف في النظام.',
                    'PILGRIM_IMPORT_NAME_MISMATCH',
                    422,
                    ['full_name' => 'mismatch', 'national_id' => 'conflict'],
                );
            }

            $this->updatePilgrim->execute($actor, $pilgrim, [
                'gender' => $parsed['gender'],
                'nationality' => $parsed['nationality'],
                'phone' => $parsed['phone'],
                'city' => $parsed['city'],
                'date_of_birth' => $parsed['date_of_birth'],
            ], $request);

            return [$pilgrim->fresh(['identityDocuments']), (int) $existingDoc->id];
        }

        $pilgrim = $this->createPilgrim->execute($actor, [
            'full_name' => $parsed['full_name'],
            'gender' => $parsed['gender'],
            'nationality' => $parsed['nationality'],
            'phone' => $parsed['phone'],
            'city' => $parsed['city'],
            'date_of_birth' => $parsed['date_of_birth'],
        ], $request);

        $document = $this->addIdentityDocument->execute($actor, $pilgrim, [
            'document_type' => IdentityDocumentType::NationalId->value,
            'issuing_country' => $parsed['issuing_country'],
            'document_number' => $parsed['national_id'],
        ], $request);

        return [$pilgrim->fresh(['identityDocuments']), (int) $document->id];
    }

    /**
     * @param  array<string, SeasonFamilyGroup>  $cache
     */
    private function ensureFamily(
        User $actor,
        Season $season,
        string $booking,
        Request $request,
        array &$cache,
    ): SeasonFamilyGroup {
        if (isset($cache[$booking])) {
            return $cache[$booking];
        }

        /** @var SeasonFamilyGroup|null $existing */
        $existing = SeasonFamilyGroup::query()
            ->where('season_id', $season->id)
            ->where('name', $booking)
            ->first();

        if ($existing === null) {
            $existing = $this->createFamilyGroup->execute($actor, $season, [
                'name' => $booking,
            ], $request);
        }

        return $cache[$booking] = $existing;
    }

    /**
     * @param  array<string, SeasonPilgrimGroup>  $cache
     */
    private function ensureBusGroup(
        User $actor,
        Season $season,
        string $busName,
        Request $request,
        array &$cache,
    ): SeasonPilgrimGroup {
        if (isset($cache[$busName])) {
            return $cache[$busName];
        }

        /** @var SeasonPilgrimGroup|null $existing */
        $existing = SeasonPilgrimGroup::query()
            ->where('season_id', $season->id)
            ->where('name', $busName)
            ->first();

        if ($existing === null) {
            $code = 'bus_'.substr(hash('sha256', mb_strtolower($busName)), 0, 12);
            $existing = $this->createPilgrimGroup->execute($actor, $season, [
                'code' => $code,
                'name' => $busName,
            ], $request);
        }

        return $cache[$busName] = $existing;
    }

    /**
     * @param  array<string, mixed>  $raw
     * @return array{
     *   booking: string,
     *   national_id: string,
     *   phone: ?string,
     *   city: ?string,
     *   full_name: string,
     *   gender: ?string,
     *   date_of_birth: ?string,
     *   nationality: ?string,
     *   issuing_country: string,
     *   bus: ?string
     * }
     */
    private function normalizeRow(array $raw): array
    {
        $fieldErrors = [];

        $fullName = trim((string) ($raw[SupervisorSheetHeaders::FULL_NAME] ?? ''));
        if ($fullName === '') {
            $fieldErrors['full_name'] = 'required';
        }

        $nationalId = trim((string) ($raw[SupervisorSheetHeaders::NATIONAL_ID] ?? ''));
        if ($nationalId === '') {
            $fieldErrors['national_id'] = 'required';
        }

        $booking = trim((string) ($raw[SupervisorSheetHeaders::BOOKING] ?? ''));
        if ($booking === '') {
            $fieldErrors['booking'] = 'required';
        }

        $genderRaw = trim((string) ($raw[SupervisorSheetHeaders::GENDER] ?? ''));
        $gender = match ($genderRaw) {
            'ذكر', 'male', 'Male', 'MALE' => PilgrimGender::Male->value,
            'أنثى', 'انثى', 'female', 'Female', 'FEMALE' => PilgrimGender::Female->value,
            '' => null,
            default => '__invalid__',
        };
        if ($gender === '__invalid__') {
            $fieldErrors['gender'] = 'invalid';
            $gender = null;
        }

        $nationalityLabel = trim((string) ($raw[SupervisorSheetHeaders::NATIONALITY] ?? ''));
        $nationality = SupervisorSheetNationalityMap::toIso($nationalityLabel !== '' ? $nationalityLabel : null);
        if ($nationalityLabel !== '' && $nationality === null) {
            $fieldErrors['nationality'] = 'unmapped';
        }

        $phone = SupervisorSheetPhoneNormalizer::normalize(
            isset($raw[SupervisorSheetHeaders::PHONE]) ? (string) $raw[SupervisorSheetHeaders::PHONE] : null,
        );
        $city = trim((string) ($raw[SupervisorSheetHeaders::CITY] ?? ''));
        $city = $city !== '' ? $city : null;

        $dob = $this->normalizeDate($raw[SupervisorSheetHeaders::DATE_OF_BIRTH] ?? null);
        if (($raw[SupervisorSheetHeaders::DATE_OF_BIRTH] ?? null) !== null
            && trim((string) $raw[SupervisorSheetHeaders::DATE_OF_BIRTH]) !== ''
            && $dob === null) {
            $fieldErrors['date_of_birth'] = 'invalid';
        }

        $bus = trim((string) ($raw[SupervisorSheetHeaders::BUS] ?? ''));
        $bus = $bus !== '' ? $bus : null;

        if ($fieldErrors !== []) {
            throw new SeasonPilgrimDomainException(
                'بيانات الصف غير صالحة.',
                'PILGRIM_IMPORT_ROW_INVALID',
                422,
                $fieldErrors,
            );
        }

        $issuingCountry = $nationality ?? 'SA';

        return [
            'booking' => $booking,
            'national_id' => $nationalId,
            'phone' => $phone,
            'city' => $city,
            'full_name' => $fullName,
            'gender' => $gender,
            'date_of_birth' => $dob,
            'nationality' => $nationality,
            'issuing_country' => $issuingCountry,
            'bus' => $bus,
        ];
    }

    private function normalizeDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (Throwable) {
                return null;
            }
        }

        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        try {
            return (new \DateTimeImmutable($raw))->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function parseRows(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath() ?: $file->getPathname());
        $sheet = $spreadsheet->getSheetByName('data') ?? $spreadsheet->getActiveSheet();
        $matrix = $sheet->toArray(null, true, true, false);

        if ($matrix === []) {
            throw new SeasonPilgrimDomainException('الشيت فارغ.', 'PILGRIM_IMPORT_EMPTY');
        }

        $headerRow = array_shift($matrix);
        $headers = array_map(static fn ($v) => trim((string) $v), $headerRow ?? []);
        $expected = SupervisorSheetHeaders::ordered();

        // Exact ordered match for the official 9 columns; trailing extras (e.g. سبب الخطأ) are allowed.
        foreach ($expected as $index => $name) {
            if (($headers[$index] ?? null) !== $name) {
                throw new SeasonPilgrimDomainException(
                    'عناوين الشيت غير مطابقة للقالب المتوقع.',
                    'PILGRIM_IMPORT_HEADER_MISMATCH',
                    422,
                    ['headers' => 'mismatch'],
                );
            }
        }

        $rows = [];
        foreach ($matrix as $offset => $cells) {
            $assoc = [];
            $empty = true;
            foreach ($expected as $index => $name) {
                $value = $cells[$index] ?? null;
                if ($value !== null && trim((string) $value) !== '') {
                    $empty = false;
                }
                $assoc[$name] = $value;
            }
            if ($empty) {
                continue;
            }
            $rows[$offset + 2] = $assoc;
        }

        if ($rows === []) {
            throw new SeasonPilgrimDomainException('لا توجد صفوف بيانات في الشيت.', 'PILGRIM_IMPORT_EMPTY');
        }

        return $rows;
    }
}
