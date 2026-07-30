# MOD-005 Production UI Specification

Status: REVIEW-READY CONTROLLED DRAFT — UI IMPLEMENTATION NOT AUTHORIZED  
Version: 1.0.0

All screens use reusable enterprise tables/forms, responsive layout, keyboard/accessibility support and permission-aware actions. Server denial remains authoritative.

| ID | Route/screen | Primary functions | Required states |
|---|---|---|---|
| PRD-UI-001 | `/production/orders` | Search/filter orders, status/hold/exception summary | loading, empty, error, forbidden, stale |
| PRD-UI-002 | `/production/orders/{id}` | Source/version, route, trace level, variants, timeline | conflict, hold, dependency unavailable |
| PRD-UI-003 | `/production/cutting/lays` | Roll allocation, lay/spread/cut/reconcile | quantity/unit error, variance hold |
| PRD-UI-004 | `/production/bundles` | Generate/verify/split/merge/recut/transfer | duplicate, incompatibility, idempotent replay |
| PRD-UI-005 | `/production/subprocess` | Batch/challan dispatch, partial receipt, reconcile | overdue, partial, variance, rejected |
| PRD-UI-006 | `/production/lines` | Plan loading, operator assignment, hourly/WIP | plan mismatch, overlap, stale data |
| PRD-UI-007 | `/production/rework` | Defect/disposition/rework/reinspection queue | restricted action, hold, escalation |
| PRD-UI-008 | `/production/finishing` | Receive, checklist, measurement/needle, release | missing requirement, fail/rework |
| PRD-UI-009 | `/production/packing` | Instruction, assortment/poly/tag/fold | version mismatch, not pack-ready |
| PRD-UI-010 | `/production/cartons/{id}` | Contents, weight/label verify, seal/reopen/stage | mismatch, sealed read-only, conflict |
| PRD-UI-011 | `/production/genealogy` | Upstream/downstream search and event timeline | not found, forbidden branch, gap warning |
| PRD-UI-012 | `/production/exceptions` | Holds, variances, duplicate scans, stale WIP | severity/filter/export audit |

## Form/action rules

- Show tenant/factory/location/order context and effective source/version before mutation.
- Quantity fields require UOM, available/expected context and server validation.
- Destructive-looking actions use precise language (`Cancel`, `Reverse`, `Reopen`), impact preview, reason and confirmation; no hard-delete action exists.
- Scanner UI follows FPA-011: accepted/rejected server result is explicit; offline state cannot appear committed.
- The effective PROD-ISSUE-007 scan-coverage profile displays required control/operation points; missing profile blocks release/loading. Manual fallback shows incident, verifier, expiry and reconciliation state.
- Genealogy UI displays predecessor/successor, split/merge/rework/repack/relabel and audit references.
- Reports display KPI formula/version/freshness/as-of time and export permission/reason.
- Finishing displays the effective PROD-ISSUE-008 profile/revision, explicit required/not-applicable checks, measurement/reinspection history and needle-equipment verification; missing profile disables completion/pack-ready.
- Packing/carton screens display the effective PROD-ISSUE-009 instruction profile, expected/actual assortment/quantity/net/tare/gross and warning/hard-block results; missing profile disables creation and hard mismatch disables seal/stage.
