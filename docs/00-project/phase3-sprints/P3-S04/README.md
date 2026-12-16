# P3-S04 — Financial Operations & Reports

**Primary modules:** M02
**Entry dependencies:** P3-S03
**Effort range:** 12–18 person-days (planned)
**Requirements (primary):** 16
**Acceptance criteria (primary):** 5
**Work items:** 9

## A. Objective
Deliver Financial Operations & Reports for approved Phase 3 scope without expanding frozen requirements.

## B. Scope
### In-scope requirements
P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025, P3-REQ-M02-026, P3-REQ-M02-027, P3-REQ-M02-028, P3-REQ-M02-029, P3-REQ-M02-030, P3-REQ-M02-031, P3-REQ-M02-032, P3-REQ-M02-033, P3-REQ-M02-034, P3-REQ-M02-035, P3-REQ-M02-036, P3-REQ-M02-037, P3-REQ-M02-038

### In-scope acceptance criteria
M02-AC04, M02-AC05, FIN-AC01, FIN-AC02, FIN-AC03

### Explicit exclusions
- No unauthorized statutory accounting / live tax / native apps / paid AI activation / live G4 GPS / U03 SLA activation unless gates closed.
- No implementation until Owner implementation authorization + DoR PASS.

## C. Technical work (planned)
- See WBS tasks below and module design packages.
- Database/API details: close deferred gaps assigned to this sprint before coding.

## D. Ordered tasks
| ID | Title | Category | Complexity | Risk |
|---|---|---|---|---|
| P3-S04-T001 | Transfers, advances, reconciliations | backend | L | H |
| P3-S04-T002 | Period close + budget overrides | backend | M | H |
| P3-S04-T003 | Contract/PO/project document links | integration | M | H |
| P3-S04-T004 | P&L / cash flow / BvA / cost-per-pilgrim reports | backend | L | M |
| P3-S04-T005 | Finance reports UI | frontend | M | M |
| P3-S04-T006 | FIN-AC integrity + SoD feature tests | test | M | H |
| P3-S04-T007 | Automated feature tests for sprint scope | test | M | M |
| P3-S04-T008 | Authorization + tenant/season isolation tests | test | M | H |
| P3-S04-T009 | Update module docs + sprint evidence pack | docs | S | L |

## E. Verification
- Unit + feature + authz + tenant/season isolation + negative paths
- Sprint-specific AC tests
- Regression against prior Phase 3 merges

## F. Governance
- DoR: [PHASE3_DEFINITION_OF_READY.md](../../PHASE3_DEFINITION_OF_READY.md)
- DoD: [PHASE3_DEFINITION_OF_DONE.md](../../PHASE3_DEFINITION_OF_DONE.md)
- Branch (future): `p3/s04-financial-operations-and-reports`
- CI: Pest/Vitest/tsc must PASS; no self-merge on security changes
- Owner acceptance: per release/gates policy

## Readiness (current)
CONDITIONAL / PENDING_DESIGN — deferred gaps for this sprint must be CLOSED before entry.
