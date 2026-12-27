<?php

namespace App\Core\Shared\Events;

use App\Core\Audit\SensitiveFieldSanitizer;
use Illuminate\Support\Str;

/**
 * Canonical Phase 3 domain event envelope (`p3.evt.v1`).
 */
final class Phase3DomainEvent
{
    /**
     * @param  array{type: string, id: string|int|null}  $actor
     * @param  array<string, mixed>  $data
     */
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly string $time,
        public readonly int $tenantId,
        public readonly ?int $seasonId,
        public readonly string $correlationId,
        public readonly array $actor,
        public readonly array $data,
        public readonly ?string $idempotencyKey = null,
        public readonly string $specversion = Phase3EventCatalog::SPEC_VERSION,
    ) {
        $this->assertValid();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        $actor = $payload['actor'] ?? null;
        if (! is_array($actor)) {
            throw new InvalidPhase3DomainEventException('Event actor is required.');
        }

        $data = $payload['data'] ?? null;
        if (! is_array($data)) {
            throw new InvalidPhase3DomainEventException('Event data is required.');
        }

        $tenantId = $payload['tenant_id'] ?? null;
        if (! is_int($tenantId) && ! (is_string($tenantId) && ctype_digit($tenantId))) {
            throw new InvalidPhase3DomainEventException('Event tenant_id is required.');
        }

        $seasonId = $payload['season_id'] ?? null;
        if ($seasonId !== null && ! is_int($seasonId) && ! (is_string($seasonId) && ctype_digit($seasonId))) {
            throw new InvalidPhase3DomainEventException('Event season_id is invalid.');
        }

        return new self(
            id: (string) ($payload['id'] ?? ''),
            type: (string) ($payload['type'] ?? ''),
            time: (string) ($payload['time'] ?? ''),
            tenantId: (int) $tenantId,
            seasonId: $seasonId === null ? null : (int) $seasonId,
            correlationId: (string) ($payload['correlation_id'] ?? ''),
            actor: [
                'type' => (string) ($actor['type'] ?? ''),
                'id' => $actor['id'] ?? null,
            ],
            data: $data,
            idempotencyKey: isset($payload['idempotency_key']) ? (string) $payload['idempotency_key'] : null,
            specversion: (string) ($payload['specversion'] ?? ''),
        );
    }

    public static function make(
        string $type,
        int $tenantId,
        string $correlationId,
        array $actor,
        array $data,
        ?int $seasonId = null,
        ?string $idempotencyKey = null,
        ?string $id = null,
    ): self {
        return new self(
            id: $id ?? (string) Str::ulid(),
            type: $type,
            time: now()->utc()->format('Y-m-d\TH:i:s\Z'),
            tenantId: $tenantId,
            seasonId: $seasonId,
            correlationId: $correlationId,
            actor: $actor,
            data: $data,
            idempotencyKey: $idempotencyKey,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'specversion' => $this->specversion,
            'id' => $this->id,
            'type' => $this->type,
            'time' => $this->time,
            'tenant_id' => $this->tenantId,
            'season_id' => $this->seasonId,
            'correlation_id' => $this->correlationId,
            'actor' => $this->actor,
            'data' => $this->data,
        ];

        if ($this->idempotencyKey !== null && $this->idempotencyKey !== '') {
            $payload['idempotency_key'] = $this->idempotencyKey;
        }

        return $payload;
    }

    public function assertValid(): void
    {
        if ($this->specversion !== Phase3EventCatalog::SPEC_VERSION) {
            throw new InvalidPhase3DomainEventException('Event specversion must be p3.evt.v1.');
        }

        if ($this->id === '' || strlen($this->id) > 64) {
            throw new InvalidPhase3DomainEventException('Event id is required.');
        }

        if ($this->type === '' || ! Phase3EventCatalog::isCatalogued($this->type)) {
            throw new InvalidPhase3DomainEventException('Event type is missing or not catalogued.');
        }

        if ($this->time === '') {
            throw new InvalidPhase3DomainEventException('Event time is required.');
        }

        if ($this->tenantId < 1) {
            throw new InvalidPhase3DomainEventException('Event tenant_id is required.');
        }

        if ($this->correlationId === '' || preg_match('/^[A-Za-z0-9-]{8,64}$/', $this->correlationId) !== 1) {
            throw new InvalidPhase3DomainEventException('Event correlation_id is required.');
        }

        $actorType = $this->actor['type'] ?? '';
        if (! in_array($actorType, ['user', 'pilgrim', 'system'], true)) {
            throw new InvalidPhase3DomainEventException('Event actor.type is invalid.');
        }

        foreach (Phase3EventCatalog::requiredDataKeys()[$this->type] as $required) {
            if (! array_key_exists($required, $this->data) || $this->data[$required] === null || $this->data[$required] === '') {
                throw new InvalidPhase3DomainEventException("Event data.{$required} is required.");
            }
        }

        $sanitizer = new SensitiveFieldSanitizer;
        $sanitized = $sanitizer->sanitize($this->data);
        if ($sanitized !== $this->data) {
            throw new InvalidPhase3DomainEventException('Event data contains sensitive fields.');
        }
    }
}
