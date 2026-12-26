# SEC-01 Security CI Gate Proposal

> Status: Proposal only. Permanent merge-blocking thresholds were not activated. GitHub branch protection / rulesets were not changed.

## Current workflow verification

File: `.github/workflows/ci.yml`

| Job | Step | Command | Current enforcement |
|---|---|---|---|
| Backend (Laravel) | Composer security audit | `composer audit` | `continue-on-error: true` |
| Frontend (Vue) | npm security audit | `npm audit --omit=dev` | `continue-on-error: true` |

Triggers currently include push to `main`, `develop`, and `feature/s08-seasonal-templates`, pull requests to `main`/`develop`, and `workflow_dispatch`.

Because both audit steps continue on error, unresolved advisories do not fail CI. Audit command failure can also be treated as a non-blocking step.

Existing CI checks were not weakened.

## Proposed enforceable policy

This proposal requires separate owner approval before activation.

1. Composer runtime and development advisories are both in scope. Use `composer audit --locked` and fail on any unresolved advisory unless an approved exception exists.
2. npm runtime advisories (`npm audit --omit=dev`) and development advisories (`npm audit`) are both in scope.
3. Unresolved critical or high findings block the security gate.
4. Moderate / medium and low findings remain visible, machine-readable, and tracked. They do not silently disappear.
5. Audit execution failures are not treated as clean results. Non-zero exit caused by tool/network/invalid JSON fails the gate.
6. Invalid or empty audit output fails the gate.
7. Existing advisory exceptions require explicit owner approval, justification, expiry, and compensating controls.
8. Exceptions without expiry are invalid.
9. Evidence artifacts are uploaded in machine-readable JSON.
10. The gate runs on pull requests targeting `develop`/`main` and on pushes to `develop`.
11. After owner approval, the security jobs become required status checks.
12. Branch protection or ruleset enforcement is a separate owner action.

Recommended first activation threshold:

- Block on critical and high.
- Report moderate/medium and low without blocking until a later owner decision.

## Proposed workflow changes (not applied)

```yaml
- name: Composer security audit
  run: composer audit --locked --format=json | tee composer-audit.json
  # continue-on-error removed after owner approval

- name: npm runtime security audit
  run: npm audit --omit=dev --json | tee npm-audit-omit-dev.json

- name: npm full security audit
  run: npm audit --json | tee npm-audit-full.json
```

A small parser should fail the job when:

- the audit process cannot run
- JSON is invalid
- critical or high findings remain without an unexpired approved exception

## Current remaining finding versus this policy

After SEC-01-OD-001, Composer locked audit, npm runtime audit, and npm full audit all report zero findings. If the proposed high/critical blocking gate were activated after owner approval, the current remediated branch would satisfy that threshold. Permanent activation still requires separate owner authorization.

## Explicit non-actions

- PERMANENT_SECURITY_GATE_ACTIVATED = NO
- BRANCH_PROTECTION_CHANGED = NO
- No advisory ignore rules were added
- No `continue-on-error` flags were removed in this local assignment
