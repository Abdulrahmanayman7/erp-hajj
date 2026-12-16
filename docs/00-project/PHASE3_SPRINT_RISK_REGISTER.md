# Phase 3 — Sprint-Linked Risk Register

| Risk ID | Risk | P | I | Sprint | Mitigation | Verification | Residual | Escalation |
|---|---|---|---|---|---|---|---|---|
| P3-RSK-01 | Shared contract instability | M | H | S01+ | Freeze contracts; single-writer | Design review | M | Contract churn mid-sprint |
| P3-RSK-02 | Cross-module coupling | M | H | S13 | Explicit read/write interfaces | Integration tests | M | Hidden writes found |
| P3-RSK-03 | Financial integrity failure | M | H | S03-S04 | SoD + immutable posts + links | FIN-AC tests | M | Double-count in UAT |
| P3-RSK-04 | Cross-tenant leakage | L | H | all | UsesTenantScope + attack tests | ISO-AC | L | Any 200 cross-tenant |
| P3-RSK-05 | OTP abuse | M | H | S08 | Rate limit + audit | NEG-AC | M | Provider delay |
| P3-RSK-06 | Offline data exposure | M | H | S05-S09 | Encrypt + revoke + wipe | OFF-AC | M | Device loss incident |
| P3-RSK-07 | Sync conflicts | M | M | S09 | Server authority policies | Conflict UAT | M | Silent overwrite |
| P3-RSK-08 | Emergency ack failure | M | H | S06 | Mandatory ack UX | SAFE-AC | M | False success UI |
| P3-RSK-09 | GPS freshness mislabel | M | H | S07/S10 | Labels; G4 gate | C2-AC | M | Live claimed wrongly |
| P3-RSK-10 | PWA browser limits | H | M | S08 | Document iOS/Android limits | Browser matrix | M | Install failures |
| P3-RSK-11 | Insufficient AI history | H | M | S11 | Data-sufficiency refusals | AI-AC02 | M | Invented forecasts |
| P3-RSK-12 | AI hallucination / injection | M | H | S12 | ACL retrieval + filters | AI-AC | M | Unauthorized data out |
| P3-RSK-13 | External provider delays | H | H | multi | Feature flags; fallbacks | Gate register | H | Release blocked items |
| P3-RSK-14 | Hostinger constraints | M | H | S14 | Perf budgets; query indexes | Perf tests | M | Peak season failure |
| P3-RSK-15 | Migration regressions | M | H | S15 | Additive migrations; rehearsal | Migration drill | M | Data loss |
| P3-RSK-16 | Parallel branch conflicts | M | M | all | p3/ naming; contract freeze | PR review | M | Divergent schemas |
| P3-RSK-17 | Scope creep | M | H | all | Frozen REQs; CR process | Planning validation | L | Silent expansions |
