# Order Reports and Notifications

Status: DRAFT

## Reports

| ID | Report | Core content |
|---|---|---|
| ORD-RPT-001 | Order book | Buyer, PO, style, quantity, value, factory, dates, status |
| ORD-RPT-002 | PO/order accuracy | Verification exceptions and correction rate |
| ORD-RPT-003 | Amendment register | Version, field deltas, value/quantity/date impact, decision |
| ORD-RPT-004 | TNA status | Milestone owner, plan/actual date, status, aging |
| ORD-RPT-005 | Milestone achievement | On-time completion numerator/denominator and exclusions |
| ORD-RPT-006 | Delivery risk | Due date, critical blockers, readiness, risk level |
| ORD-RPT-007 | Order fulfilment | Ordered, produced, packed, shipped, cancelled, balance |
| ORD-RPT-008 | Order version history | Commercial/technical/version changes and approvals |

## Events

| ID | Event | Consumers/recipients |
|---|---|---|
| ORD-EVT-001 | Order submitted/returned/approved/confirmed | Requester, approvers, subscribed modules |
| ORD-EVT-002 | Amendment proposed/approved/rejected | Impact owners and subscribed modules |
| ORD-EVT-003 | Order held/released/cancelled/closed | All affected modules |
| ORD-EVT-004 | Milestone assigned/due/overdue | Owner and escalation chain |
| ORD-EVT-005 | Milestone blocked/reopened/waived | Order owner and dependencies |
| ORD-EVT-006 | Delivery risk changed | Merchandising, planning, management |
| ORD-EVT-007 | Downstream readiness changed | Order owner |
| ORD-EVT-008 | Order version reconciliation failed | Integration/operations support |

KPI clocks use an approved business calendar and record pause/waiver conditions.
