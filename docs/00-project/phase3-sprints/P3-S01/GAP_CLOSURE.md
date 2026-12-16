# P3-S01 — Design Gap Closure Evidence

> Specs: [SHARED_CONTRACTS.md](SHARED_CONTRACTS.md) · [DATABASE.md](DATABASE.md) · [API_AND_INTERNAL_CONTRACTS.md](API_AND_INTERNAL_CONTRACTS.md)

## P3-GAP-001 — Event payload JSON schemas

| Field | Content |
|---|---|
| Original | Event payload JSON schemas for catalogued events |
| Affected REQs | P3-REQ-G002, G003, G004, G012 |
| Resolution | Canonical envelope + per-event `data` schemas in SHARED_CONTRACTS.md §Events |
| Existing refs | `CorrelationId`, job tenant restore patterns; domain events to follow envelope |
| Spec location | `phase3-sprints/P3-S01/SHARED_CONTRACTS.md` |
| Validation | Envelope fields mandatory; versioning `p3.evt.v1`; catalog events listed |
| Limitations | Module-specific `data` fields expanded when producer sprint designs close (envelope CLOSED now) |
| **Status** | **CLOSED** |

## P3-GAP-002 — Idempotency-Key storage + TTL

| Field | Content |
|---|---|
| Original | Idempotency-Key storage schema + TTL |
| Affected REQs | G003, G012; future payments/SOS/sync |
| Resolution | Table `p3_idempotency_keys` full DDL; TTL 72h default; header contract |
| Existing refs | Per-module keys in Accommodation/Transportation — S01 adds **shared** store for cross-cutting ops |
| Spec location | DATABASE.md §`p3_idempotency_keys` · API_AND_INTERNAL_CONTRACTS.md §Idempotency |
| Validation | Unique `(tenant_id, key)`; replay returns stored response; cross-tenant isolation |
| Limitations | Module tables may keep local keys where already implemented; shared store for new P3 ops |
| **Status** | **CLOSED** |

## P3-GAP-003 — Feature activation flags

| Field | Content |
|---|---|
| Original | Feature activation flag naming + storage |
| Affected REQs | G001, G008 |
| Resolution | `p3_feature_flags` + naming `p3.<module>.<capability>`; fail-closed defaults |
| Existing refs | Settings module — flags are additive, not a Settings rewrite |
| Spec location | DATABASE.md · SHARED_CONTRACTS.md §FeatureFlags |
| Validation | Tenant-scoped unique keys; no payload `tenant_id` trust |
| Limitations | Season-specific flags optional via nullable `season_id` |
| **Status** | **CLOSED** |

## P3-GAP-004 — Notification port + delivery status

| Field | Content |
|---|---|
| Original | Notification port signatures + delivery status enum |
| Affected REQs | G003; notify consumers in M03–M08 |
| Resolution | `NotificationPort` interface contract; statuses `queued|submitted|failed|acked` — submission ≠ delivery |
| Existing refs | `Modules/Notifications/Support/NotificationDispatcher.php`, `NotificationComposer.php`, `NotificationDedupe.php`, enums |
| Spec location | SHARED_CONTRACTS.md §Notifications · API_AND_INTERNAL_CONTRACTS.md |
| Validation | Port methods documented; SMS/Push remain EXTERNAL stubs |
| Limitations | No paid SMS/Push activation in S01 |
| **Status** | **CLOSED** |

## P3-GAP-034 — Tenant/season index conventions

| Field | Content |
|---|---|
| Original | Tenant/season index conventions for every new table |
| Affected REQs | G005, G006 |
| Resolution | Mandatory checklist: `tenant_id` NOT NULL FK; seasonal ⇒ `season_id`; composite indexes; TenantOwned |
| Existing refs | `UsesTenantScope`, `TenantOwned`, `TenantUnique`/`TenantExists` |
| Spec location | SHARED_CONTRACTS.md §TenancySeasonIndexes · DATABASE.md conventions |
| Validation | Applies to S01 tables and binds future P3 DDLs |
| Limitations | Central platform tables remain exception-documented |
| **Status** | **CLOSED** |

## Additional S01 gaps discovered

**None.** No further unresolved S01-blocking design gaps identified beyond the five above.

`S01_OPEN_TECHNICAL_GAPS = 0` · Expected remaining Phase 3 design gaps = **31** (36 − 5).
