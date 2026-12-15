# Phase 3 — Requirements Register (Recounted)

> **Status:** Validated against Owner packages 01–10 **and** original PDFs (S00.3).  
> **Sources:** `docs/00-project/sources/فكرة-منصتي-1.pdf` · `docs/00-project/sources/الخطة-التنفيذية-1.pdf` — see [PHASE3_SOURCE_TRACEABILITY.md](PHASE3_SOURCE_TRACEABILITY.md).  
> **Classification:** [PHASE3_REQUIREMENT_CLASSIFICATION.md](PHASE3_REQUIREMENT_CLASSIFICATION.md).  
> Row `Source` cells below may still say `SOURCE_UNAVAILABLE` as legacy placeholders; authoritative page mapping is in the Source Traceability + Classification docs (not silently rewritten per-row in S00.3 to avoid churn).  
> **Do not confuse with:** Decision IDs (92) · Capability reuse rows · Acceptance criteria IDs.

## Counts (this file)

| Object | Count |
|---|---|
| Requirement rows (`P3-REQ-*`) | **208** |
| Modules covered | 8 (+ governance/cross-cutting) |
| Owner decisions | 92 (see Decision Register) |

---

## Governance / cross-cutting

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-G001 | Deliver complete Phase 3 functional scope (eight modules) | D001 | SOURCE_UNAVAILABLE |
| P3-REQ-G002 | Preserve Laravel/Vue/TS/MySQL modular monolith | D002 | SOURCE_UNAVAILABLE |
| P3-REQ-G003 | Allow justified shared services inside monolith; reuse before invent | D003 | SOURCE_UNAVAILABLE |
| P3-REQ-G004 | Single SoT per domain; prevent uncontrolled cross-domain writes | D004 | SOURCE_UNAVAILABLE |
| P3-REQ-G005 | Enforce tenant isolation | D005 | SOURCE_UNAVAILABLE |
| P3-REQ-G006 | Enforce season isolation where seasonal | D005 | SOURCE_UNAVAILABLE |
| P3-REQ-G007 | Prepare for future gov integrations without live unauthorized integration | D006 | SOURCE_UNAVAILABLE |
| P3-REQ-G008 | Phase 2 carryovers in parallel controlled workstream | D007 | SOURCE_UNAVAILABLE |
| P3-REQ-G009 | Security and acceptance gates before affected feature release | D007 | SOURCE_UNAVAILABLE |
| P3-REQ-G010 | No microservices without separate architectural ADR | D002 | SOURCE_UNAVAILABLE |
| P3-REQ-G011 | Arabic and RTL for user-facing surfaces | packages | SOURCE_UNAVAILABLE |
| P3-REQ-G012 | Audit trail + correlation ID on critical actions | security baseline | SOURCE_UNAVAILABLE |

## P3-M01 Dynamic Configuration

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-M01-001 | Configurable org departments/units via existing org capabilities | D010 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-002 | Configurable service catalog | D011 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-003 | Menu labels | D012 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-004 | Menu visibility | D012 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-005 | Menu ordering | D012 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-006 | Controlled branding colors | D013 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-007 | Controlled icons / org identity | D013 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-008 | Domain-specific categories and reference lists | D014 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-009 | Custom fields for approved entities | D015 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-010 | Dynamic forms | D016 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-011 | Supported validation rules (server authoritative) | D016 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-012 | Configuration preview | D017 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-013 | Configuration versioning | D017 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-014 | Configuration publishing | D017 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-015 | Configuration rollback | D017 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-016 | Tenant-specific configuration where appropriate | D018 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-017 | Season-specific configuration where appropriate | D018 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-018 | Configuration audit history | D017/D018 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-019 | Protect core permissions from config | D018 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-020 | Protect mandatory fields / invariants / historical records | D018 | SOURCE_UNAVAILABLE |
| P3-REQ-M01-021 | Forbid unrestricted low-code / executable builders | D016 | SOURCE_UNAVAILABLE |

## P3-M02 Financial Management

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-M02-001 | Operational hierarchical chart of accounts | D021 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-002 | Revenue due | D022 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-003 | Actual collections | D022 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-004 | Expenses incurred | D023 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-005 | Actual payments | D023/D025 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-006 | Financial commitments | D024 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-007 | Invoices | D025 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-008 | Collections | D025 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-009 | Payments | D025 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-010 | Cashboxes | D026 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-011 | Petty cash | D026 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-012 | Advances and employee custody | D026 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-013 | Organization bank accounts | D027 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-014 | Bank transfers | D027 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-015 | Cost centers | D020/D033F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-016 | Financial approval workflows | D028 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-017 | Separation of duties | D028 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-018 | Monthly financial periods | D029 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-019 | Seasonal financial periods | D029 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-020 | Period closing | D029 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-021 | Cash reconciliation | D030F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-022 | Bank reconciliation | D030F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-023 | Budget control | D031F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-024 | Authorized audited budget overrides | D031F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-025 | Contract financial integration | D032F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-026 | Procurement financial integration | D032F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-027 | Project financial integration | D032F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-028 | Prevent double-counting across commitments/contracts/PO/invoices/payments | D024 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-029 | No silent edit/delete of approved transactions; controlled corrections | D028 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-030 | Operational P&L | D033F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-031 | Cash flow | D033F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-032 | Budget versus actual | D033F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-033 | Cost per pilgrim | D033F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-034 | Seasonal profitability | D033F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-035 | Project profitability | D033F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-036 | Multi-currency with org base currency | D033F | SOURCE_UNAVAILABLE |
| P3-REQ-M02-037 | Accounting-integration readiness (not full statutory GL) | D020 | SOURCE_UNAVAILABLE |
| P3-REQ-M02-038 | Exclude live ZATCA / live bank / tax filings from current scope | D033F | SOURCE_UNAVAILABLE |

## P3-M03 Emergency & Crisis

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-M03-001 | Independent emergency domain linked to complaints/risks | D040 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-002 | Incident reporting by pilgrims | D040 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-003 | Incident reporting by employees/ops | D040 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-004 | Five severities (catastrophic→low) | D041 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-005 | Lifecycle to verified closure | D042 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-006 | Location, description, affected persons, attachments | D042 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-007 | Organizational escalation | D043 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-008 | Response-team escalation | D043 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-009 | SOS reporting | D044 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-010 | SOS never success without server ack | D044/D080 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-011 | Emergency plans | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-012 | Response checklists | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-013 | Medical emergencies | D045/D046 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-014 | Missing pilgrims | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-015 | Bus breakdowns / replacement coordination | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-016 | Traffic incidents | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-017 | Congestion | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-018 | Fire and evacuation | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-019 | Catering disruptions / alternative supplier coordination | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-020 | Accommodation incidents | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-021 | Technical failures / business continuity | D045 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-022 | Incident history and post-incident analysis | D042 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-023 | Medical minimum necessary disclosure | D046 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-024 | Critical decisions require authorized humans | D047 | SOURCE_UNAVAILABLE |
| P3-REQ-M03-025 | Not a substitute for official emergency services | D047 | SOURCE_UNAVAILABLE |

## P3-M04 Operations Room

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-M04-001 | Response-team entities | D050 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-002 | Membership, leadership, skills, operating areas | D050 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-003 | Shift management | D052 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-004 | Manual readiness updates | D052 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-005 | Operational dispatch permissions | D051 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-006 | Incident-specific response/escalation SLA | D053 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-007 | Team recommendation with human dispatch approval | D051 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-008 | Task acknowledgment | D054 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-009 | Field progress tracking | D054 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-010 | Operational commands within authorized boundaries | D056 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-011 | Shift handover | D052 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-012 | Operational maps | D055 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-013 | Resource availability views | D050 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-014 | Optional controlled team location sharing | D055 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-015 | Operational reporting | D056 | SOURCE_UNAVAILABLE |
| P3-REQ-M04-016 | Emergency owns incidents; Ops Room owns dispatch | D056 | SOURCE_UNAVAILABLE |

## P3-M05 Pilgrim Portal & PWA

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-M05-001 | Portal inside existing Vue/Laravel stack | D060/D061 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-002 | Dedicated pilgrim routes + mobile-first layout | D060 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-003 | Installable PWA (manifest, SW scope, home-screen, standalone) | D070P | SOURCE_UNAVAILABLE |
| P3-REQ-M05-004 | No Capacitor/Flutter/RN/native stores | D061/D070P | SOURCE_UNAVAILABLE |
| P3-REQ-M05-005 | Phone + OTP authentication | D062 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-006 | Secure identity verification | D063 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-007 | Self or assisted activation | D063 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-008 | Pilgrim-specific authorization | D062 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-009 | Digital pilgrim identity card | D064 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-010 | Signed QR with minimal PII | D065 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-011 | Offline card access + bounded offline verification | D065/D071 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-012 | Accommodation/hotel/room/bed/camp info (SoT read) | D066 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-013 | Transport/bus/seat/driver contacts (SoT read) | D066 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-014 | Group and supervisor info | D066 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-015 | Catering and meal info | D066 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-016 | Journey and dispatch schedules | D066 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-017 | Maps and assembly points | D066 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-018 | Requests and complaints | D067 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-019 | Lost and found | D067 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-020 | In-app notifications | D067 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-021 | Web Push where supported | D068 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-022 | SMS for approved use cases | D068 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-023 | SOS and emergency reporting | D069 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-024 | Consent-based location sharing | D069 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-025 | Arabic and English | D069 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-026 | Accessible mobile-first UX | D069 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-027 | No access to staff routes / other pilgrims / unauthorized org data | D062 | SOURCE_UNAVAILABLE |
| P3-REQ-M05-028 | Verify PWA limits on Android/iOS browsers | D070P | SOURCE_UNAVAILABLE |

## P3-M06 Offline & Sync

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-M06-001 | Shared offline capability for staff + pilgrim portals | D071 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-002 | Explicit offline allowlist | D071 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-003 | Explicit online-only list | D072 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-004 | Minimum necessary local data | D073 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-005 | Controlled local encryption and key management | D073 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-006 | IndexedDB or equivalent | D073 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-007 | Data/session expiration | D074 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-008 | Tenant/season/user isolation of local data | D074 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-009 | Offline operation queue | D075 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-010 | Automatic foreground synchronization | D075 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-011 | Manual synchronization | D075 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-012 | Retry | D075 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-013 | Idempotency | D077 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-014 | Conflict detection and resolution | D076 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-015 | Server-side authorization revalidation | D076 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-016 | Original event + server receipt timestamps | D077 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-017 | Clear synchronization status | D075 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-018 | Local cleanup on logout/account switch | D074 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-019 | Offline records remain pending until server accept | D078 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-020 | Never display offline SOS as delivered | D080 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-021 | Fallback phone/SMS/field-contact instructions | D079 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-022 | Document browser eviction / device loss / revocation limits | D079 | SOURCE_UNAVAILABLE |
| P3-REQ-M06-023 | Do not rely exclusively on background sync | D075 | SOURCE_UNAVAILABLE |

## P3-M07 Command & Control

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-M07-001 | Extend/reuse Executive Dashboard and KPIs | D081 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-002 | Executive and command views | D081 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-003 | Multi-layer operational map | D082 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-004 | Map layers: accommodation, camps, vehicles, assembly, incidents, teams, medical, services | D082 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-005 | Projects/tasks/contracts panels | D085 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-006 | Financial position panel | D084 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-007 | Operational readiness panel | D085 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-008 | Risks and incidents panels | D085 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-009 | Resource availability | D085 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-010 | Administrative decisions panel | D085 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-011 | AI recommendations panel (consumer) | D085 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-012 | Drill-down to authoritative modules | D085 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-013 | Role-based leadership views | D085 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-014 | Data freshness / last-update indicators | D083/D087 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-015 | Controlled real-time updates for critical events | D083 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-016 | Wallboard mode | D084 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-017 | Crisis mode | D084 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-018 | Financial mode | D084 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-019 | Map mode | D084 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-020 | Responsive mobile mode | D084 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-021 | No SoT duplication | D086 | SOURCE_UNAVAILABLE |
| P3-REQ-M07-022 | Last-known labeled when Live unavailable; never stale/sim as live | D087 | SOURCE_UNAVAILABLE |

## P3-M08 AI & Decision Support

| ID | Requirement | Decisions | Source |
|---|---|---|---|
| P3-REQ-M08-001 | Deterministic business rules | D090/D092 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-002 | Analytics | D090 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-003 | Statistical forecasting | D090 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-004 | Predictive models where data quality permits | D090/D091 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-005 | Recommendation engine | D093 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-006 | Scenario simulation | D090 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-007 | Conversational AI assistant | D095 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-008 | Provider abstraction | D096 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-009 | Explainable recommendations | D093 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-010 | Data source attribution | D093 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-011 | Confidence and uncertainty indicators | D093 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-012 | Model evaluation | D099 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-013 | Usage monitoring and cost controls | D099 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-014 | Forecast/analysis domains per package 09 list | D090 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-015 | Authoritative calculations via deterministic app logic | D092 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-016 | No unrestricted DB access | D094 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-017 | Enforce permissions + tenant/season on AI data access | D094 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-018 | Restrict external transmission of sensitive data | D097 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-019 | Ban autonomous payment/allocation/emergency/permission/delete actions | D098 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-020 | Recommendations/summaries/drafts for human review only | D098 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-021 | Report data insufficiency instead of inventing forecasts | D091 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-022 | No paid provider without separate authorization | D096 | SOURCE_UNAVAILABLE |
| P3-REQ-M08-023 | Eight-week schedule is planning reference only | D100 | SOURCE_UNAVAILABLE |
