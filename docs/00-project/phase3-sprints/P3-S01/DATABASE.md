# P3-S01 — Database Specifications (Documentation DDL)

> **No migrations executed.** MySQL 8 compatible. Distinguishes PROPOSED vs existing.

## Conventions (GAP-034)

See SHARED_CONTRACTS.md §TenancySeasonIndexes. Money N/A in S01. Audit: `created_at`/`updated_at`; actor optional via app layer.

## Existing tables — NOT modified by S01

Notifications, audit_logs, permissions, tenants, users, sanctum tables — **REUSE as-is**.  
Per-module `idempotency_key` columns (Accommodation/Transportation) — **unchanged**; S01 adds shared store for new Phase 3 cross-cutting operations.

---

## PROPOSED: `p3_idempotency_keys` (NEW) — closes GAP-002

| Column | Type | Null | Default | Notes |
|---|---|---|---|---|
| `id` | BIGINT UNSIGNED | NO | AI | PK |
| `tenant_id` | BIGINT UNSIGNED | NO | — | FK → `tenants.id` ON DELETE CASCADE |
| `key` | VARCHAR(128) | NO | — | From `Idempotency-Key` header or generated |
| `request_hash` | CHAR(64) | NO | — | SHA-256 of canonical request body |
| `route` | VARCHAR(191) | NO | — | method+path fingerprint |
| `response_code` | SMALLINT UNSIGNED | NO | — | HTTP status stored |
| `response_body` | JSON | YES | NULL | Stored success/error envelope (no secrets) |
| `expires_at` | TIMESTAMP | NO | — | Default now+72h |
| `created_at` | TIMESTAMP | NO | CURRENT_TIMESTAMP | |
| `created_by` | BIGINT UNSIGNED | YES | NULL | FK users nullable (system/pilgrim later) |

**Constraints**

- PRIMARY KEY (`id`)
- UNIQUE (`tenant_id`, `key`)
- INDEX (`tenant_id`, `expires_at`) — purge job
- INDEX (`tenant_id`, `route`, `created_at`)

**Tenant/season:** tenant-owned; `season_id` **N/A** (keys are operation-scoped; season belongs in request/aggregate).  
**Retention:** purge expired rows via scheduled command; no user soft-delete.  
**Migration order:** after `tenants`.  
**Rollback:** drop table (safe if unused).  
**Compatibility:** additive.

---

## PROPOSED: `p3_feature_flags` (NEW) — closes GAP-003

| Column | Type | Null | Default | Notes |
|---|---|---|---|---|
| `id` | BIGINT UNSIGNED | NO | AI | PK |
| `tenant_id` | BIGINT UNSIGNED | NO | — | FK → `tenants.id` |
| `season_id` | BIGINT UNSIGNED | YES | NULL | NULL = tenant-wide |
| `flag_key` | VARCHAR(100) | NO | — | `p3.<module>.<capability>` |
| `enabled` | TINYINT(1) | NO | 0 | fail-closed |
| `meta` | JSON | YES | NULL | non-secret metadata |
| `created_at` | TIMESTAMP | NO | CURRENT_TIMESTAMP | |
| `updated_at` | TIMESTAMP | NO | CURRENT_TIMESTAMP ON UPDATE | |
| `updated_by` | BIGINT UNSIGNED | YES | NULL | |

**Constraints**

- PRIMARY KEY (`id`)
- UNIQUE (`tenant_id`, `season_id`, `flag_key`) — use generated/virtual approach if NULL season uniqueness issue: prefer UNIQUE (`tenant_id`, `flag_key`, `season_key`) where `season_key` = COALESCE(season_id,0) via generated column `season_key` BIGINT AS (COALESCE(season_id,0)) STORED + UNIQUE(`tenant_id`,`flag_key`,`season_key`)
- INDEX (`tenant_id`, `enabled`)

**Retention:** soft business retention; disable rather than delete for auditability (optional audit event on change).  
**Rollback:** drop table.  
**Compatibility:** additive.

---

## Components without DB change

| Component | DB status |
|---|---|
| Staff authentication | NOT_APPLICABLE |
| Authorization catalog code | NOT_APPLICABLE (data seed later) |
| Audit recorder | NOT_APPLICABLE |
| ApiResponse / correlation | NOT_APPLICABLE |
| NotificationPort interface | NOT_APPLICABLE (uses existing notifications tables) |
| Domain event envelope (code) | NOT_APPLICABLE (no event store table in S01) |

**S01_DATABASE_SPECIFICATIONS_COMPLETE = YES** (for applicable proposed tables).
