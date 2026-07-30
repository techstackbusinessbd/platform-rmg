# Document ID: COM-DB-001 — Commercial and Shipment Database Specification

## RMG Woven Garments ERP & Production Traceability System

Status: LOGICAL-TO-PHYSICAL CONTRACT READY FOR DBA DETAIL | Version: 1.0.0

| ID | Object | Contract |
|---|---|---|
| COM-DB-001 | `trade_profiles` / versions | buyer/legal-entity/trade settings |
| COM-DB-002 | `shipment_plans` / lines | delivery requirement and planned quantities |
| COM-DB-003 | `shipment_carton_allocations` | carton/order/style/color/size allocation |
| COM-DB-004 | `shipment_bookings` / schedules | carrier/voyage/cutoff/acknowledgement |
| COM-DB-005 | `commercial_documents` / versions | typed draft/issued/amended document identity |
| COM-DB-006 | `commercial_document_lines` | invoice/packing/detail values |
| COM-DB-007 | `document_approvals` | maker-checker evidence |
| COM-DB-008 | `document_attachments` | private object/hash/sensitivity/retention |
| COM-DB-009 | `trade_references` | LC/contract/bank/customs references |
| COM-DB-010 | `external_exchange_messages` | provider/idempotency/payload hash/status |
| COM-DB-011 | `shipment_milestones` | actual time/location/evidence |
| COM-DB-012 | `shipment_exceptions` | quantity/document/bank/transport issue |
| COM-DB-013 | `commercial_finance_events` | idempotent Finance handoff/outbox |
| COM-DB-014 | `shipment_reconciliations` | planned/packed/dispatched/received closure |
| COM-DB-015 | `document_sequences` | legal-entity/type/year atomic numbering |

Composite tenant/buyer/organization FKs, FORCE-RLS, unique sequence/message/carton allocation constraints, fixed precision quantities/money, immutable issued versions and indexes on order/shipment/document/status/date/reference are mandatory. Exact migrations/rollback and retention partition detail precede code.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Commercial data contract | DBA DETAIL PENDING |
