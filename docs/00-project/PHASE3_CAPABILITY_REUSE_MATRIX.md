# Phase 3 — Existing Capability Reuse Matrix

> Classifications: **REUSE** · **EXTEND** · **NEW** · **BLOCKED** · **NOT_VERIFIED**  
> Paths verified in `D:\erp-hajj-1` (2026-12-15).

| Capability | Class | Evidence paths | Phase 3 use |
|---|---|---|---|
| Staff authentication (Sanctum SPA) | REUSE | `backend` Sanctum; `frontend/src/modules/auth` | Staff only; pilgrim realm is NEW |
| Permission catalog / Policies | EXTEND | `backend/app/Core/Authorization/PermissionCatalog.php` | New `module.action` entries per P3 modules |
| Tenant scoping | REUSE | `UsesTenantScope` / Core Tenancy | Mandatory for new models |
| Season isolation | EXTEND | SeasonGuard patterns in SeasonPilgrims / seasonal modules | Apply to seasonal P3 records |
| Organization structure | EXTEND | `backend/app/Modules/OrganizationStructure`; FE `organization` | M01 org configuration |
| Tenant settings | EXTEND | `backend/app/Modules/Settings`; FE `settings`; ADR-0016 | Branding/config beyond current catalog carefully |
| Audit trail | EXTEND | `backend/app/Modules/Audit`; ADR-0015 | Config publish, finance, incidents, AI |
| Notifications | EXTEND | `backend/app/Modules/Notifications` | Emergency/Ops/Portal channels |
| Documents / attachments | EXTEND | `backend/app/Modules/Documents` | Incident attachments |
| Approval / workflow patterns | EXTEND | Contracts, procurement, decisions, tasks workflows | Finance approvals; incident escalation |
| Staff PWA shell | EXTEND | `frontend/src/shared/pwa/*`; `frontend/public/sw.js`; `docs/08-deployment/PWA.md` | Separate pilgrim SW **scope** required (D070P) — do not blindly share broad SW |
| Executive dashboard | EXTEND | `backend/app/Modules/ExecutiveDashboard`; FE `executive-dashboard` | M07 modes |
| Operational KPIs (24) | EXTEND | `backend/app/Modules/OperationalKpis`; FE `operational-kpis` | C2 + AI inputs |
| Executive alerts/reports | EXTEND | `ExecutiveAlerts`, `ExecutiveReports` | C2 |
| Accommodation read/ops | REUSE/EXTEND | `backend/app/Modules/Accommodation`; FE `accommodation` | Portal/Offline read models |
| Transportation + breakdowns | REUSE/EXTEND | `backend/app/Modules/Transportation`; ADR-0021 | Portal + Emergency coordination |
| GPS hub + fleet map | EXTEND / **BLOCKED** Live | `backend/app/Modules/Gps`; FE `gps-providers`; G4/G5 docs | C2 map; Live **BLOCKED** on G4 |
| Risks & complaints | EXTEND | `backend/app/Modules/RisksAndComplaints`; FE `risks-complaints` | Links from Emergency; not SoT for incidents |
| Procurement / contracts | EXTEND | `SuppliersAndProcurement`, `Contracts` | Finance integration |
| Season projects + budgets | EXTEND | `SeasonProjects` budget calculator/controllers | Finance BvA inputs — not full finance SoT |
| Tasks / decisions | EXTEND | `Tasks`, `Decisions` | OpsRoom links |
| Season pilgrims | EXTEND | `SeasonPilgrims`; FE `season-pilgrims` | Portal identity SoT |
| Pilgrim OTP auth | NEW | — | M05 |
| Finance ledger/ops txns | NEW | — | M02 |
| Emergency incidents | NEW | — | M03 |
| Response teams / dispatch | NEW | — | M04 |
| Offline sync engine | NEW | — | M06 (PWA SW alone insufficient) |
| AI engine | NEW | Meeting recommendations = CRUD only | M08 |
| Native mobile | Rejected | No android/ios/capacitor trees | N/A |

## Quick counts

| Class | Approx |
|---|---|
| REUSE | 6 |
| EXTEND | 18 |
| NEW | 6 |
| BLOCKED | 1 (G4 Live as Live) |
| NOT_VERIFIED | Runtime prod parity, client mirror equality |
