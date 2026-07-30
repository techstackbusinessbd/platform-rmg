# Planning and IE Business Rules and Workflows

Status: DRAFT

## Rules

| ID | Rule |
|---|---|
| PLN-RULE-001 | Only current confirmed order versions can receive new allocation. |
| PLN-RULE-002 | Every planned style uses an approved effective SMV and operation bulletin, unless an authorized temporary estimate is recorded. |
| PLN-RULE-003 | Working minutes exclude configured breaks and unavailable periods; overtime requires approval. |
| PLN-RULE-004 | One line cannot have overlapping bookings unless the resource model explicitly supports parallel work. |
| PLN-RULE-005 | Planned quantity cannot exceed allocatable order balance without authorized exception. |
| PLN-RULE-006 | Capacity overload requires authority, reason, overload amount, period, and recovery action. |
| PLN-RULE-007 | Approved versions cannot be edited; revision creates a new version. |
| PLN-RULE-008 | Plan revision must record impact on delivery, material, line, manpower, machine, and downstream targets. |
| PLN-RULE-009 | Time study requires observer, date, cycle evidence, rating, allowance, and approval. |
| PLN-RULE-010 | Operation bulletin sequence is unique within version and total SMV reconciles to approved garment SMV within tolerance. |
| PLN-RULE-011 | Line-balance versions retain workstation/operator assignment history. |
| PLN-RULE-012 | Actual production is never edited by Planning; it is consumed from Production. |
| PLN-RULE-013 | Recovery action closure requires evidence and realized-impact review. |
| PLN-RULE-014 | All calculation outputs store formula version and input snapshot identifiers. |

## Plan lifecycle

```mermaid
stateDiagram-v2
    [*] --> Draft
    Draft --> Validated
    Validated --> Submitted
    Submitted --> Returned
    Returned --> Draft
    Submitted --> Rejected
    Submitted --> Approved
    Approved --> Published
    Published --> RevisionDraft
    RevisionDraft --> Submitted
    Published --> InExecution
    InExecution --> Completed
    InExecution --> Superseded: approved revision
    Completed --> Closed
```

## Capacity formulas — proposed baseline

`Available Minutes = Scheduled Minutes - Breaks - Planned Downtime + Approved Overtime`

`Line Capacity (pieces) = Available Minutes * Planned Manpower * Planned Efficiency / Garment SMV`

`Capacity Utilization % = Planned Earned Minutes / Available Man-Minutes * 100`

`Line Efficiency % = Actual Output * Approved SMV / Actual Manpower Minutes * 100`

Final efficiency basis, rounding, and denominator rules remain `PLN-OPEN-004`.

## Revision flow

1. Receive order/production/material constraint or planner proposal.
2. Clone published plan and record reason/source.
3. Recalculate conflicts/capacity/delivery effect.
4. Obtain impacted-owner input and approval.
5. Publish new version, supersede old future-effective lines, and notify Production/Order Management.
