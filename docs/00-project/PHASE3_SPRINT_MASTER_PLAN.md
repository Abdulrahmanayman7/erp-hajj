# Phase 3 — Sprint Master Plan

> **Owner-approved** 15-sprint structure (conditional approval conditions satisfied 2026-12-16).  
> Dependencies & critical path **recalculated** — see [PHASE3_SPRINT_DEPENDENCY_GRAPH.md](PHASE3_SPRINT_DEPENDENCY_GRAPH.md), [PHASE3_CRITICAL_PATH.md](PHASE3_CRITICAL_PATH.md).  
> Original non-binding 8-week target is **not** used to cut scope. Implementation **NOT AUTHORIZED**.

| Sprint | Objective | Requirements | Tasks | Dependencies | Effort Range | Readiness | Blockers |
|---|---|---|---|---|---|---|---|
| P3-S01 | Shared Technical Foundation | 12 | 11 | — | 8–12 pd | **TECHNICAL READY** | Admin: impl auth + docs→develop |
| P3-S02 | Dynamic Configuration | 21 | 10 | P3-S01 | 12–18 pd | PENDING_DESIGN | Gaps 005–007 |
| P3-S03 | Financial Core | 22 | 10 | P3-S01 | 14–20 pd | PENDING_DESIGN | Gaps 008–011,035 |
| P3-S04 | Financial Operations & Reports | 16 | 9 | P3-S03 | 12–18 pd | PENDING_DESIGN | Gaps 012–013 |
| P3-S05 | Offline Foundation | 14 | 9 | P3-S01 | 12–16 pd | PENDING_DESIGN | Gaps 014–016 |
| P3-S06 | Emergency & Crisis Management | 25 | 10 | P3-S01, P3-S05 | 14–20 pd | PENDING_DESIGN | Gaps 017–019 |
| P3-S07 | Operations Room | 16 | 9 | P3-S06 | 12–18 pd | PENDING_DESIGN | Gaps 020–021 |
| P3-S08 | Pilgrim Portal & PWA | 28 | 10 | P3-S01, P3-S05, P3-S06 | 16–24 pd | PENDING_DESIGN | Gaps 022–024,036 + OTP |
| P3-S09 | Offline Integration | 9 | 8 | P3-S05, P3-S06, P3-S08 | 10–14 pd | PENDING_DESIGN | Gap 025 |
| P3-S10 | Command & Control Center | 22 | 8 | P3-S04, P3-S07 | 12–18 pd | PENDING_DESIGN | Gaps 026–027 |
| P3-S11 | AI Analytics & Forecasting | 12 | 8 | P3-S10 | 10–14 pd | PENDING_DESIGN | Gaps 028–029 |
| P3-S12 | AI Assistant & Recommendations | 11 | 9 | P3-S11 | 10–14 pd | PENDING_DESIGN | Gap 030 + provider |
| P3-S13 | Cross-Module Integration | 0 | 8 | P3-S02, P3-S09, P3-S10, P3-S12 | 10–14 pd | PENDING_DESIGN | Gap 031 |
| P3-S14 | Security & Performance Hardening | 0 | 8 | P3-S13 | 8–12 pd | PENDING_DESIGN | Gap 032 |
| P3-S15 | Final UAT & Release Readiness | 0 | 8 | P3-S14 | 10–14 pd | PENDING_DESIGN | Gap 033 + externals |

**TOTAL_RECOMMENDED_SPRINTS = 15**  
**TOTAL_WORK_ITEMS = 135**  
**ESTIMATED_TOTAL_EFFORT = 170–246 person-days**  
**CPM duration = 106–152 person-days**

## Critical path (recalculated)
`P3-S01 → P3-S05 → P3-S06 → P3-S07 → P3-S10 → P3-S11 → P3-S12 → P3-S13 → P3-S14 → P3-S15`  
Parallel after S01: `P3-S02` ∥ `P3-S03→S04` ∥ `P3-S05→…` (S08/S09 off critical path with float).
