# P3-S01 — Verification Design (Executed locally; remote S01 MySQL CI pending)

| ID | Scenario | Maps to | Suite | Result |
|---|---|---|---|---|
| S01-T-01 | Staff Sanctum session still authenticates existing routes | Auth compatibility | Auth + Phase3 shared | PASS |
| S01-T-02 | `phase3.features.manage` denied → 403 | Permission | Feature flag tests | PASS |
| S01-T-03 | Cross-tenant idempotency/flag row access → 404/isolation | G-AC01 / ISO-AC01 | Feature | PASS |
| S01-T-04 | Cross-season flag override isolation | G-AC02 / ISO-AC02 | Feature | PASS |
| S01-T-05 | Flag change writes audit without secrets | G-AC04 | Feature | PASS |
| S01-T-06 | Domain event envelope rejects missing tenant_id/correlation_id | G012 | Unit | PASS |
| S01-T-07 | DB transaction rollback does not leave idempotency success row | Integrity | Feature | PASS |
| S01-T-08 | Duplicate Idempotency-Key replay returns stored body | Idempotency | Feature | PASS |
| S01-T-09 | Conflicting body hash → 409 | Idempotency | Feature | PASS |
| S01-T-10 | NotificationPort stub failure marks channel failed; no false delivery | Notify | Feature | PASS |
| S01-T-11 | Disabled feature flag fails closed | Feature activation | Feature | PASS |
| S01-T-12 | Existing Pest + Vitest + tsc remain green (targeted + frontend full) | Regression | CI-local | PASS |

## Commands

```text
cd backend && ./vendor/bin/pest tests/Unit/Phase3 tests/Feature/Phase3
cd backend && ./vendor/bin/pest -c phpunit.phase3.mysql.xml tests/Unit/Phase3 tests/Feature/Phase3 tests/Concurrency/Phase3IdempotencyConcurrencyTest.php
cd frontend && npm test
cd frontend && npm run type-check
```

Remote CI procedure: [CI_VERIFICATION.md](CI_VERIFICATION.md). The dedicated job `Backend (MySQL 8 — Phase 3 S01)` must execute the S01 MySQL command, including concurrency. New remote run status remains pending until logs confirm the suite actually ran.
