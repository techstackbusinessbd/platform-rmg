# Document ID: QMS-FR-001 — Quality Functional Requirements

## RMG Woven Garments ERP & Production Traceability System

Status: IMPLEMENTATION-READY CONTROLLED DRAFT | Version: 1.0.0

| ID | Requirement |
|---|---|
| QMS-FR-001 | Maintain versioned defect, severity, operation and inspection-checklist catalogues. |
| QMS-FR-002 | Maintain buyer/product/stage AQL and sampling profiles. |
| QMS-FR-003 | Plan inspection from receipt, production, finishing or shipment context. |
| QMS-FR-004 | Capture incoming material inspection and lot/roll disposition. |
| QMS-FR-005 | Capture inline inspection against line, operation, bundle/piece and time window. |
| QMS-FR-006 | Capture end-line and finishing inspection with rework linkage. |
| QMS-FR-007 | Execute final random inspection using the captured sampling profile. |
| QMS-FR-008 | Record measured/visual defect quantities, evidence and responsible process. |
| QMS-FR-009 | Place/release governed quality hold on material, WIP, carton or shipment. |
| QMS-FR-010 | Create NCR with containment, cause, corrective/preventive action and owner. |
| QMS-FR-011 | Verify CAPA effectiveness and close/reopen through approval. |
| QMS-FR-012 | Route rejected/rework/repair/scrap/concession disposition. |
| QMS-FR-013 | Escalate repeated or critical defects and overdue actions. |
| QMS-FR-014 | Produce buyer/factory/line/supplier quality scorecards with governed formulas. |
| QMS-FR-015 | Block shipment without valid final release or authorized exception. |
| QMS-FR-016 | Trace every quality event to material/order/style/color/size/lot/roll/lay/bundle/carton/shipment where applicable. |

| ID | Non-functional requirement |
|---|---|
| QMS-NFR-001 | Cross-tenant and unauthorized sensitive evidence disclosure is zero. |
| QMS-NFR-002 | Inspection/disposition history is immutable; correction is linked supersession. |
| QMS-NFR-003 | Sampling/result calculations are deterministic with stored profile version. |
| QMS-NFR-004 | Scanner/event commands are idempotent and duplicate-safe. |
| QMS-NFR-005 | Evidence is private, integrity-hashed, malware-scanned and retention-controlled. |
| QMS-NFR-006 | Performance thresholds are profile-bound and proven before shop-floor UAT. |

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created atomic Quality requirements | CONTROLLED DRAFT |
