# Phase 3 — Implementation Waves (S00.2 Draft)

> **Planning only — not an approved sprint plan or delivery commitment.**  
> P3-D100: eight-week historical target is a planning reference only.  
> **Implementation not authorized.**

## Pre-code gates

1. Scope freeze Owner acceptance  
2. Technical design ADRs (including shared offline contracts, sync interfaces, auth boundaries, event semantics)  
3. **Separate** implementation authorization  

## Revised waves (Owner-proposed sequence)

| Wave | Focus | Notes |
|---|---|---|
| **W0** | Governance, scope freeze, technical design | Includes shared offline/sync/auth/event contracts design |
| **W1** | Dynamic Configuration (P3-M01) | Bounded config platform |
| **W2** | Financial Management (P3-M02) + shared Offline Foundation (parallel where feasible) | Offline foundation = contracts + spike, not full portal offline |
| **W3** | Emergency (P3-M03) + Operations Room (P3-M04) | Incident SoT vs dispatch SoT |
| **W4** | Pilgrim Portal PWA (P3-M05) + full Offline Integration (P3-M06) | Depends on W0 contracts + SoT read models + SOS |
| **W5** | Command & Control Center (P3-M07) | Extends Executive Dashboard; Live gated on G4 |
| **W6** | AI & Decision Support (P3-M08) | Data-quality gated |
| **W7** | Cross-module integration, security, performance, UAT, release readiness | Not a scope cut — hardening/release |

## Dependency graph

```text
W0 (scope+design+shared offline/auth/events)
 ├─► W1 Config
 ├─► W2 Finance ∥ Offline foundation spike
 │     └─► feeds W6 AI finance inputs
 ├─► W3 Emergency + OpsRoom
 │     ├─► W4 Portal + full Offline (SOS, read models)
 │     └─► W5 C2 (incident/team layers)
 └─► W6 AI (after sufficient W2/W3/W5 data)
All ──► W7 integration/security/perf/UAT/release
Phase2 G4/G5/U03/security Approves ── feature-specific gates (parallel)
```

## Critical path (planning)

`W0 → W3 → W4 → W7` with `W2` on a parallel long path into `W6/W7`, and `W5` after incident/GPS readiness.

**Design-before-build:** shared offline contracts, sync interfaces, pilgrim auth boundaries, and integration event semantics **should be designed in W0** before dependent module implementation.

## Parallel opportunities

- W1 alongside early W2 design  
- Offline foundation spike alongside Finance  
- Carryover verification (D101–D108) parallel to all prep waves  
- G4 vendor onboarding parallel to W5 Live claims  

## Feature-specific / external / security gates

| Gate | Class | Affects |
|---|---|---|
| G4 Live GPS | FEATURE_SPECIFIC_BLOCKER / EXTERNAL_BLOCKER | Live C2 / live team location claims |
| G5 retention | FEATURE_SPECIFIC_BLOCKER / EXTERNAL_BLOCKER | GPS history features |
| U03 SLA activation | RELEASE_GATE | Complaint SLA-on claims |
| Independent security Approves | SECURITY_GATE | Prod enable of Finance/Emergency/Portal/AI |
| OTP/SMS vendor | EXTERNAL_BLOCKER | Pilgrim auth / some fallbacks |
| Paid AI provider | EXTERNAL_BLOCKER | Conversational LLM only |
| Production authorization | RELEASE_GATE | Any production deploy |

## Eight-week assessment

**Not supportable as a commitment** for complete approved scope across W0–W7. Re-estimate after W0 design sizing.
