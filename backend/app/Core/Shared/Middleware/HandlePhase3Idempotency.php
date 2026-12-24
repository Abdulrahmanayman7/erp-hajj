<?php

namespace App\Core\Shared\Middleware;

use App\Core\Shared\Exceptions\Phase3DomainException;
use App\Core\Shared\Idempotency\CanonicalRequestHasher;
use App\Core\Shared\Idempotency\IdempotencyStoreInterface;
use App\Core\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Optional vs required Idempotency-Key handling for designated mutating routes.
 */
final class HandlePhase3Idempotency
{
    public function __construct(
        private readonly IdempotencyStoreInterface $store,
        private readonly CanonicalRequestHasher $hasher,
        private readonly TenantContext $tenantContext,
    ) {}

    public function handle(Request $request, Closure $next, string $mode = 'optional'): Response
    {
        $header = $request->headers->get('Idempotency-Key');
        $required = $mode === 'required';

        if (! is_string($header) || trim($header) === '') {
            if ($required) {
                throw Phase3DomainException::idempotencyKeyRequired();
            }

            return $next($request);
        }

        $key = trim($header);
        if (strlen($key) > 128) {
            throw Phase3DomainException::idempotencyKeyRequired();
        }

        $tenantId = $this->tenantContext->require()->id;
        $route = strtoupper($request->method()).' '.$request->path();
        $hash = $this->hasher->hash($request->all());

        return $this->store->remember(
            $tenantId,
            $key,
            $route,
            $hash,
            function () use ($next, $request): JsonResponse {
                $response = $next($request);

                if ($response instanceof JsonResponse) {
                    return $response;
                }

                return new JsonResponse(
                    json_decode($response->getContent() ?: 'null', true),
                    $response->getStatusCode(),
                );
            },
        );
    }
}
