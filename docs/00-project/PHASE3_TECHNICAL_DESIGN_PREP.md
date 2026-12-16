# Phase 3 — Technical Design Preparation (Preliminary Briefs)

> **Status:** PRELIMINARY — not frozen. No schemas, migrations, or endpoints implemented.  
> **Baseline (S00.2):** isolated worktree `D:\erp-hajj-phase3` @ `013a4c4…` — see [PHASE3_BASELINE_RECONCILIATION.md](PHASE3_BASELINE_RECONCILIATION.md).  
> Ownership: [PHASE3_DOMAIN_OWNERSHIP_MATRIX.md](PHASE3_DOMAIN_OWNERSHIP_MATRIX.md) · Reuse: [PHASE3_CAPABILITY_REUSE_MATRIX.md](PHASE3_CAPABILITY_REUSE_MATRIX.md)  
> **W0 design mandate:** shared offline contracts, synchronization interfaces, pilgrim/staff auth boundaries, and integration event semantics **before** dependent module implementation ([PHASE3_IMPLEMENTATION_WAVES_DRAFT.md](PHASE3_IMPLEMENTATION_WAVES_DRAFT.md)).

---

## P3-M01 Dynamic Configuration

| Topic | Brief |
|---|---|
| Boundaries | Controlled catalogs/menus/branding/custom fields/forms/versioning — not unrestricted low-code |
| Reuse | OrganizationStructure, Settings, PermissionCatalog, Audit, i18n/RTL |
| New | Config definition store, publish pipeline, version/rollback, form schema validator (server authoritative) |
| Entities (prelim) | ConfigNamespace, ConfigVersion, ServiceCatalogItem, CustomFieldDefinition, FormDefinition |
| API (prelim) | CRUD draft + preview + publish + rollback under `/api/v1/...` (exact paths TBD in design ADR) |
| AuthZ | `config.view/manage/publish`; cannot grant permissions via config |
| Offline | Published snapshots may feed M06 allowlisted caches |
| Audit/privacy | Every publish/rollback audited |
| Risks | Over-flexible forms bypassing invariants — mitigate via D018 denylist |
| Blockers | Entity approval list for custom fields |

## P3-M02 Financial Management

| Topic | Brief |
|---|---|
| Boundaries | Operational finance + integration-ready; exclude statutory GL/ZATCA/live bank |
| Reuse | Contracts, Procurement, SeasonProjects budgets, supplier bank accounts (distinct from org banks), approval patterns, Audit |
| New | Finance module: CoA, journals/ops documents, invoices, payments, cashboxes, org banks, periods, reconciliation, reports |
| Entities (prelim) | Account, CostCenter, Commitment, Invoice, Payment, Cashbox, OrgBankAccount, FinancePeriod, BudgetOverride |
| API (prelim) | Finance resources + report endpoints; integration adapters from PO/contract events |
| AuthZ | Fine-grained finance permissions + SoD |
| Offline | Online-only for approvals/payments (D072) |
| Audit/privacy | Immutable approved txns; audited void/correct |
| Risks | Double-counting with project budgets — explicit mapping rules |
| Blockers | Detailed CoA depth Owner confirmation during design ADR |

## P3-M03 Emergency & Crisis

| Topic | Brief |
|---|---|
| Boundaries | Independent Incident SoT linked to risks/complaints |
| Reuse | Notifications, Documents, Employees, Transport breakdowns (coordination), SeasonPilgrims |
| New | Incident, IncidentEvent, EmergencyPlan, SosRequest, medical sub-record with ACL |
| AuthZ | `incidents.*`, medical roles, SOS ingest (pilgrim+staff) |
| Offline | Allowlisted incident/checklist capture pending sync; SOS pending≠delivered |
| Privacy | Medical minimum necessary (D046) |
| Risks | Confusion with complaints — enforce separate sequences |
| Blockers | SMS/voice fallbacks optional |

## P3-M04 Operations Room

| Topic | Brief |
|---|---|
| Boundaries | Teams, dispatch, SLA, field progress — not Incident SoT |
| Reuse | Employees, Tasks, Notifications, Gps map panels |
| New | ResponseTeam, TeamMembership, Shift, DispatchAssignment, OpsCommand |
| AuthZ | `opsroom.dispatch`, team lead roles |
| Offline | Field progress allowlisted; dispatch approval online-only if marked authoritative |
| Blockers | Live team location → G4 + privacy (D055) |

## P3-M05 Pilgrim Portal & PWA

| Topic | Brief |
|---|---|
| Boundaries | Routes under pilgrim layout inside existing FE; installable PWA; no native |
| Reuse | SeasonPilgrims, Accommodation, Transportation, Notifications patterns, PWA helpers (**new SW scope**) |
| New | PilgrimAuth (OTP), PilgrimSession, DigitalCard, QrToken, portal pages |
| AuthZ | Pilgrim policies; hard isolation from staff routes |
| Offline | Card + allowlisted read models via M06 |
| Risks | SW scope `/` today may be too broad for multi-portal — design isolation |
| Blockers | OTP/SMS vendor; browser capability matrix iOS/Android |

## P3-M06 Offline & Sync

| Topic | Brief |
|---|---|
| Boundaries | Shared sync engine for staff + pilgrim allowlists |
| Reuse | Idempotency ideas from GRN/GPS (server); PWA SW only as shell |
| New | SyncQueue, SyncReceipt, EncryptedLocalStore contracts, conflict policy engine |
| AuthZ | Revalidate on accept |
| Risks | Browser eviction, device loss — document fallbacks (D079) |
| Blockers | Crypto key management design |

## P3-M07 Command & Control

| Topic | Brief |
|---|---|
| Boundaries | Modes/views on top of Executive Dashboard + KPIs + maps |
| Reuse | ExecutiveDashboard, OperationalKpis, ExecutiveAlerts/Reports, GpsFleetMap |
| New | C2 mode shell, layer toggles, wallboard/crisis/financial presentations |
| AuthZ | Leadership view permissions |
| GPS | Last-known labeled; Live gated on G4 |
| Risks | Becoming a write bypass — forbid (D056/D086) |

## P3-M08 AI & Decision Support

| Topic | Brief |
|---|---|
| Boundaries | Rules/analytics/forecast/recommend/simulate/assistant with ACL |
| Reuse | KPI formulas, budget calculators, supplier evaluations (deterministic first) |
| New | Recommendation, ForecastRun, AiConversation, ProviderAdapter, EvaluationRun |
| AuthZ | Per-tool ACL; no raw SQL tools |
| Privacy | Egress controls (D097); paid provider separate auth (D096) |
| Risks | Hallucinated forecasts — D091 limitation reporting |

---

## Design freeze prerequisites

1. Clean docs branch from `origin/develop` (or equivalent Owner-approved baseline).  
2. Scope freeze accepted ([PHASE3_SCOPE_FREEZE_CANDIDATE.md](PHASE3_SCOPE_FREEZE_CANDIDATE.md)).  
3. Per-module ADRs opened and reviewed.  
4. **No** implementation until explicit Owner implementation authorization.
