# Phase 3 — Sprint Dependency Graph (Corrected)

> Recalculated in S00.5 final closure. Acyclic. Classifications below.

## Corrected graph

```
P3-S01 Shared Foundation
 ├─ P3-S02 Dynamic Configuration ─────────────────────────────┐
 ├─ P3-S03 Financial Core → P3-S04 Financial Ops ──┐          │
 └─ P3-S05 Offline Foundation                       │          │
      └─ P3-S06 Emergency                            │          │
           ├─ P3-S07 Operations Room ──┐             │          │
           │                            ├─ P3-S10 C2 → P3-S11 → P3-S12 ┐
           │                            │   (also needs S04)            │
           └─ P3-S08 Pilgrim Portal     │                               │
                └─ P3-S09 Offline Integration ──────────────────────────┤
                                                                        ├─ P3-S13 → P3-S14 → P3-S15
                    S02 (integration) ──────────────────────────────────┘
```

## Dependency classifications

| From → To | Class | Rationale |
|---|---|---|
| S01 → S02,S03,S05 | Mandatory technical | Shared events/idempotency/flags/authz conventions |
| S03 → S04 | Mandatory technical | Finance core before ops/reports |
| S05 → S06 | Mandatory technical | Offline envelopes needed for SOS draft/queue design alignment |
| S06 → S07 | Mandatory technical | Ops consumes Emergency incident SoT |
| S06 → S08 | Mandatory technical | Pilgrim SOS requires Emergency ack contracts |
| S05 → S08 | Mandatory technical | Pilgrim offline reads/writes use offline foundation |
| S05,S06,S08 → S09 | Mandatory technical | Offline integration wires EMG+PIL ops |
| S04 → S10 | Mandatory technical | C2 financial mode needs finance reports SoT |
| S07 → S10 | Mandatory technical | C2 ops/crisis views need Ops readiness/dispatch |
| S10 → S11 → S12 | Mandatory technical | Deterministic analytics before assistant |
| S02 → S13 | Integration | Full config surfaces verified in cross-module UAT |
| S09 → S13 | Integration | Offline+portal+emergency joint scenarios |
| S10 → S13 | Integration | C2 aggregates must match source modules |
| S12 → S13 | Integration | AI review flows in end-to-end pack |
| S13 → S14 → S15 | Acceptance / hardening | Verification gates (not first security work) |

## Explicit non-dependencies (corrected)

| Claim removed | Why |
|---|---|
| S02 required before S03–S08 | Config enhances UX; modules ship with protected defaults until published config exists. **Soft** only. |
| S07 required before S08 | Pilgrim Portal does not need Ops dispatch; SOS owned by Emergency. |
| S09 required before S10 | C2 reads online SoT (Finance/Emergency/Ops); offline integration is not a C2 data prerequisite. |
| S08/S09 required before S10 | Pilgrim counts optional via Emergency SoT; portal not mandatory for C2 MVP views. |

## External dependencies (not graph edges)

OTP/SMS · Web Push · G4/G5 · U03 · AI provider · Phase 2 Owner acceptance · security review · production auth.

## Resource constraints

Single- vs multi-stream capacity is **not** a technical dependency. See critical path scenarios.

## Acyclic validation

**DEPENDENCY_GRAPH_VALIDATED = YES** (no cycles; edges only forward by sprint id / domain layering).
