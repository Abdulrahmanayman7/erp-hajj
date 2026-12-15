# Change Request — Phase 3 Intelligence & Control

> **Status:** APPROVED_FOR_SCOPE_AND_DESIGN_PREPARATION (Owner packages 01–10)  
> **Date:** 2026-12-15  
> **Does not authorize:** application implementation · migrations · production deploy · merge  
> **Template alignment:** `.github/ISSUE_TEMPLATE/change-request.md` intent (scope change before code)

## Summary

Move the Phase 3 / deferred items listed in [OUT_OF_SCOPE.md](OUT_OF_SCOPE.md) and [ROADMAP.md](ROADMAP.md) «Later — Phase 3» into an **approved Phase 3 product scope** for documentation, requirements freeze preparation, and technical design preparation — governed by [PHASE3_OWNER_APPROVAL.md](PHASE3_OWNER_APPROVAL.md) and [PHASE3_DECISION_REGISTER.md](PHASE3_DECISION_REGISTER.md).

## In scope (product direction)

Eight modules: P3-M01…P3-M08 as detailed in owner packages 02–09, plus governance (package 01) and Phase 2 carryover verification workstream (package 10).

## Explicitly out of this CR’s implementation authorization

- Writing Laravel/Vue application code for Phase 3 modules  
- Database migrations / seeders  
- Production configuration, paid AI/SMS/GPS contracts, live Ministry integrations  
- Native mobile apps (Capacitor/Flutter/RN) — **rejected** by package 06  
- Full statutory double-entry / live ZATCA / live banking — **rejected** by package 03  
- Microservices split — **rejected** unless a future architectural ADR

## G4 / G5

Remain **Phase 2 carryover**. This CR does **not** relocate them into Phase 3 ownership ([PHASE3_CARRYOVER_REGISTER.md](PHASE3_CARRYOVER_REGISTER.md)).

## Acceptance of this CR

| Gate | Status |
|---|---|
| Owner packages 01–10 approved | **Yes** (session record 2026-12-15) |
| Scope freeze | **Candidate** — [PHASE3_SCOPE_FREEZE_CANDIDATE.md](PHASE3_SCOPE_FREEZE_CANDIDATE.md) |
| Implementation start | **Blocked** until separate Owner implementation authorization |

## Decision

**Approved** for documentation and design preparation only.
