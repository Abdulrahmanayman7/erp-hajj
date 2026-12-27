# SEC-01 Compatibility Assessment

> Status: Assessment for the develop-based security branch. Combined S01 regression later passed; see the S01 compatibility boundary below.

## Framework and runtime

| Concern | Assessment |
|---|---|
| Laravel 12 | Remained on 12.x (`v12.77.0`). No Laravel 13. |
| PHP | `composer check-platform-reqs` passed on PHP 8.2.12. CI uses 8.3. Hostinger uses PHP 8.2. |
| Sanctum | Remained `v4.3.3`, compatible with Laravel 12. |
| Symfony 7.4 | Coordinated patch to 7.4.27 / 7.4.26. No Symfony 8. |
| Guzzle 7 | Remained on 7.19.1. No Guzzle 8. |
| MySQL 8 | Migrations and mandatory CI MySQL suites executed against disposable MySQL 8.0.46. IIA-T14 passed after the owner-approved fixture correction. Transport concurrency passed on PHP 8.3 Linux with `late_ms` max 0. See `SEC01_REGRESSION_REPORT.md`. |
| Vue 3 | Unchanged `^3.5.40`. |
| Vue I18n 11 | 11.4.18 → 11.4.29, same major/minor line. Intlify packages kept in lockstep. |
| Vite 8 | 8.3.5 → 8.3.7. Production build succeeded with Vite 8.3.7. |
| TypeScript | `vue-tsc -b` passed. |
| Existing frontend plugins | `@vitejs/plugin-vue` and `@tailwindcss/vite` continued to resolve Vite 8.3.7. |
| PWA / service worker | Manual `sw.js` architecture unchanged. Production build emitted `dist/sw.js`. |
| CI Node 22 | Local Node 22.14.0. Pre-existing `@babel/*` EBADENGINE warnings for `>=22.18` remain. |
| Hostinger | Node is unavailable on the server. Frontend remains an off-host `dist` build. PHP 8.2 platform requirements passed locally. |

## Smallest compatible update set

Laravel 12.77.0 is the smallest 12.x release that clears the current Laravel advisory range `<12.77.0`. Later 12.78.0 was not required for the verified advisories.

Vue I18n 11.4.22 is the minimum version clearing the three verified Intlify advisories. 11.4.29 was selected as a later 11.4 patch that keeps the same public API line.

Vite 8.3.7 is the minimum patched 8.3 release for GHSA-p4f5-76q4-ffq7.

Vitest 4.1.12 is the minimum release clearing both verified Vitest advisories.

ws 8.23.4 is a compatible 8.x patch above 8.23.0.

happy-dom 21.0.4 is the only authorized major upgrade, recorded as SEC-01-OD-001. Node engine `>=20.0.0` matches local Node 22.14.0 and CI Node 22. Vitest 4.1.12 declares optional peer `happy-dom@"*"`. The project does not depend on `@vue/test-utils`. The v21 breaking change disables CSS and iframe loading by default; existing Vitest files do not load remote iframes or stylesheets, and the full 138-file / 770-test suite passed without a config change.

## Application exposure notes

- Staff SPA uses Vue I18n with `legacy: false`, locale `ar`, and no `v-html` in `frontend/src`. Translation XSS advisories still required a package fix.
- Vite critical advisory affects a network-exposed development server. Testing did not start `vite --host`. Hostinger production serves prebuilt `dist`.
- happy-dom and Vitest are development/test tooling. They are not shipped in Hostinger `dist`.
- Laravel JSON, validation, signed URL, TrustProxies, file upload, and mail surfaces are covered by existing Pest suites after the framework patch. Passing application tests do not by themselves prove advisory closure; patched versions and clean Composer audits are the closure evidence.

## S01 compatibility boundary

During SEC-01 remediation, PR #84 / `p3/s01-shared-technical-foundation` remained separate. S01 was not merged or cherry-picked into the security branch.

Pre-integration read-only assessment against S01 approved shared foundation:

| S01 concern | Assessment |
|---|---|
| Authentication | S01 reuses Sanctum staff auth. Sanctum version unchanged. Laravel patch is compatible in principle. Combined S01 auth tests were not run. |
| Tenant and season isolation | S01 reuses TenantContext / SeasonGuard. No tenancy code changed on the security branch. Combined S01 isolation tests were not run. |
| Idempotency | S01-only middleware/store. Not present on develop baseline. No conflict introduced by dependency patches. Combined verification pending. |
| Feature activation | S01-only flags. Not on develop. Combined verification pending. |
| Shared events | S01-only contracts. Combined verification pending. |
| Transaction handling | Dependency patches do not change documented after-commit event rules. Combined verification pending. |
| NotificationPort | S01 extends notifications. Mailer/Symfony patches are compatible in principle. Combined verification pending. |
| Error handling | S01 reuses `ApiResponse`. Combined verification pending. |
| MySQL 8 concurrency | Develop MySQL concurrency suites were executed on the security branch. Transport concurrency did not achieve a clean local PASS. S01 concurrency suites were not executed here. |

Actual combined S01 verification must occur only after security changes are integrated into `develop` and S01 is separately authorized to synchronize with the new baseline.

S01_COMBINED_REGRESSION_EXECUTED = YES

The assessment above was recorded before integration. After SEC-01 merged, S01 was synchronized with `develop` and the combined suites passed on PR run `52030101468` and post-merge run `52182241203`.

## Source compatibility corrections

None required.
