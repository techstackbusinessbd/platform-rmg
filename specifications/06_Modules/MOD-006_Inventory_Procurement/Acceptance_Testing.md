# Document ID: INV-TC-001 — Procurement and Inventory Acceptance Tests

## RMG Woven Garments ERP & Production Traceability System

Status: EXACT SCENARIO CATALOGUE — FIXTURE VALUES TO BE LOCKED WITH OPENAPI | Version: 1.0.0

| ID | Scenario | Expected result |
|---|---|---|
| INV-TC-001 | create valid item/UOM version | 201; version/audit persisted |
| INV-TC-002 | duplicate governed item code | stable conflict; no row added |
| INV-TC-003 | requisition from approved demand | linked quantities and audit created |
| INV-TC-004 | requester attempts own required approval | forbidden; no transition |
| INV-TC-005 | compare unequal RFQ bases | validation identifies missing basis |
| INV-TC-006 | approve and amend PO | old version immutable; successor linked |
| INV-TC-007 | duplicate receipt idempotency key | original result returned; one ledger effect |
| INV-TC-008 | receipt exceeds tolerance | blocked unless authorized override evidence |
| INV-TC-009 | quarantined stock reservation | denied as unavailable |
| INV-TC-010 | lot/fabric-roll creation | supplier/ERP genealogy preserved |
| INV-TC-011 | concurrent reservations exceed availability | one or more conflicts; no oversubscription |
| INV-TC-012 | issue specific roll to lay | movement and genealogy/remaining quantity correct |
| INV-TC-013 | cross-tenant issue/read | zero disclosure/write; audit denial |
| INV-TC-014 | transfer dispatch then receive | balanced source/in-transit/destination ledger |
| INV-TC-015 | receive transfer twice | duplicate denied/idempotent; no extra stock |
| INV-TC-016 | blind count by unauthorized viewer | counted quantity hidden/forbidden |
| INV-TC-017 | approved adjustment | linked count/exception and immutable ledger entry |
| INV-TC-018 | direct negative-stock attempt | transaction fails atomically |
| INV-TC-019 | expired reservation release | availability restored once with audit |
| INV-TC-020 | rebuild balance from ledger | projection reconciles exactly or exception raised |

Each executable case must fix tenant/users/permissions/profile versions/records, request headers/body, expected status/error/body/state/audit, cleanup and evidence URI. Security, DB and concurrency variants are separately countable.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created executable-detail scenario catalogue | CONTROLLED DRAFT |
