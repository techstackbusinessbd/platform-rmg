# Document ID: INV-BR-001 — Procurement and Inventory Business Rules and Workflows

## RMG Woven Garments ERP & Production Traceability System

Status: IMPLEMENTATION-READY CONTROLLED DRAFT | Version: 1.0.0

| ID | Rule |
|---|---|
| INV-BR-001 | Approved PO is immutable; amendment creates a new linked version. |
| INV-BR-002 | Requester cannot finally approve their own threshold-controlled requisition/PO. |
| INV-BR-003 | Receipt cannot exceed remaining schedule plus captured tolerance without approved override. |
| INV-BR-004 | Quarantined/rejected stock is unavailable for normal reservation/issue. |
| INV-BR-005 | Stock balance is derived from immutable movements; direct balance edit is prohibited. |
| INV-BR-006 | Negative on-hand or available stock is denied by default. |
| INV-BR-007 | Lot/roll split, merge, issue and return conserve quantity and identity lineage. |
| INV-BR-008 | Reservation is demand-bound, expires/releases by governed event and cannot exceed available stock. |
| INV-BR-009 | Transfer is `DRAFT → DISPATCHED → RECEIVED` or governed cancel/reject; dispatch and receipt are distinct actors where required. |
| INV-BR-010 | Adjustment requires count/exception source, reason, evidence and tiered approval. |
| INV-BR-011 | UOM conversion uses the effective approved conversion version and fixed precision. |
| INV-BR-012 | Supplier return reverses availability through a linked movement, not deletion. |
| INV-BR-013 | Tenant/company/factory/warehouse/bin status must be active for new movement. |
| INV-BR-014 | Duplicate command key returns the original safe result, never a second movement. |
| INV-BR-015 | Finance owns valuation/posting; Inventory owns physical quantity and emits governed accounting events. |

## Workflow states

- Requisition: `DRAFT → SUBMITTED → APPROVED/REJECTED → SOURCED/CANCELLED`.
- Purchase order: `DRAFT → SUBMITTED → APPROVED → ACKNOWLEDGED → PARTIALLY_RECEIVED/FULLY_RECEIVED → CLOSED`, with linked amendment/cancel.
- Receipt: `RECORDED → QUARANTINED/INSPECTION → APPROVED/REJECTED → PUT_AWAY/RETURNED`.
- Count: `PLANNED → FROZEN → COUNTED → RECONCILED → APPROVED → POSTED`.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created deterministic rules and lifecycle states | CONTROLLED DRAFT |
