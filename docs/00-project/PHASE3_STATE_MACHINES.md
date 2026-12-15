# Phase 3 — State Machines (S00.4)

## Config version
`draft → previewed → published` · `published → superseded` (rollback creates new published from prior)

## Finance commitment
`draft → posted → closed|cancelled` · posted immutable except audited void path

## Finance payment
`draft → pending_approval → approved → settled|void`

## Finance period
`open → closing → closed` (closed blocks new posts)

## Incident
`reported → triaged → assigned → in_response → resolved → verified_closed` · escalate side-transition allowed from triaged/assigned/in_response

## SOS
`queued_client → received_server → acked → closed` · UI success only at/after `acked`

## Dispatch
`recommended → approved → assigned → acknowledged → in_progress → completed|cancelled`

## Recommendation (AI)
`proposed → under_review → approved|rejected|expired` · never auto-executes side effects
