# Master and Reference Data Governance Baseline / Master ও Reference Data শাসনমান

Status: OWNER-APPROVED DOCUMENTATION BASELINE — DATA LOAD/MUTATION NOT AUTHORIZED  
Version: 1.0.0  
Decision: FPA-007 Option A  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Accountable ownership

| Domain | Accountable owner role |
|---|---|
| Organization, factory, unit, floor and line | Administration/System Owner |
| Buyer, brand, season and product/style reference | Merchandising Head |
| Supplier, material and sourcing reference | Procurement Head |
| Warehouse, location, UOM and inventory classification | Supply Chain/Warehouse Head |
| Process, operation, machine type and capacity reference | Production/IE Head |
| Defect, inspection, AQL and quality reference | Quality Head |
| Commercial, shipment and export reference | Commercial Head |
| Chart of accounts, fiscal and currency reference | Finance Head, subject to FPA-008 |
| Employee and workforce reference | HR Head, subject to FPA-009 |
| Shared technical/cross-domain reference | Data Governance Owner plus affected domain owner |

Named individuals/delegates and effective periods are recorded before operational use; role labels do not grant application permission by themselves.

## Controlled initial-data/import policy

- Hidden production business-data seeds are prohibited.
- Initial master data uses an approved CSV/XLSX/API import package with owner, source, version, effective date, checksum and approval evidence.
- Dry-run validation, deterministic rejection report, idempotency and before/after count/reconciliation are mandatory.
- Duplicate, invalid-reference and unauthorized cross-scope rows fail closed.
- Sensitive changes follow the applicable maker-checker class.
- Approved/in-use master records are deactivated, versioned or superseded; hard deletion is prohibited.
- Correction/reversal packages preserve the original import and audit history; destructive rollback is prohibited.
- Development/test fixtures are explicitly synthetic and isolated from production data.
- Framework-required technical bootstrap records require a separately approved bootstrap task.

## Explicit boundary

This baseline does not approve any business master value, production import, seed execution or data mutation. Finance and HR data remain subject to FPA-008 and FPA-009 respectively.
