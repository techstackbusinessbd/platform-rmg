# Order Business Rules and Workflows

Status: DRAFT

## Rules

| ID | Rule |
|---|---|
| ORD-RULE-001 | Order requires a valid buyer, buyer PO, and approved MOD-002 handoff unless an approved migration exception applies. |
| ORD-RULE-002 | Buyer PO uniqueness is validated within the approved buyer/company scope. |
| ORD-RULE-003 | Order number and confirmed version identifiers are immutable. |
| ORD-RULE-004 | SKU quantities must reconcile to order/style totals within configured tolerance. |
| ORD-RULE-005 | Delivery-schedule quantities must reconcile to applicable order quantities. |
| ORD-RULE-006 | Approved/confirmed versions cannot be edited; amendment creates a new version. |
| ORD-RULE-007 | Amendment approval requires documented downstream impact. |
| ORD-RULE-008 | Confirmed quantity cannot be reduced below produced, packed, or shipped quantity without exception disposition. |
| ORD-RULE-009 | Closed/cancelled versions are terminal unless authorized reopening is approved. |
| ORD-RULE-010 | Every TNA milestone has an owner and planned date. |
| ORD-RULE-011 | A milestone cannot complete before mandatory predecessors/evidence unless waived with authority. |
| ORD-RULE-012 | Reschedule, waive, reopen, cancel, and override require reason and audit. |
| ORD-RULE-013 | Downstream consumers process each order/version event idempotently. |
| ORD-RULE-014 | Only one current-effective confirmed order version exists at a time. |

## Order lifecycle

```mermaid
stateDiagram-v2
    [*] --> Draft
    Draft --> Verification
    Verification --> Draft: correction
    Verification --> Submitted
    Submitted --> Returned
    Returned --> Draft
    Submitted --> Rejected
    Submitted --> Approved
    Approved --> Confirmed
    Confirmed --> OnHold
    OnHold --> Confirmed
    Confirmed --> AmendmentDraft
    AmendmentDraft --> Submitted
    Confirmed --> PartiallyFulfilled
    PartiallyFulfilled --> Fulfilled
    Fulfilled --> Closed
    Confirmed --> Cancelled
    PartiallyFulfilled --> Cancelled: remaining quantity
```

## Amendment flow

1. Register buyer amendment and impacted fields.
2. Clone current confirmed version into an amendment draft.
3. Apply changes and compute commercial/schedule/quantity deltas.
4. Collect downstream material/planning/production/shipment impact.
5. Submit and approve/return/reject.
6. On approval, supersede prior current version, publish version event, and create downstream adjustment tasks.

## Milestone state

`Not Started -> In Progress -> Completed`; side states are `Blocked`, `Waived`, `Overdue`, and `Cancelled`. Reopening a completed milestone creates an audited transition and may reopen dependent readiness checks.
