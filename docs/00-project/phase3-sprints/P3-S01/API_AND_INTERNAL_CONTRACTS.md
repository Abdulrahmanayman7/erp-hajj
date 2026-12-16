# P3-S01 — API & Internal Contracts

> Prefer internal services. Public APIs only where admin visibility is required.

## Idempotency (GAP-002)

**Header:** `Idempotency-Key: <string 1..128>`  
**Behavior:**

1. Missing key on designated mutating routes → 400 `IDEMPOTENCY_KEY_REQUIRED` (for SOS/payment/sync later; S01 middleware ready)
2. First request: execute in transaction; store response; return
3. Replay same key + same `request_hash`: return stored `response_code` + body
4. Same key + different hash → 409 `IDEMPOTENCY_KEY_CONFLICT`
5. Cross-tenant key reuse impossible (scoped by tenant_id) → appears as new key / 404 semantics N/A

**Internal service (proposed):** `App\Core\Shared\Idempotency\IdempotencyStoreInterface`

```text
remember(tenantId, key, route, hash, callable $produce): JsonResponse
purgeExpired(): int
```

---

## Feature flags (optional public API)

### GET `/api/v1/phase3/features`

| Field | Value |
|---|---|
| Auth | Staff Sanctum |
| Permission | `phase3.features.view` |
| Tenant | From auth only |
| Season | Optional query `season_id` (validated in-tenant) |
| Response | `{ success, data: [ { flag_key, enabled, season_id } ] }` |
| Errors | 401 / 403 / 422 |

### PUT `/api/v1/phase3/features/{flag_key}`

| Field | Value |
|---|---|
| Permission | `phase3.features.manage` |
| Body | `{ "enabled": true, "season_id": null }` |
| Audit | Yes — flag change |
| Idempotency | Optional |
| Errors | 403 / 404 (unknown flag registry) / 422 |

If Owner prefers config-only without HTTP, both endpoints remain **optional**; internal `Phase3Feature::enabled($key)` is mandatory.

---

## NotificationPort (internal)

```text
submit(NotificationMessage): NotificationSubmission
  message: tenant_id, recipient_user_id?, channels[], title, body, severity, dedupe_key, correlation_id
  submission: id, status (queued|submitted|failed), channel_results[]
```

No public “send SMS” API in S01. Failure: mark `failed`; do not throw away in-app channel if multi-channel.

---

## Domain event dispatch (internal)

```text
Phase3EventDispatcher::dispatch(Phase3DomainEvent $e): void
```

After-commit. Consumers register via Laravel events/listeners or queue jobs restoring tenant context.

---

## Error examples

```json
{ "success": false, "message": "Idempotency key conflict", "code": "IDEMPOTENCY_KEY_CONFLICT" }
```

```json
{ "success": false, "message": "Forbidden", "code": "FORBIDDEN" }
```

**S01_API_CONTRACTS_COMPLETE = YES** (applicable contracts documented; many S01 surfaces are internal).
