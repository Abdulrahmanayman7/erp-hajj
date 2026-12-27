# P3-S01 — Acceptance Evidence

Primary ACs: G-AC01…G-AC08. Technical scenarios: S01-T-01…S01-T-12.

| AC / Scenario | Evidence | Result |
|---|---|---|
| G-AC01 Tenant isolation | `Phase3FeatureFlagTest` cross-tenant invisibility; idempotency tenant isolation | PASS |
| G-AC02 Season isolation | Season override does not leak into another season | PASS |
| G-AC03 Deny-by-default | missing view/manage → 403 `AUTHORIZATION_DENIED` | PASS |
| G-AC04 Audit without secrets | flag update writes audit; no password/token | PASS |
| G-AC05 Arabic/RTL | No new UI; frontend suite green | PASS / NA for new pages |
| G-AC06 No native mobile | No mobile codebase added | PASS |
| G-AC07 G4/G5 not claimed | Roadmap/docs retain Phase 2 BLOCKED | PASS |
| G-AC08 AI banned actions | No AI execution surfaces in S01 | PASS / NA |
| S01-T-01 Auth compatibility | `/api/v1/auth/me` + Auth regression | PASS |
| S01-T-02 Permission 403 | manage denied | PASS |
| S01-T-03 Cross-tenant | flags/idempotency | PASS |
| S01-T-04 Cross-season | season override | PASS |
| S01-T-05 Audit | flag change | PASS |
| S01-T-06 Event envelope | unit tests | PASS |
| S01-T-07 Rollback integrity | idempotency rollback test | PASS |
| S01-T-08 Replay | duplicate key | PASS |
| S01-T-09 Conflict 409 | hash mismatch | PASS |
| S01-T-10 Notify stubs | SMS/Push failed | PASS |
| S01-T-11 Fail-closed flags | default disabled | PASS |
| S01-T-12 Regression | Auth/Roles/Settings + Vitest/tsc | PASS |

## Commands executed (representative)

```text
cd backend
php vendor/bin/pest tests/Unit/Phase3 tests/Feature/Phase3
php vendor/bin/pest -c phpunit.phase3.mysql.xml tests/Unit/Phase3 tests/Feature/Phase3 tests/Concurrency/Phase3IdempotencyConcurrencyTest.php
php vendor/bin/pest tests/Feature/Auth/LoginTest.php tests/Feature/Auth/MeAndLogoutTest.php tests/Feature/Roles/RoleManagementTest.php tests/Feature/Settings/TenantSettingsTest.php tests/Unit/Authorization/PermissionCatalogLocalizationTest.php
php vendor/bin/pint --dirty --test

cd frontend
npm test
npm run type-check
```

Remote S01 MySQL/concurrency verification is defined in [CI_VERIFICATION.md](CI_VERIFICATION.md). Remote runs `52030101468` and `52182241203` passed with 33 tests, including concurrency.
