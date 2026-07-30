# Document ID: INTEL-SEC-001 — Reports, Analytics and AI Role Permission Matrix

## RMG Woven Garments ERP & Production Traceability System

Status: RESTRICTED CONTROLLED PERMISSION BASELINE | Version: 1.0.0

| Permission | Report User | KPI Owner | Data Engineer | Model Developer | Model Risk/Approver | Business Decider | Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| `report.run/view` | scoped | scoped | scoped | scoped | scoped | scoped | view |
| `report.definition.manage` | — | propose | ✓ | — | review | approve domain | view |
| `kpi.definition.manage` | — | ✓ | implement | — | review | approve | view |
| `dashboard.manage` | scoped | ✓ | — | — | — | approve publish | view |
| `ai.use-case.manage` | — | propose | review | propose | review | approve | view |
| `ai.dataset.manage` | — | review | ✓ | scoped | approve privacy/risk | — | view |
| `ai.model.register/evaluate` | — | — | scoped | ✓ | review | view | view |
| `ai.model.approve/pause-rollback` | — | — | — | propose | approve | approve business | view |
| `ai.prediction.run` | scoped | scoped | — | test only | scoped | scoped | view |
| `ai.recommendation.decide` | — | scoped | — | — | review | ✓ | view |
| `report/ai.export` | scoped | scoped | scoped | restricted | restricted | scoped | approved export |

Data/field scope follows source permissions; model access never grants raw-data access. Developer cannot self-approve production activation.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Intelligence least-privilege matrix | CONTROLLED DRAFT |
