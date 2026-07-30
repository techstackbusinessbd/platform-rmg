# Document ID: INV-DB-001 — Procurement and Inventory Database Specification

## RMG Woven Garments ERP & Production Traceability System

Status: LOGICAL-TO-PHYSICAL CONTRACT READY FOR DBA DETAIL | Version: 1.0.0

All tenant rows carry UUIDv7 `id`, `tenant_id`, applicable company/factory scope, status/version, created/updated actor/time and composite tenant FKs. Transaction history is append-only/versioned.

| ID | Table/object | Purpose and key integrity |
|---|---|---|
| INV-DB-001 | `inventory_items` | tenant item identity; unique governed code/version |
| INV-DB-002 | `inventory_uoms` / `inventory_uom_conversions` | effective-dated fixed-precision conversion |
| INV-DB-003 | `suppliers` / `supplier_qualifications` | supplier status/category/evidence |
| INV-DB-004 | `purchase_requisitions` / `purchase_requisition_lines` | demand-linked versioned request |
| INV-DB-005 | `request_approvals` | immutable maker-checker decision/evidence |
| INV-DB-006 | `rfqs` / `rfq_lines` / `rfq_responses` | comparable sourcing records |
| INV-DB-007 | `purchase_orders` / `purchase_order_lines` | versioned order and captured profiles |
| INV-DB-008 | `purchase_delivery_schedules` | due quantity/date/acknowledgement |
| INV-DB-009 | `goods_receipts` / `goods_receipt_lines` | idempotent PO receipt |
| INV-DB-010 | `material_lots` / `fabric_rolls` | supplier-to-ERP genealogy identities |
| INV-DB-011 | `warehouses` / `storage_locations` | governed location hierarchy |
| INV-DB-012 | `stock_movements` / `stock_movement_lines` | immutable quantity ledger; unique command key |
| INV-DB-013 | `stock_balances` | transactionally maintained projection, rebuildable from ledger |
| INV-DB-014 | `stock_reservations` | demand/lot/location allocation and expiry |
| INV-DB-015 | `stock_transfers` / `stock_transfer_lines` | dispatch/receipt lifecycle and in-transit quantity |
| INV-DB-016 | `stock_counts` / `stock_count_lines` | blind count, freeze and variance |
| INV-DB-017 | `stock_adjustment_requests` | approved variance correction source |
| INV-DB-018 | `inventory_reconciliation_exceptions` | cross-process exception/closure evidence |

Required physical controls: composite tenant FKs; FORCE-RLS; check constraints for positive quantities and lifecycle codes; unique active item/code and command keys; indexes on item/lot/roll/location/status/demand/date; exclusion/locking strategy preventing overlapping active reservation beyond available quantity; partition strategy for high-volume movement lines.

## Migration order

Master/UOM/location → supplier → requisition/RFQ/PO → receipt/lot/roll → movement/balance/reservation → transfer/count/adjustment → reconciliation. Exact migration IDs and rollback classes are required before implementation.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created object/integrity/migration contract | DBA DETAIL PENDING |
