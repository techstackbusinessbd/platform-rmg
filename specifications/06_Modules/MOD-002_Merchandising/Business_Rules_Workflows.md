# Merchandising Business Rules and Workflows

Status: CONTROLLED DRAFT — DEC-026 buyer-scope rules synchronized; remaining workflow decisions open

## Rules

| ID | Rule |
|---|---|
| MER-RULE-001 | Buyer code is unique within company scope; buyer deactivation blocks new inquiries but preserves history. |
| MER-RULE-002 | Inquiry number is unique and immutable. |
| MER-RULE-003 | Inquiry must have a buyer, owner, target due date, and sufficient technical input before costing. |
| MER-RULE-004 | Costing component amounts and totals use a single approved base currency plus recorded exchange-rate evidence. |
| MER-RULE-005 | Only one costing version may be current-approved for a given inquiry and costing basis. |
| MER-RULE-006 | Approved costing cannot be edited; revision clones controlled data into a new draft version. |
| MER-RULE-007 | Quotation requires an approved costing and cannot quote below approved thresholds without authorized override. |
| MER-RULE-008 | Quotation acceptance records buyer decision evidence and validity. |
| MER-RULE-009 | Tech-pack, BOM, measurement, and pattern versions used for a sample must be frozen on the sample iteration. |
| MER-RULE-010 | Buyer comment must identify its sample submission/version. |
| MER-RULE-011 | PP approval is required before bulk-ready status. |
| MER-RULE-012 | Order handoff requires accepted commercial terms plus approved technical baseline and mandatory approvals. |
| MER-RULE-013 | Override requires permission, reason, approver, and audit event. |
| MER-RULE-014 | Dates, quantities, prices, and percentages must be positive and pass configured precision/range rules. |
| MER-RULE-015 | Buyer assignment can narrow but never expand tenant/company/factory/unit authority; no active assignment means no buyer-linked access for a buyer-scoped role. |
| MER-RULE-016 | Client-supplied buyer identifiers, UI filters, role names and IdP groups are not authorization evidence; resolved server-side assignments are authoritative. |
| MER-RULE-017 | Buyer lineage is mandatory and immutable on approved buyer-linked versions/handoffs; orphan or conflicting lineage blocks protected processing and is reconciled. |
| MER-RULE-018 | Explicit all-authorized-buyers oversight is separately grantable, organization-bounded and audited; sensitive cost/margin still requires its own permission. |

## Buyer-scope resolution workflow

1. Resolve authenticated user, active tenant/organization context and atomic permission.
2. Resolve active buyer portfolio and effective period from server-side assignments.
3. Resolve the target record's controlled buyer lineage; do not trust a request filter or route identifier as authorization evidence.
4. Intersect permission, organization scope, buyer assignment and sensitivity/status controls.
5. Fail closed on missing assignment, orphan/conflicting lineage or scope mismatch; record security telemetry without disclosing unauthorized buyer existence.
6. Apply the same resolved scope to mutation, list/search, report/export, background job, cache key and emitted event.

## Inquiry-to-quotation workflow

```mermaid
stateDiagram-v2
    [*] --> Received
    Received --> UnderReview
    UnderReview --> Clarification
    Clarification --> UnderReview
    UnderReview --> Costing
    UnderReview --> Declined
    Costing --> CostingApproval
    CostingApproval --> Costing: returned/rejected
    CostingApproval --> Quotation
    Quotation --> Negotiation
    Negotiation --> Quotation: revise
    Quotation --> Accepted
    Quotation --> Rejected
    Quotation --> Expired
    Accepted --> HandoffReady
```

## Sample workflow

```mermaid
stateDiagram-v2
    [*] --> Requested
    Requested --> InDevelopment
    InDevelopment --> InternalReview
    InternalReview --> InDevelopment: correction
    InternalReview --> Submitted
    Submitted --> Approved
    Submitted --> Rejected
    Submitted --> RevisionRequired
    RevisionRequired --> InDevelopment: new iteration
    Approved --> PPReady
    PPReady --> BulkReady: PP/pilot approvals complete
```

## Costing calculation baseline

`Total Cost = Sum(component cost)`  
`Proposed Price = Total Cost + Margin Amount`  
`Margin % = (Proposed Price - Total Cost) / Proposed Price * 100`

Whether margin is calculated on selling price or cost is `MER-OPEN-003`; the approved formula must replace this proposed baseline before implementation approval.
