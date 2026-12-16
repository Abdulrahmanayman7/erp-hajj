# P3-S06 — Emergency & Crisis Management

**Primary modules:** M03
**Entry dependencies:** P3-S01, P3-S05
**Effort range:** 14–20 person-days (planned)
**Requirements (primary):** 25
**Acceptance criteria (primary):** 8
**Work items:** 10

## A. Objective
Deliver Emergency & Crisis Management for approved Phase 3 scope without expanding frozen requirements.

## B. Scope
### In-scope requirements
P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003, P3-REQ-M03-004, P3-REQ-M03-005, P3-REQ-M03-006, P3-REQ-M03-007, P3-REQ-M03-008, P3-REQ-M03-009, P3-REQ-M03-010, P3-REQ-M03-011, P3-REQ-M03-012, P3-REQ-M03-013, P3-REQ-M03-014, P3-REQ-M03-015, P3-REQ-M03-016, P3-REQ-M03-017, P3-REQ-M03-018, P3-REQ-M03-019, P3-REQ-M03-020, P3-REQ-M03-021, P3-REQ-M03-022, P3-REQ-M03-023, P3-REQ-M03-024, P3-REQ-M03-025

### In-scope acceptance criteria
M03-AC01, M03-AC02, M03-AC03, M03-AC04, M03-AC05, SAFE-AC01, SAFE-AC02, SAFE-AC03

### Explicit exclusions
- No unauthorized statutory accounting / live tax / native apps / paid AI activation / live G4 GPS / U03 SLA activation unless gates closed.
- No implementation until Owner implementation authorization + DoR PASS.

## C. Technical work (planned)
- See WBS tasks below and module design packages.
- Database/API details: close deferred gaps assigned to this sprint before coding.

## D. Ordered tasks
| ID | Title | Category | Complexity | Risk |
|---|---|---|---|---|
| P3-S06-T001 | Incident aggregate + types + events schema | db | L | H |
| P3-S06-T002 | Incident lifecycle transitions + invariants | backend | L | H |
| P3-S06-T003 | SOS submit + mandatory server ack | api | M | H |
| P3-S06-T004 | Restricted medical notes ACL | security | M | H |
| P3-S06-T005 | Plans + checklist runs | backend | M | M |
| P3-S06-T006 | Emergency staff UI + SOS inbox | frontend | L | M |
| P3-S06-T007 | SAFE-AC + medical isolation tests | test | M | H |
| P3-S06-T008 | Automated feature tests for sprint scope | test | M | M |
| P3-S06-T009 | Authorization + tenant/season isolation tests | test | M | H |
| P3-S06-T010 | Update module docs + sprint evidence pack | docs | S | L |

## E. Verification
- Unit + feature + authz + tenant/season isolation + negative paths
- Sprint-specific AC tests
- Regression against prior Phase 3 merges

## F. Governance
- DoR: [PHASE3_DEFINITION_OF_READY.md](../../PHASE3_DEFINITION_OF_READY.md)
- DoD: [PHASE3_DEFINITION_OF_DONE.md](../../PHASE3_DEFINITION_OF_DONE.md)
- Branch (future): `p3/s06-emergency-and-crisis-management`
- CI: Pest/Vitest/tsc must PASS; no self-merge on security changes
- Owner acceptance: per release/gates policy

## Readiness (current)
CONDITIONAL / PENDING_DESIGN — deferred gaps for this sprint must be CLOSED before entry.
