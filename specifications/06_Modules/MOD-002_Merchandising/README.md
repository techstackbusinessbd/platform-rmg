# MOD-002 Merchandising and Product Development

Status: CONTROLLED DRAFT — DEC-026 buyer-scope policy synchronized; atomic contracts and remaining business decisions require approval  
Specification version: 0.2.0

## Scope

Buyer, inquiry, tech pack, costing, quotation, sample lifecycle, approval comments, BOM versions, order handoff, and TNA initiation.

## Sources

- `SOP-001`, `SOP-002`, `SOP-003`, `SOP-018`
- `SRS-002`, `SRS-003`
- `UI-004`
- `API-004`

## Included

- Buyer and contact profiles
- Inquiry/RFQ intake and technical review
- Costing versions, components, approvals, and quotation
- Tech pack, BOM, measurement, and pattern versions
- Sample request, development, submission, comments, revision, and approval
- PP meeting and pilot-run readiness
- Controlled handoff to MOD-003 Order Management
- Mandatory buyer-scoped authorization and buyer-portfolio assignment from this first affected module under DEC-026

## Excluded

- Buyer PO/order amendments and full TNA execution, owned by MOD-003
- Supplier purchasing, owned by MOD-006
- General-ledger postings and payment realization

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

- Costing approval levels and margin visibility
- Sample types and buyer-specific approval routes
- Style/SKU identity and version rules
- Tech-pack/document storage
- Whether merchandising order confirmation or MOD-003 owns the sales-order aggregate

DEC-026 has resolved whether and when buyer scope applies. Exact assignment fields, atomic permissions, API/UI operations and physical constraints remain specification deliverables, not open policy choices.

## Identifiers

`MER-BR-*`, `MER-FR-*`, `MER-RULE-*`, `MER-DB-*`, `MER-API-*`, `MER-UI-*`, `MER-AC-*`, `MER-TC-*`.
