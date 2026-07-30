# Document ID: MNT-SEC-001 — Maintenance Permission Matrix

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED BASELINE | Version: 1.0.0

| Permission | Requester | Technician | Planner | Approver | EHS | Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|
| `maintenance.request.create` | ✓ | ✓ | ✓ | — | ✓ | view |
| `maintenance.asset/plan.manage` | — | scoped | ✓ | approve | review | view |
| `maintenance.work.plan/assign` | — | — | ✓ | scoped | review | view |
| `maintenance.work.execute` | — | ✓ | scoped | — | observe | view |
| `maintenance.work.approve/verify` | — | — | propose | ✓ | safety tier | view |
| `maintenance.calibration.manage` | — | scoped | ✓ | ✓ | review | view |
| `maintenance.report/export` | scoped | scoped | ✓ | ✓ | scoped | approved export |

All permissions intersect organization/factory/location/asset scope; own restricted approval is denied.
