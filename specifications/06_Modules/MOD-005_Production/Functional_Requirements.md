# MOD-005 Production Functional Requirements

Status: REVIEW-READY CONTROLLED DRAFT — BUSINESS VALUES/IMPLEMENTATION NOT APPROVED  
Version: 1.0.0  
Authority: DC-001; FPA-001/002/007/011/012/013; approved DEC controls  
Sources: SOP-006..009, SOP-011, SOP-023, BRS-004/006/007, BQR-007/009

## Scope

Cutting, lay/bundle management, internal/external subprocess handoff, sewing/WIP, rework/reject, finishing, packing/carton preparation and production genealogy. Shipment/commercial issuance remains MOD-008; inspection policy remains MOD-007; stock ownership remains MOD-006.

## Atomic requirements

| ID | Requirement | Actor | Acceptance topic |
|---|---|---|---|
| PRD-FR-001 | Create a production order only from an approved order/style/color/size scope and retain its source version. | Production Planner | Invalid/unapproved source fails |
| PRD-FR-002 | Record the approved production route and required traceability level before release. | Planner/Production Manager | Post-release downgrade blocked |
| PRD-FR-003 | Release, hold, resume, close or cancel a production order through authorized state transitions with reason/audit. | Production Manager | Invalid transition fails |
| PRD-FR-004 | Allocate active fabric rolls by lot/shade and authorized factory/location without changing inventory truth directly. | Cutting Supervisor | Cross-scope/invalid roll fails |
| PRD-FR-005 | Create a unique lay linked to order, marker, style, color, size set and allocated rolls. | Marker Planner | Complete lineage retained |
| PRD-FR-006 | Record spreading layers, roll consumption and approved marker reference per lay. | Spreader/Supervisor | Quantity/unit validation |
| PRD-FR-007 | Start/complete/hold/void cutting with actor, time, reason and source state. | Cutting Supervisor | Lifecycle/audit enforced |
| PRD-FR-008 | Record cut quantity, remnants, waste and reconciliation against issued fabric. | Cutting Supervisor | Conservation/variance gate |
| PRD-FR-009 | Generate unique bundles linked to lay, roll lineage, cut, style, color, size and quantity. | Bundle Operator | Duplicate/orphan blocked |
| PRD-FR-010 | Verify bundle quantity and panel integrity before release. | Cutting QC | Failed bundle cannot transfer |
| PRD-FR-011 | Split a bundle into quantity-conserving successor bundles while retaining predecessor lineage. | Authorized Supervisor | Sum and lineage enforced |
| PRD-FR-012 | Merge compatible bundles into a successor while retaining all predecessors and conserved quantity. | Authorized Supervisor | Compatibility/conservation enforced |
| PRD-FR-013 | Recut/replacement must reference the original lay/bundle, reason and approved quantity. | Cutting Supervisor | Unlinked recut blocked |
| PRD-FR-014 | Issue and receive bundles/panels between controlled locations with chain-of-custody events. | Production Operator | From/to, actor, time required |
| PRD-FR-015 | Dispatch bundles/panels to an approved subprocess batch/challan without losing genealogy. | Subprocess Coordinator | Batch/dispatch linkage |
| PRD-FR-016 | Receive subprocess output with accepted, rejected, lost and replacement quantities reconciled. | Subprocess Receiver/QC | Unexplained variance blocked |
| PRD-FR-017 | Load eligible bundles to an approved line plan, line and effective time. | Line Supervisor | Wrong plan/location/status fails |
| PRD-FR-018 | Assign authorized operators to approved operations/skills for an effective interval. | Line Supervisor/IE | Scope/overlap validation |
| PRD-FR-019 | Record bundle/operation input and output using idempotent server-authoritative events. | Sewing Operator | Duplicate/replay prevented |
| PRD-FR-020 | Calculate WIP from accepted movement/output events without manual overwrite of history. | System/Production Viewer | Reconciles to events |
| PRD-FR-021 | Record hourly line output by order/style/color/size/operation with source event lineage. | Line Supervisor/System | Grain and source preserved |
| PRD-FR-022 | Put WIP, bundle or production order on hold and release it only with permission, reason and audit. | Production Manager/QA | Held object cannot advance |
| PRD-FR-023 | Record defect, reject and rework disposition linked to inspection and original production object. | QA/Production | Original history retained |
| PRD-FR-024 | Route rework through defined operations and require reinspection before release. | QA/Line Supervisor | No self-bypass/release |
| PRD-FR-025 | Record approved scrap/loss through a reasoned disposition without deleting genealogy. | Authorized Manager | Quantity and audit enforced |
| PRD-FR-026 | Transfer approved sewn output to finishing with quantity/status reconciliation. | Sewing/Finishing Supervisor | Mismatch blocks receipt |
| PRD-FR-027 | Record finishing checklist steps and required evidence per buyer/style configuration. | Finishing Operator | Required steps enforced |
| PRD-FR-028 | Record measurement outcome and route failure to rework/reinspection. | Finishing QA | Failed item not pack-ready |
| PRD-FR-029 | Record needle/metal detection where the approved style/process requires it. | Authorized Inspector | Required result/equipment ref |
| PRD-FR-030 | Mark an object ready for packing only after required production/quality/finishing gates pass. | Finishing Supervisor | Gate evaluated server-side |
| PRD-FR-031 | Apply approved style/color/size assortment and packing instruction version. | Packing Supervisor | Wrong/missing version fails |
| PRD-FR-032 | Record poly/tag/fold packing completion at configured bundle or piece level. | Packing Operator | Trace level respected |
| PRD-FR-033 | Create a unique carton linked to order/style/color/size and contained genealogy objects. | Packing Operator | Duplicate/orphan blocked |
| PRD-FR-034 | Add/remove/repack carton contents using quantity-conserving events and authorization. | Packing Supervisor | Full unpack/repack history |
| PRD-FR-035 | Verify carton quantity, assortment, gross/net weight and label before sealing. | Packing QC | Failed carton cannot seal |
| PRD-FR-036 | Seal, reopen, cancel or stage a carton through controlled transitions and maker-checker where required. | Packing Manager | Issued history immutable |
| PRD-FR-037 | Handoff verified cartons and packing facts to MOD-008 without issuing shipment/export documents. | Packing/Commercial Coordinator | Contract boundary preserved |
| PRD-FR-038 | Search upstream/downstream genealogy by approved identifier within the caller's data scope. | Authorized User/Auditor | No cross-scope leakage |
| PRD-FR-039 | Reprint/relabel only with reason, permission and old/new label/identifier linkage; identity reuse is prohibited. | Authorized Supervisor | Audit and linkage retained |
| PRD-FR-040 | Produce exception/reconciliation evidence for quantities, duplicate scans, stale WIP, holds, rework and genealogy breaks. | Manager/Auditor | Deterministic exception set |

## Non-functional requirements

| ID | Requirement |
|---|---|
| PRD-NFR-001 | All tenant/company/factory/location/buyer scope is enforced server-side and fail-closed. |
| PRD-NFR-002 | Movement/mutation endpoints require correlation; replay-sensitive operations require idempotency. |
| PRD-NFR-003 | Confirmed genealogy and movement history is append-only; correction uses compensating events. |
| PRD-NFR-004 | Quantity-affecting operations are atomic and concurrency-safe. |
| PRD-NFR-005 | Mobile scanning follows FPA-011; offline commit is prohibited until M3 approval. |
| PRD-NFR-006 | Report/KPI values follow FPA-013 and display effective formula/version/freshness. |
| PRD-NFR-007 | Audit/log payloads redact secrets and unnecessary personal/business-sensitive values. |
| PRD-NFR-008 | Performance acceptance requires a separately approved Production workload profile and executable evidence. |
