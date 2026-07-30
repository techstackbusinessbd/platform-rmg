# Document ID: MNT-DB-001 — Maintenance Database Specification

## RMG Woven Garments ERP & Production Traceability System

Status: LOGICAL-TO-PHYSICAL CONTRACT READY FOR DBA DETAIL | Version: 1.0.0

| ID | Object |
|---|---|
| MNT-DB-001 | `maintenance_assets` / asset location-status history |
| MNT-DB-002 | `maintenance_meters` / readings |
| MNT-DB-003 | `maintenance_plans` / checklist versions |
| MNT-DB-004 | `maintenance_requests` |
| MNT-DB-005 | `maintenance_work_orders` / tasks/assignments |
| MNT-DB-006 | `maintenance_work_results` / measurements/evidence |
| MNT-DB-007 | `maintenance_spare_requirements` / movement references |
| MNT-DB-008 | `asset_downtime_events` |
| MNT-DB-009 | `calibration_schedules` / results/certificates |
| MNT-DB-010 | `maintenance_vendor_services` / approvals |

UUIDv7, composite tenant/location FKs, FORCE-RLS, valid state/check constraints, non-overlapping active plans, monotonic governed meter readings, immutable closed work/downtime, indexes on asset/status/due/priority/location and exact migration/rollback detail are mandatory.
