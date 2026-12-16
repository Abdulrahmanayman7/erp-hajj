# Phase 3 — Critical Path (Recalculated)

> Method: CPM on corrected dependency graph. Durations = documented effort ranges (person-days).  
> Single workstream assumption for ES/EF unless noted. External waiting **excluded**.

## Effort inputs (pd)

| Sprint | Min | Max |
|---|---|---|
| P3-S01 | 8 | 12 |
| P3-S02 | 12 | 18 |
| P3-S03 | 14 | 20 |
| P3-S04 | 12 | 18 |
| P3-S05 | 12 | 16 |
| P3-S06 | 14 | 20 |
| P3-S07 | 12 | 18 |
| P3-S08 | 16 | 24 |
| P3-S09 | 10 | 14 |
| P3-S10 | 12 | 18 |
| P3-S11 | 10 | 14 |
| P3-S12 | 10 | 14 |
| P3-S13 | 10 | 14 |
| P3-S14 | 8 | 12 |
| P3-S15 | 10 | 14 |

## Forward / backward pass (minimum estimates)

| Sprint | ES | EF | LS | LF | Total float |
|---|---|---|---|---|---|
| S01 | 0 | 8 | 0 | 8 | **0** |
| S02 | 8 | 20 | 66 | 78 | 58 |
| S03 | 8 | 22 | 20 | 34 | 12 |
| S04 | 22 | 34 | 34 | 46 | 12 |
| S05 | 8 | 20 | 8 | 20 | **0** |
| S06 | 20 | 34 | 20 | 34 | **0** |
| S07 | 34 | 46 | 34 | 46 | **0** |
| S08 | 34 | 50 | 52 | 68 | 18 |
| S09 | 50 | 60 | 68 | 78 | 18 |
| S10 | 46 | 58 | 46 | 58 | **0** |
| S11 | 58 | 68 | 58 | 68 | **0** |
| S12 | 68 | 78 | 68 | 78 | **0** |
| S13 | 78 | 88 | 78 | 88 | **0** |
| S14 | 88 | 96 | 88 | 96 | **0** |
| S15 | 96 | 106 | 96 | 106 | **0** |

**Critical path (min):** `S01 → S05 → S06 → S07 → S10 → S11 → S12 → S13 → S14 → S15`  
**Project duration (min, sequential/CPM):** **106 person-days**

Note: S10 also waits on S04 (EF 34) but S07 EF 46 dominates → finance path has float.

## Critical path (maximum estimates)

| Metric | Value |
|---|---|
| Critical path | Same sprint sequence |
| Duration | **152 person-days** (`12+16+20+18+18+14+14+14+12+14`) |

## Parallel near-critical (pilgrim/offline)

`S01 → S05 → S06 → S08 → S09` ends EF=60 (min) / 86 (max); joins S13 with float until AI path completes.

## Scenarios

### Sequential (1 workstream)
Wall-clock ≈ sum of all sprint efforts if serialized beyond CPM: **170–246 pd** total work; CPM-constrained completion **106–152 pd** if idle avoided on float only when work available.

### Two workstreams
After S01: Stream A = S05→S06→(S07∥S08)→… ; Stream B = S03→S04 then joins S10.  
Wall-clock ≈ **critical path 106–152 pd** (dependency-bound). Capacity helps float work (S02, S08/S09) but does not shorten critical AI/C2 path unless second stream takes S03/S04 in parallel with S05/S06 (already assumed in CPM ES).

### Four workstreams
Fan-out after S01 is effectively **three** independent mandatory streams (S02, S03, S05). A fourth stream has no independent mandatory Phase 3 sprint to start in parallel without splitting a module (not recommended). **Four-stream: not fully feasible** under current boundaries; treat as 3-stream max parallel start.

## vs non-binding 8-week target
8 weeks ≈ 40 pd single-stream ≠ 106–152 pd critical path. Target remains non-binding; **scope not reduced**.

## External waiting (excluded from effort)
OTP/SMS provider · Web Push · G4/G5 · U03 · AI provider selection · Phase 2 Owner acceptance · human security review · production authorization.
