# Planning and IE Reports and Notifications

Status: DRAFT

## Reports

| ID | Report | Core content |
|---|---|---|
| PLN-RPT-001 | Capacity calendar/utilization | Available, planned, overload, idle by resource/time |
| PLN-RPT-002 | Order allocation | Order/style quantity by factory/line/date/version |
| PLN-RPT-003 | Line loading and changeover | Booking sequence, gaps, conflicts, setup time |
| PLN-RPT-004 | Production targets | Weekly/daily/shift target by line/style |
| PLN-RPT-005 | Plan versus actual | Planned/actual input/output/WIP, variance, source time |
| PLN-RPT-006 | SMV and bulletin history | Approved versions, total SMV, usage/effective period |
| PLN-RPT-007 | Line balance/bottleneck | Workload, cycle/takt variance, bottleneck operation |
| PLN-RPT-008 | Recovery and delivery risk | Risk, lost quantity/time, action, owner, recovery status |

## Events

| ID | Event | Recipients/consumers |
|---|---|---|
| PLN-EVT-001 | SMV/bulletin submitted or approved | IE, Planning, Production |
| PLN-EVT-002 | Capacity overload/conflict detected | Planner, managers, approver |
| PLN-EVT-003 | Plan submitted/approved/published | Planning, Production, Order Management |
| PLN-EVT-004 | Published plan revised | Affected modules and resource owners |
| PLN-EVT-005 | Target missed/bottleneck detected | Planning, Production, IE |
| PLN-EVT-006 | Delivery risk changed | Order owner and management |
| PLN-EVT-007 | Recovery action due/overdue/closed | Action owner and approver |
| PLN-EVT-008 | Source snapshot stale/reconciliation failed | Planning/integration support |

Events are versioned, idempotent, tenant-scoped, and deduplicated.
