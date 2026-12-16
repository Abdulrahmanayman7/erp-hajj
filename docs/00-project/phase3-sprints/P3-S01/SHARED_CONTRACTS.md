# P3-S01 — Shared Contracts (Finalized)

> Design-only. Closes P3-GAP-001/003/004/034 (with DATABASE for 002/003/034).

## Ownership & dependency direction

```
Core (Tenancy, Auth, Authorization, Shared, Audit)
  ↑ reused by
Phase3 Shared (events, idempotency, feature flags)  — S01
  ↑ consumed by
M01…M08 modules (no reverse writes into Core internals)
Notifications module ← NotificationPort adapters (EXTEND)
```

Staff Sanctum auth remains SoT for staff. Pilgrim OTP realm is **later (S08)** — S01 only reserves isolation rules (separate guard/token; no shared privileged cookie).

---

## Authentication (REUSE)

| Item | Path | Class |
|---|---|---|
| Staff SPA Sanctum | `backend/app/Core/Auth/*` | REUSE |
| Auth security / rate limits | `backend/app/Core/Auth/Support/AuthSecurity.php` | REUSE |
| Correlation ID | `backend/app/Core/Shared/Middleware/AssignCorrelationId.php`, `CorrelationId.php` | REUSE |

Pilgrim auth: **out of S01 implementation scope**; contract note only — never mix pilgrim principal into staff EffectivePermissions.

---

## Authorization (EXTEND)

| Item | Path | Class |
|---|---|---|
| Permission catalog | `backend/app/Core/Authorization/PermissionCatalog.php` | EXTEND (add `p3.*` / module perms in later sprints) |
| Effective permissions | `EffectivePermissions.php` | REUSE |
| Deny-by-default Policies | existing module Policies | REUSE pattern |

S01 may add only foundation permissions if flags admin UI is exposed, e.g. `phase3.features.view` / `phase3.features.manage`.

---

## Tenant & season (REUSE)

| Item | Path |
|---|---|
| TenantContext / UsesTenantScope / TenantOwned | `backend/app/Core/Tenancy/*` |
| Validation | `TenantUnique`, `TenantExists` |
| Jobs | `TenantAware`, `RestoreTenantContext` |

**Never** trust `tenant_id` from payloads. Cross-tenant → **404**. Season: when entity is seasonal, require `season_id` and enforce SeasonGuard patterns used by SeasonPilgrims / seasonal modules.

### Index conventions (closes GAP-034)

For every new tenant-owned P3 table:

1. `tenant_id` BIGINT UNSIGNED NOT NULL + FK → `tenants.id`
2. If seasonal: `season_id` BIGINT UNSIGNED NOT NULL (or NULL only if explicitly non-seasonal)
3. Primary key `id` BIGINT UNSIGNED AI (unless client ULID justified)
4. Index `(tenant_id, …natural…)` on list/filter columns
5. Unique business keys **include** `tenant_id` (and `season_id` when per-season)
6. Model implements `TenantOwned` + `UsesTenantScope`
7. Soft deletes only when module rules allow; prefer void for financial later

---

## Audit (EXTEND)

| Item | Path |
|---|---|
| Recorder | `backend/app/Core/Audit/AuditRecorder.php` |
| Mapper | `AuditEventMapper.php` |
| Module | `backend/app/Modules/Audit/*` |

Rules: correlation_id on critical actions; no secrets/tokens/passwords in values; append-only.

---

## Domain events (closes GAP-001)

### Envelope `p3.evt.v1`

```json
{
  "specversion": "p3.evt.v1",
  "id": "ulid-or-uuid",
  "type": "p3.emergency.sos.acked",
  "time": "2026-12-16T12:00:00Z",
  "tenant_id": 1,
  "season_id": 2,
  "correlation_id": "…",
  "actor": { "type": "user|pilgrim|system", "id": "…" },
  "idempotency_key": "optional-string",
  "data": { }
}
```

### Catalog `data` schemas (minimal required keys)

| type | data required keys |
|---|---|
| `p3.config.version.published` | `version_id`, `namespace` |
| `p3.finance.commitment.posted` | `commitment_id`, `amount`, `currency_code` |
| `p3.finance.payment.approved` | `payment_id`, `amount`, `currency_code` |
| `p3.emergency.incident.reported` | `incident_id`, `severity` |
| `p3.emergency.sos.received` | `sos_id`, `incident_id?` |
| `p3.emergency.sos.acked` | `sos_id`, `acked_at`, `acked_by` |
| `p3.ops.dispatch.created` | `dispatch_id`, `incident_id` |
| `p3.ops.dispatch.acked` | `dispatch_id`, `acked_at` |
| `p3.pilgrim.activated` | `pilgrim_account_id` |
| `p3.offline.sync.accepted` | `receipt_id`, `op_count` |
| `p3.intel.recommendation.created` | `recommendation_id` |
| `p3.intel.recommendation.reviewed` | `recommendation_id`, `decision` |

**Ordering:** per-aggregate best-effort via `time` + producer sequence; consumers idempotent on `id` / business key.  
**Retry:** Laravel queue retries; consumers must be idempotent.  
**Duplicates:** ignore if event `id` or `(type, idempotency_key)` seen.  
**Tx boundary:** emit **after** successful DB commit (outbox optional later; S01 documents after-commit dispatch).

Proposed paths (NEW, not created now):

- `backend/app/Core/Shared/Events/Phase3DomainEvent.php`
- `backend/app/Core/Shared/Events/Phase3EventDispatcher.php`

---

## Feature flags (closes GAP-003)

Naming: `p3.<module>.<capability>` e.g. `p3.finance.enabled`, `p3.emergency.sos`, `p3.pilgrim.portal`.  
Default: **disabled** until explicitly enabled per tenant (fail closed).  
Storage: `p3_feature_flags` (DATABASE.md).  
Resolution order: tenant+season override → tenant → deny.

---

## Notifications (closes GAP-004)

EXTEND existing dispatcher; add port for multi-channel:

```text
NotificationPort::notify(NotificationMessage $msg): NotificationSubmission
 channels: in_app | web_push | sms
 status: queued → submitted → failed | (optional) acked
```

Rules:

- `submitted` ≠ end-user delivery confirmed
- Dedupe via `NotificationDedupe`
- SMS/Web Push adapters stubbed until EXTERNAL gates close
- Prefer composing through `NotificationComposer` / `NotificationDispatcher`

Proposed: `backend/app/Modules/Notifications/Contracts/NotificationPort.php` (NEW interface)

---

## Errors (REUSE)

Use `ApiResponse::error($message, $code, $errors, $status)`.  
Stable codes: validation `VALIDATION_FAILED` (422), authz `FORBIDDEN` (403), missing `NOT_FOUND` (404), conflict `CONFLICT` (409), idempotency replay returns original status body.

---

## Transaction boundaries

- One aggregate write per DB transaction unless documented saga
- Events after commit
- Idempotency record written in same tx as side effect **or** atomically before external side effects

---

## Shared tests (planned)

`backend/tests/Feature/Phase3/Shared/` — factories for flags/idempotency; tenant attack cases.  
Keep existing Pest suites green: `backend` pest + `frontend` `vitest run` + `tsc`.
