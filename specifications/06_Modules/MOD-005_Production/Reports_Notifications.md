# MOD-005 Production Reports and Notifications

Status: REVIEW-READY CONTROLLED DRAFT — PROD-ISSUE-011 FORMULAS/FRESHNESS APPROVED; TARGET VALUES PENDING  
Version: 1.1.0  
Authority: FPA-005, FPA-012, FPA-013

## Reports

| ID | Report | Grain/source | Required controls |
|---|---|---|---|
| PRD-RPT-001 | Lay and cutting reconciliation | Lay/roll/order | Issued, consumed, remnant, waste, variance; quantity conservation |
| PRD-RPT-002 | Bundle register | Bundle/current state | Lay/roll/style/color/size/qty/location/status and predecessor/successor |
| PRD-RPT-003 | Bundle movement/custody | Event | Actor/device/from/to/time/qty/prior/new state |
| PRD-RPT-004 | Recut and replacement | Original/successor | Reason, approval, quantities and genealogy |
| PRD-RPT-005 | Subprocess dispatch/receive | Batch/challan | Sent/received/lost/reject/replacement/outstanding |
| PRD-RPT-006 | Line loading | Line/shift/order | Plan, bundles, quantity, effective interval |
| PRD-RPT-007 | Hourly production | Hour/line/order/style/color/size | Accepted event counts; formula/version/freshness |
| PRD-RPT-008 | WIP ageing | Object/location/operation | Input-output-transfer derived WIP and age bucket |
| PRD-RPT-009 | Production hold | Held object | Reason, owner, age, release/escalation state |
| PRD-RPT-010 | Defect/rework/reject | Defect/object/operation | Inspection lineage, disposition, reinspection outcome |
| PRD-RPT-011 | Finishing status | Bundle/piece | Checklist, measurement, needle detection, pack-ready gate |
| PRD-RPT-012 | Packing/carton register | Carton | Contents, assortment, qty, weight, seal/reopen/stage state |
| PRD-RPT-013 | Genealogy recall | Identifier | Complete upstream/downstream graph and gaps |
| PRD-RPT-014 | Quantity exception | Object/event | Negative, duplicate, over-qty, unexplained variance, mismatch |
| PRD-RPT-015 | Production dashboard | Approved KPI/version | As-of time, freshness, scope and drill-down |

## Notifications

| ID | Trigger | Recipients/route | Required payload/control |
|---|---|---|---|
| PRD-NTF-001 | Cutting/lay variance reaches the approved warning/hard-block profile or any non-zero variance has no approved profile | Cutting Manager + Planning + IE/Costing + Quality | Object/profile/version, expected/actual/variance, reason/status; unexplained variance is zero |
| PRD-NTF-002 | Bundle/identifier duplicate or invalid scan | Supervisor + Security/Operations by severity | Redacted attempt, actor/device/location/correlation |
| PRD-NTF-003 | Subprocess reaches approved SLA/escalation or is unreconciled | Subprocess + Production/Planning + applicable Procurement/Commercial/Quality | Batch/profile/version, due/age, dispatched/classified/outstanding quantity |
| PRD-NTF-004 | WIP reaches warning/high/critical band or profile is missing | Line Supervisor/IE, then Production/Planning, then Quality/Operations by band | Profile/version, line/operation/object, quantity/age/as-of, owner/action/due |
| PRD-NTF-005 | Rework/reject escalation | Production + Quality | Object, defect/disposition, age/count; threshold pending |
| PRD-NTF-006 | Required finishing/needle gate failed | Finishing + Quality | Object/check/result, hold state; sensitive values minimized |
| PRD-NTF-007 | Carton quantity/weight/assortment mismatch | Packing Manager + QA | Carton, expected/actual/variance; shipment handoff blocked |
| PRD-NTF-008 | Genealogy break or quantity-conservation failure | Production + Quality + Operations | Correlation/object, failed invariant, containment status |

Notification channels, thresholds, templates and escalation times use approved FPA-005/FPA-013 records; document creation does not activate delivery.

## Approved production KPI formula baseline — PROD-ISSUE-011

| KPI | Controlled formula |
|---|---|
| Unexplained quantity variance | `Issued − (Consumed + Remnant + Classified Waste + Returned)`; accepted target `0` |
| Cutting reconciliation variance % | `ABS(Unexplained Variance) ÷ Issued Quantity × 100` |
| Bundle first-verification accuracy % | `First-pass Bundles ÷ Bundles First Verified × 100` |
| Subprocess yield % | `Accepted Return Quantity ÷ Dispatched Quantity × 100` at reconciliation |
| Subprocess on-time return % | `Batches Fully Returned by Due Time ÷ Batches Due × 100` |
| Hourly good output | Sum accepted, non-reversed good-output events in hour/line/scope |
| WIP quantity | `Inputs + Transfers In − Good Outputs − Transfers Out − Approved Loss/Reject` |
| Line efficiency % | `Earned Minutes ÷ Attended Available Minutes × 100`; earned minutes use accepted good output and effective approved SMV |
| First-pass yield % | `First-pass Accepted ÷ First-pass Inspected × 100` |
| Rework rate % | `Sent to Rework ÷ Inspected Quantity × 100` |
| Pack-ready first-pass % | `First-evaluation Pack-ready Releases ÷ First Evaluations × 100` |
| Carton first-verification accuracy % | `First-pass Cartons ÷ Cartons First Verified × 100` |
| Genealogy completeness % | `Required Active Links Present ÷ Required Active Links Expected × 100`; break target `0` |
| Plan attainment % | `Accepted Good Output ÷ Approved Planned Output × 100` |

Operational scan status is F1 (≤5 minutes), hourly/WIP F2 (≤60 minutes), daily summary F3 (next business day 08:00 Asia/Dhaka), and finalized reconciliation F4 after approved close. Missing target profiles suppress red/green performance verdicts, not actual values.
