# Merchandising Reports and Notifications

Status: CONTROLLED DRAFT — DEC-026 buyer-scope reporting/event boundary synchronized; detailed approval pending

## Reports

| ID | Report | Minimum dimensions/measures |
|---|---|---|
| MER-RPT-001 | Inquiry pipeline | Buyer, owner, status, received/due date, aging |
| MER-RPT-002 | Costing turnaround | Received, costing submitted/approved, duration, revisions |
| MER-RPT-003 | Costing and margin summary | Buyer/style/version, total cost, price, margin; permission restricted |
| MER-RPT-004 | Quotation conversion | Submitted, accepted/rejected/expired, conversion rate |
| MER-RPT-005 | Sample status and aging | Type, iteration, owner, due/submission/decision dates, status |
| MER-RPT-006 | First-sample approval | Approved first iteration / decided first submissions |
| MER-RPT-007 | Technical revision history | Tech-pack/BOM/measurement/pattern versions and decisions |
| MER-RPT-008 | PP/pilot readiness | Open PP actions, approval state, bulk-ready blockers |

## Events and notifications

| ID | Event | Recipients |
|---|---|---|
| MER-EVT-001 | New inquiry assigned | Owner and backup |
| MER-EVT-002 | Inquiry clarification overdue | Owner and supervisor |
| MER-EVT-003 | Costing submitted/returned/approved/rejected | Requester and approvers |
| MER-EVT-004 | Quotation validity nearing expiry | Merchandiser |
| MER-EVT-005 | Sample due/overdue | Sample owner, merchandiser, escalation owner |
| MER-EVT-006 | Buyer comment/decision recorded | Merchandiser and product development |
| MER-EVT-007 | PP action due/overdue | Action owner and PP coordinator |
| MER-EVT-008 | Order handoff created/revised | MOD-003 owner and affected teams |

Every report/export applies atomic permission ∩ active organization scope ∩ active buyer assignment; sensitive costing/margin also requires its separate authority. Events carry controlled buyer lineage, and recipient resolution cannot notify a user outside the record's authorized buyer/organization scope.

Notification delivery must be deduplicated, tenant and buyer scoped, preference aware where allowed, and linked to the originating record.
