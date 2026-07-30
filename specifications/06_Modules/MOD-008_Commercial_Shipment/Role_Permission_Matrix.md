# Document ID: COM-SEC-001 — Commercial and Shipment Role Permission Matrix

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED PERMISSION BASELINE | Version: 1.0.0

| Permission | Commercial Officer | Commercial Approver | Logistics | Quality | Finance | Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|
| `commercial.profile.manage` | propose | approve | view | — | review | view |
| `shipment.create/allocate` | ✓ | scoped | ✓ | view | view | view |
| `shipment.book` | scoped | ✓ | ✓ | — | — | view |
| `commercial.document.create/submit` | ✓ | — | scoped | — | review | view |
| `commercial.document.approve/issue` | — | ✓ | — | — | tiered | view |
| `commercial.document.amend` | propose | approve | — | — | tiered | view |
| `commercial.integration.execute` | scoped | approve config | scoped | — | scoped | view |
| `shipment.dispatch` | scoped | tiered | ✓ | release only | — | view |
| `shipment.reconcile/close` | scoped | ✓ | scoped | view | acknowledge | view |
| `commercial.export` | scoped | ✓ | scoped | — | scoped | approved export |

Effective access intersects tenant/organization/buyer/order scope; sensitive bank/statutory data has separate field/export permissions and audit.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created least-privilege Commercial matrix | CONTROLLED DRAFT |
