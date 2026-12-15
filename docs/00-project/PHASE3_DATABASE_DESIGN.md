# Phase 3 — Database Design (S00.4 Documentation)

> Documentation only — **no migrations executed**. MySQL-compatible. All new tenant-owned tables include `tenant_id` (+ `season_id` when seasonal).

## Conventions

- PK: `id` BIGINT unsigned AI (or ULID string where cross-device sync needs client ids — design choice per table).
- Audit: `created_at`, `updated_at`, `created_by`, `updated_by` where applicable; soft deletes only if module rules allow.
- Money: `DECIMAL(18,2)` + `currency_code` CHAR(3); org base currency in settings.
- Indexes: (`tenant_id`, natural keys), FK indexes, period/status filters.

## Proposed new table register

| Table | Module | Purpose | Class |
|---|---|---|---|
| `dyn_config_namespaces` | M01 | Config namespace registry | NEW |
| `dyn_config_versions` | M01 | Versioned published config snapshots | NEW |
| `dyn_service_catalog_items` | M01 | Configurable services | NEW |
| `dyn_menu_items` | M01 | Menu label/visibility/order overlays | NEW |
| `dyn_custom_field_definitions` | M01 | Custom field defs for approved entities | NEW |
| `dyn_custom_field_values` | M01 | Values keyed by entity | NEW |
| `dyn_form_definitions` | M01 | Dynamic form schemas | NEW |
| `fin_accounts` | M02 | Operational CoA | NEW |
| `fin_cost_centers` | M02 | Cost centers | NEW |
| `fin_periods` | M02 | Monthly/seasonal periods | NEW |
| `fin_commitments` | M02 | Financial commitments | NEW |
| `fin_invoices` | M02 | Invoices | NEW |
| `fin_payments` | M02 | Payments/collections | NEW |
| `fin_cashboxes` | M02 | Cashboxes | NEW |
| `fin_cash_transactions` | M02 | Cash movements | NEW |
| `fin_org_bank_accounts` | M02 | Organization banks | NEW |
| `fin_bank_transfers` | M02 | Transfers | NEW |
| `fin_advances` | M02 | Employee advances/custody | NEW |
| `fin_reconciliations` | M02 | Cash/bank recon | NEW |
| `fin_budget_overrides` | M02 | Audited overrides | NEW |
| `fin_document_links` | M02 | Links to contracts/PO/projects | NEW |
| `em_incidents` | M03 | Incident aggregate SoT | NEW |
| `em_incident_events` | M03 | Timeline events | NEW |
| `em_incident_persons` | M03 | Affected persons | NEW |
| `em_incident_attachments` | M03 | Attachment refs | NEW |
| `em_sos_requests` | M03 | SOS with ack timestamps | NEW |
| `em_emergency_plans` | M03 | Plans | NEW |
| `em_plan_checklists` | M03 | Checklist items | NEW |
| `em_medical_notes` | M03 | Restricted medical fields | NEW |
| `ops_response_teams` | M04 | Teams | NEW |
| `ops_team_memberships` | M04 | Membership/skills | NEW |
| `ops_shifts` | M04 | Shifts/readiness | NEW |
| `ops_dispatches` | M04 | Dispatch assignments | NEW |
| `ops_dispatch_acks` | M04 | Ack/progress | NEW |
| `ops_commands` | M04 | Operational commands | NEW |
| `ops_sla_clocks` | M04 | Incident SLA clocks | NEW |
| `pilgrim_accounts` | M05 | Pilgrim login accounts | NEW |
| `pilgrim_otp_challenges` | M05 | OTP challenges | NEW |
| `pilgrim_sessions` | M05 | Sessions/devices | NEW |
| `pilgrim_digital_cards` | M05 | Card material | NEW |
| `pilgrim_qr_tokens` | M05 | Signed QR tokens | NEW |
| `offline_sync_cursors` | M06 | Per-principal sync cursors | NEW |
| `offline_sync_receipts` | M06 | Accepted op receipts | NEW |
| `offline_idempotency_keys` | M06 | Idempotency store | NEW |
| `c2_view_preferences` | M07 | User C2 mode prefs | NEW |
| `intel_forecast_runs` | M08 | Forecast runs | NEW |
| `intel_recommendations` | M08 | Recommendations | NEW |
| `intel_recommendation_reviews` | M08 | Human approve/reject | NEW |
| `intel_conversations` | M08 | Assistant threads | NEW |
| `intel_evaluation_runs` | M08 | Model evaluations | NEW |
| `intel_usage_meters` | M08 | Usage/cost meters | NEW |

**Proposed new tables count:** 51

## Existing table extensions (proposed)

| Existing area | Extension | Class |
|---|---|---|
| `PermissionCatalog` / permissions tables | New Phase 3 permission rows | EXTEND |
| Season pilgrims | Activation flags / portal linkage (no master duplication) | EXTEND |
| Tenant settings columns | Branding tokens if approved (bounded) | EXTEND |
| Executive dashboard caches (if any) | C2 mode cache keys | EXTEND |

## ERD notes

- Emergency `em_incidents` 1—N `em_incident_events`; optional link to complaint/risk ids.
- Ops `ops_dispatches` N—1 `em_incidents` + N—1 `ops_response_teams`.
- Finance docs link via `fin_document_links` to contracts/PO/projects without dual SoT.
- Pilgrim accounts N—1 season pilgrim participation.

## Retention

- Medical notes: restricted + retention policy TBD with privacy Owner gate.
- GPS history: Phase 2 G5 — not designed as Phase 3 table ownership.
- Offline receipts: retain for audit window then purge.
