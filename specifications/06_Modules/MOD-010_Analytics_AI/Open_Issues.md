# Document ID: INTEL-ISS-001 — Reports, Analytics and AI Controlled Profile Register

## RMG Woven Garments ERP & Production Traceability System

Status: DEC-061 PROFILE-BASED DISPOSITION APPROVED — KPI/MODEL VALUES REQUIRE NAMED OWNERS  
Version: 1.0.0 | Language: English + বাংলা

| ID | Configurable decision boundary | Implementation contract | Value owner/gate |
|---|---|---|---|
| INTEL-OPEN-001 | KPI formula/grain/filter | versioned KPI catalogue with named domain owner | Domain owner before dashboard UAT |
| INTEL-OPEN-002 | freshness/cutoff/reconciliation | F0-F4 profile and source-of-truth mapping | Data + Domain owner |
| INTEL-OPEN-003 | report access/export | permission ∩ scope ∩ sensitivity; row/export limits | Security + Domain owner |
| INTEL-OPEN-004 | read-model refresh | idempotent rebuild and watermark/reconciliation | Data Engineering |
| INTEL-OPEN-005 | AI use-case success metric | baseline, target, cost of error and business action | Business owner |
| INTEL-OPEN-006 | training/evaluation dataset | lineage, consent/privacy, split and leakage controls | Data + Privacy/Security |
| INTEL-OPEN-007 | model threshold/fallback | versioned threshold with deterministic fallback | Model + Business owner |
| INTEL-OPEN-008 | bias/drift monitoring | cohort/metric/window/alert profile | Model Risk + Business |
| INTEL-OPEN-009 | recommendation approval | human-in-loop authority, override, feedback and audit | Business + Security |
| INTEL-OPEN-010 | external provider/deployment | provider/data-region/security contract and rollback | Architecture + Security + Owner |

No model or KPI is approved only by being listed. Each activation requires measurable value, verified data and named accountable owner.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Replaced empty shell with controlled profile dispositions | APPROVED BOUNDARY |
