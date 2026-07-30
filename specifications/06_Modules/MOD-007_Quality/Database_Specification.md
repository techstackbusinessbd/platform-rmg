# Document ID: QMS-DB-001 — Quality Database Specification

## RMG Woven Garments ERP & Production Traceability System

Status: LOGICAL-TO-PHYSICAL CONTRACT READY FOR DBA DETAIL | Version: 1.0.0

| ID | Object | Key contract |
|---|---|---|
| QMS-DB-001 | `quality_defects` / `quality_defect_versions` | stable code, severity/effective version |
| QMS-DB-002 | `quality_checklists` / `quality_checklist_items` | versioned stage-specific criteria |
| QMS-DB-003 | `quality_sampling_profiles` | buyer/product/stage AQL parameters |
| QMS-DB-004 | `quality_inspections` | context, applied versions, state/summary |
| QMS-DB-005 | `quality_inspection_samples` | sample identity and genealogy |
| QMS-DB-006 | `quality_inspection_results` | criterion measurement/result |
| QMS-DB-007 | `quality_defect_events` | defect/quantity/location/operation evidence |
| QMS-DB-008 | `quality_holds` / `quality_hold_targets` | scoped effective hold/release |
| QMS-DB-009 | `quality_dispositions` | rework/reject/scrap/concession decision |
| QMS-DB-010 | `quality_ncrs` | source, severity, containment and lifecycle |
| QMS-DB-011 | `quality_capa_actions` | cause/action/owner/due/effectiveness |
| QMS-DB-012 | `quality_approvals` | immutable maker-checker evidence |
| QMS-DB-013 | `quality_attachments` | private object reference/hash/sensitivity |
| QMS-DB-014 | `quality_escalation_events` | durable notification/escalation history |

All tenant rows use composite tenant FKs and FORCE-RLS. Quantity checks, valid lifecycle codes, one active profile version, non-overlapping effective ranges, immutable completed inspection records and indexes on context/status/date/defect/owner are mandatory. Exact migration IDs/rollback/partition plan precede implementation.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Quality data contract | DBA DETAIL PENDING |
