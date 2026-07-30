# MOD-005 Production API Specification

Status: REVIEW-READY LOGICAL API CATALOGUE — OPENAPI/IMPLEMENTATION NOT AUTHORIZED  
Version: 1.0.0  
Base path: approved `/api/v1`; exact schemas/errors belong to a separately reviewed OpenAPI package

Every operation requires authentication, atomic permission, resolved tenant/organization/buyer scope, correlation ID and standard response/error envelope. Mutations use optimistic version checks; replay-sensitive quantity/state operations require `Idempotency-Key`.

| ID | Method/path | Purpose | Primary FR |
|---|---|---|---|
| PRD-API-001 | POST `/production-orders` | Create from approved order/version | 001 |
| PRD-API-002 | PUT `/production-orders/{id}/route-traceability` | Pin route/trace level before release | 002 |
| PRD-API-003 | POST `/production-orders/{id}/transitions` | Release/hold/resume/complete/close/cancel | 003,022 |
| PRD-API-004 | POST `/production-orders/{id}/roll-allocations` | Allocate roll references | 004 |
| PRD-API-005 | POST `/lays` | Create lay | 005 |
| PRD-API-006 | POST `/lays/{id}/spreading-events` | Record layers/roll usage | 006 |
| PRD-API-007 | POST `/lays/{id}/cut-transitions` | Control cutting lifecycle | 007 |
| PRD-API-008 | POST `/lays/{id}/reconciliation` | Reconcile cut/remnant/waste | 008 |
| PRD-API-009 | POST `/bundles` | Generate bundle(s) | 009 |
| PRD-API-010 | POST `/bundles/{id}/verification` | Verify/reject bundle | 010 |
| PRD-API-011 | POST `/bundles/{id}/split` | Quantity-conserving split | 011 |
| PRD-API-012 | POST `/bundles/merge` | Compatible merge | 012 |
| PRD-API-013 | POST `/bundles/{id}/recuts` | Recut/replacement | 013 |
| PRD-API-014 | POST `/production-movements` | Controlled issue/receive/transfer | 014,019,026 |
| PRD-API-015 | POST `/subprocess-batches` | Create/dispatch batch | 015 |
| PRD-API-016 | POST `/subprocess-batches/{id}/receipts` | Receive/reconcile return | 016 |
| PRD-API-017 | POST `/line-loadings` | Load bundle to line plan | 017 |
| PRD-API-018 | POST `/operator-assignments` | Assign operator/operation | 018 |
| PRD-API-019 | POST `/operation-events` | Idempotent input/output event | 019,021 |
| PRD-API-020 | GET `/wip` | Derived scoped WIP/age | 020 |
| PRD-API-021 | POST `/production-holds` | Place/release hold | 022 |
| PRD-API-022 | POST `/production-dispositions` | Defect/rework/reject/scrap | 023,024,025 |
| PRD-API-023 | POST `/finishing-receipts` | Receive sewing output | 026 |
| PRD-API-024 | POST `/finishing-checks` | Checklist/measurement/needle result | 027,028,029 |
| PRD-API-025 | POST `/pack-ready-releases` | Evaluate/release pack-ready | 030 |
| PRD-API-026 | POST `/packing-events` | Assort/poly/tag/fold completion | 031,032 |
| PRD-API-027 | POST `/cartons` | Create carton | 033 |
| PRD-API-028 | POST `/cartons/{id}/content-events` | Add/remove/repack | 034 |
| PRD-API-029 | POST `/cartons/{id}/transitions` | Verify/seal/reopen/cancel/stage | 035,036 |
| PRD-API-030 | POST `/packing-handoffs` | Handoff facts to MOD-008 | 037 |
| PRD-API-031 | GET `/genealogy/{type}/{id}` | Scoped upstream/downstream trace | 038 |
| PRD-API-032 | POST `/labels/{type}/{id}/reissues` | Reprint/relabel request/event | 039 |
| PRD-API-033 | GET `/production-exceptions` | Reconciliation/exception query | 040 |
| PRD-API-034 | GET `/production-reports/{reportId}` | Approved scoped report request | 040 |

## Required error classes

`UNAUTHENTICATED`, `FORBIDDEN`, `SCOPE_MISMATCH`, `VALIDATION_FAILED`, `VERSION_CONFLICT`, `IDEMPOTENCY_CONFLICT`, `INVALID_STATE_TRANSITION`, `OBJECT_ON_HOLD`, `GENEALOGY_CONFLICT`, `QUANTITY_CONSERVATION_FAILED`, `DUPLICATE_IDENTIFIER`, `DEPENDENCY_NOT_APPROVED`, `RECONCILIATION_REQUIRED`, `RATE_LIMITED` and stable operation-specific errors. Exact status/code/schema/test mapping is mandatory before implementation.
