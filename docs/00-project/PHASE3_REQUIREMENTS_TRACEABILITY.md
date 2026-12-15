# Phase 3 — Requirements Traceability

> **Source status (S00.3):** **COMPLETE** for inspected originals — see [PHASE3_SOURCE_TRACEABILITY.md](PHASE3_SOURCE_TRACEABILITY.md) (2/2 PDFs).  
> Authoritative enumerated requirements: [PHASE3_REQUIREMENTS_REGISTER.md](PHASE3_REQUIREMENTS_REGISTER.md) (**208** `P3-REQ-*` rows).  
> Classification: [PHASE3_REQUIREMENT_CLASSIFICATION.md](PHASE3_REQUIREMENT_CLASSIFICATION.md).  
> Traceability uses: Owner packages 01–10 · original PDFs · ADR-0020 §4 · OUT_OF_SCOPE amendments · approved CR.

## Object-type reconciliation (do not conflate)

| Object | Count | File |
|---|---|---|
| Owner decisions | **92** unique | `PHASE3_DECISION_REGISTER.md` |
| Product requirements | **208** | `PHASE3_REQUIREMENTS_REGISTER.md` |
| Capability reuse rows | **28** | `PHASE3_CAPABILITY_REUSE_MATRIX.md` |
| Acceptance criteria | **46** | `PHASE3_ACCEPTANCE_CRITERIA.md` |
| Prior discovery “72” | obsolete aggregate | replaced by 208-row register |
| Original PDF page mapping | Complete (S00.3) | `PHASE3_SOURCE_TRACEABILITY.md` |

## Traceability matrix (module → decisions → waves S00.2)

| Req family | Business need (provisional) | Decisions | Existing capability | New work | Domain owner | Deps / blockers | Wave |
|---|---|---|---|---|---|---|---|
| P3-M01-* | Dynamic org/services/menus/branding/fields/forms/versioning | D010–D018 | Org structure, Settings, RBAC, Audit | Config platform bounded | Settings/Org (+new config services) | Protect invariants D018 | W1 |
| P3-M02-* | Operational finance + reports + integration-ready | D020–D033F | Project budgets, PO/PR, contracts, supplier banks | Finance domain | **NEW Finance** | Double-count controls; SoD | W2 |
| P3-M03-* | Emergency incidents, SOS, plans, scenarios | D040–D047 | Risks/Complaints, Notifications, Documents, Transport breakdowns | Emergency domain | **NEW Emergency** | Medical privacy; SOS ack | W3 |
| P3-M04-* | Response teams, dispatch, SLA, field progress | D050–D056 | Employees, Tasks, Notifications, GPS map | Ops Room domain | **NEW OpsRoom** | G4 for live team location | W3 |
| P3-M05-* | Pilgrim Portal PWA (OTP, card, QR, services, SOS) | D060–D070P | SeasonPilgrims, Accommodation, Transport, staff PWA | Pilgrim auth realm + portal UI | Portal consumes SoT | SMS/OTP; SW isolation | W4 |
| P3-M06-* | Shared offline/sync | D071–D080 | Staff PWA SW (shell) | Offline engine | Shared platform | Storage eviction limits | W2 foundation + W4 full |
| P3-M07-* | C2 views/modes/map/freshness | D081–D087 | ExecutiveDashboard, OperationalKpis, GpsFleetMap | C2 modes + layers | Extends Executive* | G4 for Live layer | W5 |
| P3-M08-* | Rules/analytics/forecast/recommend/assistant | D090–D100 | KPIs, budgets, supplier evals | Intelligence engine | NEW AI module with ACL | Data quality; paid provider gate | W6 |
| Carryover | S05–S07/S12/security/G4/G5/U03/UAT/prod | D101–D108 | Phase 2 docs/code | Verification workstream | Phase 2 owners | External vendors/legal | Parallel → W7 gates |

## Security / acceptance / waves

- Security: [PHASE3_SECURITY_AND_PRIVACY_REQUIREMENTS.md](PHASE3_SECURITY_AND_PRIVACY_REQUIREMENTS.md)  
- Acceptance: [PHASE3_ACCEPTANCE_CRITERIA.md](PHASE3_ACCEPTANCE_CRITERIA.md)  
- Waves: [PHASE3_IMPLEMENTATION_WAVES_DRAFT.md](PHASE3_IMPLEMENTATION_WAVES_DRAFT.md)  
