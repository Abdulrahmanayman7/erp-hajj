# SEC-01 Dependency Remediation

> Status: Local changes on `fix/security-dependency-remediation`. Not pushed, not merged.

## Method

Targeted compatible updates only. No unrestricted `composer update`, no `composer.lock` deletion, no `--ignore-platform-reqs`, no advisory ignore rules, no `npm audit fix --force`, no `--legacy-peer-deps`, no unauthorized overrides, no major framework upgrades.

Pinned Composer updates were applied after dry-run review:

```text
composer update laravel/framework:12.77.0 guzzlehttp/guzzle:7.19.1 guzzlehttp/psr7:2.13.8 guzzlehttp/promises:2.6.2 league/commonmark:2.11.1 nesbot/carbon:3.15.2 vlucas/phpdotenv:5.8.1 laravel/pint:1.30.7 symfony/http-foundation:7.4.27 symfony/http-kernel:7.4.27 symfony/mime:7.4.27 symfony/mailer:7.4.27 symfony/routing:7.4.27 symfony/error-handler:7.4.27 --with-dependencies --no-interaction
```

Unpinned `--with-all-dependencies` would have selected Laravel 12.78.0, commonmark 2.11.4, and carbon 3.16.1. Those newer versions were not required to clear the verified advisories and were not applied.

npm updates were applied as targeted installs of `vue-i18n@11.4.29`, `vite@8.3.7`, and `vitest@4.1.12`, then `ws` to `8.23.4`. npm 10.9.2 failed installing vitest with an arborist `edgesOut` error; npm 11.6.0 completed the lockfile update. Subsequent `npm ci` with npm 10.9.2 succeeded. `lockfileVersion` remains 3.

## Composer versions before and after

`composer.json` was unchanged.

| Package | Before | After | Reason |
|---|---|---|---|
| laravel/framework | v12.71.0 | v12.77.0 | Direct; clears Laravel advisories `<12.77.0` |
| laravel/pint | v1.30.4 | v1.30.7 | Direct dev; GHSA-x3fj-vxgr-g763 |
| guzzlehttp/guzzle | 7.16.1 | 7.19.1 | Transitive; high GHSA-jxpx-53gf-mvvw and remaining Guzzle advisories |
| guzzlehttp/psr7 | 2.13.2 | 2.13.8 | Transitive; GHSA-jwvc-hj95-82hh plus Guzzle constraint |
| guzzlehttp/promises | 2.6.0 | 2.6.2 | Required by Guzzle 7.19.1 |
| league/commonmark | 2.10.7 | 2.11.1 | Transitive Laravel Markdown |
| nesbot/carbon | 3.15.1 | 3.15.2, then 3.17.0 | Transitive Laravel; 3.17.0 clears advisories published 2026-12-26 |
| vlucas/phpdotenv | v5.8.0 | v5.8.1 | Transitive Laravel |
| symfony/http-foundation | v7.4.23 | v7.4.27 | Transitive; high signed-URI / session / upload advisories |
| symfony/http-kernel | v7.4.23 | v7.4.27 | Coordinated Symfony patch |
| symfony/mime | v7.4.22 | v7.4.27 | High mail parsing advisories |
| symfony/mailer | v7.4.22 | v7.4.27 | Coordinated Symfony mail |
| symfony/routing | v7.4.23 | v7.4.27 | Coordinated Symfony routing |
| symfony/error-handler | v7.4.22 | v7.4.27 | Coordinated Symfony |

Required transitive companions moved with Laravel/Symfony/Guzzle constraints:

- doctrine/deprecations 1.1.6 → 1.2.0
- egulias/email-validator 4.0.4 → 4.0.5
- laravel/prompts v0.3.27 → v0.3.29
- laravel/serializable-closure v2.1.0 → v2.2.0
- league/uri 7.10.0 → 7.10.1
- league/uri-interfaces 7.10.0 → 7.10.1
- monolog/monolog 3.12.1 → 3.14.0
- ramsey/uuid 4.9.4 → 4.10.0
- webmozart/assert 2.5.0 → 2.6.0
- symfony/console v7.4.23 → v7.4.27
- symfony/css-selector v7.4.22 → v7.4.26
- symfony/finder v7.4.23 → v7.4.27
- symfony/polyfill-intl-grapheme v1.43.3 → v1.44.1
- symfony/polyfill-mbstring v1.43.3 → v1.44.1
- symfony/polyfill-php83 v1.43.0 → v1.44.1
- symfony/polyfill-php85 v1.43.0 → v1.44.0
- symfony/process v7.4.22 → v7.4.27
- symfony/string v7.4.22 → v7.4.27
- symfony/translation v7.4.23 → v7.4.27
- symfony/uid v7.4.21 → v7.4.26
- symfony/var-dumper v7.4.22 → v7.4.26

`composer.lock` `plugin-api-version` changed from `2.9.0` to `2.6.0`. That is Composer metadata from local Composer 2.8.12, not a package upgrade. `content-hash` is unchanged because `composer.json` did not change.

Sanctum remained v4.3.3.

## npm versions before and after

| Package | Before | After | Reason |
|---|---|---|---|
| vue-i18n | 11.4.18 | 11.4.29 | Direct runtime; minimum advisory fix 11.4.22; 11.4.29 remains on the 11.4 line |
| @intlify/core-base | 11.4.18 | 11.4.29 | Keep Intlify aligned with vue-i18n |
| @intlify/shared | 11.4.18 | 11.4.29 | Keep Intlify aligned |
| @intlify/message-compiler | 11.4.18 | 11.4.29 | Keep Intlify aligned |
| @intlify/devtools-types | 11.4.18 | 11.4.29 | Keep Intlify aligned |
| vite | 8.3.5 | 8.3.7 | Direct; minimum patched version for GHSA-p4f5-76q4-ffq7; remains Vite 8 |
| vitest | 4.1.10 | 4.1.12 | Direct dev; minimum 4.1.12 for GHSA-qxg6-89mg-rqv8 |
| @vitest/* | 4.1.10 | 4.1.12 | Coordinated Vitest packages |
| ws | 8.21.3 | 8.23.4 | Transitive via happy-dom; minimum 8.23.0 |
| happy-dom | 20.14.6 | 21.0.4 | Direct dev; SEC-01-OD-001 authorized major upgrade |

Vite 8.3.7 pulled rolldown 1.2.19 and matching optional platform bindings. Optional wasm/emnapi/tslib packages appeared as Vite/rolldown optional dependencies. chai 6.2.2 → 6.3.0, tinyrainbow 3.1.1 → 3.2.1, and @types/estree 1.0.9 → 1.0.11 followed Vitest 4.1.12.

`package.json` constraints:

- `vue-i18n`: `^11.4.8` → `^11.4.29`
- `vite`: `^8.2.0` → `^8.3.7`
- `vitest`: `^4.1.10` → `^4.1.12`
- `happy-dom`: `^20.14.6` → exact `21.0.4` under SEC-01-OD-001

## Compatibility corrections

No application source-code corrections were required. Business behavior, authorization, tenant isolation, and schema were unchanged.

## After-remediation validation

| Check | Result |
|---|---|
| `composer validate --strict` | PASS (`./composer.json is valid`) |
| `composer check-platform-reqs` | PASS on PHP 8.2.12 |
| `composer audit --locked --format=json` | exit 0, advisories `[]` |
| `composer audit --format=json` installed | exit 0, advisories `[]` |
| `npm ci` | PASS |
| `npm audit --omit=dev --json` | exit 0, total 0 |
| `npm audit --json` after compatible updates, before OD-001 | exit 1, remaining happy-dom high |
| `npm audit --json` after happy-dom 21.0.4 | exit 0, total 0 |

Final after SEC-01-OD-001 evidence: `docs/audits/sec-01/evidence/composer-audit-locked-final-od001.json`, `composer-audit-installed-final-od001.json`, `npm-audit-omit-dev-final-od001.json`, `npm-audit-full-final-od001.json`. Earlier `*-final.json` npm files captured the pre-OD-001 happy-dom remainder and are retained as intermediate evidence.

On 2026-12-26, Composer audit reported two new `nesbot/carbon` advisories affecting `<3.17.0`: GHSA-5cvh-686p-h46c and GHSA-3hfg-7jjg-93f8. Carbon was updated from 3.15.2 to 3.17.0 with `composer update nesbot/carbon:3.17.0 --with-dependencies`. Post-update Composer locked and installed audits returned 0. Evidence: `evidence/composer-audit-locked-final-pr.json`, `evidence/composer-audit-installed-final-pr.json`, `evidence/npm-audit-omit-dev-final-pr.json`, `evidence/npm-audit-full-final-pr.json`.

## SEC-01-OD-001

Owner decision SEC-01-OD-001 authorized the happy-dom major upgrade to 21.0.4. The upgrade was applied with `npm install --save-dev --save-exact happy-dom@21.0.4`. No other major upgrade was introduced. No compatibility source correction was required.
