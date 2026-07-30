# Document ID: HRW-SEC-001 — HR and Workforce Permission Matrix

## RMG Woven Garments ERP & Production Traceability System

Status: RESTRICTED CONTROLLED BASELINE | Version: 1.0.0

| Permission | HR Officer | HR Approver | Manager | Security Admin | Planning | Privacy/Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|
| `workforce.person.view/manage` | restricted | restricted | assigned/minimal | identity link only | minimal availability | purpose-bound |
| `workforce.lifecycle.create/approve` | create | approve | request | access action | view minimal | view audit |
| `workforce.assignment.manage` | ✓ | approve | request | scope reconcile | view minimal | view |
| `workforce.skill/roster.manage` | ✓ | scoped | assigned | — | availability | view |
| `workforce.attendance.import/reconcile` | ✓ | approve | view assigned | — | aggregates only | view audit |
| `workforce.restricted-field/document` | purpose-bound | purpose-bound | — | — | — | authorized case |
| `workforce.report/export` | scoped | scoped | assigned | security report | aggregate | approved export |

Role never grants all fields; field/purpose/organization scope and clearance are enforced server-side. Payroll permission does not exist in this pack.
