# S12 — Outstanding Carryover Register

> **Package date:** 2026-11-11 (refresh 2026-11-16 post-#64 merge)  
> **Production:** **NOT_AUTHORIZED**  
> Carryovers remain Phase 2 obligations unless a later Owner/CR decision says otherwise.  
> **G4/G5 must not be relocated to Phase 3.**

| ID | Item | Category | Status | Notes |
|---|---|---|---|---|
| C-S05 | S05 Owner paperwork / acceptance certificate | Owner | **READY_FOR_OWNER_REVIEW** / **PENDING_APPROVAL** | Package: [S05_ACCEPTANCE_STATUS.md](S05_ACCEPTANCE_STATUS.md) + decision packet; Live Browser UAT **PASS** — [REPORT](../audits/s05-s06-s07-browser-uat/REPORT.md); Owner act not recorded |
| C-S06 | S06 final Owner acceptance | Owner | **READY_FOR_OWNER_REVIEW** / **PENDING_APPROVAL** | Package: [S06_ACCEPTANCE_STATUS.md](S06_ACCEPTANCE_STATUS.md); prior FUNCTIONALLY_ACCEPTED / TECHNICAL_VALIDATION_DEFERRED; Live Browser UAT **PASS** |
| C-S07 | S07 final Owner acceptance | Owner | **READY_FOR_OWNER_REVIEW** / **PENDING_APPROVAL** | Package: [S07_ACCEPTANCE_STATUS.md](S07_ACCEPTANCE_STATUS.md); Live Browser UAT **PASS**; merge ≠ acceptance |
| C-S08 | S08 documentation reconciliation | Docs | **RESOLVED in S12 docs** (merge evidence) | Status now `OWNER_ACCEPTED / MERGED / NOT_DEPLOYED`; deploy still **not** authorized |
| C-S09 | S09 independent security Approve | Security | **PENDING** | Evidence pack on develop via #64 — [S09_SECURITY_REVIEW_EVIDENCE.md](../09-modules/22-operational-kpis/S09_SECURITY_REVIEW_EVIDENCE.md); GitHub Approve not recorded |
| C-S10-SEC | S10 human security review #52–#55 + #64 | Security | **PENDING** | #64 code MERGED (`23412db`); packet — [S10_SECURITY_REVIEW_PACKET_2026-11-15.md](../09-modules/23-executive-dashboard/S10_SECURITY_REVIEW_PACKET_2026-11-15.md); human Approve not recorded |
| C-S10-UAT | S10 Browser UAT | UAT | Covered by Phase 2 Live UAT **PASS** 2026-11-14 (shell) | Not production auth |
| C-S11-LIVE-UAT | S11 live Browser UAT | UAT | Covered by Phase 2 Live UAT **PASS** 2026-11-14 (shell) | Not production auth |
| C-S11-OWNER | S11 Owner administrative closure | Owner | **APPROVED** (2026-11-14) | `CLOSED_WITH_CARRYOVER`; production / Phase 2 final acceptance not granted |
| C-S12-LIVE-UAT | S12 live operational Browser UAT | UAT | **PASS** 2026-11-14 | Attested `erp_hajj_phase2_uat`; [PHASE2_LIVE_UAT_ATTEMPT_2026-11-14.md](PHASE2_LIVE_UAT_ATTEMPT_2026-11-14.md) — production still **NOT_AUTHORIZED** |
| C-S12-OWNER | S12 / Phase 2 handoff Owner acceptance | Owner | **PENDING** | |
| C-G4 | Live GPS provider (G4_LIVE) | Product | **BLOCKED** | Hub + G4 readiness prep MERGED (#66); live vendor still absent — [PHASE2_G4_G5_U03_STATUS.md](PHASE2_G4_G5_U03_STATUS.md) |
| C-G5 | GPS history + legal retention | Product | **BLOCKED** | Contracts + unbound writer; legal policy required — [G5_RETENTION_POLICY_CONTRACT.md](../09-modules/23-executive-dashboard/G5_RETENTION_POLICY_CONTRACT.md) |
| C-U03 | Production SLA authorization | Product/Ops | **BLOCKED** | Runbook only; activation unset — [PHASE2_G4_G5_U03_STATUS.md](PHASE2_G4_G5_U03_STATUS.md) |
| C-S04-RES | S04 residual follow-ups | Engineering | Open | Preserved from S04 closure |
| C-MVP-UAT | MVP interactive browser UAT / production deploy | MVP track | Pending in ROADMAP | Distinct from Phase 2 Workflow |

## Phase 3

Phase 3 product direction is Owner-approved for **documentation/design preparation** (2026-12-15) — see [PHASE3_OWNER_APPROVAL.md](PHASE3_OWNER_APPROVAL.md) and [PHASE3_CARRYOVER_REGISTER.md](PHASE3_CARRYOVER_REGISTER.md).  
Phase 3 is **not** a substitute for closing the Phase 2 carryovers above. **G4/G5 must not be relocated to Phase 3.** Implementation remains unauthorized.

## PR sequencing note

PR #64 is **MERGED** into `develop` (`23412db`). PR #65 is docs/handoff + S05–S07 Live UAT evidence — must not overwrite #64 GPS/security code. This register was re-synced on #65 after the #64 merge.
