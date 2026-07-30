# Document ID: INV-RPT-001 — Procurement and Inventory Reports and Notifications

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED CATALOGUE | Version: 1.0.0

| ID | Report/KPI | Grain/owner |
|---|---|---|
| INV-RPT-001 | Purchase requisition ageing | requisition/status/owner; Procurement |
| INV-RPT-002 | RFQ and supplier comparison | RFQ/item/supplier; Procurement |
| INV-RPT-003 | PO commitment and delivery performance | PO schedule/supplier; Procurement |
| INV-RPT-004 | Receipt and quality-hold ageing | receipt/lot/roll/status; Inventory + Quality |
| INV-RPT-005 | Stock on hand/available/reserved/in-transit | item/lot/roll/location; Inventory |
| INV-RPT-006 | Stock movement ledger | movement/line; Inventory Controller |
| INV-RPT-007 | Slow/non-moving and expiry risk | item/location/age band; Supply Chain |
| INV-RPT-008 | Count variance and adjustments | count/item/location/reason; Finance + Inventory |
| INV-RPT-009 | Demand-to-issue reconciliation | order/BOM/demand/item; Planning |
| INV-RPT-010 | Supplier OTIF/quality score | supplier/period/category; Procurement + Quality |

Notifications: approval due/escalated, PO delivery overdue, receipt tolerance exception, quality hold ageing, reservation shortage/expiry, transfer overdue, count variance approval and reconciliation exception. Durable outbox, dedupe, retry and user preference rules apply.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created report/KPI/notification catalogue | CONTROLLED DRAFT |
