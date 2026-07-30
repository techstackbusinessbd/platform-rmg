# Document ID: FIN-API-001 — Finance API Specification

## RMG Woven Garments ERP & Production Traceability System

Status: OPERATION CONTRACT READY FOR OPENAPI AUTHORING | Version: 1.0.0

All `/api/v1/finance` operations require Sanctum, step-up where privileged, tenant/legal-entity/book scope, standard errors/audit, optimistic concurrency and idempotency on source/import/posting commands.

| ID | Method/path | Permission |
|---|---|---|
| FIN-API-001 | `GET /finance/books` | `finance.book.view` |
| FIN-API-002 | `POST /finance/books` | `finance.book.manage` |
| FIN-API-003 | `POST /finance/chart-accounts` | `finance.coa.manage` |
| FIN-API-004 | `POST /finance/currency-rates` | `finance.rate.manage` |
| FIN-API-005 | `POST /finance/posting-rules` | `finance.posting-rule.manage` |
| FIN-API-006 | `POST /finance/journals` | `finance.journal.create` |
| FIN-API-007 | `POST /finance/journals/{id}/submit` | `finance.journal.submit` |
| FIN-API-008 | `POST /finance/journals/{id}/decisions` | `finance.journal.approve` |
| FIN-API-009 | `POST /finance/journals/{id}/post` | `finance.journal.post` |
| FIN-API-010 | `POST /finance/journals/{id}/reverse` | `finance.journal.reverse` |
| FIN-API-011 | `POST /finance/source-events` | `finance.source-event.ingest` |
| FIN-API-012 | `POST /finance/ap-documents` | `finance.ap.manage` |
| FIN-API-013 | `POST /finance/ar-documents` | `finance.ar.manage` |
| FIN-API-014 | `POST /finance/settlements` | `finance.settlement.execute` |
| FIN-API-015 | `POST /finance/bank-statements/import` | `finance.bank.import` |
| FIN-API-016 | `POST /finance/bank-reconciliations` | `finance.bank.reconcile` |
| FIN-API-017 | `POST /finance/periods/{id}/decisions` | `finance.period.manage` |
| FIN-API-018 | `GET /finance/reports/{reportCode}` | `finance.report.view` |

Errors: unbalanced journal, invalid/closed period, inactive account, currency/rate missing, duplicate source event/import, stale version, own approval, invalid transition, settlement excess, reconciliation conflict, forbidden sensitive export.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Finance operation inventory | OPENAPI NEXT |
