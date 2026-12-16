# Phase 3 — Work Breakdown Structure

> Naming: `P3-Sxx-Tnnn` — does not collide with Phase 2 sprint IDs.
> Status of all items: **PLANNED** (not implemented).

**TOTAL_WORK_ITEMS = 135**

| ID | Title | Sprint | Module | Category | Complexity | Effort (pd) | Risk | Primary REQs | ACs |
|---|---|---|---|---|---|---|---|---|---|
| P3-S01-T001 | Audit Phase 3 permission catalog extension points | P3-S01 | Shared | authz | S | 0.5-1 | M | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T002 | Document feature-flag / module activation strategy | P3-S01 | Shared | infra | S | 0.5-1 | M | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T003 | Codify shared domain event envelope + idempotency helpers design | P3-S01 | Shared | events | M | 1-3 | H | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T004 | Shared notification interface contracts (in-app/push/SMS stubs) | P3-S01 | Shared | notify | M | 1-3 | M | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T005 | Transaction boundary + correlation ID reuse checklist | P3-S01 | Shared | infra | S | 0.5-1 | L | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T006 | Shared error envelope conventions for Phase 3 modules | P3-S01 | Shared | api | S | 0.5-1 | L | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T007 | S01 test harness extensions (factories/helpers) design | P3-S01 | Shared | test | M | 1-3 | M | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T008 | Finalize S01 deferred DDL/API contracts (if any schema) | P3-S01 | Shared | db | S | 0.5-1 | M | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T009 | Automated feature tests for sprint scope | P3-S01 | Shared | test | M | 1-3 | M | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T010 | Authorization + tenant/season isolation tests | P3-S01 | Shared | test | M | 1-3 | H | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S01-T011 | Update module docs + sprint evidence pack | P3-S01 | Shared | docs | S | 0.5-1 | L | P3-REQ-G001, P3-REQ-G002, P3-REQ-G003 | G-AC01, G-AC02 |
| P3-S02-T001 | Config namespace + version tables migration design→impl | P3-S02 | M01 | db | M | 1-3 | M | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T002 | Config draft/preview/publish/rollback services | P3-S02 | M01 | backend | L | 3-6 | H | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T003 | Service catalog + menu overlay APIs | P3-S02 | M01 | api | M | 1-3 | M | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T004 | Custom fields + form definitions with protected rules | P3-S02 | M01 | backend | L | 3-6 | H | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T005 | Config admin UI pages | P3-S02 | M01 | frontend | L | 3-6 | M | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T006 | Config cache invalidation + historical read | P3-S02 | M01 | backend | M | 1-3 | M | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T007 | Branding controls UI + API | P3-S02 | M01 | frontend | S | 0.5-1 | L | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T008 | Automated feature tests for sprint scope | P3-S02 | M01 | test | M | 1-3 | M | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T009 | Authorization + tenant/season isolation tests | P3-S02 | M01 | test | M | 1-3 | H | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S02-T010 | Update module docs + sprint evidence pack | P3-S02 | M01 | docs | S | 0.5-1 | L | P3-REQ-M01-001, P3-REQ-M01-002, P3-REQ-M01-003 | M01-AC01, M01-AC02 |
| P3-S03-T001 | Operational CoA + cost centers + periods schema | P3-S03 | M02 | db | L | 3-6 | H | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T002 | Commitment posting engine + invariants | P3-S03 | M02 | backend | L | 3-6 | H | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T003 | Invoice + payment draft/create APIs | P3-S03 | M02 | api | L | 3-6 | H | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T004 | SoD approval gates for payments | P3-S03 | M02 | authz | M | 1-3 | H | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T005 | Cashbox + org bank account models | P3-S03 | M02 | db | M | 1-3 | M | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T006 | Finance admin UI (accounts/commitments) | P3-S03 | M02 | frontend | L | 3-6 | M | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T007 | Financial integrity unit tests (double-count) | P3-S03 | M02 | test | M | 1-3 | H | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T008 | Automated feature tests for sprint scope | P3-S03 | M02 | test | M | 1-3 | M | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T009 | Authorization + tenant/season isolation tests | P3-S03 | M02 | test | M | 1-3 | H | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S03-T010 | Update module docs + sprint evidence pack | P3-S03 | M02 | docs | S | 0.5-1 | L | P3-REQ-M02-001, P3-REQ-M02-002, P3-REQ-M02-003 | M02-AC01, M02-AC02 |
| P3-S04-T001 | Transfers, advances, reconciliations | P3-S04 | M02 | backend | L | 3-6 | H | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S04-T002 | Period close + budget overrides | P3-S04 | M02 | backend | M | 1-3 | H | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S04-T003 | Contract/PO/project document links | P3-S04 | M02 | integration | M | 1-3 | H | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S04-T004 | P&L / cash flow / BvA / cost-per-pilgrim reports | P3-S04 | M02 | backend | L | 3-6 | M | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S04-T005 | Finance reports UI | P3-S04 | M02 | frontend | M | 1-3 | M | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S04-T006 | FIN-AC integrity + SoD feature tests | P3-S04 | M02 | test | M | 1-3 | H | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S04-T007 | Automated feature tests for sprint scope | P3-S04 | M02 | test | M | 1-3 | M | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S04-T008 | Authorization + tenant/season isolation tests | P3-S04 | M02 | test | M | 1-3 | H | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S04-T009 | Update module docs + sprint evidence pack | P3-S04 | M02 | docs | S | 0.5-1 | L | P3-REQ-M02-023, P3-REQ-M02-024, P3-REQ-M02-025 | M02-AC04, M02-AC05 |
| P3-S05-T001 | Offline sync cursor/receipt/idempotency tables | P3-S05 | M06 | db | M | 1-3 | H | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S05-T002 | Sync pull/push/ack API contracts implementation | P3-S05 | M06 | api | L | 3-6 | H | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S05-T003 | IndexedDB schema + encryption key lifecycle (FE) | P3-S05 | M06 | frontend | L | 3-6 | H | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S05-T004 | Operation queue + retry policy | P3-S05 | M06 | frontend | L | 3-6 | H | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S05-T005 | Online-only allowlist enforcement server-side | P3-S05 | M06 | backend | M | 1-3 | H | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S05-T006 | Logout cleanup + device revoke hooks | P3-S05 | M06 | security | M | 1-3 | H | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S05-T007 | Automated feature tests for sprint scope | P3-S05 | M06 | test | M | 1-3 | M | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S05-T008 | Authorization + tenant/season isolation tests | P3-S05 | M06 | test | M | 1-3 | H | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S05-T009 | Update module docs + sprint evidence pack | P3-S05 | M06 | docs | S | 0.5-1 | L | P3-REQ-M06-001, P3-REQ-M06-002, P3-REQ-M06-003 | M06-AC01, M06-AC02 |
| P3-S06-T001 | Incident aggregate + types + events schema | P3-S06 | M03 | db | L | 3-6 | H | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T002 | Incident lifecycle transitions + invariants | P3-S06 | M03 | backend | L | 3-6 | H | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T003 | SOS submit + mandatory server ack | P3-S06 | M03 | api | M | 1-3 | H | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T004 | Restricted medical notes ACL | P3-S06 | M03 | security | M | 1-3 | H | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T005 | Plans + checklist runs | P3-S06 | M03 | backend | M | 1-3 | M | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T006 | Emergency staff UI + SOS inbox | P3-S06 | M03 | frontend | L | 3-6 | M | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T007 | SAFE-AC + medical isolation tests | P3-S06 | M03 | test | M | 1-3 | H | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T008 | Automated feature tests for sprint scope | P3-S06 | M03 | test | M | 1-3 | M | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T009 | Authorization + tenant/season isolation tests | P3-S06 | M03 | test | M | 1-3 | H | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S06-T010 | Update module docs + sprint evidence pack | P3-S06 | M03 | docs | S | 0.5-1 | L | P3-REQ-M03-001, P3-REQ-M03-002, P3-REQ-M03-003 | M03-AC01, M03-AC02 |
| P3-S07-T001 | Teams/skills/shifts/resources schema | P3-S07 | M04 | db | M | 1-3 | M | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S07-T002 | Dispatch create/approve/ack state machine | P3-S07 | M04 | backend | L | 3-6 | H | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S07-T003 | SLA clocks (recording only; U03 gated) | P3-S07 | M04 | backend | M | 1-3 | M | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S07-T004 | Ops board + map UI (last-known ≠ live) | P3-S07 | M04 | frontend | L | 3-6 | M | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S07-T005 | Emergency↔Ops integration contracts | P3-S07 | M04 | integration | M | 1-3 | H | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S07-T006 | Handover + commands APIs | P3-S07 | M04 | api | M | 1-3 | M | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S07-T007 | Automated feature tests for sprint scope | P3-S07 | M04 | test | M | 1-3 | M | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S07-T008 | Authorization + tenant/season isolation tests | P3-S07 | M04 | test | M | 1-3 | H | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S07-T009 | Update module docs + sprint evidence pack | P3-S07 | M04 | docs | S | 0.5-1 | L | P3-REQ-M04-001, P3-REQ-M04-002, P3-REQ-M04-003 | M04-AC01, M04-AC02 |
| P3-S08-T001 | Pilgrim OTP auth realm (isolated from staff) | P3-S08 | M05 | authz | L | 3-6 | H | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T002 | Digital card + signed QR issue/verify | P3-S08 | M05 | backend | L | 3-6 | H | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T003 | Pilgrim assignment/schedule/map read APIs | P3-S08 | M05 | api | M | 1-3 | M | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T004 | PilgrimLayout + PWA manifest/SW isolation | P3-S08 | M05 | frontend | L | 3-6 | H | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T005 | Requests/complaints/lost-found/SOS UX | P3-S08 | M05 | frontend | L | 3-6 | M | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T006 | Location consent (G4/G5 gated live) | P3-S08 | M05 | security | M | 1-3 | H | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T007 | Android/iOS browser + elderly a11y UAT pack | P3-S08 | M05 | test | M | 1-3 | M | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T008 | Automated feature tests for sprint scope | P3-S08 | M05 | test | M | 1-3 | M | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T009 | Authorization + tenant/season isolation tests | P3-S08 | M05 | test | M | 1-3 | H | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S08-T010 | Update module docs + sprint evidence pack | P3-S08 | M05 | docs | S | 0.5-1 | L | P3-REQ-M05-001, P3-REQ-M05-002, P3-REQ-M05-003 | M05-AC01, M05-AC02 |
| P3-S09-T001 | Wire Emergency SOS offline queue end-to-end | P3-S09 | M06,M03,M05 | integration | M | 1-3 | H | P3-REQ-M06-015, P3-REQ-M06-016, P3-REQ-M06-017 | M06-AC04, M06-AC05 |
| P3-S09-T002 | Wire Pilgrim offline allowlist reads/writes | P3-S09 | M06,M03,M05 | integration | L | 3-6 | H | P3-REQ-M06-015, P3-REQ-M06-016, P3-REQ-M06-017 | M06-AC04, M06-AC05 |
| P3-S09-T003 | Conflict resolution UX + server authority | P3-S09 | M06,M03,M05 | frontend | M | 1-3 | H | P3-REQ-M06-015, P3-REQ-M06-016, P3-REQ-M06-017 | M06-AC04, M06-AC05 |
| P3-S09-T004 | Attachment queue + size limits | P3-S09 | M06,M03,M05 | backend | M | 1-3 | M | P3-REQ-M06-015, P3-REQ-M06-016, P3-REQ-M06-017 | M06-AC04, M06-AC05 |
| P3-S09-T005 | OFF-AC negative-path tests | P3-S09 | M06,M03,M05 | test | M | 1-3 | H | P3-REQ-M06-015, P3-REQ-M06-016, P3-REQ-M06-017 | M06-AC04, M06-AC05 |
| P3-S09-T006 | Automated feature tests for sprint scope | P3-S09 | M06,M03,M05 | test | M | 1-3 | M | P3-REQ-M06-015, P3-REQ-M06-016, P3-REQ-M06-017 | M06-AC04, M06-AC05 |
| P3-S09-T007 | Authorization + tenant/season isolation tests | P3-S09 | M06,M03,M05 | test | M | 1-3 | H | P3-REQ-M06-015, P3-REQ-M06-016, P3-REQ-M06-017 | M06-AC04, M06-AC05 |
| P3-S09-T008 | Update module docs + sprint evidence pack | P3-S09 | M06,M03,M05 | docs | S | 0.5-1 | L | P3-REQ-M06-015, P3-REQ-M06-016, P3-REQ-M06-017 | M06-AC04, M06-AC05 |
| P3-S10-T001 | Extend ExecutiveDashboard/KPI aggregations | P3-S10 | M07 | backend | L | 3-6 | M | P3-REQ-M07-001, P3-REQ-M07-002, P3-REQ-M07-003 | M07-AC01, M07-AC02 |
| P3-S10-T002 | Crisis/financial/wallboard modes | P3-S10 | M07 | frontend | L | 3-6 | M | P3-REQ-M07-001, P3-REQ-M07-002, P3-REQ-M07-003 | M07-AC01, M07-AC02 |
| P3-S10-T003 | Command map layers (freshness labels) | P3-S10 | M07 | frontend | M | 1-3 | H | P3-REQ-M07-001, P3-REQ-M07-002, P3-REQ-M07-003 | M07-AC01, M07-AC02 |
| P3-S10-T004 | Readiness + drill-down navigation | P3-S10 | M07 | frontend | M | 1-3 | M | P3-REQ-M07-001, P3-REQ-M07-002, P3-REQ-M07-003 | M07-AC01, M07-AC02 |
| P3-S10-T005 | Role-filtered C2 APIs | P3-S10 | M07 | api | M | 1-3 | M | P3-REQ-M07-001, P3-REQ-M07-002, P3-REQ-M07-003 | M07-AC01, M07-AC02 |
| P3-S10-T006 | Automated feature tests for sprint scope | P3-S10 | M07 | test | M | 1-3 | M | P3-REQ-M07-001, P3-REQ-M07-002, P3-REQ-M07-003 | M07-AC01, M07-AC02 |
| P3-S10-T007 | Authorization + tenant/season isolation tests | P3-S10 | M07 | test | M | 1-3 | H | P3-REQ-M07-001, P3-REQ-M07-002, P3-REQ-M07-003 | M07-AC01, M07-AC02 |
| P3-S10-T008 | Update module docs + sprint evidence pack | P3-S10 | M07 | docs | S | 0.5-1 | L | P3-REQ-M07-001, P3-REQ-M07-002, P3-REQ-M07-003 | M07-AC01, M07-AC02 |
| P3-S11-T001 | Rules + analytics engines (deterministic) | P3-S11 | M08 | backend | L | 3-6 | M | P3-REQ-M08-001, P3-REQ-M08-002, P3-REQ-M08-003 | M08-AC01, M08-AC02 |
| P3-S11-T002 | Forecasting with data-sufficiency gates | P3-S11 | M08 | backend | L | 3-6 | H | P3-REQ-M08-001, P3-REQ-M08-002, P3-REQ-M08-003 | M08-AC01, M08-AC02 |
| P3-S11-T003 | Scenario simulation stubs | P3-S11 | M08 | backend | M | 1-3 | M | P3-REQ-M08-001, P3-REQ-M08-002, P3-REQ-M08-003 | M08-AC01, M08-AC02 |
| P3-S11-T004 | Usage/cost metering tables | P3-S11 | M08 | db | S | 0.5-1 | M | P3-REQ-M08-001, P3-REQ-M08-002, P3-REQ-M08-003 | M08-AC01, M08-AC02 |
| P3-S11-T005 | Analytics UI surfaces | P3-S11 | M08 | frontend | M | 1-3 | L | P3-REQ-M08-001, P3-REQ-M08-002, P3-REQ-M08-003 | M08-AC01, M08-AC02 |
| P3-S11-T006 | Automated feature tests for sprint scope | P3-S11 | M08 | test | M | 1-3 | M | P3-REQ-M08-001, P3-REQ-M08-002, P3-REQ-M08-003 | M08-AC01, M08-AC02 |
| P3-S11-T007 | Authorization + tenant/season isolation tests | P3-S11 | M08 | test | M | 1-3 | H | P3-REQ-M08-001, P3-REQ-M08-002, P3-REQ-M08-003 | M08-AC01, M08-AC02 |
| P3-S11-T008 | Update module docs + sprint evidence pack | P3-S11 | M08 | docs | S | 0.5-1 | L | P3-REQ-M08-001, P3-REQ-M08-002, P3-REQ-M08-003 | M08-AC01, M08-AC02 |
| P3-S12-T001 | Provider abstraction + stub provider | P3-S12 | M08 | backend | M | 1-3 | H | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S12-T002 | Recommendation lifecycle + human review | P3-S12 | M08 | backend | L | 3-6 | H | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S12-T003 | Conversational assistant with ACL retrieval | P3-S12 | M08 | backend | L | 3-6 | H | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S12-T004 | Prompt-injection + egress filters | P3-S12 | M08 | security | M | 1-3 | H | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S12-T005 | Assistant UI + review queue | P3-S12 | M08 | frontend | M | 1-3 | M | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S12-T006 | AI-AC evaluation gate docs | P3-S12 | M08 | docs | S | 0.5-1 | M | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S12-T007 | Automated feature tests for sprint scope | P3-S12 | M08 | test | M | 1-3 | M | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S12-T008 | Authorization + tenant/season isolation tests | P3-S12 | M08 | test | M | 1-3 | H | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S12-T009 | Update module docs + sprint evidence pack | P3-S12 | M08 | docs | S | 0.5-1 | L | P3-REQ-M08-013, P3-REQ-M08-014, P3-REQ-M08-015 | M08-AC04, M08-AC05 |
| P3-S13-T001 | End-to-end finance↔procurement↔project trails | P3-S13 | Shared | integration | L | 3-6 | H | — | — |
| P3-S13-T002 | Emergency↔Ops↔C2 event consistency | P3-S13 | Shared | integration | L | 3-6 | H | — | — |
| P3-S13-T003 | Pilgrim↔Emergency↔Offline joint scenarios | P3-S13 | Shared | integration | L | 3-6 | H | — | — |
| P3-S13-T004 | Notification delivery status matrix verification | P3-S13 | Shared | integration | M | 1-3 | M | — | — |
| P3-S13-T005 | Cross-module regression suite | P3-S13 | Shared | test | L | 3-6 | H | — | — |
| P3-S13-T006 | Automated feature tests for sprint scope | P3-S13 | Shared | test | M | 1-3 | M | — | — |
| P3-S13-T007 | Authorization + tenant/season isolation tests | P3-S13 | Shared | test | M | 1-3 | H | — | — |
| P3-S13-T008 | Update module docs + sprint evidence pack | P3-S13 | Shared | docs | S | 0.5-1 | L | — | — |
| P3-S14-T001 | Threat-model control verification pass | P3-S14 | Shared | security | L | 3-6 | H | — | ISO-AC01, ISO-AC02 |
| P3-S14-T002 | Perf budgets: dashboards, sync bursts, reports | P3-S14 | Shared | perf | L | 3-6 | H | — | ISO-AC01, ISO-AC02 |
| P3-S14-T003 | Rate-limit / OTP abuse hardening review | P3-S14 | Shared | security | M | 1-3 | H | — | ISO-AC01, ISO-AC02 |
| P3-S14-T004 | Hostinger capacity assumptions validation | P3-S14 | Shared | ops | M | 1-3 | M | — | ISO-AC01, ISO-AC02 |
| P3-S14-T005 | ISO/NEG acceptance automated suites | P3-S14 | Shared | test | M | 1-3 | H | — | ISO-AC01, ISO-AC02 |
| P3-S14-T006 | Automated feature tests for sprint scope | P3-S14 | Shared | test | M | 1-3 | M | — | ISO-AC01, ISO-AC02 |
| P3-S14-T007 | Authorization + tenant/season isolation tests | P3-S14 | Shared | test | M | 1-3 | H | — | ISO-AC01, ISO-AC02 |
| P3-S14-T008 | Update module docs + sprint evidence pack | P3-S14 | Shared | docs | S | 0.5-1 | L | — | ISO-AC01, ISO-AC02 |
| P3-S15-T001 | Full browser UAT matrix execution pack | P3-S15 | Shared | uat | L | 3-6 | M | — | — |
| P3-S15-T002 | Migration rehearsal + rollback drill docs | P3-S15 | Shared | ops | M | 1-3 | H | — | — |
| P3-S15-T003 | Release readiness checklist completion | P3-S15 | Shared | docs | M | 1-3 | M | — | — |
| P3-S15-T004 | Owner acceptance evidence assembly | P3-S15 | Shared | governance | M | 1-3 | M | — | — |
| P3-S15-T005 | Blocked-external feature inventory freeze | P3-S15 | Shared | governance | S | 0.5-1 | M | — | — |
| P3-S15-T006 | Automated feature tests for sprint scope | P3-S15 | Shared | test | M | 1-3 | M | — | — |
| P3-S15-T007 | Authorization + tenant/season isolation tests | P3-S15 | Shared | test | M | 1-3 | H | — | — |
| P3-S15-T008 | Update module docs + sprint evidence pack | P3-S15 | Shared | docs | S | 0.5-1 | L | — | — |
