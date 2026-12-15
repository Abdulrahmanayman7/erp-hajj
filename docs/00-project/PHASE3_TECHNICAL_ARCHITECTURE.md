# Phase 3 — Technical Architecture (S00.4 Design Candidate)

> **Status:** DESIGN_CANDIDATE — pending Owner design approval  
> **Freeze:** [PHASE3_SCOPE_FREEZE_APPROVED.md](PHASE3_SCOPE_FREEZE_APPROVED.md)  
> **Stack verified:** Laravel ^12 / PHP ^8.2 / Sanctum ^4 (`backend/composer.json`) · Vue 3 / TS / Vite 8 / Pinia / TanStack / Tailwind / Leaflet (`frontend/package.json`) · MySQL

## Preserve modular monolith

Single backend + SPA · REST `/api/v1` · **no** microservices · **no** native apps · **no** second frontend repo.

```
Clients (staff SPA | pilgrim PWA layout) → /api/v1 → Controllers → Actions → TenantOwned models
Cross-module READ → published query/read-model services
Cross-module WRITE → explicit integration actions + domain events only
```

## Existing inventory (REUSE)

`backend/app/Modules/*` includes: Accommodation, Assets, Audit, Authorization, Contracts, Dashboard, Decisions, Documents, Employees, ExecutiveAlerts, ExecutiveDashboard, ExecutiveReports, Gps, Inventory, Meetings, Notifications, OperationalKpis, OrganizationStructure, Platform, RisksAndComplaints, SeasonalTemplates, SeasonPilgrims, SeasonProjects, Settings, SuppliersAndProcurement, Tasks, Transportation, Users.

## Proposed new packages

| Module | Proposed PHP namespace | Class |
|---|---|---|
| M01 | `App\Modules\DynamicConfiguration` | NEW (+ EXTEND Settings/Org) |
| M02 | `App\Modules\Finance` | NEW |
| M03 | `App\Modules\Emergency` | NEW |
| M04 | `App\Modules\OperationsRoom` | NEW |
| M05 | `App\Modules\PilgrimPortal` + FE pilgrim routes | NEW |
| M06 | `App\Modules\OfflineSync` + FE offline kit | NEW |
| M07 | EXTEND ExecutiveDashboard / OperationalKpis / Gps | EXTEND |
| M08 | `App\Modules\Intelligence` | NEW |

## Cross-cutting REUSE/EXTEND

| Concern | Path | Class |
|---|---|---|
| API envelope | `App\Core\Shared\ApiResponse` | REUSE |
| Permissions | `App\Core\Authorization\PermissionCatalog.php` | EXTEND |
| Tenancy | UsesTenantScope / TenantContext | REUSE |
| Season | SeasonGuard patterns | EXTEND |
| Audit | `Modules\Audit` | EXTEND |
| Staff auth | Sanctum SPA | REUSE |
| Staff PWA | `frontend/src/shared/pwa/*`, `frontend/public/sw.js` | EXTEND (pilgrim SW isolation) |
| Queue | Laravel database queue | REUSE |
| GPS | `Modules\Gps` | EXTEND; Live BLOCKED on G4 |

## ADR candidates

ADR-P3-001 module layout · ADR-P3-002 pilgrim OTP realm · ADR-P3-003 operational finance docs · ADR-P3-004 Emergency/OpsRoom ownership · ADR-P3-005 offline sync protocol · ADR-P3-006 pilgrim SW isolation · ADR-P3-007 intelligence provider + no autonomy
