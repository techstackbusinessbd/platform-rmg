# Production Genealogy and Traceability Standard / উৎপাদন বংশানুক্রম ও ট্রেসেবিলিটি মান

Status: OWNER-APPROVED CROSS-CUTTING DOCUMENTATION BASELINE — EXECUTION NOT AUTHORIZED  
Version: 1.1.0  
Decision: FPA-012 Option A  
Approval date: 2026-07-29

## Canonical lineage

`Buyer → PO → Style → Color/Size → Material Lot → Fabric Roll → Lay → Bundle → Piece (configurable) → Carton → Shipment`

Every supported object must be traceable upstream and downstream without overwriting approved history.

## Mandatory movement/event envelope

`event_id` (UUIDv7), tenant/company/factory, object type/id, parent/source references, from/to location, quantity/UOM, previous/new state, actor and acting channel, occurred/recorded time in UTC, source system/device, correlation/causation/idempotency keys, reason, version, approval reference and immutable audit reference.

## Invariants

- Quantity conservation must hold across split, merge, issue, return, transfer, rework and packing, with approved variance/reconciliation rules.
- Parent-child links cannot cross unauthorized tenant/organization/buyer scope.
- Reversal creates compensating events; it never deletes or edits the original event.
- Duplicate device/integration messages are idempotent and visible in reconciliation.
- Negative stock, orphan bundles/cartons, invalid state transitions and double consumption fail closed unless an approved exception workflow exists.
- Barcode/RFID identifiers are unique in their approved namespace and retain reprint/relabel history.
- Material Lot, Fabric Roll, Lay, Bundle, Carton and Shipment traceability are mandatory. Piece-level identity is configured and approved per buyer/order/style/process/risk before production begins; the level cannot be silently reduced after transactions start.
- Barcode/QR is the first identification technology. RFID is limited to a separately approved buyer/process-specific pilot before any broader rollout.
- Split/merge/rework/relabel/repack preserves predecessor/successor identity, actor/reason and quantity conservation.

## Required evidence

Each module RTM must map lineage requirements to DB constraints, API operations, UI/scanner states, permissions, reconciliation reports and positive/negative/concurrency tests.

This baseline does not authorize identifier generation, label printing, scanning, hardware procurement, transactions, migrations, seeds or production execution.
