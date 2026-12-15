# Phase 3 — Technical Design Approval (Conditional)

> **Status:** CONDITIONAL APPROVAL recorded  
> **Date:** 2026-12-16  
> **Workspace:** `D:\erp-hajj-phase3` · branch `docs/phase3-s00-scope-freeze`  
> **Scope freeze:** `f5b84e45c0b73865c1bd2b5ada43db495cc45fe2`  
> **Develop baseline:** `013a4c4beff58b5e3cedfe3a848713f18294aa6f`  
> **Implementation:** **NOT AUTHORIZED**

## Explicit Owner authorization

Owner stated (binding for S00.5):

> أعتمد التصميم الهندسي S00.4 اعتمادًا مشروطًا باستكمال التفاصيل الهندسية المؤجلة قبل تنفيذ السبرينتات المعنية، وأصرح بتوثيقه في Commit محلي مستقل وبدء S00.5 — Sprint Planning بالكامل، دون Push أو تنفيذ برمجي

Authorized: conditional design approval recording · one local design documentation commit · complete sprint planning · docs-level refinements · read-only inspection · WBS/estimation.  
**Not** authorized: application implementation · DB changes · migrations · dependency install · external activation · extra commits beyond the design commit · push · merge · production · automatic S01.

## Approved architecture baseline

| Element | Approval |
|---|---|
| Modular monolith (Laravel 12 / Vue 3 / MySQL) | APPROVED |
| Eight module boundaries (M01–M08) | APPROVED |
| Shared contracts (authz, events, offline, notifications) | APPROVED as design baseline |
| PWA-only pilgrim portal (same ERP app) | APPROVED (frozen decision) |
| Operational finance (not statutory GL) | APPROVED |
| Emergency owns incidents; Ops owns dispatch | APPROVED |
| AI non-autonomous / no paid provider activation | APPROVED |
| Design inventory (51 tables / 81 APIs / 51 routes / 12 events) | APPROVED as engineering inventory (may refine) |

## Conditional status

`OWNER_TECHNICAL_DESIGN_APPROVAL = CONDITIONAL`

Condition (mandatory):

1. Deferred engineering details in [PHASE3_DEFERRED_DESIGN_REGISTER.md](PHASE3_DEFERRED_DESIGN_REGISTER.md) must be completed **before** implementation of the sprints they block.
2. Full per-column database specifications and complete API request/response schemas are **pre-implementation gates** for their owning work packages — not optional polish after coding starts.
3. Shared contracts required by multiple modules must be finalized before dependent module implementation.
4. Conditional approval ≠ unconditional implementation readiness ≠ production authorization.

## Deferred engineering details (summary)

See full register. Categories include: per-column DDL · FKs/uniques/indexes · tenant/season constraints · financial precision/concurrency · API schemas/validation/errors · idempotency · permission resource scope · offline envelopes · state invariants · event payloads · cross-module consistency.

## Post-approval change control

- Product scope (92 decisions / 208 REQs / 63 ACs) remains frozen.
- Technical refinements that change engineering inventory are allowed when justified and documented.
- Changes affecting approved behavior, legal/security/cost, or architecture boundaries require Owner decision packages.
- Do not silently expand frozen scope.

## Related

- [PHASE3_SCOPE_FREEZE_APPROVED.md](PHASE3_SCOPE_FREEZE_APPROVED.md)
- [PHASE3_DESIGN_VALIDATION.md](PHASE3_DESIGN_VALIDATION.md)
- [phase3-design/ADR-CANDIDATES.md](phase3-design/ADR-CANDIDATES.md)
