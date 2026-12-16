# P3-S08 — Pilgrim Portal & PWA

**Primary modules:** M05
**Entry dependencies:** P3-S01, P3-S05, P3-S06
**Effort range:** 16–24 person-days (planned)
**Requirements (primary):** 28
**Acceptance criteria (primary):** 6
**Work items:** 10

## A. Objective
Deliver Pilgrim Portal & PWA for approved Phase 3 scope without expanding frozen requirements.

## B. Scope
### In-scope requirements
P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003, P3-REQ-M05-004, P3-REQ-M05-005, P3-REQ-M05-006, P3-REQ-M05-007, P3-REQ-M05-008, P3-REQ-M05-009, P3-REQ-M05-010, P3-REQ-M05-011, P3-REQ-M05-012, P3-REQ-M05-013, P3-REQ-M05-014, P3-REQ-M05-015, P3-REQ-M05-016, P3-REQ-M05-017, P3-REQ-M05-018, P3-REQ-M05-019, P3-REQ-M05-020, P3-REQ-M05-021, P3-REQ-M05-022, P3-REQ-M05-023, P3-REQ-M05-024, P3-REQ-M05-025, P3-REQ-M05-026, P3-REQ-M05-027, P3-REQ-M05-028

### In-scope acceptance criteria
M05-AC01, M05-AC02, M05-AC03, M05-AC04, M05-AC05, M05-AC06

### Explicit exclusions
- No unauthorized statutory accounting / live tax / native apps / paid AI activation / live G4 GPS / U03 SLA activation unless gates closed.
- No implementation until Owner implementation authorization + DoR PASS.

## C. Technical work (planned)
- See WBS tasks below and module design packages.
- Database/API details: close deferred gaps assigned to this sprint before coding.

## D. Ordered tasks
| ID | Title | Category | Complexity | Risk |
|---|---|---|---|---|
| P3-S08-T001 | Pilgrim OTP auth realm (isolated from staff) | authz | L | H |
| P3-S08-T002 | Digital card + signed QR issue/verify | backend | L | H |
| P3-S08-T003 | Pilgrim assignment/schedule/map read APIs | api | M | M |
| P3-S08-T004 | PilgrimLayout + PWA manifest/SW isolation | frontend | L | H |
| P3-S08-T005 | Requests/complaints/lost-found/SOS UX | frontend | L | M |
| P3-S08-T006 | Location consent (G4/G5 gated live) | security | M | H |
| P3-S08-T007 | Android/iOS browser + elderly a11y UAT pack | test | M | M |
| P3-S08-T008 | Automated feature tests for sprint scope | test | M | M |
| P3-S08-T009 | Authorization + tenant/season isolation tests | test | M | H |
| P3-S08-T010 | Update module docs + sprint evidence pack | docs | S | L |

## E. Verification
- Unit + feature + authz + tenant/season isolation + negative paths
- Sprint-specific AC tests
- Regression against prior Phase 3 merges

## F. Governance
- DoR: [PHASE3_DEFINITION_OF_READY.md](../../PHASE3_DEFINITION_OF_READY.md)
- DoD: [PHASE3_DEFINITION_OF_DONE.md](../../PHASE3_DEFINITION_OF_DONE.md)
- Branch (future): `p3/s08-pilgrim-portal-and-pwa`
- CI: Pest/Vitest/tsc must PASS; no self-merge on security changes
- Owner acceptance: per release/gates policy

## Readiness (current)
CONDITIONAL / PENDING_DESIGN — deferred gaps for this sprint must be CLOSED before entry.
