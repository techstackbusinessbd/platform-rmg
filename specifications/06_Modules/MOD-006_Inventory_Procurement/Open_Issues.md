# Document ID: INV-ISS-001 — Procurement and Inventory Controlled Profile Register

## RMG Woven Garments ERP & Production Traceability System

Status: DEC-061 PROFILE-BASED DISPOSITION APPROVED — INITIAL VALUES REQUIRED BEFORE UAT  
Version: 1.0.0 | Language: English + বাংলা

| ID | Configurable decision boundary | Implementation contract | Value owner/gate |
|---|---|---|---|
| INV-OPEN-001 | item/UOM/category coding | versioned master profile; stable internal ID independent of displayed code | Supply Chain owner before master-data UAT |
| INV-OPEN-002 | supplier qualification/rating | effective-dated criteria and approval workflow | Procurement + Compliance before sourcing UAT |
| INV-OPEN-003 | RFQ comparison and PO approval threshold | currency-aware tiered policy; maker-checker | Procurement + Finance before PO UAT |
| INV-OPEN-004 | over/under receipt tolerance | item/supplier/order profile; hard block outside approved override | Procurement + Warehouse before receipt UAT |
| INV-OPEN-005 | quality inspection requirement | material/category/buyer profile; Quality owns disposition | Quality before receiving UAT |
| INV-OPEN-006 | negative stock | prohibited by default; explicit emergency policy cannot bypass audit/reconciliation | Inventory + Finance before stock UAT |
| INV-OPEN-007 | reservation/allocation priority | versioned order/production priority rules with manual override permission | Planning + Inventory before allocation UAT |
| INV-OPEN-008 | lot/roll/bin identification | FPA-012 barcode-first; supplier/ERP identifiers both retained | Inventory + Production before scanner UAT |
| INV-OPEN-009 | stock adjustment/count variance | tiered threshold and independent approval | Inventory + Finance before count UAT |
| INV-OPEN-010 | valuation/financial posting | inventory owns quantity; Finance owns value/posting contract | Finance before accounting integration UAT |

These are not code constants. Schema/API/UI must support the profiles and preserve effective version in each transaction. Missing initial values block UAT/production activation, not base contract authoring.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Replaced empty shell with controlled profile dispositions | APPROVED BOUNDARY |
