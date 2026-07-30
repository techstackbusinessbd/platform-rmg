# Finance, Fiscal and Localization Baseline / Finance, Fiscal ও Localization Baseline

Status: OWNER-APPROVED DOCUMENTATION BASELINE — FINANCIAL EXECUTION NOT AUTHORIZED  
Version: 1.0.0  
Decision: FPA-008 Option A  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Approved phased boundary

| Phase | Documentation scope |
|---|---|
| F1 | Chart of Accounts, fiscal periods, General Ledger, journals and controlled subledger interface |
| F2 | Accounts Payable, Accounts Receivable, cash/bank and reconciliation |
| F3 | Budgeting, fixed assets, costing integration and separately approved statutory packs |

Each phase needs its own complete module pack, specialist review and execution approval.

## Accounting controls

- Separate books per legal entity/company and mandatory balanced double entry.
- Finance Head-owned, versioned Chart of Accounts.
- Journal lifecycle: `Draft → Submitted → Approved → Posted`.
- Posted journals are immutable; correction uses a linked reversal and replacement journal.
- Closed-period posting/reopening and backdating use controlled approval.
- Preparer and approver segregation is mandatory.
- Manual, automated and integration-origin journals are distinguishable and traceable to their source transactions.
- Period-close checklist, trial balance and subledger reconciliation are mandatory evidence.

## Currency and localization

- Functional currency is configurable per legal entity; BDT is the proposed Bangladesh-entity value and is not hard-coded without Finance approval.
- Transaction, functional and reporting currency amounts/rates are preserved.
- Exchange-rate source/type/effective date/version/approval are recorded.
- Precision/minor units come from a controlled currency catalogue.
- Tax, VAT, withholding, fiscal forms and statutory retention use separately versioned localization packs.
- AI/developers cannot infer statutory rates/forms/provider/retention values; Finance/Tax/Legal approval is required.

## Security and boundary

Finance is a restricted data domain. Posting, reversal, period close/open, bank-detail and exchange-rate changes require atomic permissions, segregation of duties, maker-checker and immutable audit. This baseline does not authorize financial posting, opening-balance import, migration, seed, bank integration or production execution.
