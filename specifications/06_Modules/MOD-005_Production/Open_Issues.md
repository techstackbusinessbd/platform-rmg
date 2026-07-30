# MOD-005 Production Open Issues

Status: PROD-ISSUE-001..012 OWNER-APPROVED — PROFILE VALUES/EXECUTION EVIDENCE REMAIN CONTROLLED INPUTS  
Version: 1.1.0

| ID | Decision required | Recommendation | Blocks | Required owner | Status |
|---|---|---|---|---|---|
| PROD-ISSUE-001 | Final production order/lay/bundle/carton state vocabulary and cancellation guards | Adopt documented state models after workshop/UAT | Executable state machines | Production + Quality + Architecture | **APPROVED — Option A; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-002 | Lot/shade mixing exceptions | Prohibit by default; approved order/style exception only | Roll allocation/cutting | Cutting + Quality + Merchandising | **APPROVED — Option A; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-003 | Cutting waste/variance tolerances by fabric/style/process | Versioned rule per category; no universal guessed value | Reconciliation/alerts | Cutting + IE + Costing | **APPROVED — Option A policy; profile values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-004 | Subprocess expected return/SLA and approved loss rules | Contract/process-specific values | Subprocess alerts/closure | Production + Commercial/Procurement + Quality | **APPROVED — Option A policy; profile values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-005 | WIP ageing and escalation thresholds | Operation/line/style-specific approved bands | Dashboard/alerts | Production + IE + Planning | **APPROVED — Option A policy; profile values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-006 | Bundle standard quantity and split/merge compatibility | Buyer/style/size/process-configured | Bundle creation | Cutting + Production + Quality | **APPROVED — Option A policy; profile values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-007 | Operation-level versus bundle-level scan coverage | Start with approved control points; expand after workload evidence | Mobile/API/event volume | Production + IE + Architecture | **APPROVED — Option A policy; profile values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-008 | Required finishing checklist/measurement/needle rules | Versioned buyer/style pack | Pack-ready gate | Finishing + Quality + Compliance | **APPROVED — Option A policy; profile values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-009 | Packing assortment, carton capacity and weight tolerances | Versioned buyer/order packing instruction | Carton verification | Packing + Merchandising + Commercial | **APPROVED — Option A policy; profile values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-010 | Rework/reject/scrap disposition approval classes | Risk/value/quantity-tiered maker-checker | Permission/workflow | Production + Quality + Finance | **APPROVED — Option A policy; tier profile values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-011 | Report KPI formulas, freshness and thresholds | Create FPA-013 KPI entries per PRD-RPT | Reports/UAT | Named domain/Data owners | **APPROVED — Option A formula/freshness policy; target values pending; Project Owner/User; 2026-07-29; execution excluded** |
| PROD-ISSUE-012 | Production workload and retention profile | Evidence-based event/report volume and legal/business retention | NFR/performance/storage | Architecture + Operations + Business | **APPROVED — Option A; Project Owner/User; 2026-07-29; test/data/infrastructure/archive execution excluded** |

All twelve DC-001 business-policy decisions now have owner approval. Profile-specific operational values, named accountable reviewers and executable evidence remain later controlled inputs; approval here does not authorize implementation.

## Approved decision evidence

### PROD-ISSUE-001 — Controlled state machines

Approved on 2026-07-29 by the Project Owner/User. Production Order, Lay, Bundle and Carton use the documented state models, terminal-state rules, post-transaction cancellation restrictions, optimistic version/reason/audit and applicable maker-checker guards. No code, transition execution, data mutation, migration, seed or production authority was granted.

### PROD-ISSUE-002 — Lot/shade mixing

Approved on 2026-07-29 by the Project Owner/User. A lay is pinned to an approved fabric specification and shade group; cross-lot/cross-shade mixing is blocked by default and different shade groups cannot be mixed within the same bundle/garment panel set. An exception identifies order/style/lay/quantity, evidence, separate Cutting Manager and Quality approval and applicable Buyer/Merchandising reference. No allocation/cutting/data/production execution was granted.

### PROD-ISSUE-003 — Cutting tolerance model

Approved on 2026-07-29 by the Project Owner/User. Unexplained quantity variance is zero. Warning/hard-block values use versioned fabric/buyer/style/process/UOM profiles approved by Cutting, IE/Costing and Quality; without an approved profile every non-zero variance is held for reconciliation. No value configuration, acceptance, transaction or data execution was granted.

### PROD-ISSUE-004 — Subprocess SLA/loss policy

Approved on 2026-07-29 by the Project Owner/User. Versioned contract/process-specific SLA, partial-return, quality and loss/reject profiles are mandatory; external dispatch without a profile is blocked, internal dispatch needs an explicit due time, unexplained loss is zero, and all dispatched quantity must be classified/reconciled before close. Values and execution remain excluded.

### PROD-ISSUE-005 — WIP profile/escalation policy

Approved on 2026-07-29 by the Project Owner/User. Versioned factory/line/order/style/process/operation/shift target, maximum, warning and critical quantity/ageing profiles are mandatory. Missing profile blocks new line loading and flags existing WIP; WIP is event-derived, cannot be manually overwritten, and breaches do not auto-move quantity. Values and execution remain excluded.

### PROD-ISSUE-006 — Bundle quantity/compatibility

Approved on 2026-07-29 by the Project Owner/User. Versioned buyer/order/style/color/size/cut/process/lot/shade bundle profiles control standard/min/max and `PARTIAL_FINAL`; missing profiles block generation. Splits conserve quantity and merges require strict scope/lineage/stage/state/location compatibility. Values and execution remain excluded.

### PROD-ISSUE-007 — Scan coverage

Approved on 2026-07-29 by the Project Owner/User. Mandatory production control points and risk/buyer/quality/piece-driven operation scans use a versioned pre-release coverage profile; missing profile blocks release/loading. Manual fallback is incident-bound, independently verified, time-bounded and reconciled. Configuration/device/scan/offline/data execution remains excluded.

### PROD-ISSUE-008 — Finishing/measurement/needle gate

Approved on 2026-07-29 by the Project Owner/User. A versioned buyer/order/style/risk finishing profile marks every check required or justified not applicable, pins measurement revision/tolerance/sampling and applicable needle-detection equipment/verification/failure isolation. Missing profile blocks completion/pack-ready; failures retain linked reinspection history. Values/equipment/data execution remains excluded.

### PROD-ISSUE-009 — Packing/carton profile

Approved on 2026-07-29 by the Project Owner/User. Versioned buyer/order/style/instruction profiles control assortment, granularity, carton capacity/mixing/label and net/gross/tare tolerances. Missing profile blocks creation; hard mismatch blocks seal/stage; repack/amendment retains linked history. Values and packing/carton/data execution remain excluded.

### PROD-ISSUE-010 — Disposition approval classes

Approved on 2026-07-29 by the Project Owner/User. `DISP-0` contains immediately without final quantity/value change, `DISP-1` uses separate maker/checker for profiled corrective action, and `DISP-2` governs sensitive/irreversible loss/scrap/write-off/high-impact action with Quality/Production and applicable Inventory/Finance/Commercial approval. Missing profiles classify quantity loss as DISP-2. Values and execution remain excluded.

### PROD-ISSUE-011 — KPI formula/freshness policy

Approved on 2026-07-29 by the Project Owner/User. The governed core formulas and F1/F2/F3/F4 freshness baseline apply with effective SMV/formula/version/lineage. Targets use approved factory/line/order/style/process profiles; without a target actuals show without performance verdict. Unexplained quantity variance and genealogy break targets are zero. Configuration/calculation/publication/extraction/alert execution remains excluded.

### PROD-ISSUE-012 — Workload/performance/retention

Approved on 2026-07-29 by the Project Owner/User. The DEC-027 additive P1/P2/P3 Production workload, P95/P99 and zero correctness/scope/conservation tolerance plus tiered hot/archive retention baseline is controlled in `PRODUCTION_PERFORMANCE_RETENTION_BASELINE_Bilingual.md`. Dataset/data/load/infrastructure/archive/migration/seed/production execution remains excluded.
