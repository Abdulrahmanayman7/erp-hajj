# Phase 3 — Threat Model (S00.4)

| Threat | Impact | Mitigations |
|---|---|---|
| OTP abuse / flooding | Account takeover / cost | Rate limits, lockouts, SMS provider controls, audit |
| Identity takeover | Pilgrim data exposure | Activation binding, device revoke, short sessions |
| QR forgery | Unauthorized access to sites | Signed tokens, TTL, rotation, verifier ACL |
| Offline device loss | PII leakage | Encryption, wipe on logout, minimal cache, short TTL |
| Cross-tenant leakage | Critical | UsesTenantScope, tests, no tenant_id from client |
| Financial manipulation | Loss / fraud | SoD, immutability, approvals, reconciliations |
| Medical exposure | PDPL | Field ACL, audit, minimum necessary |
| SOS false success | Safety | Ack-gated UI, SAFE-AC01 |
| Unauthorized dispatch | Harm | Human approve recommended dispatch |
| Prompt injection | Data leak / bad actions | Tool ACL, no raw SQL, human approval, filtering |
| Provider leakage | Privacy | Egress allowlist, D097, no paid enable without auth |
