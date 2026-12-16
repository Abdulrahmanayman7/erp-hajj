# Phase 3 — Dependency Matrix

> Distinguishes **confirmed** (in repo/docs) vs **proposed** (needed by approved scope). Costs unknown unless evidenced.

| Dependency | Type | Required for | Availability | Owner approval | Credentials | Cost | Blocks |
|---|---|---|---|---|---|---|---|
| Laravel/Vue/MySQL monolith | Confirmed stack | All | In repo | Preserved D002 | N/A | N/A | — |
| Sanctum staff auth | Confirmed | Staff + patterns | Implemented | Existing | App keys | N/A | — |
| Pilgrim OTP/SMS gateway | Proposed | M05 auth, SOS fallback | Not in product | **Yes** (channel + vendor) | SMS API | UNKNOWN | Pilgrim login / some SOS fallbacks |
| Web Push (VAPID etc.) | Proposed/partial | M05 notifications | Staff PWA exists; pilgrim push TBD | Yes | VAPID keys | UNKNOWN | Push delivery |
| GPS Live vendor | Confirmed Phase2 need | Live C2/team location | Hub ready; vendor absent | **Yes** (G4) | Vendor secrets | UNKNOWN | Live map claims |
| GPS retention legal | Confirmed Phase2 need | History analytics | Contract only | **Yes** (G5) | Legal | UNKNOWN | History features |
| Map tiles | Confirmed | Maps | Leaflet in use | Existing policy | Tile URL/keys if any | UNKNOWN | Map UX quality |
| AI provider (LLM) | Proposed optional | Conversational AI | Absent | **Separate paid auth** D096 | API keys | UNKNOWN | Assistant only if chosen |
| Hostinger / hosting | Confirmed ops path | Deploy later | Documented | Prod auth separate | Panel/SSH | Existing | Production release |
| App Store / Play | **Rejected** | — | N/A | N/A | N/A | N/A | N/A (PWA only) |
| Ministry / gov APIs | Deferred | Future | Absent | Future CR | Official | UNKNOWN | Not current P3 live scope |
| ZATCA / live banking | Excluded | — | N/A | N/A | N/A | N/A | Out of scope |
| Independent security reviewers | Confirmed process | Release gates | PENDING Approves | Yes | N/A | N/A | Sensitive feature release |
| Client repo `RafeeaERP/rafeea-erp` | Confirmed exists | Client releases | No local remote | Ops | GitHub | N/A | Client release sync |

## Internal module dependencies (draft)

```text
M01 (config) ─────────────────────────────────────┐
M06 offline spike ──► M05 portal + staff offline  │
M03 Emergency ◄── M05 SOS / reports               │
M04 OpsRoom ◄── M03 incidents                     ├──► M07 C2
M02 Finance ◄── Contracts / Procurement / Projects │
M08 AI ◄── M02 + KPIs + incidents + ops data ──────┘
Phase2 G4/G5/U03 parallel ── gates Live/SLA claims
```
