<?php

namespace App\Core\Shared\Console;

use App\Core\Shared\Idempotency\IdempotencyStoreInterface;
use Illuminate\Console\Command;

final class PurgeExpiredPhase3IdempotencyKeysCommand extends Command
{
    protected $signature = 'phase3:purge-idempotency';

    protected $description = 'Purge expired Phase 3 idempotency keys per tenant';

    public function handle(IdempotencyStoreInterface $store): int
    {
        $deleted = $store->purgeExpired();
        $this->info("Purged {$deleted} expired Phase 3 idempotency keys.");

        return self::SUCCESS;
    }
}
