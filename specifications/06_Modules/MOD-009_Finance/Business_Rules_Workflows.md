# Document ID: FIN-BR-001 — Finance Rules and Workflows

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED DRAFT | Version: 1.0.0

| ID | Rule |
|---|---|
| FIN-BR-001 | Posted journal debit equals credit; imbalance fails atomically. |
| FIN-BR-002 | Posted journal cannot be edited/deleted; correction uses linked reversal. |
| FIN-BR-003 | Preparer cannot satisfy required independent approval/posting. |
| FIN-BR-004 | Posting uses effective CoA, period, currency, rate and posting-rule versions captured on journal. |
| FIN-BR-005 | Closed period rejects new posting; reopen is separately approved and audited. |
| FIN-BR-006 | Source event key is unique per source system/type/id/version. |
| FIN-BR-007 | Subledger owns operational state; Finance owns accounting representation. |
| FIN-BR-008 | Settlement/allocation cannot exceed open amount except approved adjustment policy. |
| FIN-BR-009 | Exchange/tax calculation stores source, rate/rule version, precision and rounding result. |
| FIN-BR-010 | Bank statement line is matched once unless governed unmatch/reconcile action occurs. |
| FIN-BR-011 | Control-account reconciliation exceptions block relevant close according to profile. |
| FIN-BR-012 | Financial export/report requires scoped permission and records filter/version/hash. |
| FIN-BR-013 | Opening balance/migration uses separately approved balanced package and reconciliation. |
| FIN-BR-014 | Payroll posting is excluded until separately approved HR/payroll contract exists. |

States: Journal `DRAFT → SUBMITTED → APPROVED/REJECTED → POSTED → REVERSED`; Period `OPEN → SOFT_CLOSED → HARD_CLOSED → REOPENED`; invoice `DRAFT → APPROVED → POSTED → PARTIALLY_SETTLED/SETTLED → REVERSED`.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Added immutable double-entry lifecycle | CONTROLLED DRAFT |
