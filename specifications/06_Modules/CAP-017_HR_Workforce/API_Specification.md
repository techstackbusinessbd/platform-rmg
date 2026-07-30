# Document ID: HRW-API-001 — HR and Workforce API Specification

## RMG Woven Garments ERP & Production Traceability System

Status: OPERATION CONTRACT READY FOR OPENAPI AUTHORING | Version: 1.0.0

Operations: `HRW-API-001 GET /api/v1/workforce/people`; `HRW-API-002 POST /people`; `HRW-API-003 POST /people/{id}/employments`; `HRW-API-004 POST /people/{id}/assignments`; `HRW-API-005 POST /onboarding-cases`; `HRW-API-006 POST /lifecycle-actions`; `HRW-API-007 POST /lifecycle-actions/{id}/decisions`; `HRW-API-008 POST /skills-certifications`; `HRW-API-009 POST /rosters`; `HRW-API-010 POST /attendance/imports`; `HRW-API-011 POST /attendance/imports/{id}/reconcile`; `HRW-API-012 POST /absences`; `HRW-API-013 POST /privacy-requests`; `HRW-API-014 GET /workforce/reports/{code}`.

Sanctum, purpose/field/organization scope, step-up for restricted export/lifecycle actions, idempotency, concurrency and audit required. Errors include duplicate identity, assignment overlap, inactive organization, missing evidence, own approval, separation reconciliation failure, privacy/field denial and duplicate import.
