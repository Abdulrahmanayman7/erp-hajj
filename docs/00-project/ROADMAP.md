# Roadmap

> **Status:** Draft (delivery order aligned to completed / next sprints)
> **Last updated:** 2026-12-28 (SEC-01 **merged** via PR #85; P3-S01 **Owner-accepted + merged** via PR #84 — **not released / not deployed**; S05–S07/S12 Owner acceptance **PENDING**; G4/G5/U03 **BLOCKED**; production **NOT_AUTHORIZED**; see [phase3-sprints/P3-S01/P3-S01_OWNER_CLOSURE.md](phase3-sprints/P3-S01/P3-S01_OWNER_CLOSURE.md))
> **Phase 2 product scope:** [ADR-0020](../10-decisions/ADR-0020-FULL-PHASE2-OPERATIONAL-SCOPE.md) (Full Phase 2 Operational Scope Adoption). Matrix: [PHASE2_SCOPE_MATRIX.md](PHASE2_SCOPE_MATRIX.md). Reconciliation: [PHASE2_SCOPE_RECONCILIATION.md](PHASE2_SCOPE_RECONCILIATION.md).
> **Status vocabulary (S08-D09):** distinguish **Implemented** / **Merged** / **Tested** / **Owner Accepted** — merge ≠ automatic Owner acceptance.

## Purpose

Separate the committed MVP delivery from Phase 2 operational delivery and the long-term (Phase 3) platform vision. The original 21-module MVP remains unchanged. Phase 2 product breadth is governed by ADR-0020; implementation status is tracked separately and must not be inferred from scope alone.

## Now — MVP (committed)

The 21 modules and four core workflows defined in [MVP_SCOPE.md](MVP_SCOPE.md), delivered as a web platform on the approved stack.

### Foundation progress

| Milestone | Status |
|---|---|
| Repository structure, documentation, standards, templates | Done |
| Module-level documentation under `docs/09-modules/` | Done (living docs) |
| Backend + frontend scaffolding (health, RTL shell, CI) | Done |
| Sprint 004 — Tenant Foundation (data + core scoping/isolation) | Done (implementation) |
| Sprint 005 — Authentication (API + SPA UI) | **Done** |
| Sprint 006 — Users / roles / permissions (RBAC) | **Done** (implementation) |
| Sprint 007 — Organization Structure | **Done** (implementation) |
| Sprint 008 — Employees + Supervisors | **Done** (implementation) |
| Sprint 009 — Contracts | **Done** (implementation) |
| Sprint 010 — Meetings | **Done** (implementation) |
| Sprint 011 — Decisions | **Done** (implementation) |
| Sprint 012 — Tasks & Assignments | **Done** (implementation) |
| Sprint 013 — Documents & Archiving | **Done** (implementation) |
| Sprint 014 — Warehouses & Inventory | **Done** (implementation) |
| Sprint 015 — Assets & Custodies | **Done** (implementation) |
| Sprint 016 — Notifications | **Done** (implementation) |
| Sprint 017 — Dashboard | **Done** (implementation) |
| Sprint 018 — Audit Trail | **Done** (implementation; ADR-0015) |
| Sprint 019 — MVP Integration & Release Hardening | **Done** (merged; deploy/UAT checklists) |
| Sprint 020 — System Settings | **Done** (implementation; ADR-0016) |
| Remaining MVP work | UAT; production deploy |

Natural dependency order remains: **tenancy → authentication → users/roles/permissions → … → audit trail → system settings → release**.

## Release posture

| Track | Status |
|---|---|
| MVP modules 004–020 code | Implemented (Settings closes module 21) |
| System Settings (module 21) | **Implemented** |
| UAT | Automated/API evidence on RC `release/0.1.0-uat` — **interactive browser UAT still pending** |
| Production deployment | Pending ops + infrastructure |
| Recommended first tag | `v0.1.0` (create only after approval — not auto-created) |

## Phase 2 — Full Operational Scope (not part of the original 21-module MVP)

### Historical record — Original Foundation Delivery Scope (2026-10-04)

Approved 2026-10-04 by [CHANGE_REQUEST_PHASE2_FOUNDATION.md](CHANGE_REQUEST_PHASE2_FOUNDATION.md) and [ADR-0017](../10-decisions/ADR-0017-SEASON-PILGRIM-AND-PHASE2-BOUNDED-CONTEXTS.md) as the **first** Phase 2 delivery slice (documentation then implementation of Foundation + Transport + Accommodation only). That history is preserved; it is **not** erased by later product expansion.

| Area | Doc | Notes (historical CR) |
|---|---|---|
| Season + Pilgrim foundation | [16-season-and-pilgrims](../09-modules/16-season-and-pilgrims/) | Bounded context per ADR-0017 |
| Transportation and fleet | [17-transportation-and-fleet](../09-modules/17-transportation-and-fleet/) | ADR-0018 (T1–T10) |
| Accommodation and camps | [18-accommodation-and-camps](../09-modules/18-accommodation-and-camps/) | ADR-0019 remains **PROPOSED / NOT ACCEPTED** |

### Full Approved Phase 2 Product Scope (2026-10-29)

Adopted by Project Owner via [ADR-0020](../10-decisions/ADR-0020-FULL-PHASE2-OPERATIONAL-SCOPE.md). Product clarifications (GPS gated-in-scope, staff Pilgrim UI, S02 breakdowns, “11 units”/“8 weeks” interpretation): [ADR-0021](../10-decisions/ADR-0021-PHASE2-PRODUCT-DECISIONS-AND-DELIVERY-BOUNDARIES.md). S04 functional decisions (101–130): [ADR-0022](../10-decisions/ADR-0022-S04-SUPPLIERS-AND-PURCHASE-REQUESTS-FUNCTIONAL-DECISIONS.md). S04 engineering design: [ADR-0023](../10-decisions/ADR-0023-S04-ENGINEERING-DESIGN.md) (`APPROVED — ENGINEERING DESIGN`, 2026-10-31) + [CHANGE_REQUEST_S04_SUPPLIERS_AND_PROCUREMENT.md](CHANGE_REQUEST_S04_SUPPLIERS_AND_PROCUREMENT.md). **S04 G2 Phase I** (geo + supplier registry) is **Owner-accepted** (2026-10-31) — [S04_PHASE_I_ACCEPTANCE_STATUS.md](S04_PHASE_I_ACCEPTANCE_STATUS.md). **Phase II-A** (eligibility + documents) is **Owner-accepted** (2026-11-01) — [S04_PHASE_II_A_ACCEPTANCE_STATUS.md](S04_PHASE_II_A_ACCEPTANCE_STATUS.md) (remediation re-audit **ACCEPTABLE**; **M1=A**). **Phase II-B** is **COMPLETE — FUNCTIONALLY CLOSED — OWNER ACCEPTED** (2026-11-01; WP-01–WP-05) — [S04_PHASE_II_B_ACCEPTANCE_STATUS.md](S04_PHASE_II_B_ACCEPTANCE_STATUS.md). **Phase II-C / Phase III–V** remain **NOT_STARTED**. **S05** remains **NOT_STARTED**. Commit/push/merge/deploy remain **NOT AUTHORIZED** without a separate Owner act. Workflow framing: **Foundation** (prerequisite, not S01) + **S01–S12**. Detailed requirements and audit statuses: [PHASE2_SCOPE_MATRIX.md](PHASE2_SCOPE_MATRIX.md).

**Planning horizon:** Executive-plan “8 weeks” for Phase 02 is an **initial planning target** (ADR-0021 Decision 04), not a new contractual delivery date invented here. Actual schedule follows approved estimation. “11 operational units” ≠ 11 sprints.

| Workstream | Sprint | Product status reminder |
|---|---|---|
| Season & pilgrims | Foundation | In scope; **COMPLETE — ACCEPTED** (Owner 2026-10-30). Evidence: Pest 134, Vitest 24, tsc PASS, browser UAT 12/12 on `erp_hajj_foundation_uat` — `docs/audits/foundation-browser-uat/REPORT.md` |
| Transport registry/fleet | S01 | In scope; **COMPLETE — ACCEPTED** (Owner 2026-10-30). Evidence: Pest 24, Vitest fleetValidation 19, browser UAT 14/14 on `erp_hajj_s01_uat` — `docs/audits/s01-fleet-browser-uat/REPORT.md`. GPS live integration remains an **open Phase 2 obligation** (not accepted as part of S01) |
| Movements & convoy ops | S02 | In scope; **COMPLETE — ACCEPTED** (Owner 2026-10-30). Evidence: Breakdown Pest 8, MySQL concurrency 7, browser UAT 16/16 on `erp_hajj_s02_uat` — `docs/audits/s02-transport-browser-uat/REPORT.md` / `S02_ACCEPTANCE_STATUS.md`. GPS live remains open Phase 2 obligation |

| Accommodation & camps | S03 | In scope; **COMPLETE — ACCEPTED** (Owner **2026-10-31**). Evidence (unchanged from 2026-10-30 pack): UAT on `erp_hajj_s03_uat`; Pest Feature/Unit 63 PASS; MySQL concurrency 14 PASS; Vitest 46 PASS — `docs/audits/s03-accommodation-browser-uat/REPORT.md` / `S03_ACCEPTANCE_STATUS.md`. ADR-0019 still **PROPOSED / NOT ACCEPTED** |
| Suppliers & purchase requests | S04 | **In Phase 2 product scope;** **FINAL FUNCTIONAL CLOSURE — OWNER GRANTED (2026-11-02)** on baseline `develop` @ `2d128a7` — [S04-FINAL-FUNCTIONAL-CLOSURE-2026-11-02.md](../10-decisions/S04-FINAL-FUNCTIONAL-CLOSURE-2026-11-02.md). Phases I–V Owner-accepted; residual follow-ups preserved (`fr_count=2`; MariaDB 1213 3/112). Commit/push/merge/deploy **NOT AUTHORIZED** by closure act |
| Procurement cycle (RFQ/PO/receive) | S05 | **In Phase 2.** **Implemented + Merged** (PR #41/#42; #63 packages on develop). **Acceptance package:** [S05_ACCEPTANCE_STATUS.md](S05_ACCEPTANCE_STATUS.md) = `READY_FOR_OWNER_REVIEW`. Live Browser UAT **PASS** 2026-11-15 — [REPORT](../audits/s05-s06-s07-browser-uat/REPORT.md). **Owner final acceptance:** **PENDING_APPROVAL** — [S05_S06_S07_OWNER_ACCEPTANCE_DECISION_PACKET.md](S05_S06_S07_OWNER_ACCEPTANCE_DECISION_PACKET.md) |
| Seasonal projects & tasks | S06 | **In Phase 2.** **Implemented + Merged** via [PR #45](https://github.com/Abdulrahmanayman7/erp-hajj/pull/45) @ `e25dc8f`. Prior **FUNCTIONALLY_ACCEPTED / TECHNICAL_VALIDATION_DEFERRED**. **Acceptance package:** [S06_ACCEPTANCE_STATUS.md](S06_ACCEPTANCE_STATUS.md) = `READY_FOR_OWNER_REVIEW`. Live Browser UAT **PASS** 2026-11-15 (create+activate). **Owner COMPLETE:** **PENDING_APPROVAL** — [S06_FINAL_CLOSURE_REPORT.md](../09-modules/20-season-projects/S06_FINAL_CLOSURE_REPORT.md) |
| Risks & complaints | S07 | **In Phase 2.** **Implemented + Merged** via [PR #44](https://github.com/Abdulrahmanayman7/erp-hajj/pull/44) @ `a21e4ca`. **Acceptance package:** [S07_ACCEPTANCE_STATUS.md](S07_ACCEPTANCE_STATUS.md) = `READY_FOR_OWNER_REVIEW`. Live Browser UAT **PASS** 2026-11-15 (risk+complaint workflows). **Owner final acceptance:** **PENDING_APPROVAL** (merge ≠ acceptance) |
| Seasonal templates (safe copy) | S08 | **In Phase 2.** **OWNER_ACCEPTED / MERGED / NOT_DEPLOYED**. Owner acceptance 2026-11-08 — [S08-OWNER-ACCEPTANCE-2026-11-08.md](../10-decisions/S08-OWNER-ACCEPTANCE-2026-11-08.md). Merge evidence: [PR #46](https://github.com/Abdulrahmanayman7/erp-hajj/pull/46) MERGED @ `3a18b16`. Living status: [S08_ACCEPTANCE_STATUS.md](S08_ACCEPTANCE_STATUS.md). **Deploy:** not authorized |
| Operational KPIs | S09 | **In Phase 2.** **Phase 1 MERGED** via [PR #47](https://github.com/Abdulrahmanayman7/erp-hajj/pull/47) @ `95ded77` (24 KPIs + calculators + RBAC + Vue). **NOT_DEPLOYED**. Technical security: **APPROVE_RECOMMENDED**; independent GitHub Approve **NOT_RECORDED** (governance exception). GPS/S10 code/cache remain out of S09 — [S09_POST_MERGE_CLOSURE_2026-11-09.md](../09-modules/22-operational-kpis/S09_POST_MERGE_CLOSURE_2026-11-09.md) |
| Executive ops dashboard | S10 | **In Phase 2.** **Administrative closure:** `CLOSED_WITH_CARRYOVER` (Owner 2026-11-10). Delivered: A0–A5, U01/U02/U03 code, U02 UI, G0–G3 + **GPS Integration Hub** (PR #66 MERGED). **Product incomplete:** **G4_LIVE** / **G5** remain Phase 2 BLOCKED (not Phase 3). Human security Approves and U03 production activation remain carryover — [S10_OWNER_CLOSURE_2026-11-10.md](../09-modules/23-executive-dashboard/S10_OWNER_CLOSURE_2026-11-10.md) · [PHASE2_G4_G5_U03_STATUS.md](PHASE2_G4_G5_U03_STATUS.md) · [PHASE2_PRODUCTION_READINESS_PACKAGE_2026-11-16.md](PHASE2_PRODUCTION_READINESS_PACKAGE_2026-11-16.md) |

| Integration & tests | S11 | **In Phase 2.** PRs **#57–#60 MERGED** onto `develop` (baseline `de90c5f`). Post-merge CI `42966539217` **SUCCESS**. Owner administrative closure **APPROVED 2026-11-14** as **`CLOSED_WITH_CARRYOVER`** — [S11_OWNER_CLOSURE.md](S11_OWNER_CLOSURE.md). Live Browser UAT **NOT_RUN**; production release **NOT_AUTHORIZED**; Phase 2 final acceptance **not** granted. Carryovers include S05 paperwork, S09/S10 security approvals, G4/G5, U03, S10/S11/S12 live Browser UAT (S08 docs reconciled to MERGED/NOT_DEPLOYED) |
| UAT & handoff | S12 | **In Phase 2.** **HANDOFF_PREPARED** — shell Live UAT **PASS** (2026-11-14), S05–S07 Live UAT **PASS** (2026-11-15), GPS hub Live UAT **PASS** (2026-11-16). Owner acceptance **PENDING**; production **NOT_AUTHORIZED**; G4/G5/U03 **BLOCKED**; [S12_CARRYOVER_REGISTER.md](S12_CARRYOVER_REGISTER.md) · [PHASE2_PRODUCTION_READINESS_PACKAGE_2026-11-16.md](PHASE2_PRODUCTION_READINESS_PACKAGE_2026-11-16.md) |

They were **not** part of MVP modules 1–21; [MVP_SCOPE.md](MVP_SCOPE.md) stays unchanged on purpose. Inclusion in this table does **not** mean implemented.

Transportation business rules for S01–S02 remain ADR-0018. GPS is **product-in-scope** (ADR-0021) but **not** specified as complete in ADR-0018; engineering follow-up may be required. Offline accommodation field ops and pilgrim-app QR remain constrained per ADR-0017 / Phase 3 lists.

Sprint closure rules: ADR-0020 §9 + [DEFINITION_OF_DONE.md](DEFINITION_OF_DONE.md). Sprint 0 is governance alignment only — **not closed as a delivery sprint**.

## Later — Phase 3 / Intelligence & Control

> **2026-12-16 (S00.4):** Owner **approved final Phase 3 Scope Freeze** (10 packages · 92 decisions · 208 requirements · 63 ACs · 8 modules). Record: [PHASE3_SCOPE_FREEZE_APPROVED.md](PHASE3_SCOPE_FREEZE_APPROVED.md).  
> **2026-12-16 (S00.5):** Technical design **conditionally approved**. **15-sprint plan** conditionally approved with conditions satisfied (deps/CPM corrected; S01 gaps closed). Records: [PHASE3_SPRINT_PLAN_APPROVAL.md](PHASE3_SPRINT_PLAN_APPROVAL.md) · [PHASE3_TECHNICAL_DESIGN_APPROVAL.md](PHASE3_TECHNICAL_DESIGN_APPROVAL.md).
> **2026-12-21 (P3-S01):** Owner authorized **local implementation**. Shared foundation **implemented and locally verified** on `p3/s01-shared-technical-foundation`. Evidence: [IMPLEMENTATION_COMPLETION_REPORT.md](phase3-sprints/P3-S01/IMPLEMENTATION_COMPLETION_REPORT.md).  
> **2026-12-26 (SEC-01):** Dependency security remediation **merged** via [PR #85](https://github.com/Abdulrahmanayman7/erp-hajj/pull/85) @ `c3e483a65ccc7c523228ad4631b4b859b7bb6f7d`. Evidence: [SEC01_COMPLETION_STATUS.md](../audits/sec-01/SEC01_COMPLETION_STATUS.md).  
> **2026-12-28 (P3-S01):** **Owner-accepted and merged** via [PR #84](https://github.com/Abdulrahmanayman7/erp-hajj/pull/84) @ `30ddafca3f2d18bf6badc3437315845f86abfde2`; post-merge CI `52182241203` **SUCCESS**. **Release / production remain unauthorized.** Closure: [P3-S01_OWNER_CLOSURE.md](phase3-sprints/P3-S01/P3-S01_OWNER_CLOSURE.md).
> Index: [PHASE3_OWNER_APPROVAL.md](PHASE3_OWNER_APPROVAL.md) · [CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md](CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md) · [PHASE3_SCOPE_MATRIX.md](PHASE3_SCOPE_MATRIX.md) · [PHASE3_SCOPE_FREEZE_APPROVED.md](PHASE3_SCOPE_FREEZE_APPROVED.md) · [PHASE3_DOCUMENTATION_INTEGRATION_PROCEDURE.md](PHASE3_DOCUMENTATION_INTEGRATION_PROCEDURE.md)

Approved product direction: **P3-S01 Shared Technical Foundation — Owner-accepted and merged (not deployed)**. Remaining modules still not implemented: P3-M01 Dynamic Configuration · P3-M02 Operational Finance · P3-M03 Emergency · P3-M04 Operations Room · P3-M05 Pilgrim Portal **PWA** (no native apps) · P3-M06 Offline/Sync · P3-M07 Command & Control (extends Executive Dashboard) · P3-M08 AI Decision Support.

Still excluded unless a later Owner/CR says otherwise: native store apps · full statutory double-entry / live ZATCA / live bank · unauthorized live government integrations · microservices split · unrestricted low-code builders.

**GPS / live tracking:** in Phase 2 product scope (ADR-0021). G0–G3 foundation plus multi-provider Integration Hub (PR #66) and auth permission-refresh (PR #68) are **delivered** (DEMO + fail-closed outbound). **G4 Live** and **G5 retention** remain **BLOCKED Phase 2 carryover** — do **not** relocate them to Phase 3. Do not treat DEMO/simulator as Live. Pilgrim Portal SOS/location are Phase 3 product direction (design prep only until implementation is authorized).

Authentication-related future items (not Sprint 005): MFA, SSO, email verification, Bearer/PAT login for mobile staff, `logout-all`. Pilgrim phone+OTP is Phase 3 direction (package 06) — not Sprint 005.

## Rules

- P3-S01 was Owner-authorized, Owner-accepted, and merged to `develop`; later sprints still require separate Owner implementation authorization. P3-S02 remains `PENDING_DESIGN`. Design-prep documentation is covered by [CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md](CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md).
- Moving an item into the MVP “Now” list requires an approved Change Request and an update to [MVP_SCOPE.md](MVP_SCOPE.md).
- Phase 2 does not expand the 21-module MVP.
- Product-scope approval (ADR-0020) is not implementation authorization for S04–S10 code without stream design and engineering change control.
- S04 functional-decision approval (ADR-0022) is not implementation authorization.
- S04 engineering design approval (ADR-0023) and CR design/scope approval are **not** blanket release authorization. Phases **I–V** are Owner-functionally accepted (II-C/IV/V FINAL 2026-11-01). **S04 FINAL FUNCTIONAL CLOSURE** was **Owner-granted on 2026-11-02**. **S05/S06/S07** code is merged to `develop`; Owner final-acceptance packages are **READY_FOR_OWNER_REVIEW** with **PENDING_APPROVAL** (do not invent) — [S05_S06_S07_OWNER_ACCEPTANCE_DECISION_PACKET.md](S05_S06_S07_OWNER_ACCEPTANCE_DECISION_PACKET.md).
