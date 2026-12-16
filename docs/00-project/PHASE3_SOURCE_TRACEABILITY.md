# Phase 3 — Original Source Traceability (S00.3)

> **Sources inspected (2/2):**  
> - `docs/00-project/sources/فكرة-منصتي-1.pdf` (31 pages) — product idea / requirements  
> - `docs/00-project/sources/الخطة-التنفيذية-1.pdf` (18 pages) — detailed execution plan  
> Text extraction via `pypdf` (2026-12-16). Page numbers are PDF page indices from the extracted files.  
> **Do not invent pages.** Diagram-only slides with little extractable text are noted.

## Document identity

| Local filename | Arabic title (content) | Pages |
|---|---|---|
| `فكرة-منصتي-1.pdf` | منصة قيادة وإدارة حملات الحج (Hajj ERP) — فكرة المنصة | 31 |
| `الخطة-التنفيذية-1.pdf` | Hajj ERP خطة التنفيذ التفصيلية 2026 | 18 |

## Phase 3 coverage in execution plan

| Plan page | Content (extracted) | Phase 3 relevance |
|---|---|---|
| 2 | Three phases; Phase 03 = الذكاء والسيطرة, 8 weeks; pilgrim app, finance, emergency, AI, command center | Phase structure |
| 5 | **المرحلة الثالثة** screens: تطبيق الحاج (QR/SOS/maps), الإدارة المالية, الطوارئ وغرفة العمليات, مركز القيادة, AI, Dynamic Config; Offline + future Ministry; AI water 12% example | **Primary Phase 3 scope page** |
| 6 | Timeline: Phase 3 8 weeks within 24-week total | Schedule (non-binding per D100) |
| 11 | مركز القيادة والسيطرة delivery description (ops monitoring) | C2 |
| 3 | Phase 1 lists Android/iOS delivery platforms | **Superseded for P3 delivery by Owner PWA amendment** (not Phase 3 scope page) |

## Product-idea pages mapped to Phase 3 modules

| Idea page | Original requirement themes | Modules | Decision anchors | Example P3-REQ | Wave |
|---|---|---|---|---|---|
| 1 | Flexibility; dynamic org/services/menus/fields/forms; web+mobile; Arabic; audit; offline critical ops; trackable alerts | M01, M06, cross | D010–D018, D071, G | G011, G012, M01-*, M06-001 | W0–W2/W4 |
| 2 | Future Ministry integration; AI/predictive; dynamic screens; screens include تطبيق الحاج + مركز القيادة | M05, M07, M08, gov prepare | D006, D060, D081, D090 | G007, M05-001, M07-001, M08-* | W4–W6 |
| 18 | مركز القيادة والسيطرة live screen: critical projects, delayed tasks, expired contracts, high risks, KPIs | M07 | D081–D085 | M07-005, M07-008 | W5 |
| 21 | إدارة الطوارئ والأزمات; crisis types; incident center; غرفة عمليات | M03, M04 | D040–D056 | M03-*, M04-* | W3 |
| 22 | Emergency plans; إدارة الخدمات والإعدادات المرنة (org/icons/services/forms/menus/categories/colors/fields) | M03, M01 | D045, D010–D016 | M01-*, M03-011 | W1/W3 |
| 23 | Dynamic Configuration System; تطبيق الحاج: QR offline card, pilgrim data, housing, transport | M01, M05 | D016, D064–D066 | M05-009…013 | W1/W4 |
| 24 | Supervisor contact; camp maps; complaints/lost/SOS; AI season cost questions | M05, M08 | D066–D069, D090 | M05-014…024, M08-* | W4/W6 |
| 25–26 | Cost analysis domains; forecasts; smart recommendation water +12%; ops room crisis types | M08, M04 | D090–D093, D050 | M08-014, M04-* | W3/W6 |
| 27–28 | Incident intake; plans; scenarios: bus breakdown, missing pilgrim, offline, medical, delayed meals, fire/evac | M03, M04, M06 | D045, D071, D080 | M03-015…018, M06-*, SAFE | W3/W4 |
| 29 | الإدارة المالية: revenues, expenses, cashbox/banks, P&L/cashflow, contracts/procurement/petty cash | M02 | D020–D033F | M02-* | W2 |

## Source items **superseded / narrowed** by Owner packages (not unauthorized expansions)

| Source statement | Pages | Owner binding | Effect on Phase 3 scope |
|---|---|---|---|
| Web + mobile apps; plan Phase 1 lists Android + iOS apps | Idea p1; Plan p3 | Package 06 / D060–D061 / D070P | Deliver **Pilgrim Portal PWA** inside existing ERP — **no** native store apps |
| “Full” finance narrative | Idea p29; Plan p5 | Package 03 / D020 / D038 exclusions | **Operational** finance + integration-ready; not statutory GL / live ZATCA / live bank |
| Ministry integration readiness as Phase 3 outcome language | Plan p5 | D006 | **Prepare** only; no unauthorized live gov integration in current implementation scope |
| 8-week Phase 3 duration | Plan p2,p5,p6 | D100 | Planning reference only — not a delivery commitment |

## Page-level requirement families (summary index)

Full per-requirement classification: [PHASE3_REQUIREMENT_CLASSIFICATION.md](PHASE3_REQUIREMENT_CLASSIFICATION.md)  
Full requirement list: [PHASE3_REQUIREMENTS_REGISTER.md](PHASE3_REQUIREMENTS_REGISTER.md)

| Family | Primary sources | AC set | Wave |
|---|---|---|---|
| P3-REQ-G* | Idea 1–2; Plan 2/5 | G-AC*, ISO-AC* | W0 |
| P3-REQ-M01-* | Idea 1,22–23; Plan 5 | M01-AC* | W1 |
| P3-REQ-M02-* | Idea 29; Plan 5 | M02-AC*, FIN-AC* | W2 |
| P3-REQ-M03-* | Idea 21–22,27–28; Plan 5 | M03-AC*, SAFE-AC* | W3 |
| P3-REQ-M04-* | Idea 21,26–28; Plan 5 | M04-AC* | W3 |
| P3-REQ-M05-* | Idea 23–24; Plan 5 | M05-AC* | W4 |
| P3-REQ-M06-* | Idea 1,28; Plan 5 | M06-AC*, OFF-AC* | W2/W4 |
| P3-REQ-M07-* | Idea 18; Plan 5,11 | M07-AC* | W5 |
| P3-REQ-M08-* | Idea 24–26; Plan 5 | M08-AC*, AI-AC* | W6 |

## Extraction limits

- Plan pages 12–16 are **image-based UI mockups**; text extract empty.  
- **S00.4 visual inspection completed** (embedded JPEGs reviewed): staff dashboard, pilgrim list/detail, fleet map, Command & Control Center — aligns with frozen M05/M07/M02/M03 themes; **no material uncovered Phase 3 requirement** added to freeze.  
- Some Arabic text in plan PDF uses presentation encoding; Phase 3 page 5 and idea PDF extracted cleanly.
