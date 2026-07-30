# Document ID: INV-API-001 — Procurement and Inventory API Specification

## RMG Woven Garments ERP & Production Traceability System

Status: OPERATION CONTRACT READY FOR OPENAPI AUTHORING | Version: 1.0.0

All endpoints use `/api/v1`, Sanctum, tenant context, permission + data scope, standard envelope/error catalogue, optimistic concurrency and audit metadata. Mutating commands use `Idempotency-Key` where retry is possible.

| ID | Method/path | Permission | Success |
|---|---|---|---|
| INV-API-001 | `GET /inventory/items` | `inventory.item.view` | 200 |
| INV-API-002 | `POST /inventory/items` | `inventory.item.manage` | 201 |
| INV-API-003 | `POST /procurement/requisitions` | `procurement.requisition.create` | 201 |
| INV-API-004 | `POST /procurement/requisitions/{id}/submit` | `procurement.requisition.submit` | 200 |
| INV-API-005 | `POST /procurement/requisitions/{id}/decisions` | `procurement.requisition.approve` | 200 |
| INV-API-006 | `POST /procurement/rfqs` | `procurement.rfq.manage` | 201 |
| INV-API-007 | `POST /procurement/rfqs/{id}/responses` | `procurement.rfq.response` | 201 |
| INV-API-008 | `POST /procurement/comparisons/{id}/decisions` | `procurement.sourcing.approve` | 200 |
| INV-API-009 | `POST /procurement/purchase-orders` | `procurement.po.create` | 201 |
| INV-API-010 | `POST /procurement/purchase-orders/{id}/decisions` | `procurement.po.approve` | 200 |
| INV-API-011 | `POST /inventory/receipts` | `inventory.receipt.create` | 201 |
| INV-API-012 | `POST /inventory/receipts/{id}/dispositions` | `inventory.receipt.disposition` | 200 |
| INV-API-013 | `POST /inventory/receipts/{id}/put-away` | `inventory.putaway.execute` | 200 |
| INV-API-014 | `GET /inventory/stock` | `inventory.stock.view` | 200 |
| INV-API-015 | `POST /inventory/reservations` | `inventory.reserve` | 201 |
| INV-API-016 | `POST /inventory/issues` | `inventory.issue` | 201 |
| INV-API-017 | `POST /inventory/transfers` | `inventory.transfer.create` | 201 |
| INV-API-018 | `POST /inventory/transfers/{id}/receive` | `inventory.transfer.receive` | 200 |
| INV-API-019 | `POST /inventory/counts` | `inventory.count.manage` | 201 |
| INV-API-020 | `POST /inventory/adjustments/{id}/decisions` | `inventory.adjustment.approve` | 200 |

Required errors include unauthenticated, forbidden, tenant/scope mismatch, inactive reference, validation, duplicate command, stale version, invalid transition, insufficient stock, tolerance exceeded, quality hold, conflict and rate limit.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created REST operation inventory | OPENAPI AUTHORING NEXT |
