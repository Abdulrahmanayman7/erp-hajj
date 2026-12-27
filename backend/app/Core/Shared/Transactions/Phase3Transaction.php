<?php

namespace App\Core\Shared\Transactions;

use App\Core\Shared\CorrelationId;
use App\Core\Shared\Events\Phase3DomainEvent;
use App\Core\Shared\Events\Phase3EventDispatcher;
use App\Core\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;

/**
 * One aggregate write per transaction; events dispatch after successful commit.
 */
final class Phase3Transaction
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly CorrelationId $correlationId,
        private readonly Phase3EventDispatcher $events,
    ) {}

    /**
     * @param  callable(): mixed  $write
     * @param  list<Phase3DomainEvent>  $events
     */
    public function run(callable $write, array $events = []): mixed
    {
        $this->tenantContext->require();
        $this->correlationId->require();

        return DB::transaction(function () use ($write, $events): mixed {
            $result = $write();

            foreach ($events as $event) {
                $this->events->dispatch($event);
            }

            return $result;
        });
    }
}
