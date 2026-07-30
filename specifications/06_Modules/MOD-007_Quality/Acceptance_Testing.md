# Document ID: QMS-TC-001 — Quality Acceptance Tests

## RMG Woven Garments ERP & Production Traceability System

Status: EXACT SCENARIO CATALOGUE — FIXTURES/OPENAPI TO BE LOCKED | Version: 1.0.0

| ID | Scenario | Expected result |
|---|---|---|
| QMS-TC-001 | activate checklist/AQL version | new inspection captures effective version |
| QMS-TC-002 | cross-tenant defect/profile read | denied without disclosure |
| QMS-TC-003 | incoming roll passes inspection | approved disposition enables put-away |
| QMS-TC-004 | rejected roll | hold/reject blocks inventory issue |
| QMS-TC-005 | inline bundle defect capture | genealogy, operation and quantity recorded |
| QMS-TC-006 | duplicate scan/result retry | one idempotent effect |
| QMS-TC-007 | insufficient final sample | completion denied with stable error |
| QMS-TC-008 | AQL failure | failed result and hold/notification created |
| QMS-TC-009 | unauthorized hold release | forbidden; hold remains effective |
| QMS-TC-010 | authorized scoped release | reason/evidence/expiry/audit persisted |
| QMS-TC-011 | correct completed inspection | original immutable; successor linked |
| QMS-TC-012 | rework/reinspection | defect-to-action-to-new-result lineage complete |
| QMS-TC-013 | critical defect | configured escalation and downstream block |
| QMS-TC-014 | NCR missing root cause/action | closure denied |
| QMS-TC-015 | CAPA effectiveness rejection | NCR reopened/retained with audit |
| QMS-TC-016 | shipment without final release | dispatch blocked |
| QMS-TC-017 | scorecard formula version change | historical periods retain old version |
| QMS-TC-018 | evidence unauthorized access | denied; no signed URL/data leak |

Executable cases require exact actors/scopes/profile versions/requests/assertions/state/audit/cleanup/evidence. Performance and attachment-security cases are separate release gates.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Quality scenario catalogue | CONTROLLED DRAFT |
