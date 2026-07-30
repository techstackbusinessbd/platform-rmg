# MOD-003 Order Management and TNA

Status: CONTROLLED DRAFT — DEC-026 downstream buyer-lineage inheritance synchronized; atomic conformance pending  
Specification version: 0.2.0

## Scope

Buyer PO, style/SKU quantity ratios, delivery schedules, PO amendments, confirmed sales order, TNA milestones, order allocation, cancellation, split shipment, and order closure.

## Sources

- `SOP-003`
- `SRS-002`, `SRS-007`, `SRS-014`
- `MOD-003_Order_Management_Module_Bilingual.md`

## Included

- MOD-002 handoff intake and buyer-PO registration
- Versioned order header, style/SKU ratios, quantities, prices, and delivery schedules
- Verification, approval, confirmation, amendment, cancellation, hold, closure
- TNA template, milestones, ownership, due dates, dependency, escalation
- Planning/material/shipment readiness summaries without owning downstream execution
- DEC-026 buyer scope inherited from the approved MOD-002 handoff and enforced on every buyer-linked order/TNA operation

## Excluded

- Detailed capacity and line scheduling, owned by MOD-004
- Procurement and inventory execution, owned by MOD-006
- Packing and shipment execution, owned by MOD-008

## Specification files

- [Requirements](Functional_Requirements.md)
- [Rules and workflows](Business_Rules_Workflows.md)
- [Permissions](Role_Permission_Matrix.md)
- [Database](Database_Specification.md)
- [API](API_Specification.md)
- [UI](UI_Specification.md)
- [Reports and notifications](Reports_Notifications.md)
- [Acceptance tests](Acceptance_Testing.md)
- [Traceability matrix](RTM.md)
- [Open issues](Open_Issues.md)

## Required decisions

- PO amendment/version approval workflow
- Quantity tolerance and over/under shipment
- TNA template ownership and buyer variation
- Partial cancellation and split-delivery genealogy
- Order numbering and duplicate buyer-PO rules
