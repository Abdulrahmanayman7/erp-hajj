# Phase 3 — Definition of Ready (Mandatory)

No implementation sprint begins unless applicable conditions are satisfied.

| Condition | Classification pattern |
|---|---|
| Approved sprint scope | READY / PENDING |
| Frozen requirement references listed | READY / PENDING |
| Verified implementation baseline (develop SHA) | READY / PENDING |
| Prerequisite sprints accepted/merged as required | READY / PENDING_DEPENDENCY / BLOCKED |
| Per-column DB specs for sprint tables | READY / PENDING_DESIGN |
| Constraints + indexes finalized | READY / PENDING_DESIGN |
| API request/response schemas finalized | READY / PENDING_DESIGN |
| Permission matrix for sprint actions | READY / PENDING_DESIGN |
| State transitions finalized | READY / PENDING_DESIGN / N/A |
| Shared event contracts needed by sprint | READY / PENDING_DESIGN |
| Offline behavior for sprint ops | READY / PENDING_DESIGN / N/A |
| Security controls identified | READY / PENDING |
| Acceptance test scenarios written | READY / PENDING |
| Migration/rollback strategy | READY / PENDING_DESIGN / N/A |
| External deps available or explicitly deferred | READY / PENDING_DEPENDENCY / BLOCKED |
| Explicit Owner implementation authorization | BLOCKED until Owner act |

**Rule:** High-level design existence alone does **not** make a future sprint READY.
