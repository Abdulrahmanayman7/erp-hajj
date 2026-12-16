# Phase 3 — Decision Register (Authoritative)

> **Status:** OWNER_APPROVED (packages 01–10)  
> **Count:** **92** decisions (84 Phase 3 governance/module + 8 Phase 2 carryover verification)  
> **Packages:** **10/10** — see [PHASE3_OWNER_APPROVAL.md](PHASE3_OWNER_APPROVAL.md)  
> **Rule:** Do not reopen unless material contradiction, security/legal impossibility, or technical impossibility is documented.

## Count validation

| Bucket | IDs | Count |
|---|---|---|
| Package 01 Governance | P3-D001–D007 | 7 |
| Package 02 M01 | P3-D010–D018 | 9 |
| Package 03 M02 | P3-D020–D029 + P3-D030F–D033F | 14 |
| Package 04 M03 | P3-D040–D047 | 8 |
| Package 05 M04 | P3-D050–D056 | 7 |
| Package 06 M05 | P3-D060–D069 + P3-D070P | 11 |
| Package 07 M06 | P3-D071–D080 | 10 |
| Package 08 M07 | P3-D081–D087 | 7 |
| Package 09 M08 | P3-D090–D100 | 11 |
| Package 10 Carryover | P3-D101–D108 | 8 |
| **Total** | | **92** |
| Phase 3 only (excl. carryover) | | **84** |

Gaps in numbering (e.g. D008–D009, D019, D034–D039, …) are **intentional** — reserved / unused. They are **not** missing approvals.

## Identifier mapping (historical suffixes)

| Historical / provisional ID | Canonical retention | Notes |
|---|---|---|
| P3-D030F | **P3-D030F** (alias topic: Reconciliation) | Suffix `F` = Finance package; **do not renumber** |
| P3-D031F | **P3-D031F** (Budget hard-stop / override policy) | Kept |
| P3-D032F | **P3-D032F** (Contract/PO financial integration path) | Kept |
| P3-D033F | **P3-D033F** (Financial reporting set) | Kept |
| P3-D070P | **P3-D070P** (Pilgrim delivery channel: PWA-only) | Suffix `P` = Portal/PWA amendment |

No decisions were deleted. Meaning follows owner package text, not earlier audit “recommendations”.

---

## Package 01 — Architecture & Governance

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D001 | Phase 3 scope breadth | Implement **complete** Phase 3 functional scope (eight modules) | APPROVED |
| P3-D002 | Architecture preservation | Keep Laravel/Vue/TS/MySQL modular monolith; no microservices without separate ADR | APPROVED |
| P3-D003 | Shared services | Reuse/extend first; justified shared services / specialized engines allowed inside monolith | APPROVED |
| P3-D004 | Domain SoT | Single authoritative source of truth per domain; prevent uncontrolled cross-domain writes | APPROVED |
| P3-D005 | Tenant & season isolation | Enforce tenant and season isolation for Phase 3 features | APPROVED |
| P3-D006 | Government integrations | Prepare for future integrations; **do not** implement unauthorized live gov integrations in current scope | APPROVED |
| P3-D007 | Phase 2 carryovers | Parallel controlled workstream; security/acceptance gates before affected feature release | APPROVED |

## Package 02 — Dynamic Configuration (P3-M01)

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D010 | Org departments/units | Configurable via existing organizational capabilities | APPROVED |
| P3-D011 | Service catalog | Configurable service catalog | APPROVED |
| P3-D012 | Menus | Labels, visibility, ordering (permission-aware) | APPROVED |
| P3-D013 | Branding | Controlled colors, icons, organization identity | APPROVED |
| P3-D014 | Categories | Domain-specific categories and reference lists | APPROVED |
| P3-D015 | Custom fields | For **approved entities** only | APPROVED |
| P3-D016 | Dynamic forms | Forms + supported validation — **not** unrestricted low-code / executable builders | APPROVED |
| P3-D017 | Versioning | Preview, versioning, publishing, rollback + audit history | APPROVED |
| P3-D018 | Protected rules | Protect core permissions, mandatory fields, historical records, business invariants; AR/RTL; tenant/season config where appropriate | APPROVED |

## Package 03 — Financial Management (P3-M02)

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D020 | Finance model | **Operational financial management** with future accounting integration readiness (not full statutory double-entry) | APPROVED |
| P3-D021 | Chart of accounts | Operational hierarchical CoA | APPROVED |
| P3-D022 | Revenue | Due vs actual collections | APPROVED |
| P3-D023 | Expenses | Incurred vs actual payments | APPROVED |
| P3-D024 | Commitments | Financial commitments; prevent double-counting with contracts/PO/invoices/payments | APPROVED |
| P3-D025 | Invoices & payments | Invoices, collections, payments | APPROVED |
| P3-D026 | Cashboxes | Cashboxes and petty cash; advances and employee custody | APPROVED |
| P3-D027 | Bank accounts | Organization bank accounts and transfers | APPROVED |
| P3-D028 | Approvals & duties | Financial approval workflows; separation of duties; no silent edit/delete of approved txns | APPROVED |
| P3-D029 | Periods | Monthly and seasonal periods; period closing | APPROVED |
| P3-D030F | Reconciliation | Cash and bank reconciliation | APPROVED |
| P3-D031F | Budget control | Budget control with authorized audited exceptional overrides | APPROVED |
| P3-D032F | Upstream integration | Integration with contracts, procurement, projects | APPROVED |
| P3-D033F | Reporting & FX | Operational P&L, cash flow, BvA, cost/pilgrim, seasonal/project profitability; multi-currency with org base currency — **not** tax filings / live bank / live ZATCA | APPROVED |

## Package 04 — Emergency & Crisis (P3-M03)

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D040 | Domain independence | Independent emergency domain **linked** to complaints/risks (not merged) | APPROVED |
| P3-D041 | Severity | Five levels: catastrophic, critical, high, medium, low | APPROVED |
| P3-D042 | Lifecycle | Reporting → verified closure; location, persons, attachments, history, post-incident analysis | APPROVED |
| P3-D043 | Escalation | Organizational and response-team escalation | APPROVED |
| P3-D044 | SOS | SOS reporting; never show success without server acknowledgment | APPROVED |
| P3-D045 | Plans | Emergency plans and response checklists; scenario coverage per package 04 list | APPROVED |
| P3-D046 | Medical privacy | Medical info restricted; minimum necessary disclosure | APPROVED |
| P3-D047 | Human control | Critical emergency decisions require authorized humans; not a substitute for official emergency services | APPROVED |

## Package 05 — Operations Room (P3-M04)

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D050 | Response teams | Dedicated entities linked to employees/org; membership, leadership, skills, areas | APPROVED |
| P3-D051 | Dispatch authority | Operational dispatch permissions; human approval for recommended dispatch | APPROVED |
| P3-D052 | Shifts / readiness | Shift management and manual readiness updates; handover | APPROVED |
| P3-D053 | Incident SLA | Incident-specific response and escalation SLA (distinct from complaint U03 unless explicitly linked later) | APPROVED |
| P3-D054 | Field execution | Task acknowledgment and field progress tracking | APPROVED |
| P3-D055 | Team location | Optional controlled team location sharing (depends on verified providers + privacy) | APPROVED |
| P3-D056 | Ownership split | Emergency owns incidents; Ops Room owns dispatch/response; C2 oversight without bypass | APPROVED |

## Package 06 — Pilgrim Portal & PWA (P3-M05) — AMENDED

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D060 | Packaging | **Part of existing ERP FE/BE** — dedicated pilgrim routes + mobile-first layout + installable PWA | APPROVED |
| P3-D061 | Technology | Vue3/TS + Laravel + MySQL; reuse PWA infra where safe — **no** Capacitor/Flutter/RN/native repos/stores | APPROVED |
| P3-D062 | Authentication | Phone number + OTP; pilgrim-specific authorization | APPROVED |
| P3-D063 | Activation | Self-activation or assisted activation; secure identity verification | APPROVED |
| P3-D064 | Identity card | Digital pilgrim identity card | APPROVED |
| P3-D065 | QR | Signed QR with minimal PII; bounded offline verification | APPROVED |
| P3-D066 | Read models | Accommodation/transport/supervisor/catering/schedules/maps from authoritative domains | APPROVED |
| P3-D067 | Services | Requests, complaints, lost & found, in-app notifications | APPROVED |
| P3-D068 | Channels | Web Push where supported; SMS for approved use cases | APPROVED |
| P3-D069 | SOS / location | SOS + emergency reporting; consent-based location sharing; AR+EN; accessible UX | APPROVED |
| P3-D070P | Delivery | PWA install/manifest/SW scope/standalone; verify Android/iOS **browser** limits — no native capability assumptions | APPROVED |

## Package 07 — Offline & Synchronization (P3-M06)

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D071 | Allowlist | Explicit offline operation allowlist (cards, housing, transport, schedules, contacts, preloaded maps; approved field captures) | APPROVED |
| P3-D072 | Online-only | Financial approvals, permission changes, final allocation changes, critical incident closure, other sensitive authoritative acts | APPROVED |
| P3-D073 | Local storage | Minimum necessary data; controlled encryption/key mgmt; IndexedDB or equivalent | APPROVED |
| P3-D074 | Expiration | Data/session expiration; cleanup on logout/account switch; tenant/season/user isolation | APPROVED |
| P3-D075 | Sync | Auto foreground + manual sync; retry; clear status; do not rely exclusively on background sync | APPROVED |
| P3-D076 | Conflicts | Conflict detection/resolution; server-side authz revalidation | APPROVED |
| P3-D077 | Idempotency | Idempotency + original event timestamps + server receipt timestamps | APPROVED |
| P3-D078 | Pending semantics | Offline records remain **pending** until server accepts | APPROVED |
| P3-D079 | Fallbacks | Phone/SMS/field-contact instructions when network permits; document eviction/device-loss/revocation limits | APPROVED |
| P3-D080 | SOS UX | **Never** display offline SOS as delivered | APPROVED |

## Package 08 — Command & Control (P3-M07)

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D081 | Relation to Executive Dashboard | Extend/reuse Executive Dashboard + KPI capabilities; executive and command views | APPROVED |
| P3-D082 | Map layers | Multi-layer ops map (accommodation, camps, vehicles, assembly, incidents, teams, medical, services) | APPROVED |
| P3-D083 | Real-time | Controlled real-time updates for critical events; freshness indicators | APPROVED |
| P3-D084 | Modes | Wallboard, crisis, financial, map, responsive mobile modes | APPROVED |
| P3-D085 | Drill-down | Drill-down to authoritative modules; role-based leadership views; include AI recommendations panel as consumer | APPROVED |
| P3-D086 | No duplication | Do not duplicate authoritative business data | APPROVED |
| P3-D087 | GPS labeling | Last-known when Live unavailable; never present stale/simulated as live (G4 remains Phase 2 gate for Live) | APPROVED |

## Package 09 — AI & Decision Support (P3-M08)

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D090 | Capability mix | Deterministic rules + analytics + statistical forecasting + predictive models where data quality permits + recommendations + scenario simulation + conversational assistant | APPROVED |
| P3-D091 | Data sufficiency | Report limitation when historical data insufficient — do not invent forecasts | APPROVED |
| P3-D092 | Authoritative calc | Deterministic application logic for authoritative calculations | APPROVED |
| P3-D093 | Recommendations | Explainable recommendations with source attribution, confidence/uncertainty | APPROVED |
| P3-D094 | Access control | No unrestricted DB access; enforce permissions + tenant/season on every AI data access | APPROVED |
| P3-D095 | Conversational AI | Allowed as part of integrated intelligence (not chatbot-only product) | APPROVED |
| P3-D096 | Provider abstraction | Provider abstraction; **no** paid provider / recurring spend without separate authorization | APPROVED |
| P3-D097 | External data | Restrict external transmission of sensitive data | APPROVED |
| P3-D098 | Autonomy ban | AI must not autonomously approve payments, change allocations, issue critical emergency commands, modify permissions, or delete records | APPROVED |
| P3-D099 | Evaluation | Model evaluation, usage monitoring, cost controls | APPROVED |
| P3-D100 | Schedule | Eight-week target is **planning reference only** — not a delivery commitment; re-estimate after design | APPROVED |

## Package 10 — Phase 2 Carryover & Readiness

| ID | Title | Approved direction (summary) | Status |
|---|---|---|---|
| P3-D101 | S05–S07 acceptance | Verify/reconcile acceptance evidence — do not invent closure | APPROVED (verification mandate) |
| P3-D102 | S12 final closure | Verify/reconcile S12 / Phase 2 final closure evidence | APPROVED (verification mandate) |
| P3-D103 | Security review | Verify independent human security review status | APPROVED (verification mandate) |
| P3-D104 | G4 Live GPS | Remain Phase 2 carryover; feature-specific release gate for Live claims | APPROVED (verification mandate) |
| P3-D105 | G5 retention | Remain Phase 2 carryover; legal retention required | APPROVED (verification mandate) |
| P3-D106 | U03 SLA | Verify production SLA activation status (fail-closed until set) | APPROVED (verification mandate) |
| P3-D107 | UAT doc conflict | Reconcile conflicting Browser UAT documentation | APPROVED (verification mandate) |
| P3-D108 | Production authorization | Verify production authorization remains separate; do not treat prep as prod auth | APPROVED (verification mandate) |

## Reopen policy

Reopen only with a written exception citing: material contradiction with code/docs, security risk, legal/PDPL constraint, or technical impossibility — then Owner re-approval.
