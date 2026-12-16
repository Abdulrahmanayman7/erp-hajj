# Phase 3 — Git & CI Strategy

## Current
- Planning branch: `docs/phase3-s00-scope-freeze` (local commits; no push in S00.5)
- Develop baseline: `013a4c4beff58b5e3cedfe3a848713f18294aa6f`
- Client/origin sync: do not assume tree equality from ancestry alone

## Proposed documentation integration (future Owner act)
1. Owner approves planning docs.
2. PR: `docs/phase3-s00-scope-freeze` → `develop` (docs-only) OR squash-merge docs commits.
3. Post-merge CI on develop must PASS before any implementation branch is cut.

## Implementation branches (NOT created in S00.5)
Naming: `p3/s01-shared-foundation`, `p3/s02-dynamic-config`, … (prefix `p3/` avoids Phase 2 `S0x` collisions).

## Commits
Conventional Commits: `feat(p3-s01): …`, `test(p3-s06): …`, `docs(p3): …`

## PR / CI
- Same as Phase 2: Pest + Vitest + tsc + lint; security suites must pass for tenant modules.
- Require review by the other developer (no self-merge) for security-relevant changes.
- Post-merge CI recorded in sprint evidence.

## Release
- No production deploy without separate Owner production authorization.
- Prefer release branch only after S15 readiness + Owner acceptance.

## Conflicts
- Shared contract files: single-writer freeze windows; rebase onto latest develop after docs merge.
