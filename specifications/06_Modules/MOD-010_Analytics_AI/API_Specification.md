# Document ID: INTEL-API-001 — Reports, Analytics and AI API Specification

## RMG Woven Garments ERP & Production Traceability System

Status: OPERATION CONTRACT READY FOR OPENAPI AUTHORING | Version: 1.0.0

All `/api/v1` operations enforce Sanctum, tenant/data/field scope, standard errors/audit, concurrency and idempotency. Training/provider credentials are secret references, never request payloads.

| ID | Method/path | Permission |
|---|---|---|
| INTEL-API-001 | `GET /reports/definitions` | `report.definition.view` |
| INTEL-API-002 | `POST /reports/definitions` | `report.definition.manage` |
| INTEL-API-003 | `POST /kpis/definitions` | `kpi.definition.manage` |
| INTEL-API-004 | `POST /reports/{code}/runs` | `report.run` |
| INTEL-API-005 | `GET /reports/runs/{id}` | `report.run.view` |
| INTEL-API-006 | `POST /reports/schedules` | `report.schedule.manage` |
| INTEL-API-007 | `POST /dashboards` | `dashboard.manage` |
| INTEL-API-008 | `GET /dashboards/{id}/data` | `dashboard.view` |
| INTEL-API-009 | `POST /ai/use-cases` | `ai.use-case.manage` |
| INTEL-API-010 | `POST /ai/datasets/snapshots` | `ai.dataset.manage` |
| INTEL-API-011 | `POST /ai/models` | `ai.model.register` |
| INTEL-API-012 | `POST /ai/models/{id}/evaluations` | `ai.model.evaluate` |
| INTEL-API-013 | `POST /ai/models/{id}/deployment-decisions` | `ai.model.approve` |
| INTEL-API-014 | `POST /ai/use-cases/{id}/predictions` | `ai.prediction.run` |
| INTEL-API-015 | `POST /ai/recommendations/{id}/decisions` | `ai.recommendation.decide` |
| INTEL-API-016 | `POST /ai/models/{id}/operational-decisions` | `ai.model.pause-rollback` |

Errors: unapproved KPI/model, stale definition, scope/field denial, unreconciled source, dataset quality/privacy failure, threshold failure, model paused, provider unavailable, duplicate run, forbidden autonomous action and artifact integrity mismatch.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Intelligence operation inventory | OPENAPI NEXT |
