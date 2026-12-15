# Phase 3 — Offline Architecture (S00.4)

## Storage

IndexedDB · partition `tenant_id|season_id|principal_type|principal_id` · WebCrypto encryption · wipe on logout/switch · TTL per class.

## Operation matrix

| Operation | Offline read | Offline write | Online-only | Server ack for success |
|---|---|---|---|---|
| Digital card / bounded QR | Yes | No | — | Preferred online verify |
| Housing/transport/contacts/schedules | Yes | No | — | — |
| Field checklist / attendance | Yes | Pending queue | — | Accept |
| Complaint/incident draft | Yes | Pending queue | — | Accept |
| SOS | Capture | Queue as pending | Success UI blocked until ack | **Mandatory** |
| Finance approve/pay | No | No | Yes | — |
| Permission changes | No | No | Yes | — |
| Final allocations | No | No | Yes | — |
| Critical incident closure | No | No | Yes | — |

## Sync

Pull cursor → push queue with `client_op_id` + `client_timestamp` → server authz revalidation → `accepted|rejected|conflict` → **server-wins** for masters.  
UX states: pending/syncing/synced/failed/conflict.  
Do not rely exclusively on Background Sync API.
