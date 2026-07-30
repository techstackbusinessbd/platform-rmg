# Document ID: COM-FR-001 — Commercial and Shipment Functional Requirements

## RMG Woven Garments ERP & Production Traceability System

Status: IMPLEMENTATION-READY CONTROLLED DRAFT | Version: 1.0.0

| ID | Requirement |
|---|---|
| COM-FR-001 | Maintain versioned buyer/bank/carrier/port/incoterm/trade profiles. |
| COM-FR-002 | Create shipment plan from approved order delivery requirements. |
| COM-FR-003 | Allocate eligible released cartons preserving order/style/color/size quantities. |
| COM-FR-004 | Create booking request and record carrier acknowledgement/cutoffs. |
| COM-FR-005 | Prepare versioned commercial invoice and packing list. |
| COM-FR-006 | Prepare governed export-document checklist/package. |
| COM-FR-007 | Route draft documents through maker-checker and issue immutable versions. |
| COM-FR-008 | Amend/cancel issued documents through linked controlled correction. |
| COM-FR-009 | Record LC/contract/bank references and discrepancies. |
| COM-FR-010 | Exchange documents/status with approved carrier/customs/bank adapters. |
| COM-FR-011 | Dispatch shipment only after carton, quality and document gates pass. |
| COM-FR-012 | Record transport milestones, proof and exception/escalation. |
| COM-FR-013 | Reconcile planned/packed/dispatched/received quantities and weights. |
| COM-FR-014 | Handoff receivable/proceeds events to Finance without owning ledger posting. |
| COM-FR-015 | Close shipment after documentary, quantity and financial handoff reconciliation. |
| COM-FR-016 | Trace shipment backward to carton/bundle/production/material and forward to issued documents. |

| ID | Non-functional requirement |
|---|---|
| COM-NFR-001 | Commercial/bank/statutory data uses restricted permissions and encrypted private attachments. |
| COM-NFR-002 | Issued documents and dispatch evidence are immutable and integrity-hashed. |
| COM-NFR-003 | External exchange is idempotent, signed/authenticated where applicable and fully reconciled. |
| COM-NFR-004 | Cross-tenant/buyer/organization disclosure is zero. |
| COM-NFR-005 | Export/report performance and large-document limits are profile-tested before UAT. |
| COM-NFR-006 | Retention follows longest legal/contract/hold rule. |

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created atomic Commercial/Shipment requirements | CONTROLLED DRAFT |
