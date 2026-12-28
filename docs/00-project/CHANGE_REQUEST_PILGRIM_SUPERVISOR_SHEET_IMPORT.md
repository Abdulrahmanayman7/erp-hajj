# [Change Request] Pilgrim supervisor-sheet import (XLSX)

> Status: **Approved** (2026-11-30) — Owner directed implementation (`نفّذ`)
> Decided: 2026-11-30
> Template: `.github/ISSUE_TEMPLATE/change-request.md`

## Requested Change

Add a professional bulk import for pilgrims from the operational Excel sheet **«توزيع الحجاج على المشرفين»**:

1. Upload `.xlsx` with the sheet’s nine Arabic columns.
2. User selects the target **Season** in the UI (not from the sheet).
3. Persist identity fields including new `date_of_birth` and `city`.
4. Map **رقم الحجز** → season family group; **الباص** → season pilgrim group (auto create-by-name).
5. Partial success: commit valid rows; return downloadable error report for failed rows.

## Type

- [x] New feature outside current MVP scope
- [x] Change to an approved requirement or workflow (DOB was previously out of schema for pilgrims)
- [ ] Change to an architecture decision (requires ADR update/supersede)
- [ ] Removal/descoping

## Justification

Campaign operators receive pilgrim lists as Excel supervisor-distribution sheets (~700+ rows). Manual one-by-one entry is not operationally viable. Import must bind rows to an existing season and preserve family/bus grouping from the sheet.

## Impact Assessment

- Affected modules: [16-season-and-pilgrims](../09-modules/16-season-and-pilgrims/)
- Affected documents: module DATA_MODEL / API / PERMISSIONS / UI / TEST_PLAN / ACCEPTANCE; this Change Request
- Database / API / UI: `pilgrims.date_of_birth`, `pilgrims.city`; `GET/POST /pilgrims/import*`; UI import drawer; Composer package `phpoffice/phpspreadsheet`
- Tenant isolation, permissions, audit: new `pilgrims.import`; summary audit `PILGRIM_IMPORT_COMPLETED`; tenancy fail-closed; closed seasons rejected

## Decision

- [x] Approved
- [ ] Rejected
- [ ] Deferred to roadmap

**Decided by:** Project Owner — **Date:** 2026-11-30
