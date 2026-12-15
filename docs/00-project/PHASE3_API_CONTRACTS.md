# Phase 3 — API Contracts (S00.4 Documentation)

> Follow existing envelope + Form Request + Resource patterns under `/api/v1`. **Not implemented.**  
> Auth: staff Sanctum **or** pilgrim session as specified. Tenant from authenticated principal only.

## Common rules

- Validation via Form Requests; 422 envelope.
- Cross-tenant → 404; unauthorized → 403; lifecycle blocks → 403 + stable codes.
- `Idempotency-Key` required on SOS, payments, sync push items, dispatch create.
- Correlation ID middleware unchanged; audited on critical mutations.

## Endpoint register

| Method | Route | Module | Purpose | Permission |
|---|---|---|---|---|
| GET | `/api/v1/config/namespaces` | M01 | List namespaces | `config.view` |
| GET | `/api/v1/config/versions` | M01 | List versions | `config.view` |
| POST | `/api/v1/config/versions` | M01 | Create draft version | `config.draft` |
| PUT | `/api/v1/config/versions/{id}` | M01 | Update draft | `config.draft` |
| POST | `/api/v1/config/versions/{id}/preview` | M01 | Mark preview | `config.draft` |
| POST | `/api/v1/config/versions/{id}/publish` | M01 | Publish | `config.publish` |
| POST | `/api/v1/config/versions/{id}/rollback` | M01 | Rollback | `config.rollback` |
| GET | `/api/v1/config/catalog` | M01 | Service catalog | `config.view` |
| GET | `/api/v1/config/menus` | M01 | Effective menus | `config.view` |
| GET | `/api/v1/config/forms/{key}` | M01 | Form definition | `config.view` |
| GET | `/api/v1/finance/accounts` | M02 | CoA list | `finance.accounts.view` |
| POST | `/api/v1/finance/accounts` | M02 | Create account | `finance.accounts.manage` |
| GET | `/api/v1/finance/cost-centers` | M02 | Cost centers | `finance.accounts.view` |
| GET | `/api/v1/finance/periods` | M02 | Periods | `finance.accounts.view` |
| POST | `/api/v1/finance/periods/{id}/close` | M02 | Close period | `finance.periods.close` |
| GET | `/api/v1/finance/commitments` | M02 | List commitments | `finance.commitments.view` |
| POST | `/api/v1/finance/commitments` | M02 | Create commitment | `finance.commitments.create` |
| POST | `/api/v1/finance/commitments/{id}/post` | M02 | Post commitment | `finance.commitments.post` |
| POST | `/api/v1/finance/invoices` | M02 | Create invoice | `finance.invoices.create` |
| POST | `/api/v1/finance/payments` | M02 | Create payment | `finance.payments.create` |
| POST | `/api/v1/finance/payments/{id}/approve` | M02 | Approve payment | `finance.payments.approve` |
| POST | `/api/v1/finance/payments/{id}/void` | M02 | Void payment | `finance.payments.void` |
| GET | `/api/v1/finance/cashboxes` | M02 | Cashboxes | `finance.cashboxes.view` |
| POST | `/api/v1/finance/cash-transactions` | M02 | Cash movement | `finance.cashboxes.transact` |
| GET | `/api/v1/finance/org-banks` | M02 | Org bank accounts | `finance.banks.view` |
| POST | `/api/v1/finance/transfers` | M02 | Bank transfer | `finance.banks.transfer` |
| POST | `/api/v1/finance/reconciliations` | M02 | Reconcile | `finance.reconcile` |
| GET | `/api/v1/finance/reports/pnl` | M02 | P&L | `finance.reports.view` |
| GET | `/api/v1/finance/reports/cash-flow` | M02 | Cash flow | `finance.reports.view` |
| GET | `/api/v1/finance/reports/bva` | M02 | Budget vs actual | `finance.reports.view` |
| GET | `/api/v1/finance/reports/cost-per-pilgrim` | M02 | Cost/pilgrim | `finance.reports.view` |
| GET | `/api/v1/emergencies/incident-types` | M03 | Classifications | `emergency.incidents.view` |
| GET | `/api/v1/emergencies/incidents` | M03 | List incidents | `emergency.incidents.view` |
| POST | `/api/v1/emergencies/incidents` | M03 | Report incident | `emergency.incidents.create` |
| GET | `/api/v1/emergencies/incidents/{id}` | M03 | Show incident | `emergency.incidents.view` |
| POST | `/api/v1/emergencies/incidents/{id}/transition` | M03 | Lifecycle transition | `emergency.incidents.manage` |
| POST | `/api/v1/emergencies/incidents/{id}/persons` | M03 | Affected persons | `emergency.incidents.manage` |
| POST | `/api/v1/emergencies/incidents/{id}/medical-notes` | M03 | Restricted medical | `emergency.medical.update` |
| GET | `/api/v1/emergencies/incidents/{id}/medical-notes` | M03 | Read medical | `emergency.medical.view` |
| POST | `/api/v1/emergencies/sos` | M03 | SOS submit | `emergency.sos.create` / pilgrim |
| POST | `/api/v1/emergencies/sos/{id}/ack` | M03 | Server/ops ack | `emergency.sos.ack` |
| GET | `/api/v1/emergencies/plans` | M03 | Emergency plans | `emergency.plans.view` |
| POST | `/api/v1/emergencies/plans/{id}/checklist-runs` | M03 | Run checklist | `emergency.plans.execute` |
| GET | `/api/v1/ops/teams` | M04 | List teams | `opsroom.teams.view` |
| POST | `/api/v1/ops/teams` | M04 | Create team | `opsroom.teams.manage` |
| GET | `/api/v1/ops/shifts` | M04 | Shifts | `opsroom.teams.view` |
| POST | `/api/v1/ops/shifts` | M04 | Create shift | `opsroom.teams.manage` |
| GET | `/api/v1/ops/resources` | M04 | Resource readiness | `opsroom.teams.view` |
| POST | `/api/v1/ops/dispatches` | M04 | Create dispatch | `opsroom.dispatch` |
| POST | `/api/v1/ops/dispatches/{id}/approve` | M04 | Human approve | `opsroom.dispatch.approve` |
| POST | `/api/v1/ops/dispatches/{id}/ack` | M04 | Field ack | `opsroom.field` |
| POST | `/api/v1/ops/dispatches/{id}/progress` | M04 | Field progress | `opsroom.field` |
| POST | `/api/v1/ops/handovers` | M04 | Shift handover | `opsroom.teams.manage` |
| POST | `/api/v1/ops/commands` | M04 | Operational command | `opsroom.commands` |
| POST | `/api/v1/pilgrim/auth/otp/request` | M05 | Request OTP | public + rate limit |
| POST | `/api/v1/pilgrim/auth/otp/verify` | M05 | Verify OTP | public + rate limit |
| POST | `/api/v1/pilgrim/auth/logout` | M05 | Logout / revoke device | `pilgrim.session` |
| GET | `/api/v1/pilgrim/me` | M05 | Profile | `pilgrim.session` |
| GET | `/api/v1/pilgrim/me/card` | M05 | Digital card | `pilgrim.session` |
| GET | `/api/v1/pilgrim/me/assignment` | M05 | Housing/transport/supervisor | `pilgrim.session` |
| GET | `/api/v1/pilgrim/me/schedule` | M05 | Journey schedule | `pilgrim.session` |
| GET | `/api/v1/pilgrim/me/maps` | M05 | Maps/assembly | `pilgrim.session` |
| POST | `/api/v1/pilgrim/requests` | M05 | Request/complaint | `pilgrim.session` |
| POST | `/api/v1/pilgrim/lost-found` | M05 | Lost & found | `pilgrim.session` |
| POST | `/api/v1/pilgrim/sos` | M05 | Pilgrim SOS | `pilgrim.session` |
| POST | `/api/v1/pilgrim/location/consent` | M05 | Location consent | `pilgrim.session` |
| POST | `/api/v1/staff/qr/verify` | M05 | Verify signed QR | `pilgrim.qr.verify` |
| GET | `/api/v1/offline/manifest` | M06 | Offline download manifest | authenticated |
| POST | `/api/v1/offline/sync/pull` | M06 | Pull sync | authenticated |
| POST | `/api/v1/offline/sync/push` | M06 | Push queue | authenticated |
| POST | `/api/v1/offline/sync/ack` | M06 | Client ack receipts | authenticated |
| GET | `/api/v1/command-center/overview` | M07 | C2 overview | `c2.view` |
| GET | `/api/v1/command-center/crisis` | M07 | Crisis mode | `c2.crisis.view` |
| GET | `/api/v1/command-center/financial` | M07 | Financial mode | `c2.finance.view` |
| GET | `/api/v1/command-center/map` | M07 | Ops map layers | `c2.map.view` |
| GET | `/api/v1/command-center/readiness` | M07 | Readiness indicators | `c2.view` |
| GET | `/api/v1/intelligence/recommendations` | M08 | List recommendations | `intel.view` |
| POST | `/api/v1/intelligence/recommendations/{id}/review` | M08 | Approve/reject | `intel.review` |
| POST | `/api/v1/intelligence/assistant/messages` | M08 | Assistant turn | `intel.assistant` |
| POST | `/api/v1/intelligence/scenarios` | M08 | Scenario run | `intel.scenarios` |
| GET | `/api/v1/intelligence/usage` | M08 | Usage/cost meter | `intel.admin` |

**Proposed endpoint count:** 81

## Example envelopes (documentation only)

```json
POST /api/v1/emergencies/sos
{ "incident_type": "missing_pilgrim", "lat": 21.42, "lng": 39.82, "client_op_id": "uuid" }
→ 202 { "data": { "id": "...", "status": "received_server", "acked_at": null } }
```

```json
POST /api/v1/finance/payments/{id}/approve
Idempotency-Key: ...
→ 200 { "data": { "id": "...", "status": "approved" } }
→ 403 SoD violation
```
