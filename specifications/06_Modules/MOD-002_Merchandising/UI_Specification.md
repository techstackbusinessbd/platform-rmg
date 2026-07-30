# Merchandising UI Specification

Status: CONTROLLED DRAFT — DEC-026 buyer-scope UI boundary synchronized; field/action/state approval pending

All screens follow [UI Standards](../../05_UI_UX/UI_Standards.md).

| ID | Route | Screen |
|---|---|---|
| MER-UI-001 | `/merchandising/buyers` | Buyer list/master |
| MER-UI-002 | `/merchandising/inquiries` | Inquiry list and work queue |
| MER-UI-003 | `/merchandising/inquiries/:id` | Style/inquiry workspace |
| MER-UI-004 | `/merchandising/costings/:id` | Versioned costing sheet |
| MER-UI-005 | `/merchandising/quotations/:id` | Quotation editor/timeline |
| MER-UI-006 | `/product-development/tech-packs/:id` | Tech-pack version workspace |
| MER-UI-007 | `/product-development/boms/:id` | BOM version editor |
| MER-UI-008 | `/product-development/measurements/:id` | Measurement/grade editor |
| MER-UI-009 | `/product-development/samples` | Sample work queue |
| MER-UI-010 | `/product-development/samples/:id` | Sample lifecycle workspace |
| MER-UI-011 | `/product-development/pp-meetings/:id` | PP meeting/action tracker |
| MER-UI-012 | `/merchandising/handoffs/:id` | Order-handoff review |

## Inquiry workspace tabs

Overview, technical inputs, costing, quotation, samples, approvals, attachments, comments, handoffs, and audit timeline.

## Buyer-scope interaction

- Buyer selector and filters show only the user's resolved active buyer portfolio inside the active organization context; hiding options is not the security control.
- Empty portfolio, expired assignment, denied buyer, orphan/conflicting lineage and stale assignment have distinct fail-closed states without revealing unauthorized buyer existence.
- Authorized assignment administration shows target user, buyer, organization scope, effective period, reason, DEC-024 class and grant/revoke history. Exact route/action contract remains pending atomic approval.
- Explicit all-authorized-buyers oversight is visibly distinct from an enumerated buyer portfolio and never inferred from a role label.

## Costing interaction

- Component grid with quantity/basis, rate, currency, exchange rate, amount, and notes
- Totals/margin summary remains visible
- Unauthorized sensitive values are masked, not merely hidden by CSS
- Draft/submit/return/approve/revise actions reflect permission and status
- Comparison view highlights differences between versions

## Sample workspace

Displays frozen technical-version references, requested sizes/colors/quantity, internal review, submission/dispatch, buyer comments, iteration comparison, due-date state, and approval evidence.
