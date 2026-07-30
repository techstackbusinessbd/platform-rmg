# Document ID: COM-RTM-001 — Commercial and Shipment Atomic RTM

## RMG Woven Garments ERP & Production Traceability System

Status: ATOMIC TRACEABILITY BASELINE | Version: 1.0.0

| Requirement | Data/rules | API/UI | Tests |
|---|---|---|---|
| COM-FR-001 | COM-BR-009; COM-DB-001 | COM-API-001..002; COM-UI-001 | profile version case before UAT |
| COM-FR-002..004 | COM-BR-001..003; COM-DB-002..004 | COM-API-003..005; COM-UI-002..004 | COM-TC-001..004 |
| COM-FR-005..008 | COM-BR-004..006/009; COM-DB-005..008/015 | COM-API-006..010; COM-UI-005..006 | COM-TC-005..008 |
| COM-FR-009 | COM-DB-009 | COM-UI-005/009 | COM-TC-016 |
| COM-FR-010 | COM-BR-008; COM-DB-010 | COM-API-011; COM-UI-007 | COM-TC-009..010 |
| COM-FR-011 | COM-BR-002/007; COM-DB-002..005 | COM-API-012..013; COM-UI-008 | COM-TC-011..012 |
| COM-FR-012 | COM-DB-011..012 | COM-API-014; COM-UI-008 | COM-TC-014 |
| COM-FR-013 | COM-BR-003/011; COM-DB-014 | COM-API-015; COM-UI-009 | COM-TC-015 |
| COM-FR-014 | COM-BR-010; COM-DB-013 | integration outbox | COM-TC-017 |
| COM-FR-015 | COM-BR-011; COM-DB-012/014 | COM-API-016; COM-UI-009 | COM-TC-015..016 |
| COM-FR-016 | COM-DB-003/005/011 | shipment/document views | COM-TC-018 |
| COM-NFR-001..006 | RLS/encryption/immutability/idempotency/performance/retention | all | COM-TC-007/009/013 plus security/load/retention cases |

Grouped ranges must expand to exact per-requirement executable rows before runtime; no implementation object may be orphaned.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Commercial traceability baseline | CONTROLLED DRAFT |
