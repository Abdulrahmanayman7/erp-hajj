<?php

namespace App\Core\Shared\Idempotency;

use App\Core\Audit\SensitiveFieldSanitizer;
use App\Core\Shared\Exceptions\Phase3DomainException;
use App\Core\Shared\Models\Phase3IdempotencyKey;
use App\Core\Tenancy\Models\Tenant;
use App\Core\Tenancy\TenantContext;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

final class IdempotencyStore implements IdempotencyStoreInterface
{
    public const TTL_HOURS = 72;

    /** In-progress sentinel; never returned to clients. */
    private const IN_PROGRESS = 0;

    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly SensitiveFieldSanitizer $sanitizer,
    ) {}

    public function remember(int $tenantId, string $key, string $route, string $hash, callable $produce): JsonResponse
    {
        $contextId = $this->tenantContext->require()->id;
        if ($contextId !== $tenantId) {
            throw Phase3DomainException::idempotencyKeyConflict();
        }

        $existing = $this->claimOrReplay($key, $route, $hash);
        if ($existing instanceof JsonResponse) {
            return $existing;
        }

        try {
            /** @var JsonResponse $response */
            $response = $produce();
        } catch (Throwable $e) {
            Phase3IdempotencyKey::query()->where('key', $key)->where('response_code', self::IN_PROGRESS)->delete();
            throw $e;
        }

        $body = $this->sanitizer->sanitize($response->getData(true)) ?? [];

        DB::transaction(function () use ($key, $route, $hash, $response, $body): void {
            $claim = Phase3IdempotencyKey::query()
                ->where('key', $key)
                ->lockForUpdate()
                ->first();

            if ($claim === null) {
                return;
            }

            if ($claim->request_hash !== $hash || $claim->route !== $route) {
                throw Phase3DomainException::idempotencyKeyConflict();
            }

            $claim->forceFill([
                'response_code' => $response->getStatusCode(),
                'response_body' => $body,
            ]);
            $claim->save();
        });

        return response()->json($body, $response->getStatusCode());
    }

    public function purgeExpired(): int
    {
        $deleted = 0;

        Tenant::query()->orderBy('id')->each(function (Tenant $tenant) use (&$deleted): void {
            $deleted += (int) $this->tenantContext->runAsTenant($tenant, function (): int {
                return Phase3IdempotencyKey::query()
                    ->where('expires_at', '<', now())
                    ->delete();
            });
        });

        return $deleted;
    }

    /**
     * @return JsonResponse|true JsonResponse when replaying; true when the caller owns the claim.
     */
    private function claimOrReplay(string $key, string $route, string $hash): JsonResponse|true
    {
        $attempt = 0;

        while (true) {
            $attempt++;

            try {
                return DB::transaction(function () use ($key, $route, $hash): JsonResponse|true {
                    $existing = Phase3IdempotencyKey::query()
                        ->where('key', $key)
                        ->lockForUpdate()
                        ->first();

                    if ($existing !== null && $existing->expires_at->isPast()) {
                        $existing->delete();
                        $existing = null;
                    }

                    if ($existing !== null) {
                        return $this->replayOrConflict($existing, $route, $hash);
                    }

                    $claim = new Phase3IdempotencyKey;
                    $claim->forceFill([
                        'key' => $key,
                        'request_hash' => $hash,
                        'route' => $route,
                        'response_code' => self::IN_PROGRESS,
                        'response_body' => null,
                        'expires_at' => now()->addHours(self::TTL_HOURS),
                        'created_by' => Auth::id(),
                        'created_at' => now(),
                    ]);
                    $claim->save();

                    return true;
                }, 5);
            } catch (UniqueConstraintViolationException) {
                $existing = Phase3IdempotencyKey::query()->where('key', $key)->first();
                if ($existing === null) {
                    throw Phase3DomainException::idempotencyKeyConflict();
                }

                return $this->replayOrConflict($existing, $route, $hash);
            } catch (QueryException $e) {
                if (! $this->isRetryableConcurrencyException($e) || $attempt >= 8) {
                    $existing = Phase3IdempotencyKey::query()->where('key', $key)->first();
                    if ($existing !== null) {
                        return $this->replayOrConflict($existing, $route, $hash);
                    }

                    throw $e;
                }

                usleep(50_000 * $attempt);
            }
        }
    }

    private function isRetryableConcurrencyException(QueryException $e): bool
    {
        $message = $e->getMessage();

        return str_contains($message, 'Deadlock')
            || str_contains($message, '1213')
            || str_contains($message, 'Lock wait timeout')
            || str_contains($message, '1205');
    }

    private function replayOrConflict(Phase3IdempotencyKey $existing, string $route, string $hash): JsonResponse
    {
        if ($existing->request_hash !== $hash || $existing->route !== $route) {
            throw Phase3DomainException::idempotencyKeyConflict();
        }

        if ((int) $existing->response_code === self::IN_PROGRESS) {
            throw Phase3DomainException::idempotencyKeyConflict();
        }

        $body = $existing->response_body ?? [];

        return response()->json($body, (int) $existing->response_code);
    }
}
