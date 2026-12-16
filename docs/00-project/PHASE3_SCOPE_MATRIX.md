# Phase 3 — Scope Matrix

> **Status:** SCOPE_DIRECTION_APPROVED / IMPLEMENTATION_NOT_AUTHORIZED  
> **CR:** [CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md](CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md)  
> **Decisions:** [PHASE3_DECISION_REGISTER.md](PHASE3_DECISION_REGISTER.md)

## Modules

| Module | Name | Package | In product scope | Implementation authorized | Notes |
|---|---|---|---|---|---|
| P3-M01 | Dynamic Configuration | 02 | Yes | **No** | Controlled config — not unrestricted low-code |
| P3-M02 | Financial Management | 03 | Yes | **No** | Operational finance + integration-ready; not statutory GL/ZATCA/live bank |
| P3-M03 | Emergency & Crisis | 04 | Yes | **No** | Independent domain; linked to risks/complaints |
| P3-M04 | Operations Room | 05 | Yes | **No** | Dispatch/teams; does not own incident SoT |
| P3-M05 | Pilgrim Portal & PWA | 06 | Yes | **No** | **PWA in existing stack** — no native apps |
| P3-M06 | Offline & Sync | 07 | Yes | **No** | Shared staff+pilgrim capability |
| P3-M07 | Command & Control | 08 | Yes | **No** | Extends Executive Dashboard/KPIs |
| P3-M08 | AI & Decision Support | 09 | Yes | **No** | Integrated intelligence; paid providers separately authorized |

## Explicit exclusions (still out)

| Item | Reason |
|---|---|
| Native Android/iOS / Capacitor / Flutter / RN / store publishing | Package 06 amendment |
| Full statutory double-entry, tax filings, live bank, live ZATCA | Package 03 |
| Live Ministry of Hajj / unauthorized gov integrations | Package 01 / D006 |
| Microservices split | Package 01 / D002 |
| Unrestricted low-code / executable form builders | Package 02 |
| Relocating G4/G5 into Phase 3 ownership | Package 10; Phase 2 carryover docs |
| AI autonomous financial/emergency/permission/allocation actions | Package 09 / D098 |

## Cross-cutting mandatory

Tenant isolation · season isolation · RBAC · audit · Arabic/RTL · correlation ID · deny-by-default · PDPL-conscious handling of pilgrim/medical/location/financial data.
