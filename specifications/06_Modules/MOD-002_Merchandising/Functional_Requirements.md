# Merchandising Business and Functional Requirements

Status: CONTROLLED DRAFT — DEC-026 buyer-scope requirements synchronized; atomic decomposition and approval pending

## Business requirements

| ID | Requirement |
|---|---|
| MER-BR-001 | Buyer inquiries must remain traceable from receipt through costing, quotation, sampling, and order handoff. |
| MER-BR-002 | Cost, price, technical, and buyer-approval history must be version controlled without overwriting approved versions. |
| MER-BR-003 | Only authorized and approved commercial/technical data may be handed to Order Management and bulk-production planning. |
| MER-BR-004 | Buyer-specific requirements must be configurable and linked to the applicable buyer, style, and version. |
| MER-BR-005 | Buyer-linked access must be restricted by the intersection of atomic permission, active organization scope and active buyer assignment and inherited through downstream buyer lineage. |

## Buyer and inquiry

| ID | Functional requirement |
|---|---|
| MER-FR-001 | Authorized users can create, search, update, activate, and deactivate buyer profiles within organization scope. |
| MER-FR-002 | Users can maintain buyer contacts, addresses, currencies, commercial terms, and controlled requirement references. |
| MER-FR-003 | Merchandisers can register an inquiry/RFQ with buyer, style reference, description, target quantity, target price, currency, delivery expectation, and attachments. |
| MER-FR-004 | The system assigns a unique inquiry number and records receipt channel, owner, priority, due date, and status. |
| MER-FR-005 | Users can record technical review findings, missing information, feasibility risks, and clarification requests. |
| MER-FR-006 | An inquiry can be declined, cancelled, placed on hold, or advanced to costing with reason and audit history. |

## Costing and quotation

| ID | Functional requirement |
|---|---|
| MER-FR-007 | Users can create one or more costing versions from an eligible inquiry. |
| MER-FR-008 | A costing version supports fabric, trims, CM/CMT, wash, print, embroidery, testing, packaging, overhead, commercial cost, allowance, and margin components. |
| MER-FR-009 | The system calculates total cost, proposed price, margin amount, and margin percentage using controlled precision and exchange rate. |
| MER-FR-010 | Users can submit, approve, reject, return, revise, and supersede costing versions according to authority. |
| MER-FR-011 | Users can create quotation versions from an approved costing and record FOB/other term, MOQ, lead time, validity, payment term, delivery basis, and price. |
| MER-FR-012 | Users can record buyer submission, acknowledgement, negotiation comments, acceptance, rejection, and expiry. |
| MER-FR-013 | Accepted quotation price cannot be changed; commercial changes require a new quotation version. |

## Technical product development

| ID | Functional requirement |
|---|---|
| MER-FR-014 | Users can register a uniquely identified tech pack and retain every received/revised version. |
| MER-FR-015 | Users can maintain style, construction, fabric, trim, artwork, workmanship, packing, and testing requirements against a tech-pack version. |
| MER-FR-016 | Users can maintain versioned BOMs with material, UOM, consumption, wastage/allowance, placement, color/size applicability, and approval status. |
| MER-FR-017 | Users can maintain measurement specifications by point of measure, base size, grade rule, tolerance, and version. |
| MER-FR-018 | Users can maintain pattern/marker references and version metadata; binary CAD storage/integration is separately controlled. |

## Sampling and approvals

| ID | Functional requirement |
|---|---|
| MER-FR-019 | Users can configure or select controlled sample types such as development, fit, size-set, PP, and pilot. |
| MER-FR-020 | Users can create a sample request linked to inquiry/style, technical versions, requested quantity, sizes/colors, owner, due date, and approval route. |
| MER-FR-021 | Users can record sample production, internal review, measurement/workmanship results, dispatch, and buyer submission. |
| MER-FR-022 | Buyer comments, attachments, decisions, and dates are linked to the exact sample submission/version. |
| MER-FR-023 | Rejected or revise-and-resubmit samples create a new iteration while retaining the complete prior history. |
| MER-FR-024 | PP approval is enforced before the style is marked bulk-production ready unless an authorized audited override exists. |
| MER-FR-025 | Users can record PP meeting actions, owners, due dates, closure evidence, and pilot-run approval. |

## Handoff and oversight

| ID | Functional requirement |
|---|---|
| MER-FR-026 | Users can view inquiry, costing, quotation, sample, and technical timelines in one traceable style workspace. |
| MER-FR-027 | Authorized users can create an order-handoff package containing accepted commercial terms and approved technical baselines. |
| MER-FR-028 | The handoff package is immutable; later approved changes create a new handoff version and notify MOD-003. |
| MER-FR-029 | Users can search/filter merchandising work by buyer, owner, style, status, due date, approval state, and organization scope. |
| MER-FR-030 | The system provides overdue, approval-pending, response-time, sample, costing, and conversion reports. |

## Buyer-scope authorization

| ID | Functional requirement |
|---|---|
| MER-FR-031 | Authorized administrators can grant, revoke and expire a user's buyer portfolio only within the administrator's existing organization and grantable scope, with effective period, reason and audit. |
| MER-FR-032 | Every buyer-linked list, detail, mutation, search, report, export, background job and event enforces atomic permission ∩ active organization scope ∩ active buyer assignment on the server. |
| MER-FR-033 | Inquiry, style, costing, quotation, sample and order-handoff records carry controlled buyer lineage so downstream modules can inherit the same scope; missing or conflicting lineage fails closed. |

## Non-functional requirements

| ID | Requirement |
|---|---|
| MER-NFR-001 | Monetary and consumption calculations use approved precision/rounding and are reproducible. |
| MER-NFR-002 | Sensitive cost and margin fields are separately permission controlled and masked from unauthorized roles/exports. |
| MER-NFR-003 | Approved versions and buyer decisions are immutable through ordinary update APIs. |
| MER-NFR-004 | Merchandising operations must not weaken DEC-027 Core operation-class thresholds; final acceptance also requires an approved additive buyer/style/costing/sample/report workload profile. |
| MER-NFR-005 | Attachments are virus-scanned, access-controlled, and version-linked. |
| MER-NFR-006 | Buyer scope cannot be bypassed by client filters, direct identifiers, exports, asynchronous processing, caches or IdP/group claims. |
