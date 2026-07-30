# Document ID: MNT-API-001 — Maintenance API Specification

## RMG Woven Garments ERP & Production Traceability System

Status: OPERATION CONTRACT READY FOR OPENAPI AUTHORING | Version: 1.0.0

Operations: `MNT-API-001 GET /api/v1/maintenance/assets`; `MNT-API-002 POST /assets`; `MNT-API-003 POST /assets/{id}/meter-readings`; `MNT-API-004 POST /plans`; `MNT-API-005 POST /requests`; `MNT-API-006 POST /work-orders`; `MNT-API-007 POST /work-orders/{id}/decisions`; `MNT-API-008 POST /work-orders/{id}/start`; `MNT-API-009 POST /work-orders/{id}/results`; `MNT-API-010 POST /work-orders/{id}/complete`; `MNT-API-011 POST /work-orders/{id}/verification-decisions`; `MNT-API-012 POST /calibrations/{id}/results`.

All enforce Sanctum, organization/location scope, permission, standard errors/audit, concurrency and idempotency. Errors include inactive asset, invalid meter, duplicate trigger, safety permit missing, spare unavailable, invalid transition, checklist incomplete and calibration failure.
