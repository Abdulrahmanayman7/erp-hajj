# Phase 3 — Deferred Engineering Detail Register

> Conditional design approval requires these gaps closed **before** blocked sprints enter implementation.  
> Product scope remains frozen (10 packages / 92 decisions / 208 requirements / 63 ACs).  
> Engineering inventory may refine; product behavior must not silently expand.

| Gap ID | Module | Missing detail | Affected (representative) | Sprint | Blocks sprint entry | Blocks implementation | Blocks release | Evidence required |
|---|---|---|---|---|---|---|---|---|
| P3-GAP-001 | Shared | Event payload JSON schemas for catalogued events | Event catalog; G012 | P3-S01 | CLOSED | CLOSED | NO | [P3-S01/GAP_CLOSURE.md](phase3-sprints/P3-S01/GAP_CLOSURE.md) + SHARED_CONTRACTS |
| P3-GAP-002 | Shared | Idempotency-Key storage schema + TTL | Shared contracts; payments/SOS/sync | P3-S01 | CLOSED | CLOSED | NO | P3-S01/DATABASE.md + API_AND_INTERNAL_CONTRACTS |
| P3-GAP-003 | Shared | Feature activation flag naming + storage | Module activation | P3-S01 | CLOSED | CLOSED | NO | P3-S01/DATABASE.md + SHARED_CONTRACTS |
| P3-GAP-004 | Shared | Notification port signatures + delivery status enum | Notifications | P3-S01 | CLOSED | CLOSED | NO | P3-S01/SHARED_CONTRACTS.md |
| P3-GAP-034 | Shared | Tenant/season index conventions for every new table | All NEW tables | P3-S01 | CLOSED | CLOSED | NO | P3-S01/SHARED_CONTRACTS.md §indexes |
| P3-GAP-005 | M01 | Per-column DDL for `dyn_*` + FK/unique/index | M01 tables | P3-S02 | YES | YES | NO | Column sheets |
| P3-GAP-006 | M01 | Config publish API request/response schemas | Config APIs | P3-S02 | YES | YES | NO | Contract doc |
| P3-GAP-007 | M01 | Protected settings deny-list registry | Config invariants | P3-S02 | YES | YES | NO | Machine-readable list |
| P3-GAP-008 | M02 | Per-column DDL for all `fin_*` tables | Finance schema | P3-S03 | YES | YES | NO | Column sheets |
| P3-GAP-009 | M02 | Monetary rounding + FX rate source contract | Money fields | P3-S03 | YES | YES | NO | Precision ADR |
| P3-GAP-010 | M02 | Optimistic locking / concurrency for payments | Payments | P3-S03 | YES | YES | NO | Concurrency design |
| P3-GAP-011 | M02 | Payment approve/void error code catalog | Finance APIs | P3-S03 | YES | YES | NO | Error matrix |
| P3-GAP-035 | M02 | Period lock vs concurrent posts | Periods | P3-S03 | YES | YES | NO | Invariant tests plan |
| P3-GAP-012 | M02 | Report query contracts + pagination (P&L/BvA) | Reports | P3-S04 | YES | YES | NO | API schemas |
| P3-GAP-013 | M02 | Document-link uniqueness (anti double-count) | `fin_document_links` | P3-S04 | YES | YES | NO | Unique constraints |
| P3-GAP-014 | M06 | Offline operation envelope schema | Sync push/pull | P3-S05 | YES | YES | NO | Envelope spec |
| P3-GAP-015 | M06 | IndexedDB store map + encryption algorithm | Offline FE | P3-S05 | YES | YES | NO | Storage design |
| P3-GAP-016 | M06 | Final conflict policy matrix per op class | Offline | P3-S05 | YES | YES | NO | Matrix signed |
| P3-GAP-017 | M03 | Per-column DDL `em_*` + medical ACL matrix | Emergency | P3-S06 | YES | YES | NO | Column + ACL |
| P3-GAP-018 | M03 | SOS ack API + status machine invariants | SOS | P3-S06 | YES | YES | NO | State + API |
| P3-GAP-019 | M03 | Incident transition guard table | Lifecycle | P3-S06 | YES | YES | NO | Transition matrix |
| P3-GAP-020 | M04 | Per-column DDL `ops_*` + dispatch SoD | Ops Room | P3-S07 | YES | YES | NO | Column + SoD |
| P3-GAP-021 | M04 | SLA clock fields without U03 activation | SLA recording | P3-S07 | NO | YES | YES | Gated design |
| P3-GAP-022 | M05 | OTP challenge schema + rate-limit parameters | Pilgrim auth | P3-S08 | YES | YES | NO | Auth design |
| P3-GAP-023 | M05 | QR signature algorithm + key distribution | Digital card | P3-S08 | YES | YES | NO | Crypto design |
| P3-GAP-024 | M05 | Pilgrim SW cache allowlist exact paths | PWA | P3-S08 | YES | YES | NO | Cache map |
| P3-GAP-036 | M05 | Staff vs pilgrim session isolation proof | Auth boundary | P3-S08 | YES | YES | NO | Threat test plan |
| P3-GAP-025 | M06 | Module-specific offline wiring EMG/PIL | Offline integration | P3-S09 | YES | YES | NO | Op matrix rows |
| P3-GAP-026 | M07 | KPI formula registry → authoritative sources | C2 | P3-S10 | YES | YES | NO | Formula sheet |
| P3-GAP-027 | M07 | Freshness label rules for map layers | C2 maps | P3-S10 | YES | YES | NO | Label policy |
| P3-GAP-028 | M08 | Provider interface + stub (no paid activation) | AI | P3-S11 | YES | YES | NO | Provider ADR |
| P3-GAP-029 | M08 | Data-sufficiency thresholds for forecasts | Forecasting | P3-S11 | YES | YES | NO | Thresholds |
| P3-GAP-030 | M08 | Assistant retrieval ACL + prompt-injection defenses | Assistant | P3-S12 | YES | YES | NO | Security design |
| P3-GAP-031 | Shared | Cross-module consistency checklist | Integration | P3-S13 | YES | YES | NO | Checklist |
| P3-GAP-032 | Shared | Numeric perf budgets (Hostinger assumptions) | Perf | P3-S14 | NO | YES | YES | Budget table |
| P3-GAP-033 | Shared | Release evidence pack templates | Release | P3-S15 | NO | NO | YES | Templates |

**TOTAL_REGISTERED_GAPS = 36** · **CLOSED (S01) = 5** · **REMAINING_OPEN = 31** · **ALL OPEN GAPS ASSIGNED = 31/31**

## Mandatory categories covered

Full per-column DB specs · FKs/uniques/indexes · tenant/season isolation · financial precision/concurrency · API request/response schemas · validation/errors · idempotency/concurrency · permission/resource scope · offline envelopes · state transition invariants · event payloads · cross-module consistency.

## Rule

Do not defer fundamental architectural decisions until after dependent code is written. Shared contracts required by multiple modules must be finalized before dependent implementation begins.
