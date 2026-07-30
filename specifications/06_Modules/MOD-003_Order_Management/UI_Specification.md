# Order UI Specification

Status: DRAFT

| ID | Route | Screen |
|---|---|---|
| ORD-UI-001 | `/orders` | Order book/work queue |
| ORD-UI-002 | `/orders/new` | Handoff/PO intake wizard |
| ORD-UI-003 | `/orders/:id` | Unified order workspace |
| ORD-UI-004 | `/orders/:id/version/:version` | Version detail/comparison |
| ORD-UI-005 | `/orders/:id/amendments/:amendment` | Amendment and impact workspace |
| ORD-UI-006 | `/orders/:id/tna` | TNA timeline/grid |
| ORD-UI-007 | `/tna/templates` | TNA template editor |
| ORD-UI-008 | `/orders/:id/readiness` | Material/planning/production/shipment readiness |
| ORD-UI-009 | `/orders/dashboard` | Delivery-risk and milestone dashboard |

## Order workspace tabs

Summary, buyer PO, styles/SKUs, delivery schedules, commercial baseline, technical baseline, approvals, amendments, TNA, readiness, attachments, and audit timeline.

## Required interactions

- Quantity/ratio/schedule reconciliation is visible before submission.
- Version comparison highlights changed field, old/new value, reason, and impact.
- Amendment cannot be approved until required downstream assessments are complete.
- TNA provides list/timeline views, dependency/blocker indicators, evidence, owner, and escalation state.
- Sensitive order value is masked without permission.
