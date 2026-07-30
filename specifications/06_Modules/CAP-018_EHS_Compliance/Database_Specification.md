# Document ID: EHS-DB-001 — EHS and Compliance Database Specification

## RMG Woven Garments ERP & Production Traceability System

Status: LOGICAL-TO-PHYSICAL CONTRACT READY FOR DBA/LEGAL DETAIL | Version: 1.0.0

| ID | Object |
|---|---|
| EHS-DB-001 | `compliance_obligations` / versions |
| EHS-DB-002 | `compliance_permits` / renewals/submissions |
| EHS-DB-003 | `ehs_hazards` / risk assessments/controls |
| EHS-DB-004 | `ehs_inspections` / findings/evidence |
| EHS-DB-005 | `ehs_incidents` / affected targets/containment |
| EHS-DB-006 | `ehs_investigations` / cause/classification |
| EHS-DB-007 | `ehs_capa_actions` / effectiveness/approvals |
| EHS-DB-008 | `ehs_training_requirements` / participation |
| EHS-DB-009 | `ehs_work_permits` / LOTO checks |
| EHS-DB-010 | `chemical_sds_records` / storage/usage |
| EHS-DB-011 | `environmental_measurements` / waste/emissions |
| EHS-DB-012 | `emergency_drills` / findings/actions |
| EHS-DB-013 | `ehs_attachments` / private hash/sensitivity/hold |
| EHS-DB-014 | `ehs_integration_events` / acknowledgements |

Composite tenant/site FKs, FORCE-RLS, restricted field encryption, non-overlapping permit/effective rules, fixed measurement units/precision, immutable closed evidence, due/status indexes, legal-hold retention and exact migration/rollback detail are mandatory.
