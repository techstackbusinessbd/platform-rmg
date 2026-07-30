# Document ID: INTEL-BR-001 — Reports, Analytics and AI Rules and Workflows

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED DRAFT | Version: 1.0.0

| ID | Rule |
|---|---|
| INTEL-BR-001 | Every KPI/report output stores definition version, filters, scope, cutoff/watermark and generated time. |
| INTEL-BR-002 | Dashboard cannot publish unapproved KPI or silently change historical formula. |
| INTEL-BR-003 | Read models are projections; source modules remain system of record. |
| INTEL-BR-004 | Export uses the same server-side scope as interactive query and is audited. |
| INTEL-BR-005 | AI use case cannot activate without named business/model/data/security owners and measurable baseline/value. |
| INTEL-BR-006 | Training/evaluation/production datasets are immutable versioned snapshots with lineage. |
| INTEL-BR-007 | Evaluation threshold/cohort/window is fixed before result and cannot be selected after seeing outcome. |
| INTEL-BR-008 | Prediction includes model version, confidence, explanation and fallback; output is not transactional truth. |
| INTEL-BR-009 | Human override/action records actor, reason, prior recommendation and result. |
| INTEL-BR-010 | Drift/bias/performance breach triggers configured alert, shadow/pause/rollback action. |
| INTEL-BR-011 | Provider/API failure invokes deterministic safe fallback without exposing secrets/data. |
| INTEL-BR-012 | Models never bypass RBAC, maker-checker, quantity or financial controls. |

States: KPI `DRAFT → REVIEWED → APPROVED → ACTIVE → DEPRECATED`; model `REGISTERED → EVALUATED → APPROVED → SHADOW → ACTIVE → PAUSED/ROLLED_BACK/RETIRED`; recommendation `GENERATED → PRESENTED → ACCEPTED/REJECTED/OVERRIDDEN → ACTIONED → OUTCOME_RECORDED`.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Added governed report/model lifecycles | CONTROLLED DRAFT |
