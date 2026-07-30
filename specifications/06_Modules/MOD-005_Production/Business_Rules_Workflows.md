# MOD-005 Production Business Rules and Workflows

Status: OWNER-DECISION-COMPLETE CONTROLLED DRAFT — PROD-ISSUE-001..012 APPROVED; ACCOUNTABLE REVIEW PENDING  
Version: 1.12.0

## Business rules

| ID | Rule |
|---|---|
| PRD-BR-001 | Production release requires approved source order/version, route, factory and traceability level. |
| PRD-BR-002 | Material Lot, Fabric Roll, Lay, Bundle, Carton and Shipment lineage is mandatory; Piece is configured per FPA-012. |
| PRD-BR-003 | No object may advance from `HOLD`, `REJECTED`, `VOID` or `CANCELLED` unless an explicit permitted transition exists. |
| PRD-BR-004 | Bundle quantity cannot exceed reconciled cut quantity; carton quantity cannot exceed released pack-ready quantity. |
| PRD-BR-005 | Split/merge/recut/rework/relabel/repack retains predecessor/successor linkage and conserves quantity. |
| PRD-BR-006 | Reversal/correction appends compensating events and never edits confirmed history. |
| PRD-BR-007 | PROD-ISSUE-002: each lay is pinned to an approved fabric specification/shade group; cross-lot/cross-shade mixing is blocked by default and different shade groups cannot share one bundle/garment panel set. A scoped, evidence-bound exception needs separate Cutting Manager and Quality approval plus applicable Buyer/Merchandising reference and segregated downstream visibility. |
| PRD-BR-008 | Subprocess dispatch/receive variance requires a classified approved loss/reject/replacement disposition. |
| PRD-BR-009 | Line loading must match an approved plan, production route, location and eligible bundle state. |
| PRD-BR-010 | WIP is derived from accepted inputs, outputs and transfers; manual adjustments require controlled reconciliation. |
| PRD-BR-011 | Rework must reference original defect/object and pass reinspection before normal flow resumes. |
| PRD-BR-012 | Failed measurement or required needle detection prevents pack-ready status. |
| PRD-BR-013 | Only quality/finishing-released objects can enter packing. |
| PRD-BR-014 | Carton sealing requires verified contents, assortment, weight and label; reopening preserves prior seal history. |
| PRD-BR-015 | A printed/scanned identifier is not authorization evidence. |
| PRD-BR-016 | Duplicate/replayed events do not double-count quantity or advance state. |
| PRD-BR-017 | Client-supplied tenant/factory/buyer/location values are filters/input, not scope authority. |
| PRD-BR-018 | Hard deletion of production genealogy, movements, inspections, rework or carton history is prohibited. |
| PRD-BR-019 | MOD-005 cannot directly write MOD-006 stock, MOD-007 quality or MOD-008 shipment tables; approved service/event contracts apply. |
| PRD-BR-020 | KPI formula, tolerance, cutoff and effective version remain FPA-013 owner-approved data. |
| PRD-BR-021 | PROD-ISSUE-003: unexplained cutting quantity variance is zero. Warning/hard-block acceptance uses a versioned fabric/buyer/style/process/UOM profile; absent profile makes every non-zero variance `HOLD/RECONCILIATION_REQUIRED`. |
| PRD-BR-022 | PROD-ISSUE-004: external subprocess dispatch requires an approved versioned process/vendor SLA/loss profile; internal dispatch requires an explicit due time; unexplained loss is zero and a batch cannot close until `dispatched = accepted + rework + reject + approved loss + outstanding` is fully classified/reconciled. |
| PRD-BR-023 | PROD-ISSUE-005: new line loading requires an approved versioned WIP quantity/ageing profile; missing profile flags existing WIP. WIP is derived from accepted events, manual overwrite is prohibited, and a breach alerts/holds as configured but never auto-moves quantity. |
| PRD-BR-024 | PROD-ISSUE-006: bundle generation requires a versioned buyer/order/style/color/size/cut/process/lot/shade min/standard/max profile. `PARTIAL_FINAL` is tied to final lay balance; split conserves quantity; merge requires identical authorized scope/lineage/stage/trace level and compatible quality/state/location, excluding held/rejected/packed/handed-off objects. |
| PRD-BR-025 | PROD-ISSUE-007: production release/loading requires a versioned scan-coverage profile containing mandatory control points and risk-driven operation scans. Manual fallback requires incident/reason, independent verification, bounded validity and reconciliation and never represents offline success. |
| PRD-BR-026 | PROD-ISSUE-008: finishing completion/pack-ready requires a versioned buyer/order/style/risk profile with every check `REQUIRED` or justified `NOT_APPLICABLE`, pinned measurement/tolerance/sampling and applicable needle-detection equipment/verification/isolation. Failures append linked rework/reinspection and missing profile blocks release. |
| PRD-BR-027 | PROD-ISSUE-009: packing/carton creation requires a versioned buyer/order/style/instruction assortment/granularity/capacity/mixing/label/weight profile. Hard mismatches block seal/stage; repack and amendments create linked history, and handed-off cartons cannot be reopened by MOD-005. |
| PRD-BR-028 | PROD-ISSUE-010: `DISP-0` immediate containment cannot finalize quantity/value; `DISP-1` profiled corrective action and `DISP-2` sensitive/irreversible action require separate maker/checker. Missing profiles make quantity loss/scrap/write-off DISP-2, with applicable Inventory/Finance/Commercial approval. |
| PRD-BR-029 | PROD-ISSUE-011: governed production formulas use effective event/SMV/formula versions and F1-F4 freshness. Missing target profiles allow actuals but prohibit performance verdict; unexplained quantity variance and genealogy-break accepted targets are zero. |
| PRD-BR-030 | PROD-ISSUE-012: DEC-027 remains the Core floor and the approved additive P1/P2/P3 Production workload, operation P95/P99, zero quantity/scope failure and tiered retention profile govern future executable evidence without authorizing it. |

## State models

Decision: PROD-ISSUE-001 Option A, owner-approved 2026-07-29. These are documentation contracts only.

| Object | Controlled states |
|---|---|
| Production order | `DRAFT → RELEASED ↔ HOLD → IN_PROGRESS → COMPLETED → CLOSED`; `DRAFT/RELEASED → CANCELLED` only before confirmed consumption/production; otherwise correction/reversal/controlled close; `CLOSED/CANCELLED` terminal |
| Lay | `PLANNED → SPREADING → READY_TO_CUT → CUTTING → CUT_COMPLETE → RECONCILED`; `HOLD` guarded; `VOID` only before cutting events, otherwise reconciliation/correction |
| Bundle | `CREATED → VERIFIED → RELEASED → IN_PROCESS ↔ REWORK → FINISHED → PACK_READY → PACKED`; hold/reject guarded; transacted identity is not hard-cancelled; split/merge source remains historical predecessor |
| Subprocess batch | `DRAFT → DISPATCHED → RECEIVED_PARTIAL/RECEIVED → INSPECTED → RECONCILED → CLOSED` |
| Carton | `OPEN → VERIFIED → SEALED → STAGED → HANDED_OFF`; sealed reopen uses an authorized `REOPENED → OPEN` event; after handoff correction belongs to MOD-008 |

## Workflows

### PRD-WF-001 — Cutting and bundle creation

Approved order/route → roll allocation → lay/spreading → cutting → cut reconciliation → bundle generation → bundle QC → release/transfer. Any variance enters hold/reconciliation.

### PRD-WF-002 — Bundle split/merge/recut

Request with reason → permission/compatibility/quantity validation → create successor identity → append genealogy events → verify totals → release or hold. Original identity remains historical.

### PRD-WF-003 — Subprocess dispatch and return

Select eligible bundles → create batch/challan → dispatch custody event → receive partial/final → inspect → record loss/reject/replacement → reconcile → close or escalate.

### PRD-WF-004 — Sewing and WIP

Approved line plan → load bundle → operation input/output → hourly/WIP derivation → defect/rework branch → final sewing release → finishing handoff.

### PRD-WF-005 — Rework/reject

Inspection failure → classify defect/disposition → hold affected object → perform authorized rework/replacement/scrap → reinspect → release, repeat or final reject. Original event/inspection remains immutable.

### PRD-WF-006 — Finishing and pack-ready

Receive released sewing output → configured finishing checks → measurement → required needle detection → tagging/folding → QA release → pack-ready; any failure routes to rework.

### PRD-WF-007 — Packing/carton handoff

Load approved packing instruction/version → assort/poly/tag → create carton → add contents → verify quantity/weight/label → seal/stage → hand off facts to MOD-008. Shipment/export issuance is outside MOD-005.

## Cross-module events (documentation contracts)

`inventory.fabric_roll_issued`, `planning.line_plan_approved`, `production.bundle_released`, `production.subprocess_dispatched`, `production.output_recorded`, `production.rework_requested`, `quality.production_released`, `production.carton_staged`, `production.packing_facts_handed_off`. Payload schemas and delivery semantics require the affected module contracts before execution.
