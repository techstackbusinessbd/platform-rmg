# Planning and IE UI Specification

Status: DRAFT

| ID | Route | Screen |
|---|---|---|
| PLN-UI-001 | `/planning/dashboard` | Capacity, delivery-risk, plan-vs-actual dashboard |
| PLN-UI-002 | `/planning/capacity` | Calendar/capacity explorer |
| PLN-UI-003 | `/planning/boards` | Order allocation and line-booking board |
| PLN-UI-004 | `/planning/plans/:id` | Plan version workspace |
| PLN-UI-005 | `/planning/targets` | Weekly/daily/shift targets |
| PLN-UI-006 | `/planning/recovery` | Recovery plan/action tracker |
| PLN-UI-007 | `/ie/time-studies` | Method/time study workspace |
| PLN-UI-008 | `/ie/styles/:id/smv` | SMV version editor/comparison |
| PLN-UI-009 | `/ie/styles/:id/operation-bulletin` | Operation bulletin editor |
| PLN-UI-010 | `/ie/line-balance` | Workstation/operator balance board |

## Planning board

- Rows/resources and date horizon are explicit and filterable.
- Drag/drop is never the only method; accessible form actions are available.
- Conflicts show type, amount, impacted order/date/resource, and resolution options.
- Draft changes remain distinguishable from published booking.
- Overload requires a controlled exception workflow, not a client-side warning bypass.

## IE editors

Version comparison, calculated totals, formula/input versions, approval status, attachments/evidence, and effective usage are visible. Approved versions are read-only.
