# P3-S14 — Security & Performance Hardening

**Primary modules:** Shared
**Entry dependencies:** P3-S13
**Effort range:** 8–12 person-days (planned)
**Requirements (primary):** 0
**Acceptance criteria (primary):** 5
**Work items:** 8

## A. Objective
Deliver Security & Performance Hardening for approved Phase 3 scope without expanding frozen requirements.

## B. Scope
### In-scope requirements
_(verification-focused sprint; requirements verified via matrices)_

### In-scope acceptance criteria
ISO-AC01, ISO-AC02, ISO-AC03, NEG-AC01, NEG-AC02

### Explicit exclusions
- No unauthorized statutory accounting / live tax / native apps / paid AI activation / live G4 GPS / U03 SLA activation unless gates closed.
- No implementation until Owner implementation authorization + DoR PASS.

## C. Technical work (planned)
- See WBS tasks below and module design packages.
- Database/API details: close deferred gaps assigned to this sprint before coding.

## D. Ordered tasks
| ID | Title | Category | Complexity | Risk |
|---|---|---|---|---|
| P3-S14-T001 | Threat-model control verification pass | security | L | H |
| P3-S14-T002 | Perf budgets: dashboards, sync bursts, reports | perf | L | H |
| P3-S14-T003 | Rate-limit / OTP abuse hardening review | security | M | H |
| P3-S14-T004 | Hostinger capacity assumptions validation | ops | M | M |
| P3-S14-T005 | ISO/NEG acceptance automated suites | test | M | H |
| P3-S14-T006 | Automated feature tests for sprint scope | test | M | M |
| P3-S14-T007 | Authorization + tenant/season isolation tests | test | M | H |
| P3-S14-T008 | Update module docs + sprint evidence pack | docs | S | L |

## E. Verification
- Unit + feature + authz + tenant/season isolation + negative paths
- Sprint-specific AC tests
- Regression against prior Phase 3 merges

## F. Governance
- DoR: [PHASE3_DEFINITION_OF_READY.md](../../PHASE3_DEFINITION_OF_READY.md)
- DoD: [PHASE3_DEFINITION_OF_DONE.md](../../PHASE3_DEFINITION_OF_DONE.md)
- Branch (future): `p3/s14-security-and-performance-hardening`
- CI: Pest/Vitest/tsc must PASS; no self-merge on security changes
- Owner acceptance: per release/gates policy

## Readiness (current)
CONDITIONAL / PENDING_DESIGN — deferred gaps for this sprint must be CLOSED before entry.
