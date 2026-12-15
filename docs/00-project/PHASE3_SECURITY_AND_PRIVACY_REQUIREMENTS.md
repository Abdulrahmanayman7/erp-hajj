# Phase 3 — Security & Privacy Requirements

> Complements `docs/06-security/*` and workspace security rules.  
> **Not** a penetration-test report.

## Mandatory controls (all Phase 3 modules)

| Control | Requirement |
|---|---|
| Deny by default | Every action gated by `module.action` permissions / policies |
| Tenant isolation | Fail-closed tenant scope; cross-tenant → 404 |
| Season isolation | SeasonGuard / equivalent on seasonal records |
| Audit | Critical actions audited; no secrets in audit values; correlation ID |
| API output | Resources only; no hash/token leakage |
| Files | Private storage, MIME/size validation, tenant paths |

## Module-specific

| Area | Requirement | Decision refs |
|---|---|---|
| Pilgrim auth | Separate pilgrim realm; phone+OTP; no staff route access; no cross-pilgrim reads | D062–D063, D070P |
| QR | Signed; minimal PII; rotatable/expiring; verifier least privilege | D065 |
| Offline | Encryption; isolation; pending until server accept; revalidate authz on sync | D073–D078 |
| SOS | Never UI-success without server ack; offline = queued/pending only | D044, D080 |
| Medical | Authorized roles only; minimum necessary disclosure | D046 |
| Location | Consent-based; label freshness; G4/G5 gates for Live/history | D069, D055, D087 |
| Finance | SoD; no silent edit/delete of approved txns; audited corrections/voids | D028 |
| AI | No unrestricted DB; ACL on every access; restrict egress; no autonomous critical acts | D094–D098 |
| C2 | Permission-filtered widgets; cannot bypass OpsRoom/Emergency ownership | D056, D085 |

## Release gates (security)

1. Independent human security review for high-risk waves (Finance, Emergency, Pilgrim/Offline, AI) before production enablement.  
2. Feature-specific blockers (G4/G5/U03) do not silently waive labeling/fail-closed behavior.  
3. PDPL-conscious retention decisions required before storing medical or prolonged GPS history (G5).

## Known readiness gaps (verification — not invented vulns)

| Item | Status |
|---|---|
| Independent security Approves (S09/S10 packets) | PENDING per Phase 2 registers |
| Pilgrim OTP provider threat model | Not designed yet |
| Offline key management design | Not designed yet |
| Large-data / C2 load testing | NOT_VERIFIED |
