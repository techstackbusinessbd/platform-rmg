# Order Acceptance Criteria and Tests

Status: DRAFT

| AC ID | Acceptance criterion | Test ID |
|---|---|---|
| ORD-AC-001 | Order creation rejects an invalid/superseded MOD-002 handoff. | ORD-TC-001 |
| ORD-AC-002 | Duplicate buyer PO is detected within approved uniqueness scope. | ORD-TC-002 |
| ORD-AC-003 | Style/SKU, ratio, schedule, and total quantities must reconcile. | ORD-TC-003 |
| ORD-AC-004 | Order cannot confirm with unresolved mandatory verification exceptions. | ORD-TC-004 |
| ORD-AC-005 | Confirmed versions reject edits; amendment creates a linked new draft version. | ORD-TC-005 |
| ORD-AC-006 | Amendment comparison shows correct quantity/value/date/ratio deltas. | ORD-TC-006 |
| ORD-AC-007 | Amendment approval is blocked until required impact assessments complete. | ORD-TC-007 |
| ORD-AC-008 | Quantity reduction below fulfilled quantity is blocked or routed to approved disposition. | ORD-TC-008 |
| ORD-AC-009 | TNA generation calculates milestone dates from approved template/date basis. | ORD-TC-009 |
| ORD-AC-010 | Milestone completion enforces dependency and evidence rules. | ORD-TC-010 |
| ORD-AC-011 | Reschedule/waive/reopen records reason, authority, before/after, and audit. | ORD-TC-011 |
| ORD-AC-012 | Overdue milestone sends one deduplicated escalation per configured step. | ORD-TC-012 |
| ORD-AC-013 | Order/version events are idempotent, retryable, and reconcilable. | ORD-TC-013 |
| ORD-AC-014 | Unauthorized users cannot view order value or another tenant's order. | ORD-TC-014 |
| ORD-AC-015 | Order fulfilment report reconciles downstream quantities to source snapshots. | ORD-TC-015 |

Boundary tests cover rounding, ratio remainders, split schedules, partial cancellation, stale version, duplicate event, missing readiness response, and terminal-state transitions.
