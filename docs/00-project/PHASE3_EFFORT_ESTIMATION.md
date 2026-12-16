# Phase 3 — Effort Estimation (Updated with CPM)

> Person-days (pd) = engineering effort. External waiting excluded. Confidence: Medium.

## Per-sprint ranges (unchanged totals)

| Sprint | Total range | Notes |
|---|---|---|
| P3-S01 | 8–12 | Validated with finalized design |
| P3-S02 | 12–18 | |
| P3-S03 | 14–20 | |
| P3-S04 | 12–18 | |
| P3-S05 | 12–16 | |
| P3-S06 | 14–20 | |
| P3-S07 | 12–18 | |
| P3-S08 | 16–24 | |
| P3-S09 | 10–14 | |
| P3-S10 | 12–18 | |
| P3-S11 | 10–14 | |
| P3-S12 | 10–14 | |
| P3-S13 | 10–14 | |
| P3-S14 | 8–12 | |
| P3-S15 | 10–14 | |

**ESTIMATED_TOTAL_EFFORT = 170–246 person-days** (sum of sprint ranges)

## Dependency-constrained duration (CPM)

| Scenario | Duration |
|---|---|
| Critical path min | **106 pd** |
| Critical path max | **152 pd** |
| Sequential dump of all work | 170–246 pd |
| Two workstreams | ≈ **106–152 pd** wall-clock (CPM-bound); helps float (S02, S08/S09) |
| Four workstreams | **Not fully feasible** — max useful parallel start after S01 is **3** streams (S02 ∥ S03 ∥ S05) |

## vs 8-week target

Non-binding 8 weeks ≈ 40 pd single-stream. Critical path alone is 106–152 pd. **Do not cut approved scope.**
