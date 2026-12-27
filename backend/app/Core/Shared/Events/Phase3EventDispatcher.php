<?php

namespace App\Core\Shared\Events;

use App\Core\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

/**
 * After-commit Phase 3 event dispatcher. Rolled-back transactions never publish.
 */
final class Phase3EventDispatcher
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    public function dispatch(Phase3DomainEvent $event): void
    {
        $event->assertValid();

        $contextTenantId = $this->tenantContext->id();
        if ($contextTenantId === null || $contextTenantId !== $event->tenantId) {
            throw new InvalidPhase3DomainEventException('Event tenant_id must match the active tenant context.');
        }

        $publish = static function () use ($event): void {
            Event::dispatch($event);
        };

        if (DB::transactionLevel() > 0) {
            DB::afterCommit($publish);

            return;
        }

        $publish();
    }
}
