# P3-S01 — Database Migration Evidence

## Tables

### `p3_idempotency_keys`

Matches DATABASE.md: tenant FK CASCADE, unique `(tenant_id,key)`, indexes on expires/route, TTL 72h via app + purge command.

### `p3_feature_flags`

Matches DATABASE.md: tenant FK, nullable `season_id`, generated `season_key` = `IFNULL(season_id,0)`, unique `(tenant_id,flag_key,season_key)`, default `enabled=0`.

## Migration / rollback

| Engine | Action | Result |
|---|---|---|
| SQLite `:memory:` | migrate + `migrate:rollback --step=2` + migrate | PASS |
| MySQL 8.0.46 disposable (`33117`, `erp_hajj_testing`) | same | PASS |

Host MariaDB `3306` / `erp_hajj` was not targeted.
