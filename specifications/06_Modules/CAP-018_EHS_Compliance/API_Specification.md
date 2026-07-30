# Document ID: EHS-API-001 — EHS and Compliance API Specification

## RMG Woven Garments ERP & Production Traceability System

Status: OPERATION CONTRACT READY FOR OPENAPI AUTHORING | Version: 1.0.0

Operations: `EHS-API-001 GET /api/v1/compliance/obligations`; `EHS-API-002 POST /obligations`; `EHS-API-003 POST /permits`; `EHS-API-004 POST /risk-assessments`; `EHS-API-005 POST /inspections`; `EHS-API-006 POST /incidents`; `EHS-API-007 POST /incidents/{id}/containment`; `EHS-API-008 POST /incidents/{id}/investigations`; `EHS-API-009 POST /capa-actions`; `EHS-API-010 POST /capa-actions/{id}/effectiveness-decisions`; `EHS-API-011 POST /training-events`; `EHS-API-012 POST /work-permits`; `EHS-API-013 POST /work-permits/{id}/decisions`; `EHS-API-014 POST /environmental-measurements`; `EHS-API-015 POST /emergency-drills`; `EHS-API-016 GET /ehs/reports/{code}`.

Sanctum, site/field/purpose permission, step-up/maker-checker, concurrency, idempotency and audit mandatory. Errors include expired obligation/permit/training, invalid severity/state, missing containment/evidence, own approval, unsafe work block, measurement unit/method error and restricted field/export denial.
