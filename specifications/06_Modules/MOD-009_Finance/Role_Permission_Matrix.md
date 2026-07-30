# Document ID: FIN-SEC-001 — Finance Role Permission Matrix

## RMG Woven Garments ERP & Production Traceability System

Status: RESTRICTED CONTROLLED PERMISSION BASELINE | Version: 1.0.0

| Permission | Accountant | AP/AR | Treasury | Controller | Finance Head | Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|
| `finance.book/coa.manage` | propose | — | — | approve | scoped | view |
| `finance.rate.manage` | view | view | propose | approve | scoped | view |
| `finance.posting-rule.manage` | propose | — | — | approve | scoped | view |
| `finance.journal.create/submit` | ✓ | scoped | scoped | scoped | scoped | view |
| `finance.journal.approve` | — | — | — | tiered | ✓ | view |
| `finance.journal.post/reverse` | — | — | — | tiered | ✓ | view |
| `finance.ap/ar.manage` | scoped | ✓ | view | scoped | scoped | view |
| `finance.settlement.execute` | — | scoped | ✓ | tiered | scoped | view |
| `finance.bank.import/reconcile` | — | — | ✓ | approve | scoped | view |
| `finance.period.manage` | — | — | — | propose | approve | view |
| `finance.report.view/export` | scoped | scoped | scoped | ✓ | ✓ | approved export |

Permissions intersect tenant/legal-entity/book/dimension scope. Own preparation/approval/posting combinations are denied where maker-checker requires separation; emergency access is time-bound and audited.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Finance least-privilege matrix | CONTROLLED DRAFT |
