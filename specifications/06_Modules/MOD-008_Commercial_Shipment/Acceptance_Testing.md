# Document ID: COM-TC-001 — Commercial and Shipment Acceptance Tests

## RMG Woven Garments ERP & Production Traceability System

Status: EXACT SCENARIO CATALOGUE — FIXTURES/OPENAPI TO BE LOCKED | Version: 1.0.0

| ID | Scenario | Expected result |
|---|---|---|
| COM-TC-001 | create shipment from approved delivery | plan and lineage created |
| COM-TC-002 | allocate unreleased carton | blocked with quality gate error |
| COM-TC-003 | allocate carton twice/concurrently | one allocation; conflict/no over-allocation |
| COM-TC-004 | split allocation | order/color/size/carton quantities conserved |
| COM-TC-005 | create/approve/issue document | immutable issued version and sequence |
| COM-TC-006 | issuer attempts own required approval | forbidden; state unchanged |
| COM-TC-007 | edit issued document | denied; amendment path required |
| COM-TC-008 | approved amendment | predecessor/successor and reason/evidence linked |
| COM-TC-009 | duplicate external message retry | one idempotent exchange/result |
| COM-TC-010 | provider timeout/rejection | retryable/terminal state and redacted evidence |
| COM-TC-011 | dispatch without booking/documents | readiness fails atomically |
| COM-TC-012 | dispatch with all gates | cartons/shipment/milestone/audit update once |
| COM-TC-013 | cross-buyer/tenant document access | denied without disclosure |
| COM-TC-014 | milestone out of order | stable invalid-transition error |
| COM-TC-015 | reconciliation mismatch | exception created; closure blocked |
| COM-TC-016 | unresolved bank/document exception | closure denied |
| COM-TC-017 | Finance handoff retry | one event; no duplicate posting request |
| COM-TC-018 | backward genealogy query | shipment→carton→bundle/material chain complete |

Exact users/scopes/profiles/requests/assertions/state/audit/cleanup/evidence are mandatory before execution. Statutory and external-adapter UAT is provider/profile-specific.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Commercial/Shipment scenarios | CONTROLLED DRAFT |
