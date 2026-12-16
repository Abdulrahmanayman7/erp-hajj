# P3-S12 — AI Assistant & Recommendations

**Primary modules:** M08
**Entry dependencies:** P3-S11
**Effort range:** 10–14 person-days (planned)
**Requirements (primary):** 11
**Acceptance criteria (primary):** 5
**Work items:** 9

## A. Objective
Deliver AI Assistant & Recommendations for approved Phase 3 scope without expanding frozen requirements.

## B. Scope
### In-scope requirements
P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015, P3-REQ-M08-016, P3-REQ-M08-017, P3-REQ-M08-018, P3-REQ-M08-019, P3-REQ-M08-020, P3-REQ-M08-021, P3-REQ-M08-022, P3-REQ-M08-023

### In-scope acceptance criteria
M08-AC04, M08-AC05, AI-AC01, AI-AC02, AI-AC03

### Explicit exclusions
- No unauthorized statutory accounting / live tax / native apps / paid AI activation / live G4 GPS / U03 SLA activation unless gates closed.
- No implementation until Owner implementation authorization + DoR PASS.

## C. Technical work (planned)
- See WBS tasks below and module design packages.
- Database/API details: close deferred gaps assigned to this sprint before coding.

## D. Ordered tasks
| ID | Title | Category | Complexity | Risk |
|---|---|---|---|---|
| P3-S12-T001 | Provider abstraction + stub provider | backend | M | H |
| P3-S12-T002 | Recommendation lifecycle + human review | backend | L | H |
| P3-S12-T003 | Conversational assistant with ACL retrieval | backend | L | H |
| P3-S12-T004 | Prompt-injection + egress filters | security | M | H |
| P3-S12-T005 | Assistant UI + review queue | frontend | M | M |
| P3-S12-T006 | AI-AC evaluation gate docs | docs | S | M |
| P3-S12-T007 | Automated feature tests for sprint scope | test | M | M |
| P3-S12-T008 | Authorization + tenant/season isolation tests | test | M | H |
| P3-S12-T009 | Update module docs + sprint evidence pack | docs | S | L |

## E. Verification
- Unit + feature + authz + tenant/season isolation + negative paths
- Sprint-specific AC tests
- Regression against prior Phase 3 merges

## F. Governance
- DoR: [PHASE3_DEFINITION_OF_READY.md](../../PHASE3_DEFINITION_OF_READY.md)
- DoD: [PHASE3_DEFINITION_OF_DONE.md](../../PHASE3_DEFINITION_OF_DONE.md)
- Branch (future): `p3/s12-ai-assistant-and-recommendations`
- CI: Pest/Vitest/tsc must PASS; no self-merge on security changes
- Owner acceptance: per release/gates policy

## Readiness (current)
CONDITIONAL / PENDING_DESIGN — deferred gaps for this sprint must be CLOSED before entry.
