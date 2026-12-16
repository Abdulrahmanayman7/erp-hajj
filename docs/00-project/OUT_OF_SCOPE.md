# Out of Scope

> **Status:** Approved (amended 2026-10-29 for Full Phase 2 product scope; amended 2026-12-15 for Phase 3 owner packages — design prep only)
> **Last updated:** 2026-12-15
> **Related:** [ADR-0020](../10-decisions/ADR-0020-FULL-PHASE2-OPERATIONAL-SCOPE.md) · [PHASE2_SCOPE_RECONCILIATION.md](PHASE2_SCOPE_RECONCILIATION.md) · [CHANGE_REQUEST_PHASE2_FOUNDATION.md](CHANGE_REQUEST_PHASE2_FOUNDATION.md) · [CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md](CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md)

## Purpose

List what is explicitly **not** part of:

1. The original **MVP** (21 modules), and
2. **Phase 3 / deferred** platform vision (not in Full Phase 2 product scope).

Do not implement, partially build, or design-for items in the Phase 3 list during MVP or Phase 2 without a new approved Change Request.

This file preserves **delivery history**. It is not rewritten as if the 2026-10-04 Foundation-only Phase 2 never existed.

## Historical note — Original Foundation Delivery Scope (2026-10-04)

On 2026-10-04, [CHANGE_REQUEST_PHASE2_FOUNDATION.md](CHANGE_REQUEST_PHASE2_FOUNDATION.md) and [ADR-0017](../10-decisions/ADR-0017-SEASON-PILGRIM-AND-PHASE2-BOUNDED-CONTEXTS.md) approved a **narrow Phase 2 delivery slice**: Season/Pilgrim foundation, Transportation & fleet, Accommodation & camps only. At that time, procurement, complaints, advanced projects, full seasonal cloning, advanced KPIs, GPS, finance, pilgrim apps, and related items were correctly listed as **outside that delivery scope**.

That historical delivery boundary remains true as a **record of what the Foundation CR authorized**. It is superseded **for product-phase membership** by ADR-0020 (below), not deleted.

## Full Approved Phase 2 Product Scope (2026-10-29)

[ADR-0020](../10-decisions/ADR-0020-FULL-PHASE2-OPERATIONAL-SCOPE.md) adopts **Full Phase 2 Operational Scope**: Foundation + Workflow **S01–S12** (transport, accommodation, suppliers/procurement, seasonal projects, risks/complaints, seasonal templates, KPIs, executive dashboard, integration tests, UAT).

Items below that now sit **inside** that product scope are **not** “out of Phase 2” anymore. They are typically **NOT_STARTED** and still require module design + engineering change control before code. See [PHASE2_SCOPE_MATRIX.md](PHASE2_SCOPE_MATRIX.md). Inclusion ≠ implementation.

**Still not rewritten:** [MVP_SCOPE.md](MVP_SCOPE.md) (21 modules).

## Phase 3 / Future Scope (not in the MVP; not in Full Phase 2 product scope)

> **Amendment 2026-12-15 / freeze 2026-12-16:** Owner packages 01–10 and **final Scope Freeze** approve Phase 3 product scope for documentation and technical design — [PHASE3_SCOPE_FREEZE_APPROVED.md](PHASE3_SCOPE_FREEZE_APPROVED.md).  
> Items in Phase 3 product direction must still **not be implemented** until a separate implementation authorization. See [PHASE3_SCOPE_MATRIX.md](PHASE3_SCOPE_MATRIX.md).

### Mobile and external users

- **Native** Android / iOS applications, Capacitor, Flutter, React Native, and store publishing — **remain out** (Owner package 06: Pilgrim Portal is a **PWA inside the existing web stack**)
- Pilgrim Portal / PWA / pilgrim QR / SOS — **Phase 3 product direction** (design prep only; not Phase 2; not implemented by this amendment)
- Phase 2 may hold **staff-facing** pilgrim **records** and workflows (unchanged)

### Operations domains

- **Full statutory** financial accounting / tax filings / live bank / live ZATCA — **remain out**
- **Operational** financial management (Owner package 03) — **Phase 3 product direction** (not implemented yet)
- Emergency / crisis suite, Operations Room, Command & Control extensions — **Phase 3 product direction** (not implemented yet; risks/complaints remain Phase 2 registers)
- Smart GPS wristbands — remain out
- Health monitoring platforms — remain out (medical fields inside emergencies are tightly ACL’d if built later)

### Intelligence and integrations

- AI / predictive analytics / decision support — **Phase 3 product direction** (package 09); paid providers need separate authorization; no autonomous critical actions
- Ministry of Hajj / other **live** government integrations — **remain out** until a later CR (prepare-only per package 01)

### Platform capabilities

- Shared offline/sync capability (staff + pilgrim allowlists) — **Phase 3 product direction** (package 07); not assumed implemented
- **Bounded** dynamic configuration / forms / custom fields (package 02) — **Phase 3 product direction**; **unrestricted** low-code / executable builders / full dynamic module builders — **remain out**
- Knowledge management — remain out
- Policies and procedures module (standalone advanced platform product) — remain out

### GPS and live tracking (special case — not “done”, not silently in S10)

- Present in the original functional vision.
- **Not implemented** (audit snapshot 2026-10-29).
- May support executive dashboard **maps/live views only after** an explicit integration decision (data source, tenancy, privacy, failure modes).
- Until then: **dependency-blocked / not Live**. No vendor or API is invented here.
- Not part of ADR-0018 Transportation acceptance.

## Inside Full Phase 2 product scope but not started (do not treat as Out of Scope)

The following were historically listed as outside the **Foundation delivery** Phase 2. Under ADR-0020 they are **in product scope**, awaiting design/engineering authorization:

| Theme | Workflow | Note |
|---|---|---|
| Suppliers & purchase requests | S04 | **FINAL FUNCTIONAL CLOSURE — OWNER GRANTED (2026-11-02)** — [S04-FINAL-FUNCTIONAL-CLOSURE-2026-11-02.md](../10-decisions/S04-FINAL-FUNCTIONAL-CLOSURE-2026-11-02.md); residual follow-ups preserved (`fr_count=2`; MariaDB 1213 3/112); commit/push/merge/deploy **NOT AUTHORIZED** by closure |
| Procurement cycle (RFQ / PO / receive) | S05 | **Implemented + Merged**; acceptance package **READY_FOR_OWNER_REVIEW** — [S05_ACCEPTANCE_STATUS.md](S05_ACCEPTANCE_STATUS.md); Owner final act **PENDING_APPROVAL** |
| Seasonal projects & advanced tasking | S06 | **Implemented + Merged** (PR #45); package **READY_FOR_OWNER_REVIEW** — [S06_ACCEPTANCE_STATUS.md](S06_ACCEPTANCE_STATUS.md); prior FUNCTIONALLY_ACCEPTED / TECHNICAL_VALIDATION_DEFERRED; Owner COMPLETE **PENDING_APPROVAL** |
| Risks & complaints | S07 | **Implemented + Merged** (PR #44); package **READY_FOR_OWNER_REVIEW** — [S07_ACCEPTANCE_STATUS.md](S07_ACCEPTANCE_STATUS.md); Owner final act **PENDING_APPROVAL** |
| Seasonal templates (safe reference copy only) | S08 | **OWNER_ACCEPTED / NOT_MERGED / NOT_DEPLOYED** (Owner 2026-11-08) on `feature/s08-seasonal-templates` @ `707ca33` ([20-seasonal-templates](../09-modules/20-seasonal-templates/); [S08-OWNER-ACCEPTANCE-2026-11-08.md](../10-decisions/S08-OWNER-ACCEPTANCE-2026-11-08.md)); unsafe pilgrim/ops cloning remains forbidden |
| Operational KPI engine (Phase 2 formulas) | S09 | **Phase 1 MERGED** (PR #47 @ `95ded77`); MVP dashboard counts remain ≠ Phase 2 KPIs; GPS/S10 code/cache still out of S09; GitHub security Approve **NOT_RECORDED** |
| Executive operations dashboard widgets | S10 | **PRODUCT_DECISIONS_APPROVED** (S10-D01…D06) · **IMPLEMENTATION_NOT_STARTED**; full scope includes GPS product-wise but GPS integration does **not** already exist; maps/live remain gated on real source; coding authorization still outstanding |

## Rules

- Phase 3 **implementation** requires the Phase 3 CR **plus** a separate Owner implementation authorization after scope freeze/design approval. Design-prep docs are authorized by [CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md](CHANGE_REQUEST_PHASE3_INTELLIGENCE_AND_CONTROL.md).
- Never describe Phase 3 items as part of the current MVP or as **delivered** Phase 2.
- Never describe S04–S10 as implemented merely because they are in product scope.
- The API must not be shaped speculatively around Phase 3 features **in application code** until implementation is authorized; design docs may propose contracts.
- Phase 2 module docs must not invent GPS vendors, finance ledgers, or pilgrim-app contracts.
- Moving work into the MVP requires updating [MVP_SCOPE.md](MVP_SCOPE.md).
- G4/G5 remain Phase 2 carryover and must not be relocated into Phase 3 ownership.
