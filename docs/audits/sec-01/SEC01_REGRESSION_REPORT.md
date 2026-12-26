# SEC-01 Regression Report

> Status: Local evidence. SEC-01 is not merged or closed.
> Baseline: `b59681019fc87a86bd41a465a54301e5615e7814`
> Security worktree: `D:\erp-hajj-security`
> Branch: `fix/security-dependency-remediation`

## Reconciliation

Backend Composer lockfile did not change after the SQLite Pest run or the earlier MySQL migration / Transport+SeasonPilgrims runs. Those results remain attributable to the current backend dependency state.

happy-dom is a frontend development dependency. Frontend verification was repeated after SEC-01-OD-001.

The previous remaining MySQL resume was interrupted on 2026-12-25 during Accommodation confirm concurrency when the host process ended. Docker later became unavailable again. On 2026-12-26 Docker Desktop was relaunched without reset or prune. The existing disposable container `erp-hajj-sec01-mysql` was started, not recreated. Volume `7718a9f945156d36c20fb8c777672e45f6b1795d829e07e7224031e51d6f1501` was unchanged.

Host MariaDB on `127.0.0.1:3306` / `erp_hajj` was not used. `backend/.env` still points at that local developer database and was not used for SEC-01 MySQL tests. Process environment forced `APP_ENV=testing`, `DB_HOST=127.0.0.1`, `DB_PORT=33118`, `DB_DATABASE=erp_hajj_testing`.

## Backend SQLite

| Check | Command | Result |
|---|---|---|
| Pint | `.\vendor\bin\pint --test` | PASS, exit 0, `{"tool":"pint","result":"passed"}` |
| Pest | `php artisan test` | 1197 passed, 294 skipped, 11296 assertions, 275.42s, exit 0 |

Skipped SQLite tests are MySQL-dialect / concurrency suites. Evidence: `evidence/backend-sqlite-pest.txt`, `evidence/backend-pint.txt`.

Security-relevant SQLite coverage includes authentication, authorization, audit, tenant isolation, and document authorization already present in the develop Pest inventory. Passing application tests do not by themselves prove advisory closure.

## Frontend after SEC-01-OD-001

Clean install and verification after happy-dom `21.0.4`:

| Check | Result |
|---|---|
| `npm ci` | PASS, exit 0, 0 vulnerabilities reported by npm |
| `npm ls happy-dom --all` | `happy-dom@21.0.4` direct; Vitest peer deduped |
| `npm run test` | 138 files / 770 tests passed, exit 0 |
| `npm run type-check` | PASS, exit 0 |
| `npm run build` | PASS, Vite 8.3.7, `dist/sw.js` present, exit 0 |
| Lint script | none in `frontend/package.json`; CI frontend job has no separate lint step |

Evidence: `evidence/frontend-after-od001.txt`.

No frontend lint script exists. No application source or Vitest environment correction was required. Pre-existing `@babel/*` EBADENGINE warnings remain for local Node 22.14.0 versus `>=22.18`.

The existing Vitest inventory covers Vue rendering, DOM events, forms, localization, RTL, authentication UI, and authorization UI.

## Disposable MySQL 8 identity

| Item | Value |
|---|---|
| Container | `erp-hajj-sec01-mysql` |
| Image | `mysql:8.0` |
| Bind | `127.0.0.1:33118` |
| Database | `erp_hajj_testing` |
| Engine | MySQL Community Server `8.0.46` |
| Other schemas | `information_schema`, `mysql`, `performance_schema`, `sys` only |

Identity was rechecked before remaining suites. Evidence is recorded in the MySQL logs.

## Migration and rollback

Against disposable MySQL 8.0.46:

- `php artisan migrate:fresh --force` exit 0
- `php artisan migrate:rollback --step=31 --force` exit 0
- `php artisan migrate --force` exit 0

Evidence: `evidence/mysql8-migrate-rollback-remigrate.txt`.

## MySQL 8 CI inventory

Authoritative inventory: `.github/workflows/ci.yml` job `backend-mysql`.

| Suite | Result | Evidence |
|---|---|---|
| Transport + SeasonPilgrims | PASS, 240 tests, 4036 assertions, 17253.34s, exit 0 | `evidence/mysql8-transport-seasonpilgrims-and-interrupted-concurrency.txt` |
| Transport concurrency | FAIL | first run 1 failed / 6 passed; rerun 1 failed / 6 passed |
| Accommodation confirm concurrency | PASS, 7 tests, 65 assertions, exit 0 | `evidence/mysql8-remaining-suites.txt` |
| Accommodation ops concurrency | PASS, 6 tests, 54 assertions, exit 0 | same |
| Accommodation pilgrim-lock concurrency | PASS, 1 test, 10 assertions, exit 0 | same |
| S04 Feature | FAIL, 1 failed / 1 skipped / 283 passed, 3120 assertions, exit 1 | same |
| S04 concurrency | PASS, 27 tests, 463 assertions, exit 0 | same |
| S05 concurrency | PASS, 6 tests, 74 assertions, exit 0 | same |
| S06 SeasonProjects Feature | PASS, 60 tests, 461 assertions, exit 0 | same |
| S07 RisksAndComplaints Feature | PASS, 78 tests, 524 assertions, exit 0 | same |
| S06/S07 number concurrency | PASS, 7 tests, 159 assertions, exit 0 | same |
| S08 schema assert | PASS, exit 0 | same |
| S08 SeasonalTemplates | PASS, 85 tests, 1249 assertions, exit 0 | same |
| Contract C17/C18 | PASS after quoted-filter rerun, 2 tests, 52 assertions, exit 0 | `evidence/mysql8-contracts-c17-c18.txt` |
| GPS ingest | PASS, 22 tests, 63 assertions, exit 0 | `evidence/mysql8-remaining-suites.txt` |
| Executive alerts | PASS, 42 tests, 193 assertions, exit 0 | same |

Mandatory CI groups executed: 17/17. Passed: 15/17.

The first Contract C17/C18 attempt failed with exit 255 because an unquoted `C17|C18` filter was split by `cmd.exe`. That attempt is not a product failure. The quoted rerun passed.

S04 skipped test: `M3 on SQLite the model keeps the physical norm columns in sync` is SQLite-only and correctly skipped on MySQL.

## Failed mandatory suites

### Transport concurrency

Both local runs failed the race-barrier assertion `late_ms < 1500` with `worker reached the barrier too late to contend`.

- 2026-12-25: vehicle overlap test, `late_ms=4858`
- 2026-12-26 rerun: last-seat test, `late_ms=5212`

The other six transport concurrency tests passed on each run. Assertions were not weakened. This local Windows process-spawn latency prevented a clean mandatory concurrency PASS. Evidence: `evidence/mysql8-resume-terminal-interrupted-2026-12-25.txt`, `evidence/mysql8-transport-concurrency-rerun.txt`.

### S04 IIA-T14

`IIA-T14 supplier morph alias is registered and linkable through the Documents API` failed twice with HTTP 422 `DOCUMENT_INVALID_FILE`.

Exact fixture: `UploadedFile::fake()->createWithContent('cr.txt', 'cr')` (2 bytes, hex `6372`). `DocumentFileStore` ignores the client MIME and classifies the real file with `finfo(FILEINFO_MIME_TYPE)`. `config/documents.php` allows `txt` only as `text/plain`. Rejection occurs when the detected MIME is empty or not in that list.

Host PHP 8.2.12 classifies `cr` as `application/octet-stream`, so the upload is rejected. The same payload is `application/octet-stream` on Linux PHP 8.2.37 and `text/plain` on Linux PHP 8.3.38. CI uses PHP 8.3; baseline run `49850041405` passed IIA-T14. `hello-document` is `text/plain` on PHP 8.2 and 8.3. The fixture and MIME store match the original baseline. SEC-01 did not change application, config, or test source.

Document MIME rules were not changed. The test was not weakened. A fixture correction requires a new owner decision. Evidence: `evidence/mysql8-s04-iia-t14-rerun.txt`, `evidence/iia-t14-finfo-diagnosis.txt`.

## Extra non-CI coverage

Accommodation Feature tests were executed as extra local coverage and are not a `backend-mysql` CI step. Result: 2 failed, 62 passed. The two failures are Gate B / Sprint 3 Gate B rollback tests that `migrate:rollback --step=3` while later S04–S10 migrations exist, so the expected tables remain. Evidence: interrupted resume terminal. These extra failures were not treated as SEC-01 dependency regressions and were not repaired in this assignment.

## Docker interruption and recovery

- 2026-12-25: remaining suites interrupted; Docker Engine later unavailable (`dockerDesktopLinuxEngine` pipe missing).
- 2026-12-26: Docker Desktop relaunched; container restarted; identity revalidated.
- No Docker Desktop reset, prune, volume deletion, or Windows virtualization change was performed.

## S01 combined regression

S01_COMBINED_REGRESSION_EXECUTED = NO

## Remaining verification limits

- Transport concurrency did not achieve a clean local PASS.
- S04 Feature IIA-T14 did not achieve a local PASS on host PHP 8.2.12.
- IIA-T14 fixture correction, or another owner-authorized remedy, is required before claiming local PHP 8.2 PASS.
- Independent other-developer review remains required before merge.
- Permanent security CI gates were not activated.
