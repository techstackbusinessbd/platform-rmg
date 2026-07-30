# Document ID: QMS-BR-001 — Quality Rules and Workflows

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED DRAFT | Version: 1.0.0

| ID | Rule |
|---|---|
| QMS-BR-001 | Inspection stores the effective checklist/AQL/sampling version; later profile edits do not alter history. |
| QMS-BR-002 | Inspector cannot approve a restricted concession requiring independent authority. |
| QMS-BR-003 | Sample size, accept/reject numbers and defect totals use fixed deterministic rules. |
| QMS-BR-004 | Quality hold removes affected quantity from available downstream processing/shipment. |
| QMS-BR-005 | Release/override requires permission, reason, evidence, expiry/scope and audit. |
| QMS-BR-006 | Original inspection and defects are immutable; correction creates superseding record. |
| QMS-BR-007 | Rework/reinspection retains source defect, affected genealogy and quantity reconciliation. |
| QMS-BR-008 | Critical defect triggers immediate hold/escalation according to profile. |
| QMS-BR-009 | NCR cannot close until required containment, root cause, action and effectiveness evidence exist. |
| QMS-BR-010 | Shipment requires effective final release for every governed allocation. |
| QMS-BR-011 | Attachment access follows inspection scope and sensitivity; raw PII/secrets are prohibited. |
| QMS-BR-012 | KPI/scorecard formula, grain, cutoff and owner are versioned. |

States: Inspection `PLANNED → IN_PROGRESS → COMPLETED → PASSED/FAILED/HELD → RELEASED/CLOSED`; NCR `OPEN → CONTAINED → ANALYSIS → ACTION → EFFECTIVENESS_REVIEW → CLOSED/REOPENED`.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Added immutable quality lifecycle | CONTROLLED DRAFT |
