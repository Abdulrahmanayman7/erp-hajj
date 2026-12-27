<?php

use App\Core\Shared\ApiResponse;
use App\Core\Shared\Features\Phase3FeatureCatalog;
use App\Core\Shared\Idempotency\CanonicalRequestHasher;
use App\Core\Shared\Idempotency\IdempotencyStoreInterface;
use App\Core\Shared\Models\Phase3IdempotencyKey;
use App\Core\Tenancy\Models\Tenant;
use Illuminate\Support\Facades\Route;

test('duplicate Idempotency-Key replay returns stored body', function (): void {
    actingAsTenantOwner();

    $headers = ['Idempotency-Key' => 'replay-key-001'];
    $payload = ['enabled' => true, 'season_id' => null];

    $first = spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, $payload, $headers)
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.flag_key', Phase3FeatureCatalog::FINANCE_ENABLED)
        ->assertJsonPath('data.enabled', true);

    $second = spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, $payload, $headers)
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.flag_key', Phase3FeatureCatalog::FINANCE_ENABLED)
        ->assertJsonPath('data.enabled', true);

    expect($second->json('data'))->toEqual($first->json('data'))
        ->and($second->json('success'))->toBe($first->json('success'))
        ->and($second->json('code') ?? null)->toBe($first->json('code') ?? null);
});

test('same Idempotency-Key with different payload returns 409', function (): void {
    actingAsTenantOwner();

    $headers = ['Idempotency-Key' => 'conflict-key-001'];

    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, [
        'enabled' => true,
        'season_id' => null,
    ], $headers)->assertOk();

    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, [
        'enabled' => false,
        'season_id' => null,
    ], $headers)
        ->assertStatus(409)
        ->assertJsonPath('code', 'IDEMPOTENCY_KEY_CONFLICT');
});

test('required idempotency middleware rejects missing key', function (): void {
    actingAsTenantOwner();

    Route::middleware(['api', 'auth:sanctum', 'user.active', 'tenant.active', 'idempotency.required'])
        ->put('/api/v1/phase3/_test/idempotent', fn () => ApiResponse::success(['ok' => true]));

    spaPutJson('/api/v1/phase3/_test/idempotent', ['enabled' => true])
        ->assertStatus(400)
        ->assertJsonPath('code', 'IDEMPOTENCY_KEY_REQUIRED');
});

test('transaction rollback does not leave a successful idempotency row', function (): void {
    $owner = actingAsTenantOwner();
    $store = app(IdempotencyStoreInterface::class);
    $hasher = app(CanonicalRequestHasher::class);

    withTenant($owner->tenant, function () use ($store, $hasher, $owner): void {
        try {
            $store->remember(
                (int) $owner->tenant_id,
                'rollback-key-001',
                'PUT api/v1/phase3/features/p3.finance.enabled',
                $hasher->hash(['enabled' => true]),
                function (): never {
                    throw new RuntimeException('forced failure');
                },
            );
        } catch (RuntimeException $e) {
            expect($e->getMessage())->toBe('forced failure');
        }

        expect(Phase3IdempotencyKey::query()->where('key', 'rollback-key-001')->count())->toBe(0);
    });
});

test('same idempotency key is isolated per tenant', function (): void {
    $tenantA = Tenant::factory()->create();
    actingAsTenantOwner($tenantA);
    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::FINANCE_ENABLED, [
        'enabled' => true,
    ], ['Idempotency-Key' => 'shared-key'])->assertOk();

    $tenantB = Tenant::factory()->create();
    actingAsTenantOwner($tenantB);
    spaPutJson('/api/v1/phase3/features/'.Phase3FeatureCatalog::EMERGENCY_SOS, [
        'enabled' => true,
    ], ['Idempotency-Key' => 'shared-key'])->assertOk();

    withTenant($tenantA, function (): void {
        expect(Phase3IdempotencyKey::query()->where('key', 'shared-key')->count())->toBe(1);
    });
    withTenant($tenantB, function (): void {
        expect(Phase3IdempotencyKey::query()->where('key', 'shared-key')->count())->toBe(1);
    });
});

test('expired idempotency keys can be purged per tenant', function (): void {
    $owner = actingAsTenantOwner();

    withTenant($owner->tenant, function () use ($owner): void {
        Phase3IdempotencyKey::query()->create([
            'key' => 'expired-key',
            'request_hash' => str_repeat('a', 64),
            'route' => 'PUT api/v1/phase3/features/p3.finance.enabled',
            'response_code' => 200,
            'response_body' => ['success' => true],
            'expires_at' => now()->subHour(),
            'created_by' => $owner->id,
        ]);
    });

    $deleted = app(IdempotencyStoreInterface::class)->purgeExpired();
    expect($deleted)->toBeGreaterThan(0);

    withTenant($owner->tenant, function (): void {
        expect(Phase3IdempotencyKey::query()->where('key', 'expired-key')->count())->toBe(0);
    });
});
