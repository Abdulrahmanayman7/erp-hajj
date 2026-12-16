# P3-S03 — Financial Core

**Primary modules:** M02
**Entry dependencies:** P3-S01
**Effort range:** 14–20 person-days (planned)
**Requirements (primary):** 22
**Acceptance criteria (primary):** 3
**Work items:** 10

## A. Objective
Deliver Financial Core for approved Phase 3 scope without expanding frozen requirements.

## B. Scope
### In-scope requirements
P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003, P3-REQ-M02-004, P3-REQ-M02-005, P3-REQ-M02-006, P3-REQ-M02-007, P3-REQ-M02-008, P3-REQ-M02-009, P3-REQ-M02-010, P3-REQ-M02-011, P3-REQ-M02-012, P3-REQ-M02-013, P3-REQ-M02-014, P3-REQ-M02-015, P3-REQ-M02-016, P3-REQ-M02-017, P3-REQ-M02-018, P3-REQ-M02-019, P3-REQ-M02-020, P3-REQ-M02-021, P3-REQ-M02-022

### In-scope acceptance criteria
M02-AC01, M02-AC02, M02-AC03

### Explicit exclusions
- No unauthorized statutory accounting / live tax / native apps / paid AI activation / live G4 GPS / U03 SLA activation unless gates closed.
- No implementation until Owner implementation authorization + DoR PASS.

## C. Technical work (planned)
- See WBS tasks below and module design packages.
- Database/API details: close deferred gaps assigned to this sprint before coding.

## D. Ordered tasks
| ID | Title | Category | Complexity | Risk |
|---|---|---|---|---|
| P3-S03-T001 | Operational CoA + cost centers + periods schema | db | L | H |
| P3-S03-T002 | Commitment posting engine + invariants | backend | L | H |
| P3-S03-T003 | Invoice + payment draft/create APIs | api | L | H |
| P3-S03-T004 | SoD approval gates for payments | authz | M | H |
| P3-S03-T005 | Cashbox + org bank account models | db | M | M |
| P3-S03-T006 | Finance admin UI (accounts/commitments) | frontend | L | M |
| P3-S03-T007 | Financial integrity unit tests (double-count) | test | M | H |
| P3-S03-T008 | Automated feature tests for sprint scope | test | M | M |
| P3-S03-T009 | Authorization + tenant/season isolation tests | test | M | H |
| P3-S03-T010 | Update module docs + sprint evidence pack | docs | S | L |

## E. Verification
- Unit + feature + authz + tenant/season isolation + negative paths
- Sprint-specific AC tests
- Regression against prior Phase 3 merges

## F. Governance
- DoR: [PHASE3_DEFINITION_OF_READY.md](../../PHASE3_DEFINITION_OF_READY.md)
- DoD: [PHASE3_DEFINITION_OF_DONE.md](../../PHASE3_DEFINITION_OF_DONE.md)
- Branch (future): `p3/s03-financial-core`
- CI: Pest/Vitest/tsc must PASS; no self-merge on security changes
- Owner acceptance: per release/gates policy

## Readiness (current)
CONDITIONAL / PENDING_DESIGN — deferred gaps for this sprint must be CLOSED before entry.
