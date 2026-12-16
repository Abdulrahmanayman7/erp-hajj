# Phase 3 — Shared Contracts (S00.4)

## Authentication & authorization

| Actor | Mechanism | Class |
|---|---|---|
| Staff | Sanctum SPA cookies (existing) | REUSE |
| Pilgrim | Phone+OTP realm, separate session namespace | NEW |
| Device | Optional device binding; revocable | NEW |

OTP: request → rate-limit → SMS → verify → pilgrim session → audit.  
Identity match against season pilgrim record + activation.  
Staff and pilgrim principals never share session cookies.  
Permissions: EXTEND `PermissionCatalog` with `module.action`. Policies enforce record scope. Tenant fail-closed; season scoped where applicable.

## Domain events

Name: `p3.<module>.<entity>.<verb>`.  
Envelope: `event_id`, `occurred_at`, `tenant_id`, `season_id?`, `actor_type`, `actor_id`, `correlation_id`, `idempotency_key`, `payload`.  
Transport: Laravel queue/listeners (database queue first). Consumers idempotent.

## Notifications

| Channel | Class | Notes |
|---|---|---|
| In-app | EXTEND Notifications | Staff + pilgrim |
| Web Push | NEW | Browser-dependent |
| SMS | EXTERNAL | OTP + approved fallbacks |
| Email | REUSE Settings SMTP | |

`submitted ≠ delivered ≠ acked`. SOS requires server ack for success UI.

## Offline

See [PHASE3_OFFLINE_ARCHITECTURE.md](PHASE3_OFFLINE_ARCHITECTURE.md).
