<?php

use App\Core\Authorization\PermissionCatalog;
use App\Core\Shared\CorrelationId;
use App\Core\Shared\Events\Phase3DomainEvent;
use App\Core\Shared\Events\Phase3EventDispatcher;
use App\Core\Shared\Features\Phase3FeatureCatalog;
use App\Core\Shared\Transactions\Phase3Transaction;
use App\Core\Tenancy\Models\Tenant;
use App\Modules\Notifications\Contracts\NotificationPort;
use App\Modules\Notifications\Enums\NotificationSeverity;
use App\Modules\Notifications\Models\Notification;
use App\Modules\Notifications\Support\NotificationMessage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;

test('phase 3 shared tables exist after migrate', function (): void {
    expect(Schema::hasTable('p3_idempotency_keys'))->toBeTrue()
        ->and(Schema::hasTable('p3_feature_flags'))->toBeTrue()
        ->and(Schema::hasColumn('p3_feature_flags', 'season_key'))->toBeTrue();
});

test('domain events dispatch only after successful commit', function (): void {
    Event::fake([Phase3DomainEvent::class]);
    $owner = actingAsTenantOwner();
    app(CorrelationId::class)->set('corr-commit-01');

    withTenant($owner->tenant, function () use ($owner): void {
        app(Phase3Transaction::class)->run(function () use ($owner): void {
            app(Phase3EventDispatcher::class)->dispatch(Phase3DomainEvent::make(
                type: 'p3.config.version.published',
                tenantId: (int) $owner->tenant_id,
                correlationId: 'corr-commit-01',
                actor: ['type' => 'user', 'id' => $owner->id],
                data: ['version_id' => 1, 'namespace' => 'menus'],
            ));
        });
    });

    Event::assertDispatched(Phase3DomainEvent::class);
});

test('domain events are not published when the transaction rolls back', function (): void {
    Event::fake([Phase3DomainEvent::class]);
    $owner = actingAsTenantOwner();
    app(CorrelationId::class)->set('corr-rollback1');

    withTenant($owner->tenant, function () use ($owner): void {
        try {
            app(Phase3Transaction::class)->run(function () use ($owner): void {
                app(Phase3EventDispatcher::class)->dispatch(Phase3DomainEvent::make(
                    type: 'p3.config.version.published',
                    tenantId: (int) $owner->tenant_id,
                    correlationId: 'corr-rollback1',
                    actor: ['type' => 'user', 'id' => $owner->id],
                    data: ['version_id' => 1, 'namespace' => 'menus'],
                ));
                throw new RuntimeException('boom');
            });
        } catch (RuntimeException) {
        }
    });

    Event::assertNotDispatched(Phase3DomainEvent::class);
});

test('notification port stub failure marks sms failed without false delivery', function (): void {
    $owner = actingAsTenantOwner();

    withTenant($owner->tenant, function () use ($owner): void {
        $submission = app(NotificationPort::class)->submit(new NotificationMessage(
            tenantId: (int) $owner->tenant_id,
            recipientUserId: (int) $owner->id,
            channels: ['in_app', 'sms', 'web_push'],
            title: 'تنبيه',
            body: 'نص',
            severity: NotificationSeverity::Info,
            dedupeKey: 'p3-notify-1',
            correlationId: 'corr-notify-1',
        ));

        $sms = collect($submission->channelResults)->firstWhere('channel', 'sms');
        $push = collect($submission->channelResults)->firstWhere('channel', 'web_push');
        $inApp = collect($submission->channelResults)->firstWhere('channel', 'in_app');

        expect($sms['status'])->toBe('failed')
            ->and($push['status'])->toBe('failed')
            ->and($inApp['status'])->toBe('submitted')
            ->and($submission->status)->toBe('submitted');

        expect(Notification::query()->where('recipient_user_id', $owner->id)->count())->toBeGreaterThan(0);
    });
});

test('notification port isolates tenant mismatch as failed submission', function (): void {
    $owner = actingAsTenantOwner();
    $other = Tenant::factory()->create();

    withTenant($owner->tenant, function () use ($owner, $other): void {
        $submission = app(NotificationPort::class)->submit(new NotificationMessage(
            tenantId: (int) $other->id,
            recipientUserId: (int) $owner->id,
            channels: ['in_app'],
            title: 'تنبيه',
            body: 'نص',
            severity: NotificationSeverity::Info,
            dedupeKey: 'p3-notify-x',
            correlationId: 'corr-notify-x',
        ));

        expect($submission->status)->toBe('failed');
    });
});

test('staff sanctum session still authenticates existing me route', function (): void {
    actingAsTenantOwner();
    spaGetJson('/api/v1/auth/me')->assertOk();
});

test('permission catalog includes phase3 feature permissions', function (): void {
    expect(PermissionCatalog::allNames())
        ->toContain('phase3.features.view')
        ->toContain('phase3.features.manage');
});

test('registered flags remain fail-closed names', function (): void {
    expect(Phase3FeatureCatalog::keys())->toContain('p3.finance.enabled');
});
