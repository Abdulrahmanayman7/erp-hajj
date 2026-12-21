<?php

use App\Core\Authorization\EffectivePermissions;
use App\Core\Authorization\Events\AuthorizationSecurityEvent;
use App\Core\Shared\Features\Phase3Feature;
use App\Core\Shared\Features\Phase3FeatureCatalog;
use App\Core\Shared\Models\Phase3FeatureFlag;
use App\Core\Tenancy\Models\Tenant;
use App\Models\User;
use App\Modules\Audit\Models\AuditLog;
use App\Modules\Authorization\Models\Permission;
use App\Modules\Authorization\Models\Role;
use App\Modules\SeasonPilgrims\Models\Season;
use Laravel\Sanctum\Sanctum;

/**
 * @param  list<string>  $permissionNames
 */
function phase3GrantExactPermissions(User $user, array $permissionNames): void
{
    $tenant = $user->tenant ?? Tenant::query()->findOrFail($user->tenant_id);

    withTenant($tenant, function () use ($user, $permissionNames, $tenant): void {
        $role = Role::factory()->create([
            'name' => 'Phase3 Test Role',
            'code' => 'p3_test_'.uniqid(),
            'created_by' => $user->id,
        ]);

        $permissions = Permission::query()->whereIn('name', $permissionNames)->get();
        expect($permissions)->toHaveCount(count($permissionNames));

        $sync = [];
        foreach ($permissions as $permission) {
            $sync[$permission->id] = [
                'tenant_id' => $tenant->id,
                'assigned_by' => null,
                'created_at' => now(),
            ];
        }
        $role->permissions()->sync($sync);

        $user->roles()->sync([
            $role->id => [
                'tenant_id' => $tenant->id,
                'assigned_by' => null,
                'created_at' => now(),
            ],
        ]);
    });

    app(EffectivePermissions::class)->forgetUser($user);
}

test('unauthenticated feature flag access returns 401', function (): void {
    spaGetJson('/api/v1/phase3/features')->assertUnauthorized();
    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, ['enabled' => true])
        ->assertUnauthorized();
});

test('phase3.features.manage denied returns 403', function (): void {
    $tenant = Tenant::factory()->create();
    provisionTenantRbac($tenant);
    $user = tenantUser($tenant, ['email' => 'p3-no-manage@example.com']);
    phase3GrantExactPermissions($user, ['dashboard.view', 'phase3.features.view']);
    Sanctum::actingAs($user);

    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, ['enabled' => true])
        ->assertForbidden()
        ->assertJsonPath('code', 'AUTHORIZATION_DENIED');
});

test('missing phase3.features.view returns 403', function (): void {
    $tenant = Tenant::factory()->create();
    provisionTenantRbac($tenant);
    $user = tenantUser($tenant, ['email' => 'p3-no-view@example.com']);
    phase3GrantExactPermissions($user, ['dashboard.view']);
    Sanctum::actingAs($user);

    spaGetJson('/api/v1/phase3/features')
        ->assertForbidden()
        ->assertJsonPath('code', 'AUTHORIZATION_DENIED');
});

test('flags fail closed until explicitly enabled', function (): void {
    $owner = actingAsTenantOwner();

    spaGetJson('/api/v1/phase3/features')
        ->assertOk()
        ->assertJsonPath('success', true);

    $enabled = collect(spaGetJson('/api/v1/phase3/features')->json('data'))
        ->firstWhere('flag_key', Phase3FeatureCatalog::FINANCE_ENABLED);

    expect($enabled['enabled'])->toBeFalse();

    withTenant($owner->tenant, function (): void {
        expect(app(Phase3Feature::class)->enabled(Phase3FeatureCatalog::FINANCE_ENABLED))->toBeFalse();
    });
});

test('owner can enable a registered flag and audit is written without secrets', function (): void {
    $owner = actingAsTenantOwner();

    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, [
        'enabled' => true,
        'season_id' => null,
    ])->assertOk()->assertJsonPath('data.enabled', true);

    withTenant($owner->tenant, function () use ($owner): void {
        expect(app(Phase3Feature::class)->enabled(Phase3FeatureCatalog::FINANCE_ENABLED))->toBeTrue();

        $log = AuditLog::query()
            ->where('event_type', AuthorizationSecurityEvent::PHASE3_FEATURE_FLAG_UPDATED)
            ->latest('id')
            ->first();

        expect($log)->not->toBeNull()
            ->and($log->tenant_id)->toBe($owner->tenant_id)
            ->and($log->correlation_id)->not->toBeEmpty()
            ->and(json_encode($log->after_values))->not->toContain('password')
            ->and(json_encode($log->metadata))->not->toContain('token');
    });
});

test('unknown flag key returns 404', function (): void {
    actingAsTenantOwner();

    spaPutJson('/api/v1/phase3/features/p3.unknown.capability', ['enabled' => true])
        ->assertNotFound();
});

test('payload tenant_id is rejected', function (): void {
    actingAsTenantOwner();

    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, [
        'enabled' => true,
        'tenant_id' => 999,
    ])->assertStatus(422);
});

test('enabled flag does not expose unimplemented phase 3 module routes', function (): void {
    actingAsTenantOwner();

    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, ['enabled' => true])
        ->assertOk();

    spaGetJson('/api/v1/phase3/finance/commitments')->assertNotFound();
    spaGetJson('/api/v1/pilgrim/portal')->assertNotFound();
});

test('season override does not leak into another season', function (): void {
    $owner = actingAsTenantOwner();
    $seasonA = withTenant($owner->tenant, fn () => Season::factory()->create());
    $seasonB = withTenant($owner->tenant, fn () => Season::factory()->create());

    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::EMERGENCY_SOS, [
        'enabled' => true,
        'season_id' => $seasonA->id,
    ])->assertOk();

    $forA = collect(spaGetJson('/api/v1/phase3/features?season_id='.$seasonA->id)->json('data'))
        ->firstWhere('flag_key', Phase3FeatureCatalog::EMERGENCY_SOS);
    $forB = collect(spaGetJson('/api/v1/phase3/features?season_id='.$seasonB->id)->json('data'))
        ->firstWhere('flag_key', Phase3FeatureCatalog::EMERGENCY_SOS);

    expect($forA['enabled'])->toBeTrue()
        ->and($forB['enabled'])->toBeFalse();
});

test('cross-tenant season_id is rejected', function (): void {
    $owner = actingAsTenantOwner();
    $tenantB = Tenant::factory()->create();
    $seasonB = withTenant($tenantB, fn () => Season::factory()->create());

    spaGetJson('/api/v1/phase3/features?season_id='.$seasonB->id)->assertStatus(422);
    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::PILGRIM_PORTAL, [
        'enabled' => true,
        'season_id' => $seasonB->id,
    ])->assertStatus(422);

    expect($owner->tenant_id)->not->toBe($tenantB->id);
});

test('cross-tenant flag rows are invisible to the other tenant', function (): void {
    $tenantA = Tenant::factory()->create();
    $ownerA = actingAsTenantOwner($tenantA);
    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, ['enabled' => true])->assertOk();

    $tenantB = Tenant::factory()->create();
    actingAsTenantOwner($tenantB);

    $row = collect(spaGetJson('/api/v1/phase3/features')->json('data'))
        ->firstWhere('flag_key', Phase3FeatureCatalog::FINANCE_ENABLED);

    expect($row['enabled'])->toBeFalse();

    withTenant($tenantB, function (): void {
        expect(Phase3FeatureFlag::query()->where('flag_key', Phase3FeatureCatalog::FINANCE_ENABLED)->count())->toBe(0);
    });

    expect($ownerA->tenant_id)->toBe($tenantA->id);
});
