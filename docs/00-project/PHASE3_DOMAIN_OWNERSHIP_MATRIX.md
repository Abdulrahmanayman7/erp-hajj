# Phase 3 — Domain Ownership Matrix

> **Rule:** One authoritative Source of Truth (SoT) per domain. Consumers read via published interfaces. Cross-domain writes only through authorized integration actions.  
> **Decisions:** P3-D004, P3-D056, P3-D086.

## Ownership table

| Domain | Authoritative module | Authoritative records | Allowed consumers | Read interface | Write interface | Events (proposed) | Tenant/season | Audit |
|---|---|---|---|---|---|---|---|---|
| Pilgrims | SeasonPilgrims | Pilgrim / season participation | Portal, Emergency, C2, Offline | Staff APIs + future pilgrim read BFF | Staff (+ bounded portal self-fields only if approved in design) | pilgrim.updated | Both | Yes |
| Employees / Supervisors | Employees | Employee identity + supervisory classification | OpsRoom, Portal contacts, C2 | Employee APIs | Employees module only | employee.updated | Tenant (+season assign) | Yes |
| Organization | OrganizationStructure | Units/departments | M01, OpsRoom | Org APIs | Org (+M01 config publish) | org.changed | Tenant | Yes |
| Seasons | SeasonPilgrims / season context | Season entities / SeasonGuard | All seasonal | Season APIs | Season admins | season.lifecycle | Tenant | Yes |
| Accommodation | Accommodation | Hotels/camps/rooms/beds/allocations | Portal, Offline, C2, Emergency | Read models | Accommodation ops only | allocation.changed | Both | Yes |
| Transportation | Transportation | Fleet/runs/seats/breakdowns | Portal, Offline, C2, Emergency | Read models | Transport ops only | breakdown.opened/closed | Both | Yes |
| Contracts | Contracts | Contract lifecycle + amounts | Finance, C2 | Contract APIs | Contracts | contract.transitioned | Tenant | Yes |
| Procurement / Suppliers | SuppliersAndProcurement | Suppliers, PR/RFQ/PO/GRN | Finance, AI, C2 | Procurement APIs | Procurement | po.approved, grn.posted | Tenant/season as designed | Yes |
| Inventory | Inventory | Stock / warehouses | Finance ops, AI | Inventory APIs | Inventory | stock.moved | Tenant | Yes |
| Projects / project budgets | SeasonProjects | Projects, phases, `budget_amount`, PO links | Finance, C2, AI | Project APIs | SeasonProjects | project.progressed | Both | Yes |
| **Operational Finance** | **NEW Finance (P3-M02)** | CoA, txns, invoices, payments, cashboxes, org banks, periods | C2, AI | Finance APIs | Finance only (+approved integrations from Contracts/PO) | finance.posted/voided | Tenant + period/season | **Mandatory** |
| Risks | RisksAndComplaints | OperationalRisk | C2, AI, Emergency (link) | `/risks` | Risks module | risk.transitioned | Both | Yes |
| Complaints | RisksAndComplaints | OperationalComplaint | Portal intake→map, C2, Emergency link | `/complaints` | Complaints (+portal create mapped) | complaint.transitioned | Both | Yes |
| **Emergency incidents** | **NEW Emergency (P3-M03)** | Incident aggregate, plans, SOS | OpsRoom, C2, Portal | Incident APIs | Emergency (+portal/staff report) | incident.* | Both | **Mandatory** |
| **Response teams / dispatch** | **NEW OpsRoom (P3-M04)** | Teams, shifts, dispatch, field progress | C2, Emergency (status) | OpsRoom APIs | OpsRoom | dispatch.* | Both | Yes |
| Tasks | Tasks | Task assignments | OpsRoom (link), C2 | Task APIs | Tasks | task.updated | Tenant | Yes |
| Decisions | Decisions | Governance decisions | C2, OpsRoom link | Decision APIs | Decisions | decision.closed | Tenant | Yes |
| Notifications | Notifications | In-app (+email settings) | All | Notify APIs | Notifications + channel adapters | notification.sent | Tenant | Partial→extend |
| Configuration | Settings + M01 services | Tenant settings + published config versions | All FE | Settings/Config APIs | Config publish roles | config.published | Tenant/season | Yes |
| GPS | Gps | Providers, last-known, ingest | C2, OpsRoom map | Fleet-map APIs | Gps ingest/admin | gps.updated | Tenant | Ingest audit |
| Operational KPIs | OperationalKpis | KPI catalog values | C2, AI | `/operational-kpis` | Engine jobs | kpi.refreshed | Both | Yes |
| Executive views | ExecutiveDashboard / Alerts / Reports | Composed panels | C2 modes | Executive APIs | Compose-only (no SoT writes) | — | Both | Access audit |
| **AI artifacts** | **NEW AI (P3-M08)** | Recommendations, forecasts, chat transcripts | C2, managers | AI APIs | AI create recommend/draft only | ai.recommendation | Both + ACL | Yes |
| **Offline sync** | **Shared M06** | Device queues / sync receipts (not master data) | Staff+Portal clients | Sync APIs | Sync accept/reject | sync.accepted | Tenant/season/user | Yes |

## Anti-duplication rules

1. **Emergency vs OpsRoom vs C2:** Incidents SoT = Emergency; dispatch SoT = OpsRoom; C2 = read/oversight + commands within authorized boundaries (D056, D081–D086).  
2. **Finance vs Procurement/Contracts/Projects:** Operational postings SoT = Finance; upstream documents remain in their modules; commitments must not double-count (D024, D032F).  
3. **Pilgrim Portal:** Consumes SoT read models; must not create parallel master pilgrim/housing/transport records (D066).  
4. **GPS Live/history:** Ownership stays Gps module; G4/G5 Phase 2 gates apply to Live/history claims (D087, D104–D105).
