# Phase 3 — Event Catalog (S00.4)

| Event | Producer | Consumers | Notes |
|---|---|---|---|
| `p3.config.version.published` | M01 | FE cache, M06 snapshot feed | Invalidate menus |
| `p3.finance.commitment.posted` | M02 | M07, M08 | No dual ledger |
| `p3.finance.payment.approved` | M02 | Audit, Notifications | SoD enforced before emit |
| `p3.emergency.incident.reported` | M03 | M04, M07, Notify | |
| `p3.emergency.sos.received` | M03 | M04, M07, Notify | After server persist |
| `p3.emergency.sos.acked` | M03 | M05/M06 clients | Drives success UI |
| `p3.ops.dispatch.created` | M04 | Notify, M07 | Human-approved |
| `p3.ops.dispatch.acked` | M04 | M03 timeline, M07 | |
| `p3.pilgrim.activated` | M05 | Audit | |
| `p3.offline.sync.accepted` | M06 | Audit | |
| `p3.intel.recommendation.created` | M08 | M07 | Human review pending |
| `p3.intel.recommendation.reviewed` | M08 | Audit | |

Idempotency required on all consumers. Correlation ID propagated from HTTP/job.
