# Phase 3 — Security Design (S00.4)

Builds on `docs/06-security/*` and [PHASE3_SECURITY_AND_PRIVACY_REQUIREMENTS.md](PHASE3_SECURITY_AND_PRIVACY_REQUIREMENTS.md).

## Controls

Deny-by-default permissions · tenant fail-closed · season scoping · audit without secrets · private files · rate-limited OTP · signed QR with TTL/minimal PII · SOS ack semantics · finance SoD + immutable approved docs · AI ACL + egress filter · no unrestricted DB tools for AI.

## Verification tests (to implement later)

Cross-tenant 404 suites per new module · pilgrim isolation · OTP brute-force · QR forgery · offline tamper · payment SoD · medical ACL · AI permission denial · prompt-injection fixtures.
