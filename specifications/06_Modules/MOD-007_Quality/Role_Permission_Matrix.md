# Document ID: QMS-SEC-001 — Quality Role Permission Matrix

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED PERMISSION BASELINE | Version: 1.0.0

| Permission | Inspector | Quality Supervisor | Quality Head | Production | Compliance | Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|
| `quality.master.manage` | — | scoped | ✓ | — | view | view |
| `quality.profile.manage` | — | propose | approve | — | review | view |
| `quality.inspection.create/execute` | ✓ | ✓ | scoped | view | view | view |
| `quality.inspection.complete` | scoped | ✓ | ✓ | — | — | view |
| `quality.hold.create` | scoped | ✓ | ✓ | view | scoped | view |
| `quality.hold.release` | — | tiered | ✓ | — | tiered | view |
| `quality.disposition.create` | propose | ✓ | tiered | acknowledge | review | view |
| `quality.ncr.create` | ✓ | ✓ | ✓ | scoped | ✓ | view |
| `quality.capa.manage` | scoped | ✓ | ✓ | assigned | ✓ | view |
| `quality.capa.approve` | — | tiered | ✓ | — | tiered | view |
| `quality.report.view/export` | scoped | scoped | ✓ | scoped | scoped | approved export |

Effective access always intersects tenant/organization/buyer/order scope. Own-action approval is denied where independence is required.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created least-privilege Quality matrix | CONTROLLED DRAFT |
