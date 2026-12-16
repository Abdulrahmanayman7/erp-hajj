# P3-S15 — Final UAT & Release Readiness

**Primary modules:** Shared
**Entry dependencies:** P3-S14
**Effort range:** 10–14 person-days (planned)
**Requirements (primary):** 0
**Acceptance criteria (primary):** 0
**Work items:** 8

## A. Objective
Deliver Final UAT & Release Readiness for approved Phase 3 scope without expanding frozen requirements.

## B. Scope
### In-scope requirements
_(verification-focused sprint; requirements verified via matrices)_

### In-scope acceptance criteria
—

### Explicit exclusions
- No unauthorized statutory accounting / live tax / native apps / paid AI activation / live G4 GPS / U03 SLA activation unless gates closed.
- No implementation until Owner implementation authorization + DoR PASS.

## C. Technical work (planned)
- See WBS tasks below and module design packages.
- Database/API details: close deferred gaps assigned to this sprint before coding.

## D. Ordered tasks
| ID | Title | Category | Complexity | Risk |
|---|---|---|---|---|
| P3-S15-T001 | Full browser UAT matrix execution pack | uat | L | M |
| P3-S15-T002 | Migration rehearsal + rollback drill docs | ops | M | H |
| P3-S15-T003 | Release readiness checklist completion | docs | M | M |
| P3-S15-T004 | Owner acceptance evidence assembly | governance | M | M |
| P3-S15-T005 | Blocked-external feature inventory freeze | governance | S | M |
| P3-S15-T006 | Automated feature tests for sprint scope | test | M | M |
| P3-S15-T007 | Authorization + tenant/season isolation tests | test | M | H |
| P3-S15-T008 | Update module docs + sprint evidence pack | docs | S | L |

## E. Verification
- Unit + feature + authz + tenant/season isolation + negative paths
- Sprint-specific AC tests
- Regression against prior Phase 3 merges

## F. Governance
- DoR: [PHASE3_DEFINITION_OF_READY.md](../../PHASE3_DEFINITION_OF_READY.md)
- DoD: [PHASE3_DEFINITION_OF_DONE.md](../../PHASE3_DEFINITION_OF_DONE.md)
- Branch (future): `p3/s15-final-uat-and-release-readiness`
- CI: Pest/Vitest/tsc must PASS; no self-merge on security changes
- Owner acceptance: per release/gates policy

## Readiness (current)
CONDITIONAL / PENDING_DESIGN — deferred gaps for this sprint must be CLOSED before entry.
