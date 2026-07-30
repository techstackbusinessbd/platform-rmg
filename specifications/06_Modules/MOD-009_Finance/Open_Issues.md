# Document ID: FIN-ISS-001 — Finance Controlled Profile Register

## RMG Woven Garments ERP & Production Traceability System

Status: DEC-061 PROFILE-BASED DISPOSITION APPROVED — FINANCE/TAX/LEGAL VALUES REQUIRED BEFORE UAT  
Version: 1.0.0 | Language: English + বাংলা

| ID | Configurable decision boundary | Implementation contract | Value owner/gate |
|---|---|---|---|
| FIN-OPEN-001 | legal entities/books/fiscal year | effective-dated book/calendar profile | Finance + Legal |
| FIN-OPEN-002 | chart of accounts | versioned CoA with controlled activation/mapping | Finance Controller |
| FIN-OPEN-003 | currency/rate source | rate type/source/cutoff and variance profile | Finance Treasury |
| FIN-OPEN-004 | posting/approval thresholds | journal/source/risk-tiered maker-checker | Finance Controller |
| FIN-OPEN-005 | period close/reopen | restricted workflow, reason/evidence and audit | Finance Head |
| FIN-OPEN-006 | tax/VAT/duty/withholding | jurisdiction/effective-date rule catalogue | Tax/Legal specialist |
| FIN-OPEN-007 | AP/AR settlement and ageing | payment/credit/aging profile | Finance |
| FIN-OPEN-008 | bank reconciliation | bank/account/import adapter and tolerance profile | Treasury + Security |
| FIN-OPEN-009 | costing/accounting event mapping | source-event-to-account mapping version | Finance + Domain owner |
| FIN-OPEN-010 | financial statement/statutory export | approved formula/layout/rounding/profile | Finance + Audit/Tax |

Posted journals are immutable; only governed reversal/correction is permitted. Unknown statutory values block affected UAT/production, never invite developer assumptions.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Replaced empty shell with controlled profile dispositions | APPROVED BOUNDARY |
