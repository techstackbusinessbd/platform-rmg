# Order Management Business and Functional Requirements

Status: CONTROLLED DRAFT — DEC-026 buyer-lineage inheritance synchronized; remaining atomic/business approvals pending

## Business requirements

| ID | Requirement |
|---|---|
| ORD-BR-001 | Every confirmed buyer order must preserve the commercial and technical baseline received from Merchandising. |
| ORD-BR-002 | PO amendments, quantity/date/ratio changes, cancellations, and split deliveries must retain complete version history. |
| ORD-BR-003 | Order milestones must have owners, dates, dependencies, status, and escalation so delivery risk is visible. |
| ORD-BR-004 | Planning, material, production, quality, packing, and shipment systems must reference one controlled order/version identity. |
| ORD-BR-005 | Order/TNA access must inherit the controlled buyer lineage from MOD-002 and enforce permission ∩ organization scope ∩ buyer assignment server-side. |

## Handoff and buyer PO

| ID | Functional requirement |
|---|---|
| ORD-FR-001 | Authorized users can receive and validate an immutable MOD-002 order-handoff version. |
| ORD-FR-002 | Users can register a buyer PO with buyer, PO number/date, currency, commercial term, shipment term, destination, and attachments. |
| ORD-FR-003 | The system detects duplicate buyer PO numbers according to the approved buyer/company uniqueness rule. |
| ORD-FR-004 | Users can record verification findings for price, style, color, size ratio, quantity, delivery, shipment, and technical baseline. |
| ORD-FR-005 | Verification exceptions must be resolved, waived by authority, or left as blockers before submission. |

## Order structure

| ID | Functional requirement |
|---|---|
| ORD-FR-006 | Users can create a uniquely numbered order version from a valid handoff and buyer PO. |
| ORD-FR-007 | An order version supports one or more styles and style-color-size SKUs. |
| ORD-FR-008 | Users can record ordered quantity, unit price, currency, ratio, destination, ex-factory date, shipment date, and delivery schedule by applicable grain. |
| ORD-FR-009 | The system validates header, line, SKU, ratio, schedule, and total quantities reconcile within approved tolerance. |
| ORD-FR-010 | Users can link approved tech-pack, BOM, measurement, sample, quotation, and packing-requirement versions. |
| ORD-FR-011 | Users can submit, return, reject, approve, and confirm an order version according to authority. |

## Amendments and lifecycle

| ID | Functional requirement |
|---|---|
| ORD-FR-012 | Users can register a buyer PO amendment with effective date, buyer reference, reason, attachment, and impacted fields. |
| ORD-FR-013 | An amendment creates a new order version and never overwrites the prior approved version. |
| ORD-FR-014 | The system calculates quantity, value, schedule, and ratio deltas between versions. |
| ORD-FR-015 | Users can assess downstream impact on material, planning, production, packing, and shipment before amendment approval. |
| ORD-FR-016 | Authorized users can place an order/version on hold, release hold, cancel partially/fully, or close it with reason. |
| ORD-FR-017 | Cancellation and reduction cannot violate completed/shipped quantities and must generate downstream adjustment requests. |
| ORD-FR-018 | Users can create controlled delivery splits without losing the original buyer commitment. |

## TNA

| ID | Functional requirement |
|---|---|
| ORD-FR-019 | Users can maintain versioned TNA templates by buyer/product/order characteristics. |
| ORD-FR-020 | Users can generate an order TNA from an approved template and order dates. |
| ORD-FR-021 | Each milestone records code, owner role/user, planned date, dependency, SLA, required evidence, and escalation route. |
| ORD-FR-022 | Authorized users can start, complete, waive, reopen, or reschedule a milestone with reason and audit. |
| ORD-FR-023 | Dependency and mandatory-evidence rules block invalid milestone completion. |
| ORD-FR-024 | The system flags due, overdue, blocked, and delivery-critical milestones and sends deduplicated notifications. |
| ORD-FR-025 | TNA revisions preserve the prior plan and calculate date/owner/status deltas. |

## Coordination and tracking

| ID | Functional requirement |
|---|---|
| ORD-FR-026 | Users can view material, planning, production, quality, packing, and shipment readiness summaries supplied by downstream modules. |
| ORD-FR-027 | The order workspace displays complete commercial, technical, approval, amendment, TNA, and downstream timelines. |
| ORD-FR-028 | Users can search/filter orders by buyer, PO, style, SKU, factory, owner, status, delivery date, risk, and milestone state. |
| ORD-FR-029 | The system publishes approved order/version and amendment events to subscribed modules reliably. |
| ORD-FR-030 | Users can produce order-book, amendment, TNA, delivery-risk, and fulfilment reports within authorized scope. |

## Non-functional requirements

| ID | Requirement |
|---|---|
| ORD-NFR-001 | Order quantities, ratios, prices, and dates use controlled precision and reproducible validation. |
| ORD-NFR-002 | Confirmed order versions and published events are immutable. |
| ORD-NFR-003 | Cross-module event delivery is retryable, idempotent, correlated, and reconcilable. |
| ORD-NFR-004 | Order/TNA operations must not weaken DEC-027 Core operation-class thresholds; final acceptance also requires an approved additive order/SKU/milestone/amendment workload profile. |
| ORD-NFR-005 | Sensitive price/value data is separately permission controlled in UI, API, reports, and exports. |
