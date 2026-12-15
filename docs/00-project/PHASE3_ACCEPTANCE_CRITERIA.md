# Phase 3 — Acceptance Criteria (Draft)

> Draft for scope freeze. Not a UAT execution record.  
> Implementation and production acceptance require later Owner authorization.

## Global gates

| ID | Criterion |
|---|---|
| G-AC01 | Tenant isolation tests pass for every new tenant-owned module (cross-tenant → 404) |
| G-AC02 | Season isolation enforced where seasonal |
| G-AC03 | Permissions deny-by-default; unauthorized → 403 |
| G-AC04 | Critical actions audited without secrets |
| G-AC05 | Arabic UI + RTL for user-facing surfaces |
| G-AC06 | No native mobile codebase introduced |
| G-AC07 | G4/G5 not claimed complete unless Phase 2 gates closed |
| G-AC08 | AI cannot autonomously execute banned actions (D098) |

## P3-M01 Configuration

| ID | Criterion |
|---|---|
| M01-AC01 | Published config versioned; rollback restores prior publish |
| M01-AC02 | Menu/service visibility cannot expose unauthorized routes |
| M01-AC03 | Protected fields/invariants cannot be disabled by config |
| M01-AC04 | Config publish audited |

## P3-M02 Finance

| ID | Criterion |
|---|---|
| M02-AC01 | Commitments/PO/invoice/payment trails prevent double-counting (automated tests) |
| M02-AC02 | Approved transactions cannot be silently edited/deleted; corrections audited |
| M02-AC03 | SoD enforced on payment/approval paths |
| M02-AC04 | BvA, P&L, cash flow, cost/pilgrim reports cite source postings |
| M02-AC05 | No live ZATCA/bank/tax filing features shipped under this scope |

## P3-M03 Emergency

| ID | Criterion |
|---|---|
| M03-AC01 | Incident register independent from complaints/risks with links |
| M03-AC02 | Five severities available; lifecycle to verified closure |
| M03-AC03 | SOS success UI only after server acknowledgment |
| M03-AC04 | Medical fields restricted to authorized roles |
| M03-AC05 | Critical decisions require authorized human action |

## P3-M04 Ops Room

| ID | Criterion |
|---|---|
| M04-AC01 | ResponseTeam entities with membership/skills/areas |
| M04-AC02 | Dispatch recommendation requires human approval |
| M04-AC03 | Incident SLA clocks recorded |
| M04-AC04 | Ops Room cannot mutate incident SoT except via defined Emergency interfaces |

## P3-M05 Pilgrim Portal

| ID | Criterion |
|---|---|
| M05-AC01 | Pilgrim cannot access staff routes or other pilgrims’ records |
| M05-AC02 | Auth via phone+OTP |
| M05-AC03 | Digital card + signed QR verify with minimal PII |
| M05-AC04 | Portal reads housing/transport/supervisor from SoT (no master duplication) |
| M05-AC05 | PWA installable on supported mobile browsers; limitations documented for iOS/Android |
| M05-AC06 | No Capacitor/Flutter/RN artifacts in repo |

## P3-M06 Offline

| ID | Criterion |
|---|---|
| M06-AC01 | Offline allowlist / online-only lists enforced in client+server |
| M06-AC02 | Offline records show pending until server accept |
| M06-AC03 | Offline SOS never shown as delivered |
| M06-AC04 | Sync idempotent; conflicts surfaced per policy |
| M06-AC05 | Local data cleared on logout/account switch |

## P3-M07 C2

| ID | Criterion |
|---|---|
| M07-AC01 | Modes available per D084 without duplicating SoT |
| M07-AC02 | Freshness / last-known / Live labels correct |
| M07-AC03 | Drill-down reaches authoritative modules |
| M07-AC04 | DEMO/simulated GPS never labeled Live |

## P3-M08 AI

| ID | Criterion |
|---|---|
| M08-AC01 | Recommendations explainable with sources + confidence |
| M08-AC02 | Insufficient data → explicit limitation (no invented forecast) |
| M08-AC03 | Every AI data access respects ACL/tenant/season |
| M08-AC04 | No autonomous banned actions |
| M08-AC05 | Paid provider not enabled without separate authorization |

## S00.3 refinements — negative paths, isolation, safety, finance, offline, AI

| ID | Criterion | Covers gaps |
|---|---|---|
| ISO-AC01 | Cross-tenant access to any new Phase 3 tenant-owned resource returns **404** (automated test required at implementation) | Tenant isolation |
| ISO-AC02 | Cross-season access blocked or scoped per SeasonGuard rules for seasonal Phase 3 records | Season isolation |
| ISO-AC03 | Unauthorized role receives **403** on protected Phase 3 actions (including pilgrim vs staff boundaries) | Authorization negative path |
| SAFE-AC01 | SOS UI states distinguish queued / sent / **acked**; success only after server acknowledgment (online and offline) | Emergency safety |
| SAFE-AC02 | Medical fields inaccessible to unauthorized roles; access audited | Medical privacy |
| SAFE-AC03 | Critical emergency decision actions require authorized human actor (no AI/automation bypass) | Human control |
| FIN-AC01 | Attempted double-posting of same commitment/PO/invoice/payment is rejected with auditable reason | Financial integrity |
| FIN-AC02 | Approved financial transaction cannot be silently edited/deleted; void/correct path audited | Financial integrity |
| FIN-AC03 | Payment approval violates SoD matrix → rejected | Separation of duties |
| OFF-AC01 | Online-only operation attempted while offline remains blocked or queued only if allowlisted; never silently applied as authoritative | Offline failure |
| OFF-AC02 | Sync conflict surfaces to user/operator per policy; no silent overwrite of authoritative server state | Offline failure |
| OFF-AC03 | Device logout/account switch wipes local encrypted stores for that principal | Offline privacy |
| AI-AC01 | AI tool invocation without required permission fails closed | AI privacy/authz |
| AI-AC02 | External model call with sensitive payload blocked when egress policy forbids | AI privacy |
| AI-AC03 | Model evaluation gate documented before production enablement of predictive features | AI evaluation |
| NEG-AC01 | Invalid OTP / expired QR / revoked offline card rejected with stable error codes | Negative path |
| NEG-AC02 | Incident closure without required evidence checklist rejected | Negative path |

## Coverage statement (documentation-level)

Requirement→AC mapping: [PHASE3_REQUIREMENT_ACCEPTANCE_MAP.md](PHASE3_REQUIREMENT_ACCEPTANCE_MAP.md).  
**Does not claim** that implementation automated tests have been executed or passed.
