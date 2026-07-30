# Document ID: FIN-FR-001 — Finance Functional Requirements

## RMG Woven Garments ERP & Production Traceability System

Status: IMPLEMENTATION-READY CONTROLLED DRAFT — STATUTORY PROFILE GATED | Version: 1.0.0

| ID | Requirement |
|---|---|
| FIN-FR-001 | Maintain legal entities, books, fiscal calendars and accounting policies. |
| FIN-FR-002 | Maintain versioned hierarchical chart of accounts and dimensions. |
| FIN-FR-003 | Maintain currencies, rate types/sources and immutable rate snapshots. |
| FIN-FR-004 | Configure versioned source-event-to-account posting rules. |
| FIN-FR-005 | Create balanced manual journal draft with attachments and dimensions. |
| FIN-FR-006 | Ingest idempotent subledger/source accounting events. |
| FIN-FR-007 | Validate, approve and post journal through maker-checker. |
| FIN-FR-008 | Correct posted entry only by linked reversal and replacement where required. |
| FIN-FR-009 | Manage supplier invoice/AP obligation and settlement lifecycle. |
| FIN-FR-010 | Manage customer invoice/AR obligation and receipt/allocation lifecycle. |
| FIN-FR-011 | Manage cash/bank accounts, statements and reconciliation. |
| FIN-FR-012 | Execute period soft/hard close, reopen and lock controls. |
| FIN-FR-013 | Calculate authorized revaluation/translation with versioned rate/policy. |
| FIN-FR-014 | Maintain jurisdiction/effective-date tax/VAT/withholding rule profiles. |
| FIN-FR-015 | Reconcile control accounts to source subledgers and exceptions. |
| FIN-FR-016 | Produce trial balance, ledger and approved financial statements. |
| FIN-FR-017 | Provide budget/cost-center/project comparison without changing posted actuals. |
| FIN-FR-018 | Preserve full transaction-to-source-to-approval-to-report lineage. |

| ID | Non-functional requirement |
|---|---|
| FIN-NFR-001 | Every posted journal balances debit=credit per book/currency contract. |
| FIN-NFR-002 | Posted history is immutable and tamper-evident. |
| FIN-NFR-003 | Restricted financial data uses least privilege, field/export controls and full audit. |
| FIN-NFR-004 | Source event and bank import retries are idempotent. |
| FIN-NFR-005 | Monetary calculations use fixed precision and explicit rounding. |
| FIN-NFR-006 | Cross-tenant/legal-entity/book access is denied without disclosure. |
| FIN-NFR-007 | Close/report performance thresholds are profile-tested before UAT. |
| FIN-NFR-008 | Retention/legal hold and backup/restore meet statutory profile. |

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created atomic Finance requirements | CONTROLLED DRAFT |
