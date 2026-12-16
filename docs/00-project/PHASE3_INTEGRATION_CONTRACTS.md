# Phase 3 — Integration Contracts (S00.4)

| From | To | Contract | Write? |
|---|---|---|---|
| M05 | SeasonPilgrims/Accommodation/Transportation | Read models only | No |
| M03 | RisksAndComplaints | Optional link ids | No SoT merge |
| M04 | M03 | Dispatch against incident id | Status updates via defined APIs |
| M02 | Contracts/PO/Projects | fin_document_links | No dual postings |
| M07 | All | Read aggregations | No |
| M08 | M02/M03/KPIs | Controlled retrieval tools | No autonomous writes |
| M06 | Any allowlisted write API | Sync push | Server authority |
| Transport breakdowns | M03 | Optional incident spawn | Explicit action |
