# Document ID: HRW-DB-001 — HR and Workforce Database Specification

## RMG Woven Garments ERP & Production Traceability System

Status: LOGICAL-TO-PHYSICAL CONTRACT READY FOR DBA/PRIVACY DETAIL | Version: 1.0.0

| ID | Object |
|---|---|
| HRW-DB-001 | `workforce_people` / restricted identity references |
| HRW-DB-002 | `employment_records` / lifecycle versions |
| HRW-DB-003 | `workforce_assignments` / organization scope/effective period |
| HRW-DB-004 | `job_profiles` / grades/designations/types |
| HRW-DB-005 | `onboarding_cases` / checklist/evidence |
| HRW-DB-006 | `workforce_lifecycle_actions` / approvals |
| HRW-DB-007 | `workforce_skills` / certifications/training |
| HRW-DB-008 | `workforce_rosters` / shift assignments |
| HRW-DB-009 | `attendance_import_batches` / events/exceptions |
| HRW-DB-010 | `workforce_absences` / availability effects |
| HRW-DB-011 | `workforce_documents` / private object/hash/sensitivity |
| HRW-DB-012 | `workforce_integration_events` / acknowledgements/reconciliation |

Composite tenant/organization FKs, FORCE-RLS, field-level encryption/envelope references, blind indexes where lookup is required, effective-period constraints, immutable lifecycle/import evidence, no plaintext sensitive value in logs and exact retention/migration/rollback plan are mandatory.
