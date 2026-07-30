# Document ID: HRW-FR-001 — HR and Workforce Functional Requirements

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED DRAFT — PRIVACY/LEGAL PROFILE GATED | Version: 1.0.0

| ID | Requirement |
|---|---|
| HRW-FR-001 | Maintain restricted employee/workforce identity linked to but distinct from Core login identity. |
| HRW-FR-002 | Maintain effective-dated employment, company/factory/unit/department/floor/line assignment. |
| HRW-FR-003 | Maintain job/grade/designation/employment-type reference profiles. |
| HRW-FR-004 | Onboard worker through approved identity/document/assignment checklist. |
| HRW-FR-005 | Process transfer, promotion, contract renewal, suspension and separation as versioned lifecycle actions. |
| HRW-FR-006 | Trigger immediate Core access reduction/revocation on effective separation/suspension event. |
| HRW-FR-007 | Maintain skill/certification/training records and expiry. |
| HRW-FR-008 | Maintain shift/roster/availability context for Planning and Production. |
| HRW-FR-009 | Import/reconcile attendance events from approved source without treating device as authorization authority. |
| HRW-FR-010 | Manage leave/absence availability context with approval and balance source boundary. |
| HRW-FR-011 | Govern restricted documents, emergency contacts and sensitive attributes. |
| HRW-FR-012 | Support worker data correction/access/retention/legal-hold workflow by approved privacy policy. |
| HRW-FR-013 | Provide headcount, turnover, attendance, skill and training compliance reports. |
| HRW-FR-014 | Emit governed workforce events to Core/Planning/Maintenance/EHS; no direct cross-module mutation. |

NFR: `HRW-NFR-001` strict tenant/organization/field isolation; `002` encryption/private objects; `003` immutable lifecycle history; `004` idempotent imports/events; `005` privacy retention/minimization; `006` performance profile; `007` complete privileged access/export audit.
