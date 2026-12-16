# P3-S01 — Execution Checklist (Do not execute now)

## Confirmed inventory

- Primary requirements: **12** (`P3-REQ-G001`…`G012`)
- Work items: **11** (`P3-S01-T001`…`T011`)
- Effort: **8–12 person-days** (unchanged; justified)

## Ordered sequence

| Order | Task | Parallel OK | Objective |
|---|---|---|---|
| 1 | P3-S01-T001 | — | Audit/extend PermissionCatalog extension points for `phase3.features.*` |
| 2 | P3-S01-T008 | with 1 | Finalize/apply DDL for idempotency + feature flags (when implementation authorized) |
| 3 | P3-S01-T003 | after 2 | Domain event envelope + dispatcher design→code |
| 4 | P3-S01-T002 | with 3 | Feature-flag naming + `Phase3Feature` resolver |
| 5 | P3-S01-T004 | with 3 | NotificationPort interface + adapter over Dispatcher |
| 6 | P3-S01-T005 | with 1 | Transaction + correlation checklist wired in helpers |
| 7 | P3-S01-T006 | with 5 | Error envelope conventions doc + shared helpers if needed |
| 8 | P3-S01-T007 | after 2–5 | Shared test harness/factories |
| 9 | P3-S01-T009 | after 7 | Feature tests (authz/tenant/idempotency) |
| 10 | P3-S01-T010 | after 9 | Isolation attack tests |
| 11 | P3-S01-T011 | last | Docs + evidence pack |

## Per-task detail (summary)

Each task: REQs G001–G012 as applicable · ACs G-AC01–08 · Reuse Core paths in SHARED_CONTRACTS.md · Proposed files only as listed there · Security: tenant scope + audit · Tests per TEST_SCENARIOS.md · Rollback: drop new tables / revert permission seed · Evidence: Pest output + PR checklist.

## Sprint execution checklist

- [ ] Owner implementation authorization received
- [ ] Docs merged to develop; baseline SHA recorded
- [ ] Branch `p3/s01-shared-foundation` created from that baseline
- [ ] DoR re-validated
- [ ] Tasks 1–11 completed per DoD
- [ ] CI green
- [ ] No scope expansion

**Do not start until Owner implementation authorization.**
