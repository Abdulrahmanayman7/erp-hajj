<?php

use App\Core\Shared\Events\InvalidPhase3DomainEventException;
use App\Core\Shared\Events\Phase3DomainEvent;
use App\Core\Shared\Events\Phase3EventCatalog;
use Tests\TestCase;

uses(TestCase::class);

test('envelope rejects missing tenant_id', function (): void {
    Phase3DomainEvent::fromArray([
        'specversion' => Phase3EventCatalog::SPEC_VERSION,
        'id' => '01TESTEVENTID000000000001',
        'type' => 'p3.emergency.sos.acked',
        'time' => '2026-12-16T12:00:00Z',
        'correlation_id' => 'corr-123456',
        'actor' => ['type' => 'user', 'id' => '1'],
        'data' => ['sos_id' => 9, 'acked_at' => '2026-12-16T12:00:00Z', 'acked_by' => 1],
    ]);
})->throws(InvalidPhase3DomainEventException::class);

test('envelope rejects missing correlation_id', function (): void {
    Phase3DomainEvent::fromArray([
        'specversion' => Phase3EventCatalog::SPEC_VERSION,
        'id' => '01TESTEVENTID000000000002',
        'type' => 'p3.emergency.sos.acked',
        'time' => '2026-12-16T12:00:00Z',
        'tenant_id' => 1,
        'actor' => ['type' => 'user', 'id' => '1'],
        'data' => ['sos_id' => 9, 'acked_at' => '2026-12-16T12:00:00Z', 'acked_by' => 1],
    ]);
})->throws(InvalidPhase3DomainEventException::class);

test('envelope rejects sensitive payload keys', function (): void {
    Phase3DomainEvent::make(
        type: 'p3.pilgrim.activated',
        tenantId: 1,
        correlationId: 'corr-abcdef12',
        actor: ['type' => 'system', 'id' => null],
        data: ['pilgrim_account_id' => 4, 'password' => 'secret'],
    );
})->throws(InvalidPhase3DomainEventException::class);

test('valid catalog envelope serializes p3.evt.v1', function (): void {
    $event = Phase3DomainEvent::make(
        type: 'p3.intel.recommendation.reviewed',
        tenantId: 3,
        correlationId: 'corr-abcdef12',
        actor: ['type' => 'user', 'id' => 8],
        data: ['recommendation_id' => 11, 'decision' => 'accepted'],
        seasonId: 2,
        idempotencyKey: 'idem-1',
    );

    expect($event->toArray())
        ->toMatchArray([
            'specversion' => 'p3.evt.v1',
            'type' => 'p3.intel.recommendation.reviewed',
            'tenant_id' => 3,
            'season_id' => 2,
            'correlation_id' => 'corr-abcdef12',
        ])
        ->and($event->toArray()['data']['decision'])->toBe('accepted');
});
