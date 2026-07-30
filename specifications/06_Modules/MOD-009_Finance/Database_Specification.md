# Document ID: FIN-DB-001 — Finance Database Specification

## RMG Woven Garments ERP & Production Traceability System

Status: LOGICAL-TO-PHYSICAL CONTRACT READY FOR DBA DETAIL | Version: 1.0.0

| ID | Object | Contract |
|---|---|---|
| FIN-DB-001 | `finance_legal_entities` / `finance_books` | scoped books/policy/base currency |
| FIN-DB-002 | `fiscal_calendars` / `fiscal_periods` | non-overlapping periods/status |
| FIN-DB-003 | `chart_accounts` / versions | hierarchy/type/effective status |
| FIN-DB-004 | `finance_dimensions` / values | cost center/project/approved dimensions |
| FIN-DB-005 | `currency_rates` | source/type/effective timestamp/version |
| FIN-DB-006 | `posting_rules` / lines | source event to account/dimension mapping |
| FIN-DB-007 | `journals` / `journal_lines` | balanced versioned draft/posted entry |
| FIN-DB-008 | `journal_approvals` | immutable maker-checker evidence |
| FIN-DB-009 | `source_accounting_events` | unique idempotent source payload/hash |
| FIN-DB-010 | `ap_documents` / `ap_allocations` | supplier obligation/settlement |
| FIN-DB-011 | `ar_documents` / `ar_allocations` | customer obligation/receipt |
| FIN-DB-012 | `cash_bank_accounts` / `bank_statement_lines` | restricted statement/match lifecycle |
| FIN-DB-013 | `bank_reconciliations` / matches | one-to-one/many governed match evidence |
| FIN-DB-014 | `tax_rule_versions` / `tax_calculations` | jurisdiction/effective rule/result |
| FIN-DB-015 | `finance_reconciliation_exceptions` | source/control/close exception workflow |
| FIN-DB-016 | `finance_report_snapshots` | report parameters/version/hash/lineage |

Mandatory controls: composite tenant/legal-entity/book FKs, FORCE-RLS, fixed-precision numeric, journal balanced deferred constraint/transaction validation, unique source event, closed-period enforcement, immutable posted rows, non-overlapping effective versions, partition/index plan for journal lines and audit. Exact migration/rollback/reconciliation plan precedes code.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Finance data contract | DBA DETAIL PENDING |
