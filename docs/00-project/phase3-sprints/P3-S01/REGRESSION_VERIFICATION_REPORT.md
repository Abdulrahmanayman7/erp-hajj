# P3-S01 — Regression Verification Report

| Area | Command | Result |
|---|---|---|
| Auth login/me/logout | Pest Feature/Auth | PASS (25) |
| Roles/permissions catalog | Pest Feature/Roles + catalog localization | PASS |
| Tenant settings | Pest Feature/Settings | PASS |
| S01 shared contracts | Pest Unit/Feature Phase3 | PASS (32) |
| Frontend unit | `npm test` | PASS (770) |
| Frontend types | `npm run type-check` | PASS |
| Style | `pint --dirty --test` | PASS |

Unaffected Phase 2 modules were not fully re-run end-to-end in this local session; targeted shared-path regression above covers the S01 touchpoints (PermissionCatalog, AppServiceProvider, bootstrap exceptions, notifications composer/type).

Remote CI previously ran Laravel SQLite, frontend, and the existing MySQL 8 regression job. S01 MySQL 8 + concurrency coverage is added by the dedicated job documented in [CI_VERIFICATION.md](CI_VERIFICATION.md). Full remote regression passed on synchronized PR run `52030101468` and post-merge develop run `52182241203`.
