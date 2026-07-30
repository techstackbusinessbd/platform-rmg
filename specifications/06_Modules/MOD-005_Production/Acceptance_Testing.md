# MOD-005 Production Acceptance Testing

Status: REVIEW-READY TEST DESIGN — PLANNED / NOT EXECUTED  
Version: 1.0.0

## Controlled fixtures

`PRD-FX-A` authorized tenant/factory/order/style/route; `PRD-FX-B` different tenant; `PRD-FX-ROLL` issued eligible rolls with fixed quantities/UOM; `PRD-FX-LAY` reconciled lay; `PRD-FX-BUNDLE` verified bundle quantity 20; `PRD-FX-LINE` approved line plan/operators; `PRD-FX-QA` pass/fail inspections; `PRD-FX-PACK` approved packing instruction; `PRD-FX-CARTON` open carton; `PRD-FX-USER-*` atomic allowed/denied users. Exact synthetic payload values/snapshots are frozen in the future executable test package, not production seeds.

Every case asserts status/stable error, response schema, database/event state, quantity, audit/correlation, scope isolation and cleanup/rollback where applicable.

## Atomic functional cases

| ID | FR | Given / action | Expected result |
|---|---|---|---|
| PRD-TC-001 | 001 | Authorized planner creates from approved source; repeat with unapproved source | Created with pinned source/version; invalid source rejected/no row |
| PRD-TC-002 | 002 | Set route/trace before release; attempt downgrade after release | First accepted/audited; downgrade rejected/no change |
| PRD-TC-003 | 003 | Exercise allowed and disallowed order transitions | Exact state/version/audit; invalid transition stable error |
| PRD-TC-004 | 004 | Allocate eligible roll; try cross-tenant/inactive/over-allocation | Valid reference accepted; each invalid variant rejected |
| PRD-TC-005 | 005 | Create lay with complete/incomplete lineage | Unique scoped lay created; missing/foreign reference rejected |
| PRD-TC-006 | 006 | Record spreading/roll quantities in correct and mismatched UOM | Accepted totals or deterministic validation failure |
| PRD-TC-007 | 007 | Start/complete/hold/void cutting under state guards | Only permitted transition/event committed |
| PRD-TC-008 | 008 | Reconcile issued/consumed/remnant/waste with equal and unequal totals | Balanced closes; variance holds/requires decision |
| PRD-TC-009 | 009 | Generate unique bundles; replay same idempotency key | One set created; replay returns same result/no double quantity |
| PRD-TC-010 | 010 | Verify good/bad panel integrity | Good released; failed bundle held and cannot transfer |
| PRD-TC-011 | 011 | Split quantity 20 into 8+12; try 8+13 | Valid successors/edges; invalid split rejected atomically |
| PRD-TC-012 | 012 | Merge compatible bundles; try incompatible style/size/scope | Valid successor/conservation; incompatible merge rejected |
| PRD-TC-013 | 013 | Create recut with/without original/reason/authorized qty | Linked recut accepted; incomplete/over-qty rejected |
| PRD-TC-014 | 014 | Transfer eligible bundle; repeat and use wrong location | One custody event; replay safe; wrong source rejected |
| PRD-TC-015 | 015 | Dispatch eligible bundles with batch/challan; include held bundle | Valid dispatched; held item rejected/no partial commit |
| PRD-TC-016 | 016 | Receive full/partial with classified variance and unexplained variance | Reconciled states correct; unexplained closure blocked |
| PRD-TC-017 | 017 | Load eligible bundle to approved line; wrong plan/state/location | Valid load; invalid variants rejected |
| PRD-TC-018 | 018 | Assign skilled authorized operator; overlap/unauthorized scope | Valid effective assignment; invalid rejected |
| PRD-TC-019 | 019 | Record operation input/output then replay/concurrent duplicate | Single accepted quantity/event; duplicates do not count |
| PRD-TC-020 | 020 | Derive WIP from fixed input/output/transfer events | Exact expected WIP; no manual overwrite path |
| PRD-TC-021 | 021 | Query hourly output over frozen events | Correct grain/totals/source lineage/freshness |
| PRD-TC-022 | 022 | Hold object, attempt advance, release with/without authority | Advance blocked; only authorized release succeeds/audits |
| PRD-TC-023 | 023 | Record defect/reject/rework linked/unlinked to inspection | Linked disposition created; unlinked rejected |
| PRD-TC-024 | 024 | Complete rework then attempt release before/after reinspection | Pre-inspection blocked; pass releases; history intact |
| PRD-TC-025 | 025 | Record approved scrap/loss and attempt delete/over-quantity | Compensating disposition conserved; delete/over-qty fails |
| PRD-TC-026 | 026 | Transfer sewing output to finishing with equal/mismatched receipt | Equal accepted; mismatch held/reconciled |
| PRD-TC-027 | 027 | Complete required checklist and omit one required step | Complete accepted; omission blocks completion |
| PRD-TC-028 | 028 | Record pass/fail measurement and request pack-ready | Pass proceeds; failure routes rework/blocks pack-ready |
| PRD-TC-029 | 029 | Required/non-required needle rule with missing/pass/fail result | Configured gate enforced exactly |
| PRD-TC-030 | 030 | Evaluate pack-ready with all gates and one failed gate | All-pass releases; failed/missing gate blocks |
| PRD-TC-031 | 031 | Load correct and superseded packing instruction | Effective version accepted; superseded rejected |
| PRD-TC-032 | 032 | Record packing at configured bundle/piece level; wrong level | Correct event accepted; wrong granularity rejected |
| PRD-TC-033 | 033 | Create unique carton; duplicate ID/cross-scope content | Valid carton created; invalid cases rejected |
| PRD-TC-034 | 034 | Add/remove/repack preserving quantity; double-pack object | Conservation/history pass; double-pack rejected |
| PRD-TC-035 | 035 | Verify correct carton and quantity/weight/assortment mismatch variants | Correct verifies; each mismatch blocks seal |
| PRD-TC-036 | 036 | Seal/reopen/stage with allowed/denied actor/version | Guarded transition/audit; denied/conflict no change |
| PRD-TC-037 | 037 | Handoff verified and unverified carton facts to MOD-008 contract mock | Verified accepted once; unverified rejected; no shipment issue |
| PRD-TC-038 | 038 | Trace authorized identifier and cross-tenant identifier | Complete scoped graph; foreign graph not disclosed |
| PRD-TC-039 | 039 | Reprint/relabel with reason and attempt identity reuse/no reason | Linked event succeeds; reuse/incomplete request rejected |
| PRD-TC-040 | 040 | Seed synthetic duplicate/variance/stale/hold/gap events and query | Exact deterministic exception set and scope |

## Cross-cutting/NFR cases

| ID | Requirement | Expected evidence |
|---|---|---|
| PRD-TC-041 | PRD-NFR-001 | Denied tenant/company/factory/location/buyer variants return no data/state side effect |
| PRD-TC-042 | PRD-NFR-002 | Missing/duplicate/conflicting correlation/idempotency variants have stable behavior |
| PRD-TC-043 | PRD-NFR-003 | Confirmed events cannot update/delete; correction appends linked compensation |
| PRD-TC-044 | PRD-NFR-004 | Concurrent split/transfer/pack requests preserve version and quantity |
| PRD-TC-045 | PRD-NFR-005 | Disconnected M1 scan cannot appear committed; reconnect does not duplicate |
| PRD-TC-046 | PRD-NFR-006 | Report exposes KPI/version/as-of/freshness and applies approved scope |
| PRD-TC-047 | PRD-NFR-007 | Logs/audit omit secrets/raw sensitive payload while retaining correlation |
| PRD-TC-048 | PRD-NFR-008 / PROD-ISSUE-012 | Execute approved additive P1/P2/P3 workload and retention evidence protocol; P95/P99/error/timeout plus zero quantity/scope failure; NOT EXECUTED until authorized |
| PRD-TC-049 | PRD-BR-019 | Dependency mocks prove no direct cross-module table mutation |
| PRD-TC-050 | All mutations | Unauthorized, invalid-state and dependency-failure cases leave no partial state |

Runtime environment, payload snapshots and raw logs remain `PLANNED / NOT EXECUTED` until separate test execution authority.
