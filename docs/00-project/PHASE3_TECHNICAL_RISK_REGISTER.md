# Phase 3 — Technical Risk Register (S00.4)

| ID | Risk | Severity | Mitigation |
|---|---|---|---|
| R1 | Pilgrim SW scope conflicts with staff SW | High | ADR-P3-006 isolation |
| R2 | Finance double-counting with project budgets | High | Explicit link rules + tests |
| R3 | SOS false success UX | Critical | Ack-gated states |
| R4 | OTP/SMS vendor delay | High | Design fallbacks; EXTERNAL gate |
| R5 | Live map expectations vs G4 blocked | Medium | Label last-known; G4 parallel |
| R6 | AI egress / cost overrun | High | Provider abstraction off-by-default |
| R7 | Hostinger resource limits | Medium | Perf design; measure before go-live |
| R8 | Offline storage eviction | Medium | Document + re-download UX |
