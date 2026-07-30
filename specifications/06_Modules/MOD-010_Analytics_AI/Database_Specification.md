# Document ID: INTEL-DB-001 — Reports, Analytics and AI Database Specification

## RMG Woven Garments ERP & Production Traceability System

Status: LOGICAL-TO-PHYSICAL CONTRACT READY FOR DBA/DATA DETAIL | Version: 1.0.0

| ID | Object | Contract |
|---|---|---|
| INTEL-DB-001 | `report_definitions` / versions | query/template/owner/scope/output metadata |
| INTEL-DB-002 | `kpi_definitions` / versions | formula/grain/filter/freshness/reconciliation |
| INTEL-DB-003 | `dashboard_definitions` / widgets | approved KPI/report references |
| INTEL-DB-004 | `report_runs` / `report_artifacts` | parameters/watermark/hash/status/private object |
| INTEL-DB-005 | `report_schedules` / deliveries | schedule/channel/recipient scope/result |
| INTEL-DB-006 | `read_model_watermarks` / reconciliations | source position/count/variance |
| INTEL-DB-007 | `ai_use_cases` / versions | input/model/output/action/value/owner contract |
| INTEL-DB-008 | `dataset_definitions` / snapshots | lineage/schema/privacy/quality/object hash |
| INTEL-DB-009 | `model_registry` / versions | artifact/provider/features/metrics/status |
| INTEL-DB-010 | `model_evaluations` / cohort metrics | fixed threshold/result/evidence |
| INTEL-DB-011 | `prediction_events` | use case/model/input snapshot/output/confidence |
| INTEL-DB-012 | `recommendation_actions` | human decision/action/outcome linkage |
| INTEL-DB-013 | `model_monitoring_metrics` | drift/bias/performance/value windows |
| INTEL-DB-014 | `model_alerts` / decisions | breach, owner, pause/rollback evidence |
| INTEL-DB-015 | `intelligence_audit_events` | restricted model/data/admin event trail |

FORCE-RLS, field/sensitivity controls, immutable artifacts/snapshots/evaluations/predictions, unique schedule/run/idempotency keys, valid lifecycle checks, no secret/raw sensitive payload in audit, retention/partition indexes by use case/model/time are mandatory. Feature/read-model storage technology requires separate volume/security decision; PostgreSQL remains control metadata truth.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Intelligence data contract | DATA/DBA DETAIL PENDING |
