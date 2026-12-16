# P3-S07 — Operations Room

**Primary modules:** M04
**Entry dependencies:** P3-S06
**Effort range:** 12–18 person-days (planned)
**Requirements (primary):** 16
**Acceptance criteria (primary):** 4
**Work items:** 9

## A. Objective
Deliver Operations Room for approved Phase 3 scope without expanding frozen requirements.

## B. Scope
### In-scope requirements
P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003, P3-REQ-M04-004, P3-REQ-M04-005, P3-REQ-M04-006, P3-REQ-M04-007, P3-REQ-M04-008, P3-REQ-M04-009, P3-REQ-M04-010, P3-REQ-M04-011, P3-REQ-M04-012, P3-REQ-M04-013, P3-REQ-M04-014, P3-REQ-M04-015, P3-REQ-M04-016

### In-scope acceptance criteria
M04-AC01, M04-AC02, M04-AC03, M04-AC04

### Explicit exclusions
- No unauthorized statutory accounting / live tax / native apps / paid AI activation / live G4 GPS / U03 SLA activation unless gates closed.
- No implementation until Owner implementation authorization + DoR PASS.

## C. Technical work (planned)
- See WBS tasks below and module design packages.
- Database/API details: close deferred gaps assigned to this sprint before coding.

## D. Ordered tasks
| ID | Title | Category | Complexity | Risk |
|---|---|---|---|---|
| P3-S07-T001 | Teams/skills/shifts/resources schema | db | M | M |
| P3-S07-T002 | Dispatch create/approve/ack state machine | backend | L | H |
| P3-S07-T003 | SLA clocks (recording only; U03 gated) | backend | M | M |
| P3-S07-T004 | Ops board + map UI (last-known ≠ live) | frontend | L | M |
| P3-S07-T005 | Emergency↔Ops integration contracts | integration | M | H |
| P3-S07-T006 | Handover + commands APIs | api | M | M |
| P3-S07-T007 | Automated feature tests for sprint scope | test | M | M |
| P3-S07-T008 | Authorization + tenant/season isolation tests | test | M | H |
| P3-S07-T009 | Update module docs + sprint evidence pack | docs | S | L |

## E. Verification
- Unit + feature + authz + tenant/season isolation + negative paths
- Sprint-specific AC tests
- Regression against prior Phase 3 merges

## F. Governance
- DoR: [PHASE3_DEFINITION_OF_READY.md](../../PHASE3_DEFINITION_OF_READY.md)
- DoD: [PHASE3_DEFINITION_OF_DONE.md](../../PHASE3_DEFINITION_OF_DONE.md)
- Branch (future): `p3/s07-operations-room`
- CI: Pest/Vitest/tsc must PASS; no self-merge on security changes
- Owner acceptance: per release/gates policy

## Readiness (current)
CONDITIONAL / PENDING_DESIGN — deferred gaps for this sprint must be CLOSED before entry.
