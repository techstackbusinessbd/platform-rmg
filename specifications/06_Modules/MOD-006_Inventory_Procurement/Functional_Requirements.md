# Document ID: INV-FR-001 — Procurement and Inventory Functional Requirements

## RMG Woven Garments ERP & Production Traceability System

Status: IMPLEMENTATION-READY CONTROLLED DRAFT | Version: 1.0.0 | Language: English + বাংলা

| ID | Requirement | Acceptance topic |
|---|---|---|
| INV-FR-001 | Maintain versioned item/category/UOM/conversion masters. | effective version and uniqueness |
| INV-FR-002 | Maintain supplier qualification, approved categories and status. | inactive/unqualified supplier denial |
| INV-FR-003 | Create demand-linked purchase requisition with amendment history. | order/BOM/plan lineage |
| INV-FR-004 | Route requisition through configured approval tiers. | maker-checker and scope |
| INV-FR-005 | Issue RFQ and record comparable supplier responses. | equal-basis comparison and evidence |
| INV-FR-006 | Approve sourcing comparison with conflict/override reason. | SoD and immutable decision |
| INV-FR-007 | Create/version/approve/cancel purchase order. | amount/quantity/currency/tolerance profile |
| INV-FR-008 | Record delivery schedules and supplier acknowledgements. | SLA and change history |
| INV-FR-009 | Receive material against PO with idempotent receipt identity. | duplicate/over-receipt prevention |
| INV-FR-010 | Place receipt quantity in inspection, quarantine or approved status. | Quality-owned disposition |
| INV-FR-011 | Create material lot and fabric-roll identities retaining supplier identifiers. | FPA-012 genealogy |
| INV-FR-012 | Put away approved stock to governed warehouse/bin/location. | valid location/capacity/status |
| INV-FR-013 | Maintain immutable stock movement ledger and calculated balances. | quantity conservation |
| INV-FR-014 | Reserve available stock for approved demand. | concurrency and priority profile |
| INV-FR-015 | Issue lot/roll stock to lay, bundle, production or authorized cost center. | genealogy and consumption |
| INV-FR-016 | Transfer stock between governed locations with dispatch/receipt reconciliation. | in-transit ownership |
| INV-FR-017 | Process supplier/production return with original-movement lineage. | reversal and disposition |
| INV-FR-018 | Execute blind/cycle/full stock count with freeze rules. | count independence and variance |
| INV-FR-019 | Approve stock adjustment by variance/risk tier. | no direct balance edit |
| INV-FR-020 | Reconcile demand, PO, receipt, QC, stock and issue exceptions. | explainable exception closure |

| ID | Non-functional requirement | Acceptance threshold |
|---|---|---|
| INV-NFR-001 | Tenant and organization isolation | zero cross-tenant read/write; composite FK + RLS |
| INV-NFR-002 | Movement integrity | atomic double-sided transfer; no orphan ledger row |
| INV-NFR-003 | Concurrency | oversubscription/negative available stock prevented under parallel requests |
| INV-NFR-004 | Auditability | actor/time/location/reason/previous/new state for every mutation |
| INV-NFR-005 | Performance | profile-bound P95 for stock inquiry/reservation; exact target fixed before load UAT |
| INV-NFR-006 | Availability | idempotent retry for receipt/issue/transfer commands |
| INV-NFR-007 | Security | restricted price, supplier, adjustment and export permissions |
| INV-NFR-008 | Retention | ledger/genealogy retained by transaction/legal-hold policy |

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created atomic Procurement/Inventory requirements | CONTROLLED DRAFT |
