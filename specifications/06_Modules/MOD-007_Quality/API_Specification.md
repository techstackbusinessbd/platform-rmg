# Document ID: QMS-API-001 — Quality API Specification

## RMG Woven Garments ERP & Production Traceability System

Status: OPERATION CONTRACT READY FOR OPENAPI AUTHORING | Version: 1.0.0

All `/api/v1` operations require Sanctum, tenant/scope/permission enforcement, standard error/audit contract and idempotency/concurrency metadata.

| ID | Method/path | Permission |
|---|---|---|
| QMS-API-001 | `GET /quality/defects` | `quality.master.view` |
| QMS-API-002 | `POST /quality/defects` | `quality.master.manage` |
| QMS-API-003 | `POST /quality/checklists` | `quality.master.manage` |
| QMS-API-004 | `POST /quality/sampling-profiles` | `quality.profile.manage` |
| QMS-API-005 | `POST /quality/inspections` | `quality.inspection.create` |
| QMS-API-006 | `POST /quality/inspections/{id}/start` | `quality.inspection.execute` |
| QMS-API-007 | `POST /quality/inspections/{id}/results` | `quality.inspection.execute` |
| QMS-API-008 | `POST /quality/inspections/{id}/complete` | `quality.inspection.complete` |
| QMS-API-009 | `POST /quality/holds` | `quality.hold.create` |
| QMS-API-010 | `POST /quality/holds/{id}/release-decisions` | `quality.hold.release` |
| QMS-API-011 | `POST /quality/dispositions` | `quality.disposition.create` |
| QMS-API-012 | `POST /quality/ncrs` | `quality.ncr.create` |
| QMS-API-013 | `POST /quality/ncrs/{id}/actions` | `quality.capa.manage` |
| QMS-API-014 | `POST /quality/ncrs/{id}/effectiveness-decisions` | `quality.capa.approve` |
| QMS-API-015 | `GET /quality/releases/{targetType}/{targetId}` | `quality.release.view` |
| QMS-API-016 | `GET /quality/analytics/scorecards` | `quality.report.view` |

Errors cover invalid profile/context, insufficient sample, duplicate scan, stale version, invalid transition, hold conflict, unauthorized concession, missing evidence, genealogy mismatch and rate limit.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Quality operation inventory | OPENAPI NEXT |
