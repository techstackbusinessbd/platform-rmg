# Release Scope Matrix

Status: FULL 23-CAPABILITY TARGET SCOPE OWNER-APPROVED — STAGED IMPLEMENTATION AND SPECIALIST CONFORMANCE APPLY  
Version: 1.8.0  
Prepared date: 2026-07-27; current scope synchronized 2026-07-30

## 1. Scope decision requested

This document originally separated the Foundation/Core first slice from the broader release scope. The Project Owner/User approved **Option B — Foundation/Core scope only** on 2026-07-26. On 2026-07-30 the System Owner approved DEC-061/DR-001, superseding that planning limitation: all 23 capabilities are approved as the full target scope, while implementation remains dependency-ordered and tranche/evidence gated.

Required approval statement:

> Full 23-capability target scope and documentation readiness are approved under DEC-061/DR-001. Delivery must follow the approved dependency sequence; profile values, specialist evidence and production authority remain separate gates.

## 2. Release capability matrix

| Capability | Proposed MVP | Phase 2 | Phase 3 | Decision basis/status |
|---|:---:|:---:|:---:|---|
| Organization, users, RBAC, tenant scope, audit | Yes |  |  | Foundation; detailed Core slice below |
| Master/reference data foundation | Yes |  |  | Foundation; module-specific masters delivered with owning slice |
| Merchandising, inquiry, costing, order | Yes |  |  | Proposed order-to-shipment core |
| Product development and sampling | Yes |  |  | Proposed basic workflow first |
| Procurement and supplier | Yes |  |  | Proposed material-readiness scope |
| Store and inventory | Yes |  |  | Lot/roll tracking required |
| Planning and IE | Yes |  |  | Capacity, TNA handoff and SMV |
| Cutting, bundle, sewing, finishing | Yes |  |  | Bundle-level baseline; DEC-001 |
| Quality, AQL, rework, CAPA | Yes |  |  | Buyer rules configurable; exact rules per module |
| Packing, carton, shipment | Yes |  |  | Carton genealogy mandatory |
| Commercial/export documents and payment tracking | Yes |  |  | No General Ledger posting; DEC-002 |
| Workflow, notifications and operational reporting | Yes |  |  | Shared capability delivered incrementally |
| HR/workforce context |  | Yes |  | Integration-first proposal |
| Maintenance and EHS |  | Yes |  | Operational-support proposal |
| General Ledger and full accounting |  | Yes |  | DEC-002 |
| Payroll calculation |  | Yes |  | Explicitly outside MVP |
| Mobile offline scanning |  | Yes |  | DEC-008 |
| Predictive AI/decision support |  |  | Yes | Must not block transactional MVP |
| RFID and production IoT |  |  | Yes | Separate device/interface specifications required |

## 3. Approved Foundation/Core first slice

### Included

- Approved tenant hierarchy: Tenant/Business Group → Company → Factory → Unit → Floor/Line/Department.
- Organization records and valid parent relationships.
- Named-user invitation/activation, status and organization assignments.
- One-time bootstrap-administrator lifecycle from RUN-DEC-011/DEC-019.
- First-party React web authentication using Sanctum secure cookie/session.
- Atomic role/permission catalogue and scoped role assignments.
- Server-side permission plus tenant/company/factory/unit/floor/line/department authorization.
- Platform-global canonical identity with separately granted tenant memberships, roles and organization scopes; global identity never implies global authorization.
- Protected one-time CLI bootstrap authority, governed invitation escalation clearance and immutable sponsored successor grants.
- Active tenant/context selection and audited context switch.
- Controlled system/reference settings without storing secrets as values.
- Append-only security/business-significant audit event capture and scoped query/export.
- `en-BD`/`bn-BD` application-shell localization and stable English technical codes.
- Core API/UI/error/audit patterns needed to prove the vertical architecture.
- Health/readiness, correlation ID and baseline observability hooks required for the slice.

### Excluded from the first Foundation/Core slice

- Employee HR lifecycle and payroll.
- Public self-registration.
- External SSO or OAuth2 provider/client implementation without an approved integration.
- Mobile/offline implementation; only future-compatible API/auth boundaries are preserved.
- Full configurable business approval/workflow engine.
- Buyer master/assignment and buyer-scoped authorization; DEC-026 keeps these outside Foundation/Core and makes them mandatory from MOD-002 Merchandising.
- Full document-management product; attachment interface only where a Core use case is approved.
- General Ledger, finance posting and payroll calculation.
- AI prediction/recommendation.
- RFID, IoT and device fleet management.
- Production deployment sizing/HA procurement; handled by approved infrastructure plan after RTO/RPO decisions.

## 4. Traceability-level proposal

- Bundle-level identity is the proposed MVP production minimum under DEC-001.
- Piece identity is optional only by approved buyer/style policy.
- Carton identity and backward/forward shipment genealogy are mandatory for the shipment slice.
- Foundation/Core must establish identity, tenant, audit and immutable-history patterns before production modules consume them.

## 5. Explicit first-slice exclusions

- General Ledger posting.
- Payroll calculation.
- Predictive AI and autonomous decision action.
- RFID hardware integration.
- Production IoT integration.
- Country-specific tax, customs, bond and banking automation until separate specifications are approved.
- Business modules beyond the approved Foundation/Core vertical slice.

## 6. Scope/policy decision status

| Decision | Current state | Effect on approval |
|---|---|---|
| Exact MFA-required roles/factors beyond bootstrap admin | RESOLVED — DEC-022 | Apply in RP-002 atomic requirements and tests; Security conformance pending |
| Audit retention/archive/legal hold/purge | RESOLVED — DEC-023 | Apply tiered lifecycle, legal-hold and verified-purge controls in RP-002/RP-003; specialist conformance pending |
| Maker-checker for privileged access changes | RESOLVED — DEC-024 | Apply MC-1/MC-2 dual control, MC-0 exception and restricted emergency workflow in RP-002; specialist conformance pending |
| User provisioning source after bootstrap | RESOLVED — DEC-025 | Foundation/Core uses named local invitation; future approved HR integration governs employee lifecycle; SSO/IdP needs approved SCIM/API for provisioning; ERP retains authorization authority |
| Buyer-scoped permission in MVP | RESOLVED — DEC-026 | Excluded from Foundation/Core; mandatory from MOD-002 Merchandising and inherited by buyer-linked downstream records through permission ∩ organization scope ∩ buyer assignment |
| Baseline workload/performance target | RESOLVED — DEC-027 | Staged balanced enterprise Core workload, fixed reference environment and operation-class P50/P95/P99/export/soak/recovery gates approved; later modules add profiles |
| RTO/RPO/availability/backup values | FPA-004 / OPEN-POL-008 | Documentation baseline approved; production topology and executable evidence remain pending FPA-005/FPA-015 and explicit production authority |

## 7. Business approval checklist

- [x] Proposed MVP/Phase 2/Phase 3 capability placement accepted as dependency-led staged target under DEC-061.
- [x] Foundation/Core included scope accepted by Project Owner/User under Option B.
- [x] Foundation/Core exclusions accepted by Project Owner/User under Option B.
- [x] Bundle/carton/piece traceability position confirmed through FPA-012.
- [x] Finance boundary confirmed through FPA-008 and MOD-009 staged contract.
- [x] Payroll, offline, AI, RFID and IoT staged boundaries confirmed through FPA-009/011/012/014.
- [x] Each remaining profile value has an accountable owner and pre-UAT/production gate.
- [x] Scope version, approver role, date and comments recorded through DEC-061/DR-001.

## 8. Approval record

| Role | Name | Decision | Date | Comment |
|---|---|---|---|---|
| Project Owner/User | System Owner / recorded project user | APPROVED — FULL TARGET SCOPE, DEPENDENCY-ORDERED STAGED DELIVERY | 2026-07-30 | DEC-061/DR-001 supersedes the earlier scope limitation for planning and documentation readiness; production and specialist evidence gates remain |
| Project Sponsor | TBD | FULL MVP PENDING |  | Foundation/Core specialist conformance may be recorded here |
| Business Owner | TBD | CONFORMANCE/FULL MVP PENDING |  |  |
| Product Owner | TBD | CONFORMANCE/FULL MVP PENDING |  |  |
| Architecture reviewer | TBD | CONFORMANCE PENDING |  |  |
| Security reviewer | TBD | CONFORMANCE PENDING |  |  |

## 9. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-26 | Reworked release and Foundation/Core scope into a review-ready approval package | REVIEW-READY DRAFT |
| 1.1.0 | 2026-07-26 | Recorded Option B approval for Foundation/Core only; retained full MVP and specialist conformance as pending | FOUNDATION/CORE APPROVED |
| 1.2.0 | 2026-07-26 | Recorded DEC-022 closure of the MFA-role/factor/recovery scope policy | FOUNDATION/CORE APPROVED |
| 1.3.0 | 2026-07-26 | Recorded DEC-023 closure of the audit retention/archive/legal-hold/purge policy | FOUNDATION/CORE APPROVED |
| 1.4.0 | 2026-07-26 | Recorded DEC-024 closure of the privileged-access maker-checker policy | FOUNDATION/CORE APPROVED |
| 1.5.0 | 2026-07-27 | Recorded DEC-025 closure of the routine user provisioning source/lifecycle policy | FOUNDATION/CORE APPROVED |
| 1.6.0 | 2026-07-27 | Recorded DEC-026 buyer-scope exclusion from Core and mandatory enforcement from MOD-002 | FOUNDATION/CORE APPROVED |
| 1.7.0 | 2026-07-27 | Recorded DEC-027 measurable staged Core workload/performance acceptance baseline | FOUNDATION/CORE APPROVED |
| 1.8.0 | 2026-07-30 | Recorded DEC-061 full 23-capability target-scope approval and staged documentation/development authority | FULL TARGET SCOPE APPROVED — STAGED DELIVERY |
