# Document ID: INTEL-FR-001 — Reports, Analytics and AI Functional Requirements

## RMG Woven Garments ERP & Production Traceability System

Status: IMPLEMENTATION-READY CONTROLLED DRAFT — DATA/MODEL ACTIVATION GATED | Version: 1.0.0

| ID | Requirement |
|---|---|
| INTEL-FR-001 | Maintain versioned report/KPI catalogue with owner, formula, grain, scope, freshness and reconciliation. |
| INTEL-FR-002 | Build governed read-model/dataset definitions from owned source contracts. |
| INTEL-FR-003 | Execute authorized parameterized reports with row/field scope. |
| INTEL-FR-004 | Schedule report generation/delivery using durable jobs and approved channels. |
| INTEL-FR-005 | Export governed reports with filter/version/hash/watermark evidence. |
| INTEL-FR-006 | Configure dashboards/widgets from approved KPI versions. |
| INTEL-FR-007 | Reconcile read models/KPIs to source totals and surface exceptions. |
| INTEL-FR-008 | Register AI use case with input→processing→model/baseline→output→business action contract. |
| INTEL-FR-009 | Register versioned dataset snapshots with lineage, consent/privacy and quality profile. |
| INTEL-FR-010 | Register model/baseline version, artifact, features, metrics and owner. |
| INTEL-FR-011 | Execute offline evaluation against approved thresholds/cohorts. |
| INTEL-FR-012 | Run approved prediction/recommendation in shadow or decision-support mode. |
| INTEL-FR-013 | Present explanation, confidence, limitations and deterministic fallback. |
| INTEL-FR-014 | Capture human approve/reject/override/action and outcome feedback. |
| INTEL-FR-015 | Monitor data/model drift, bias, performance and business-value metrics. |
| INTEL-FR-016 | Pause/rollback model version and preserve decision/evidence history. |

| ID | Non-functional requirement |
|---|---|
| INTEL-NFR-001 | Tenant/organization/buyer/field scope is enforced before aggregation/export/model access. |
| INTEL-NFR-002 | KPI/report/model outputs are reproducible from stored versions/watermarks. |
| INTEL-NFR-003 | Restricted/PII data is minimized, encrypted, redacted and retention-controlled. |
| INTEL-NFR-004 | Cross-tenant training/inference is prohibited without explicit privacy/security authority. |
| INTEL-NFR-005 | Scheduled jobs and prediction commands are idempotent/retry-safe. |
| INTEL-NFR-006 | Report/refresh/inference performance thresholds are use-case profiles proven before activation. |
| INTEL-NFR-007 | High-impact autonomous action is prohibited; human authority remains server-enforced. |
| INTEL-NFR-008 | Model/provider/artifact supply chain is versioned, scanned and rollback-capable. |

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created atomic Intelligence requirements | CONTROLLED DRAFT |
