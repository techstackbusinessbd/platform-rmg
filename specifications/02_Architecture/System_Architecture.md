# System Architecture

Status: CONTROLLED DRAFT — approved architecture and decisions through DEC-028 synchronized; remaining ADR/policy items open  
Baseline version: 1.6.0  
Decision references: RUN-DEC-001, RUN-DEC-003..010 / DEC-003, DEC-004, DEC-006, DEC-009, DEC-014..018, DEC-023..028

## Context

The ERP serves factory users, management users, mobile/scanner users, administrators, and approved external systems. It manages order-to-shipment transactions while preserving tenant scope and production genealogy.

## Logical containers

```mermaid
flowchart LR
    WEB[React Web] --> API[Laravel REST API]
    MOBILE[Flutter Mobile] --> API
    EXT[Approved External Systems] --> API
    API --> DB[(PostgreSQL)]
    API --> REDIS[(Redis Cache and Queue)]
    API --> FILES[Private Amazon S3 Object Storage]
    API --> WORKER[Queue Workers]
    WORKER --> DB
    WORKER --> NOTIFY[Email/SMS/Push Providers]
```

## Approved backend bounded contexts

The 23 stable business/menu modules map to these 10 backend bounded contexts:

- `PlatformCore`: Dashboard, Master Data, Administration and System Settings
- `CustomerProduct`: Merchandising, Product Development and Order Management
- `PlanningIE`: planning, capacity, SMV and TNA handoff
- `SupplyChain`: Procurement, Inventory and Warehouse
- `Manufacturing`: Cutting, Production, Subprocess, Finishing and Packing
- `Quality`: inspection, defect, AQL, rework and CAPA
- `FulfilmentCommercial`: Commercial/Export, Shipment and Logistics
- `WorkforceAssetsCompliance`: Maintenance, HR/Workforce and EHS/Compliance
- `Finance`: Finance and Accounting with separately protected access/transaction boundaries
- `Intelligence`: Reports/Analytics and AI with governed read/action boundaries

Modules communicate through application services and explicit domain events. Direct cross-module table writes are prohibited.

FPA-008 phases Finance into F1 foundation, F2 subledgers and F3 advanced/statutory capability. Posted journals are immutable and corrections use linked reversal/replacement; statutory values remain specialist-approved localization data.

## Tenant and authorization boundary

- Every scoped request resolves an authenticated user and active tenant context.
- `tenant_id` is the highest mandatory isolation boundary for tenant-scoped business data.
- Company/factory/unit permissions are enforced server-side.
- Client-supplied tenant identifiers are never trusted without authorization checks.
- Background jobs carry the originating tenant context.
- Reports apply the same scope rules as transactional endpoints.
- Composite tenant keys/foreign keys prevent cross-tenant relationships.
- Applicable sensitive/transaction tables use PostgreSQL RLS and fail closed when tenant context is missing.

## Transaction and event rules

- A business transaction commits its own state before non-critical notifications are queued.
- Stock, quantity genealogy, approvals, and financial-impacting operations require database transactions.
- External delivery uses retryable outbox-style events when loss would create reconciliation risk.
- Every integration request has correlation ID, idempotency key where applicable, status, retry count, and error details.
- FPA-006 limits the approved integration documentation landscape to phased Buyer PLM, Sewing Machine IoT and Biometric Device candidates; their authority/freshness/reconciliation boundaries are controlled in the Integration Landscape Baseline.
- Each executable integration remains blocked by its own approved contract and affected-module gate.

## Architecture constraints

- PostgreSQL is the system of record.
- Redis is not a source of truth.
- Approved records are immutable except through controlled revision, cancel, void, or corrective workflows.
- Attachments must be referenced by metadata and access policy; binary files are not stored in transactional tables.
- Development uses a private local disk; test/staging/production use private Amazon S3 through Laravel filesystem abstraction.
- Time is stored in UTC and presented using the configured business timezone.
- Business/genealogy identity uses UUIDv7; BIGINT is limited to justified internal high-volume technical records.
- The repository is a monorepo and the Laravel backend starts as a modular monolith.
- Audit events use the DEC-023 tiered hot/archive lifecycle. Governed archive packages are encrypted, integrity-manifested and legal-hold aware; lifecycle expiry may not bypass hold, dispute or investigation controls.
- DEC-024 privileged-access changes use a server-enforced approval state machine. Approval and atomic application are separate operations; maker/checker identity, scope, step-up and version are revalidated at execution.
- FPA-007 assigns master/reference data accountability to domain stewards and requires versioned, validated, idempotent and reconciled imports; hidden production business-data seeds and destructive correction are prohibited.

## Authentication and deployment boundaries

- React web uses Laravel Sanctum stateful secure cookie/session with CSRF protection.
- Flutter mobile uses scoped, expiring and revocable Sanctum tokens when mobile delivery is approved.
- Passport is introduced only for an approved OAuth2 integration; custom JWT is prohibited.
- Initial application deployment uses immutable containers on hardened Linux VM(s) with Docker Compose.
- FPA-015 selects AWS Singapore `ap-southeast-1` for production documentation, with at least two load-balanced application VMs across Availability Zones, managed PostgreSQL Multi-AZ, managed Redis failover and private object/network boundaries.
- Private GitHub and GitHub Actions own controlled source and CI/CD workflows.

## Routine identity-provisioning boundary — DEC-025

- Foundation/Core provisions routine users through audited named local invitations; public self-registration remains prohibited.
- When a separately approved HR integration exists, it becomes authoritative for employee joiner, mover, employment-status and leaver signals. Until then, the local sponsored record is authoritative for the Core slice.
- SSO/IdP proves authentication identity. It does not create an ERP account or entitlement unless a separately approved SCIM/API provisioning contract exists; just-in-time role or organization-scope grant is prohibited.
- Contractor, auditor, buyer-representative and other non-employee identities use a named accountable sponsor, intended organization scope and bounded effective period.
- ERP remains authoritative for user linkage, role, permission, tenant/company/factory/unit scope, DEC-024 approval class and final account status.
- Source collisions, duplicate subjects, stale/out-of-order events and unauthorized scope changes fail closed into reconciliation rather than silently linking or elevating access.
- Termination/offboarding immediately suspends or deactivates access, revokes sessions/tokens, cancels pending activation/access requests and retains the historical identity/audit record.
- DEC-028 fixes routine invitation at 24 hours, 5-minute dispatch attempt, 30-minute provider outcome, three attempts per rolling 24 hours with escalation, and sponsored non-employee access at most 90 days per grant.

## Buyer-scoped authorization boundary — DEC-026

- Buyer scope is excluded from the Foundation/Core implementation slice; Core tenant/company/factory/unit authorization remains the foundation.
- MOD-002 Merchandising is the first affected module and must implement buyer assignment before its protected buyer-linked operations can pass approval.
- Effective buyer-linked access is `atomic permission ∩ active tenant/organization scope ∩ active buyer assignment`; buyer assignment can narrow but never expand organization scope.
- Buyer-scoped roles fail closed when no active buyer assignment exists. “All authorized buyers” requires an explicit approved oversight/management scope and is not inferred from list filters or role names.
- Inquiry, style, costing, quotation, sample, order handoff and later order/TNA/procurement/production/quality/shipment records inherit buyer scope from their controlled buyer lineage.
- API list/detail/mutation, background jobs, search, report, export, cache keys and events enforce the same resolved buyer scope server-side. A client-supplied `buyer_id` is filter input, not authorization evidence.
- Buyer-portfolio grant/revoke carries effective dates, reason, actor and audit and follows applicable DEC-024 access classification.

## Performance acceptance boundary — DEC-027

- Foundation/Core performance is measured against the fixed staged balanced enterprise profile in the [Performance Baseline](../11_Testing_UAT/Performance_Baseline.md), not an unqualified average or three-second target.
- Acceptance uses a fixed dataset, reference environment, request mix, active-user/requests-per-second load and operation-class P50/P95/P99 plus error, timeout, export, soak and recovery gates.
- Load generation is external to the application environment; application, PostgreSQL and Redis resources/versions/configuration and the dataset seed are evidence-bound for reproducibility.
- Correctness, tenant/scope isolation and authorization remain hard gates under load; latency cannot compensate for a security or data-integrity failure.
- Later business modules add dominant workload dimensions without silently weakening the Core baseline.
- The reference environment is a test contract, not production sizing authority. FPA-004 controls availability/RTO/RPO targets; production topology remains pending FPA-015.

## Remaining ADR/policy items

- Queue/outbox implementation detail
- FPA-011 M3 offline synchronization conflict model and executable evidence
- Reporting/BI read model
- FPA-005 observability implementation details, named on-call roster and executable evidence
- FPA-015 executable topology evidence, secondary recovery-region Legal/Security review and explicit production authority
