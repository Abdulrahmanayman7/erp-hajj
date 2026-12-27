# SEC-01 Security Baseline

> Status: Baseline evidence. SEC-01 is merged and not deployed; see [SEC01_COMPLETION_STATUS.md](SEC01_COMPLETION_STATUS.md).  
> Independent security branch. Not a Phase 3 product sprint.

## Owner authorization

The project owner authorized SEC-01 local implementation:

> أعتمد بدء مهمة SEC-01 — Dependency Security Remediation على فرع مستقل من develop، لمعالجة الثغرات الأمنية في Composer وnpm باستخدام تحديثات آمنة ومتوافقة، والتحقق من جميع الاختبارات ومراجعة بوابات Security CI، وحفظ التغييرات في Commits محلية دون Push أو Merge أو بدء S02 أو النشر على الإنتاج حتى اعتماد تقرير المعالجة

Authorization flags at start:

- OWNER_SEC01_AUTHORIZED = YES
- PUSH_AUTHORIZED = NO
- Production access = not authorized

## Repository and isolation

| Item | Verified value |
|---|---|
| Repository | `Abdulrahmanayman7/erp-hajj` |
| Remote | `origin` `https://github.com/Abdulrahmanayman7/erp-hajj.git` |
| Expected develop SHA | `b59681019fc87a86bd41a465a54301e5615e7814` |
| Verified `origin/develop` | `b59681019fc87a86bd41a465a54301e5615e7814` |
| Previously verified develop CI | `49850041405` success on the same SHA |
| Security worktree | `D:\erp-hajj-security` |
| Security branch | `fix/security-dependency-remediation` |
| Branch start SHA | `b59681019fc87a86bd41a465a54301e5615e7814` |
| Original workspace | `D:\erp-hajj-1` on `feature/pilgrim-supervisor-sheet-import` @ `8a6e4b960d241719e2cfaeaa2570cb81df7b9c40` |
| Phase 3 workspace | `D:\erp-hajj-phase3` on `p3/s01-shared-technical-foundation` @ `8e57884453ec77e0b84b6ce4fee6546f41330179` |
| PR #84 | OPEN, unmerged, HEAD `8e57884453ec77e0b84b6ce4fee6546f41330179` |

The security branch did not exist locally or remotely before creation. `D:\erp-hajj-security` was created with:

```text
git worktree add -b fix/security-dependency-remediation D:\erp-hajj-security origin/develop
```

Existing workspaces were not modified by SEC-01. Client repository `RafeeaERP/rafeea-erp` was not accessed.

## Governance inspected

- `docs/00-project/DEFINITION_OF_DONE.md` — other-developer review; no self-merge
- `docs/00-project/TEAM_AND_GIT_WORKFLOW.md` — PR review by the other developer
- `docs/06-security/SECURITY_BASELINE.md` — security-relevant changes require other-developer review
- `docs/00-project/PHASE3_RELEASE_GATES.md` — independent security review remains PENDING carryover
- `docs/00-project/PHASE3_CARRYOVER_REGISTER.md` — independent security review PENDING_EVIDENCE
- `docs/02-architecture/REVIEW_CHECKLIST.md` — lockfile and dependency justification
- `.github/workflows/ci.yml` — authoritative CI inventory
- `docs/08-deployment/ENVIRONMENTS.md`, `DEPLOYMENT.md`, `HOSTINGER_RUNTIME.md`

Automated review and owner acceptance do not replace required independent developer approval before merge.

## Runtime baseline

| Component | Local SEC-01 | CI | Hostinger |
|---|---|---|---|
| PHP | 8.2.12 | 8.3 | 8.2 CloudLinux |
| Composer | 2.8.12 | GitHub runner Composer | deploy uses lockfile install |
| Node.js | 22.14.0 | 22 | unavailable on server; frontend built off-host |
| npm | 10.9.2 | bundled with Node 22 | not used on server |
| Laravel | 12.71.0 baseline | same lockfile | PHP 8.2 compatible `^8.2` |
| Vue | 3.x (`^3.5.40`) | same | static `dist` |
| Vite | 8.3.5 baseline | same | build-time only |
| Vue I18n | 11.4.18 baseline | same | bundled in `dist` |

`backend/composer.json` requires PHP `^8.2` and Laravel `^12.0`. `frontend/package.json` engines: Node `>=20 <25`.

## Fresh baseline audits

Baseline installation used existing lockfiles. Dependencies were not updated during baseline install.

| Audit | Command | Exit | Result |
|---|---|---|---|
| Composer locked | `composer audit --locked --format=json` | 1 expected with findings | 74 advisories, 13 packages, 0 critical, 11 high, 51 medium, 12 low |
| npm runtime | `npm audit --omit=dev --json` | 1 expected with findings | metadata 6 = 1 critical, 3 high, 2 moderate |
| npm full | `npm audit --json` | 1 expected with findings | metadata 10 = 1 critical, 5 high, 4 moderate |

Evidence:

- `docs/audits/sec-01/evidence/composer-audit-locked-baseline.json`
- `docs/audits/sec-01/evidence/npm-audit-omit-dev-baseline.json`
- `docs/audits/sec-01/evidence/npm-audit-full-baseline.json`

Advisory sources: Composer uses GitHub repository advisories and FriendsOfPHP; npm uses the npm advisory database / GitHub advisories.

## Reconciliation with previously reported findings

Fresh Composer results match the previously reported 74 / 13 / 0 critical / 11 high / 51 medium / 12 low.

Fresh npm `--omit=dev` results match the previously reported 6 metadata vulnerabilities.

Discrepancy: the earlier report did not fully inventory the npm full-audit set. Fresh full audit found 10 metadata vulnerabilities, including development-only `vitest` / `@vitest/mocker`, `happy-dom`, and `ws`. Those findings are included in this SEC-01 register.

Previously named packages were confirmed present on the baseline. CVE/GHSA identifiers and affected ranges were taken from the fresh audit JSON, not from the earlier narrative.

## Disposable MySQL 8 identity

Local host MySQL on port 3306 is MariaDB 10.4 and was not used.

SEC-01 MySQL verification used Docker container `erp-hajj-sec01-mysql`:

- Host: `127.0.0.1`
- Port: `33118`
- Database: `erp_hajj_testing`
- Engine: MySQL `8.0.46`
- Contents: disposable test schema plus MySQL system schemas only

`phpunit.mysql.xml` defaults to port 3306 without `force=true`, so process environment `DB_PORT=33118` and `DB_PASSWORD=root` were required.

## Out of scope for this baseline

- No production database access
- No production deployment
- No S01 merge or cherry-pick
- No P3-S02 start
- No Phase 3 plan modification
