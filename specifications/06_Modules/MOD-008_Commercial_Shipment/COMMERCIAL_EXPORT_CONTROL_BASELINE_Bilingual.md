# Commercial and Export Control Baseline / Commercial ও Export Control Baseline

Status: OWNER-APPROVED DOCUMENTATION BASELINE — DOCUMENT ISSUANCE/EXTERNAL EXECUTION NOT AUTHORIZED  
Version: 1.0.0  
Decision: FPA-010 Option A  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Approved phased boundary

| Phase | Documentation scope |
|---|---|
| C1 | Buyer contract/PO reference, Proforma Invoice, sales contract/LC reference and amendment control |
| C2 | Packing/shipment facts, commercial invoice, packing list and controlled export-document package |
| C3 | Bank, customs, forwarder/carrier and proceeds/reconciliation integrations after separate approval |

## Authority boundaries

- ERP Order Management owns approved order/style/quantity and commercial references.
- Packing/Shipment owns carton, quantity, weight and shipment genealogy facts.
- Commercial owns the approved commercial/export document version.
- Bank owns external LC/advice/payment status; customs/regulatory platform owns submission/acceptance status; carrier/forwarder owns booking/transport milestones.
- External status cannot silently overwrite ERP transaction truth.

## Document controls

- Every document has controlled type, version, owner, effective date and source.
- Lifecycle: `Draft → Reviewed → Approved → Issued → Amended/Cancelled`.
- Issued versions are immutable; amendments create linked successor versions.
- Invoice, packing-list, LC-amendment and bank-submission packages require maker-checker.
- Order/carton/shipment/invoice quantity, currency, value and weight are cross-reconciled.
- Duplicate document numbers and conflicting active versions fail closed.
- Buyer/country/bank/shipment checklists are configurable; download/export requires permission, reason and audit.
- Snapshot/hash and attachment-integrity evidence is retained.
- Incoterm, currency, port, HS/customs code and bank references come from controlled master data.

## Statutory and execution boundary

Forms, HS/customs classification, export declarations, LC/bank clauses, country restrictions, retention, fees/taxes/charges and regulatory deadlines require Commercial/Bank/Legal/Compliance approval. No export-document issuance, bank/customs/carrier integration, credential use, financial transaction, migration, seed or production execution is authorized.
