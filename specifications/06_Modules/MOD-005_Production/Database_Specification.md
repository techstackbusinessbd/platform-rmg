# MOD-005 Production Logical Database Specification

Status: REVIEW-READY LOGICAL CONTRACT — NO PHYSICAL DDL/MIGRATION AUTHORITY  
Version: 1.0.0

All business IDs use UUIDv7 per approved architecture. Every tenant-scoped object carries tenant/company/factory scope, audit/version fields and composite scope-safe relationships. Exact physical columns/types/indexes/RLS require a separately approved physical-design package.

## Logical objects

| ID | Object | Purpose/key relationships | Mandatory invariants |
|---|---|---|---|
| PRD-DB-001 | production_orders | Approved order/style/version, factory, route, trace level | Unique source/version release; guarded status/version |
| PRD-DB-002 | production_order_variants | Color/size planned/released quantity | Non-negative; sum bounded by approved order |
| PRD-DB-003 | production_routes | Effective operation/subprocess/quality sequence | Versioned; released order pins version |
| PRD-DB-004 | fabric_roll_allocations | Order/lay allocation references to MOD-006 rolls | Active scope; issued/consumed/released conservation |
| PRD-DB-005 | lays | Order/marker/style/color and lifecycle | Unique lay ID; scope/source required |
| PRD-DB-006 | lay_roll_usages | Lay-to-roll consumption/remnant/waste | Quantity/UOM conservation; no cross-scope roll |
| PRD-DB-007 | cuts | Lay/cut execution and reconciliation | One active cut sequence; confirmed history immutable |
| PRD-DB-008 | bundles | Lay/cut/style/color/size/qty/current location/state | Unique ID; positive qty; mandatory lineage |
| PRD-DB-009 | genealogy_edges | Typed predecessor/parent to successor/child | No cycle, no cross-scope edge, effective version |
| PRD-DB-010 | production_events | Append-only movement/state/quantity envelope | Unique idempotency boundary; prior/new state; correlation |
| PRD-DB-011 | subprocess_batches | Process/unit/challan/status/due references | Unique batch; route/scope compatibility |
| PRD-DB-012 | subprocess_batch_items | Dispatched/received/lost/reject/replacement quantities | Reconciled conservation; bundle lineage |
| PRD-DB-013 | line_loadings | Plan/line/order/bundle/effective interval | No incompatible active overlap; eligible state |
| PRD-DB-014 | operator_assignments | Operator/operation/line/effective interval | Authorized scope/skill reference; overlap guarded |
| PRD-DB-015 | operation_events | Input/output/operation/operator/device quantities | Idempotent; sequence and quantity validation |
| PRD-DB-016 | production_holds | Object/reason/owner/release lifecycle | One applicable active hold class; release evidence |
| PRD-DB-017 | production_dispositions | Defect/rework/reject/scrap/replacement linkage | Original inspection/object; reason/approval; immutable history |
| PRD-DB-018 | finishing_checks | Checklist/measurement/needle result/version | Required checks complete before pack-ready |
| PRD-DB-019 | cartons | Order/style/current state/weights/label/seal version | Unique ID; verified before seal; reopen history |
| PRD-DB-020 | carton_contents | Carton-to-bundle/piece and quantity events | No double pack; quantity conservation; genealogy edge |

## Common event envelope

`event_id`, tenant/company/factory, object type/id/version, parent/source references, from/to location, quantity/UOM, previous/new state, actor/device/channel, occurred/recorded UTC times, correlation/causation/idempotency keys, reason, approval reference and immutable audit reference.

## Physical-design gate

Before any schema/migration work: resolve PROD-ISSUE-001..012 as applicable; define exact types/nullability/checks/FKs/indexes/partitioning/RLS/retention; perform DBA/Security/Architecture review; generate migration/rollback/test evidence under separate authority.
