# Phase 3 — Frontend Design (S00.4)

> Reuse existing ERP design system / RTL (`frontend/`). Pilgrim uses **dedicated mobile-first layout** under `/p/*` inside the **same** Vue app (D066). No Capacitor/Flutter/RN.

## Staff layout (`AppLayout`)

| Route | Module | Page | Users | Permission |
|---|---|---|---|---|
| `/app/config` | M01 | Config home | Admin | `config.view` |
| `/app/config/catalog` | M01 | Service catalog | Admin | `config.view` |
| `/app/config/menus` | M01 | Menu editor | Admin | `config.draft` |
| `/app/config/fields` | M01 | Custom fields | Admin | `config.draft` |
| `/app/config/forms` | M01 | Dynamic forms | Admin | `config.draft` |
| `/app/config/versions` | M01 | Versions / publish | Admin | `config.view` |
| `/app/config/branding` | M01 | Branding | Admin | `config.draft` |
| `/app/finance` | M02 | Finance home | Finance | `finance.reports.view` |
| `/app/finance/accounts` | M02 | Chart of accounts | Finance | `finance.accounts.view` |
| `/app/finance/cost-centers` | M02 | Cost centers | Finance | `finance.accounts.view` |
| `/app/finance/periods` | M02 | Periods | Finance | `finance.accounts.view` |
| `/app/finance/commitments` | M02 | Commitments | Finance | `finance.commitments.view` |
| `/app/finance/invoices` | M02 | Invoices | Finance | `finance.invoices.view` |
| `/app/finance/payments` | M02 | Payments | Finance | `finance.payments.create` |
| `/app/finance/cashboxes` | M02 | Cashboxes | Finance | `finance.cashboxes.view` |
| `/app/finance/banks` | M02 | Org banks | Finance | `finance.banks.view` |
| `/app/finance/reconciliations` | M02 | Reconciliation | Finance | `finance.reconcile` |
| `/app/finance/reports` | M02 | Operational reports | Exec/Finance | `finance.reports.view` |
| `/app/emergencies` | M03 | Incident list | Emergency | `emergency.incidents.view` |
| `/app/emergencies/new` | M03 | Report incident | Emergency/Field | `emergency.incidents.create` |
| `/app/emergencies/:id` | M03 | Incident detail | Emergency | `emergency.incidents.view` |
| `/app/emergencies/plans` | M03 | Plans & checklists | Emergency | `emergency.plans.view` |
| `/app/emergencies/sos-inbox` | M03 | SOS inbox / ack | Ops/Emergency | `emergency.sos.ack` |
| `/app/ops-room` | M04 | Ops board | Dispatchers | `opsroom.teams.view` |
| `/app/ops-room/teams` | M04 | Teams & skills | Dispatchers | `opsroom.teams.manage` |
| `/app/ops-room/shifts` | M04 | Shifts / readiness | Dispatchers | `opsroom.teams.view` |
| `/app/ops-room/dispatches` | M04 | Dispatch queue | Dispatchers | `opsroom.dispatch` |
| `/app/ops-room/map` | M04 | Operational map | Dispatchers | `opsroom.teams.view` |
| `/app/ops-room/handover` | M04 | Shift handover | Dispatchers | `opsroom.teams.manage` |
| `/app/command-center` | M07 | C2 overview | Exec | `c2.view` |
| `/app/command-center/crisis` | M07 | Crisis mode | Exec/Emergency | `c2.crisis.view` |
| `/app/command-center/financial` | M07 | Financial mode | Exec/Finance | `c2.finance.view` |
| `/app/command-center/wallboard` | M07 | Wallboard | Ops | `c2.view` |
| `/app/command-center/map` | M07 | Command map | Exec | `c2.map.view` |
| `/app/intelligence` | M08 | Recommendations | Exec | `intel.view` |
| `/app/intelligence/assistant` | M08 | Assistant | Authorized | `intel.assistant` |
| `/app/intelligence/scenarios` | M08 | Scenarios | Exec | `intel.scenarios` |
| `/app/intelligence/usage` | M08 | Usage/cost | Admin | `intel.admin` |

## Pilgrim layout (`PilgrimLayout` — mobile-first)

| Route | Module | Page | Permission |
|---|---|---|---|
| `/p/login` | M05 | OTP login | public |
| `/p/activate` | M05 | Account activation | public/token |
| `/p/` | M05 | Home | `pilgrim.session` |
| `/p/card` | M05 | Digital ID + QR | `pilgrim.session` |
| `/p/assignment` | M05 | Housing/transport/group | `pilgrim.session` |
| `/p/schedule` | M05 | Journey schedule | `pilgrim.session` |
| `/p/map` | M05 | Maps / assembly | `pilgrim.session` |
| `/p/catering` | M05 | Catering info | `pilgrim.session` |
| `/p/requests` | M05 | Requests / complaints | `pilgrim.session` |
| `/p/lost-found` | M05 | Lost & found | `pilgrim.session` |
| `/p/notifications` | M05 | Notifications | `pilgrim.session` |
| `/p/sos` | M05 | SOS (status UX) | `pilgrim.session` |
| `/p/location` | M05 | Location consent | `pilgrim.session` |

**Page/route count:** 51

## Per-page states
loading · empty · error · ready · offline/pending (where applicable) · Arabic + English · elderly a11y (large tap targets, contrast, screen-reader labels).

## PWA
Reuse `frontend/src/shared/pwa/*` and `frontend/public/sw.js` — **EXTEND** with pilgrim SW scope isolation (ADR-P3-006). Manifest installability for pilgrim layout. Document iOS/Android browser limits. Do not assume Background Sync availability.

## Wireflow (SOS)
Pilgrim SOS → local queue (optional) → `POST /pilgrim/sos` → status `received_server` → ops ack → UI success only at `acked`.
