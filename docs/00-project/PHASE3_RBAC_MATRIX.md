# Phase 3 — RBAC Matrix (S00.4)

> Map functional personas to EXTENDED `module.action` permissions. Prefer existing role mechanism — do not assume new global roles are mandatory.

## Personas → capability groups

| Persona | Typical capability groups |
|---|---|
| Owner / Exec | c2.*, finance.reports.view, intel.view, emergencies.view |
| Season manager | config.*, opsroom.*, emergencies.manage, c2.view |
| Finance clerk | finance.*.create/view (no approve) |
| Finance approver | finance.*.approve (SoD vs creator) |
| Emergency officer | emergencies.* |
| Medical role | emergencies.medical.view |
| Ops dispatcher | opsroom.dispatch, opsroom.teams.view |
| Response team member | opsroom.field |
| Field supervisor | limited emergencies.create, opsroom.field |
| Pilgrim | pilgrim.session scoped self only |
| System admin | config.publish + tenant settings (still no tenant bypass) |

## Sample permission identifiers (EXTEND catalog)

`config.view|manage|publish` · `finance.accounts.view` · `finance.commitments.create` · `finance.payments.approve` · `finance.reports.view` · `emergencies.incidents.view|create|manage` · `emergencies.sos.create|ack` · `emergencies.medical.view` · `opsroom.teams.view|manage` · `opsroom.dispatch` · `opsroom.field` · `c2.view` · `c2.map.view` · `intel.view|review|assistant` · pilgrim routes session-gated.

## Hard rules

- Cross-tenant denial (404).  
- Cross-season denial where seasonal.  
- SoD: payment creator ≠ sole approver.  
- Medical field-level restriction.  
- Pilgrim cannot access staff routes or other pilgrims.
