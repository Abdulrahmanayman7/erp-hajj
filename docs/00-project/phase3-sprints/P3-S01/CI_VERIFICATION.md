# P3-S01 — CI Verification Procedure

> Remote CI for the hardening commit is **pending** until the new GitHub Actions run on PR `#84` completes. Do not treat local success as remote proof.

## Previous coverage gap

Successful run `50928567216` on `d8626d5359a9b5906690d89ba285d8ecc7446b21`:

- Laravel SQLite job executed S01 Unit/Feature tests.
- Existing MySQL 8 job applied `p3_idempotency_keys` and `p3_feature_flags`, then ran only the pre-existing filtered Transport / Accommodation / S04+ suites.
- S01 MySQL feature tests and `Phase3IdempotencyConcurrencyTest` were not invoked.

Root cause: `.github/workflows/ci.yml` job `backend-mysql` uses `phpunit.mysql.xml` on port `3306` and never calls the S01 MySQL command. S01 MySQL tests require `phpunit.phase3.mysql.xml`, port `33117`, and the Phase 3 disposable identity gate.

## CI architecture

A dedicated job was added:

`Backend (MySQL 8 — Phase 3 S01)`

Justification:

- Existing MySQL regression must remain on `3306` / `phpunit.mysql.xml`.
- S01 concurrency workers refuse any port other than `33117`.
- Sharing the existing MySQL service would mix ports, credentials, and `migrate:fresh` state.

The dedicated job starts disposable `mysql:8.0` on `33117` with database `erp_hajj_testing` and CI-only empty root password matching `phpunit.phase3.mysql.xml`. It asserts MySQL 8.x, prepares schema with `migrate:fresh` against that disposable database only, then runs:

```text
php vendor/bin/pest -c phpunit.phase3.mysql.xml tests/Unit/Phase3 tests/Feature/Phase3 tests/Concurrency/Phase3IdempotencyConcurrencyTest.php
```

Expected local baseline: **33 passed**, including concurrency. Remote counts must be read from the new CI logs.

## Local vs remote

| Environment | Command | Role |
|---|---|---|
| Local SQLite | `php vendor/bin/pest tests/Unit/Phase3 tests/Feature/Phase3` | Fast S01 contract checks |
| Local MySQL 8 | same S01 MySQL command against disposable `33117` | Locking, constraints, concurrency |
| Remote Laravel CI | `php artisan test` | S01 SQLite Unit/Feature + full backend regression |
| Remote S01 MySQL CI | dedicated job above | S01 MySQL 8 + concurrency |
| Remote existing MySQL CI | unchanged `backend-mysql` job | Transport / Accommodation / S04+ |

Concurrency is real multi-process MySQL locking. The test is not skipped, mocked, or converted to sequential execution.

## Deployment-time RBAC synchronization

Verified command signature:

```text
php artisan rbac:sync-tenant-owner-permissions
```

Existing tenants need this synchronization so newly catalogued `phase3.features.view` and `phase3.features.manage` permissions are registered and granted to tenant-owner templates. It must follow the approved deployment procedure. Production execution requires separate authorization. This synchronization has **not** been executed against production.

## Status

- Local implementation verification: previously recorded
- CI hardening commit: this change set
- New remote CI run: **PENDING**
- Merge / Owner acceptance / sprint close / production deploy: **NO**
