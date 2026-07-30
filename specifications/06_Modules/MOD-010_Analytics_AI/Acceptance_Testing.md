# Document ID: INTEL-TC-001 — Reports, Analytics and AI Acceptance Tests

## RMG Woven Garments ERP & Production Traceability System

Status: EXACT SCENARIO CATALOGUE — DATA/METRIC/OPENAPI FIXTURES TO BE LOCKED | Version: 1.0.0

| ID | Scenario | Expected result |
|---|---|---|
| INTEL-TC-001 | publish KPI definition/version | owner/formula/grain/scope/cutoff complete |
| INTEL-TC-002 | run scoped report | only authorized rows/fields; version/watermark shown |
| INTEL-TC-003 | cross-tenant report/export | denied with zero disclosure |
| INTEL-TC-004 | duplicate scheduled run | one run/artifact/delivery per key |
| INTEL-TC-005 | source/read-model mismatch | reconciliation exception; affected KPI flagged |
| INTEL-TC-006 | historical KPI after formula change | old output retains old version |
| INTEL-TC-007 | register incomplete AI use case | activation denied with missing owners/value/action |
| INTEL-TC-008 | dataset snapshot lineage/privacy failure | evaluation denied |
| INTEL-TC-009 | evaluation below threshold | model cannot progress to shadow/active |
| INTEL-TC-010 | developer self-approves model | forbidden |
| INTEL-TC-011 | approved shadow prediction | output recorded but no transactional action |
| INTEL-TC-012 | active decision-support prediction | explanation/confidence/fallback/version returned |
| INTEL-TC-013 | provider unavailable | safe deterministic fallback; no secret leakage |
| INTEL-TC-014 | human override | reason/prior recommendation/action/outcome linkage |
| INTEL-TC-015 | unauthorized recommendation action | denied; business record unchanged |
| INTEL-TC-016 | drift/bias threshold breach | alert and configured pause/review action |
| INTEL-TC-017 | rollback model | new traffic uses approved previous/fallback version |
| INTEL-TC-018 | delete model/prediction history | denied; retirement/retention path only |
| INTEL-TC-019 | restricted artifact download | signed scoped access or denial audited |
| INTEL-TC-020 | reproducibility replay | stored versions/watermark reproduce result within contract |

Use-case-specific exact datasets, metrics, cohorts, thresholds, requests, state/audit and cleanup are mandatory. Synthetic data precedes any approved restricted/production data use.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Intelligence scenario catalogue | CONTROLLED DRAFT |
