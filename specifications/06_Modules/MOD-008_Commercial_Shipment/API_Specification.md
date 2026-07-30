# Document ID: COM-API-001 — Commercial and Shipment API Specification

## RMG Woven Garments ERP & Production Traceability System

Status: OPERATION CONTRACT READY FOR OPENAPI AUTHORING | Version: 1.0.0

All `/api/v1` operations enforce Sanctum, permission + organization/buyer scope, concurrency, standard errors/audit and idempotency for mutations/external exchange.

| ID | Method/path | Permission |
|---|---|---|
| COM-API-001 | `GET /commercial/trade-profiles` | `commercial.profile.view` |
| COM-API-002 | `POST /commercial/trade-profiles` | `commercial.profile.manage` |
| COM-API-003 | `POST /shipments` | `shipment.create` |
| COM-API-004 | `POST /shipments/{id}/carton-allocations` | `shipment.allocate` |
| COM-API-005 | `POST /shipments/{id}/bookings` | `shipment.book` |
| COM-API-006 | `POST /shipments/{id}/documents` | `commercial.document.create` |
| COM-API-007 | `POST /commercial/documents/{id}/submit` | `commercial.document.submit` |
| COM-API-008 | `POST /commercial/documents/{id}/decisions` | `commercial.document.approve` |
| COM-API-009 | `POST /commercial/documents/{id}/issue` | `commercial.document.issue` |
| COM-API-010 | `POST /commercial/documents/{id}/amendments` | `commercial.document.amend` |
| COM-API-011 | `POST /shipments/{id}/external-exchanges` | `commercial.integration.execute` |
| COM-API-012 | `POST /shipments/{id}/ready-check` | `shipment.ready.evaluate` |
| COM-API-013 | `POST /shipments/{id}/dispatch` | `shipment.dispatch` |
| COM-API-014 | `POST /shipments/{id}/milestones` | `shipment.milestone.record` |
| COM-API-015 | `POST /shipments/{id}/reconcile` | `shipment.reconcile` |
| COM-API-016 | `POST /shipments/{id}/close` | `shipment.close` |

Error catalogue includes ineligible carton, quantity mismatch, quality/document/booking gate, duplicate sequence/message, stale version, invalid transition, external rejection/timeout, unresolved exception and forbidden sensitive export.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created operation inventory | OPENAPI NEXT |
