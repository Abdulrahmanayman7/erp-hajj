<?php

namespace App\Core\Shared\Idempotency;

use Illuminate\Http\JsonResponse;

interface IdempotencyStoreInterface
{
    /**
     * @param  callable(): JsonResponse  $produce
     */
    public function remember(int $tenantId, string $key, string $route, string $hash, callable $produce): JsonResponse;

    public function purgeExpired(): int;
}
