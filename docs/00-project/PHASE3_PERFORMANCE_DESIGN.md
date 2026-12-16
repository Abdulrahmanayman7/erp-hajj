# Phase 3 — Performance Design (S00.4)

## Verified vs assumed

| Item | Status |
|---|---|
| Hostinger co-located SPA+API topology | Documented in `docs/08-deployment/HOSTINGER_RUNTIME.md` |
| Large-data load tests | NOT_VERIFIED |
| Queue throughput on Hostinger | NOT_VERIFIED |

## Design responses

Pagination on all lists · indexed tenant/season/status columns · C2 aggregates via cached read models with freshness badges · offline sync batching · finance reports async where heavy · attachment size limits · AI usage meters/cost caps · peak emergency burst: queue + rate limits.

Do not provision infrastructure in S00.4.
