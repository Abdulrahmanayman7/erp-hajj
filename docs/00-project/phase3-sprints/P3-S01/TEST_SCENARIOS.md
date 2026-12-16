# P3-S01 — Verification Design (Planned — not executed)

| ID | Scenario | Maps to | Suite |
|---|---|---|---|
| S01-T-01 | Staff Sanctum session still authenticates existing routes | Auth compatibility | Existing Auth feature tests |
| S01-T-02 | `phase3.features.manage` denied → 403 | Permission | New Feature flag tests |
| S01-T-03 | Cross-tenant idempotency/flag row access → 404 | G-AC01 / ISO-AC01 | New |
| S01-T-04 | Cross-season flag override isolation | G-AC02 / ISO-AC02 | New |
| S01-T-05 | Flag change writes audit without secrets | G-AC04 | New |
| S01-T-06 | Domain event envelope rejects missing tenant_id/correlation_id | G012 | Unit |
| S01-T-07 | DB transaction rollback does not leave idempotency success row | Integrity | Feature |
| S01-T-08 | Duplicate Idempotency-Key replay returns stored body | Idempotency | Feature |
| S01-T-09 | Conflicting body hash → 409 | Idempotency | Feature |
| S01-T-10 | NotificationPort stub failure marks channel failed; no false delivery | Notify | Unit |
| S01-T-11 | Disabled feature flag fails closed | Feature activation | Feature |
| S01-T-12 | Full existing Pest + Vitest + tsc remain green | Regression | CI |

## Future CI (verified conventions)

```text
cd backend && ./vendor/bin/pest
cd frontend && npm test   # vitest run
cd frontend && npx tsc --noEmit
```

Do **not** claim these passed for unimplemented S01 code.
