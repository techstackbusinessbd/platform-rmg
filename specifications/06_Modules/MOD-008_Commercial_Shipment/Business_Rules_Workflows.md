# Document ID: COM-BR-001 — Commercial and Shipment Rules and Workflows

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED DRAFT | Version: 1.0.0

| ID | Rule |
|---|---|
| COM-BR-001 | MOD-003 owns delivery requirement; MOD-008 owns booking/shipment/document execution. |
| COM-BR-002 | Only packed, unshipped, quality-released cartons may be allocated. |
| COM-BR-003 | Allocation/split/repack conserves carton and order/color/size quantity. |
| COM-BR-004 | Issued document cannot be overwritten; correction is linked amendment/cancellation. |
| COM-BR-005 | Issuer cannot satisfy required independent approval. |
| COM-BR-006 | Document numbering uses legal-entity/profile sequence with atomic uniqueness. |
| COM-BR-007 | Dispatch requires active booking, document checklist, quality release and authorized allocation. |
| COM-BR-008 | External retry uses stable message/idempotency key and reconciliation status. |
| COM-BR-009 | Statutory/trade profile version is captured on issued document. |
| COM-BR-010 | Financial event handoff cannot directly post/change Finance ledger. |
| COM-BR-011 | Shipment closure fails while unresolved quantity/document/bank exceptions remain. |
| COM-BR-012 | Sensitive attachments use least privilege, integrity metadata and legal hold. |

States: Shipment `DRAFT → PLANNED → BOOKED → DOCUMENT_READY → READY_TO_DISPATCH → DISPATCHED → DELIVERED → RECONCILED → CLOSED`; document `DRAFT → REVIEW → APPROVED → ISSUED → AMENDED/CANCELLED`.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Added controlled shipment/document lifecycle | CONTROLLED DRAFT |
