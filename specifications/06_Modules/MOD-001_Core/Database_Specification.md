# Core Database Specification

Status: LOGICAL SOURCE CONTRACT — RP-003 physical dictionary candidate available; DBA/Security/Architecture conformance pending

All tables follow [Database Standards](../../03_Database/Database_Standards.md).

RP-003 physical authority candidate is split into [Physical Data Dictionary](Physical_Data_Dictionary.md), [Physical DB Control Catalogue](Physical_DB_Control_Catalog.md) and [Physical DB Traceability](Physical_DB_Traceability.md). This logical file remains source rationale and cannot override their atomic physical IDs after approval.

## Approved alignment constraints

- Business/Core entity identifiers use UUIDv7.
- Canonical identity is platform-global; all tenant memberships, business records and authorization assignments remain tenant-scoped and fail closed.
- Every tenant-scoped Core row carries mandatory `tenant_id`; company/factory/unit/floor/line/department scope is added where ownership applies.
- Tenant-scoped uniqueness and parent/child references include tenant keys.
- Applicable sensitive/transactional tables use PostgreSQL RLS and fail closed without valid tenant context.
- The descriptions below are logical summaries, not migration authority. Exact types, nullability, defaults, referential actions, constraints, indexes, RLS policies, retention and migration order belong in the pending Core physical data dictionary.

## Entity relationship

```mermaid
erDiagram
    COMPANIES ||--o{ FACTORIES : contains
    FACTORIES ||--o{ UNITS : contains
    UNITS ||--o{ FLOORS : contains
    UNITS ||--o{ LINES : contains
    UNITS ||--o{ DEPARTMENTS : contains
    USERS ||--o{ USER_ORG_ASSIGNMENTS : receives
    USERS ||--o{ USER_PROVISIONING_RECORDS : has
    COMPANIES ||--o{ USER_ORG_ASSIGNMENTS : scopes
    FACTORIES ||--o{ USER_ORG_ASSIGNMENTS : scopes
    USERS ||--o{ USER_ROLE_ASSIGNMENTS : receives
    ROLES ||--o{ USER_ROLE_ASSIGNMENTS : assigned
    ROLES ||--o{ ROLE_PERMISSIONS : contains
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : grants
    USERS ||--o{ AUDIT_EVENTS : acts
    USERS ||--o{ PRIVILEGED_ACCESS_REQUESTS : makes
    USERS ||--o{ PRIVILEGED_ACCESS_REQUESTS : checks
```

## Tables

### `companies` — CORE-DB-001

`id`, `tenant_id`, `code`, `name_en`, `name_bn`, `legal_name`, `timezone`, `base_currency`, `status`, audit columns. `(tenant_id, code)` unique.

### `factories` — CORE-DB-002

`id`, `tenant_id`, `company_id`, `code`, `name_en`, `name_bn`, address fields, timezone override, `status`, audit columns. Tenant-safe unique `(tenant_id, company_id, code)` and composite parent reference required.

### `units`, `floors`, `lines` and `departments` — CORE-DB-003

Each stores tenant and required approved parent scope, code, bilingual name, status and audit columns. Floor, Line and Department are sibling children of Unit. Core defines no Line-to-Floor column/relationship; the first affected Production/Planning module must separately specify any operational association without changing Core authorization. Circular, orphaned and cross-tenant/company hierarchy is rejected.

### `users` — CORE-DB-004

Platform-global `id`, normalized verified `email`/`login_name`, display name, password/auth-provider reference and identity security status. The physical dictionary must enforce one canonical identity per normalized verified login/email without allowing collision responses to reveal tenant membership. Tenant membership, sponsor/source provenance, organization/role scope and effective period are separate tenant-scoped records. Authentication secrets are never placed in audit snapshots; similarity alone cannot link an external identity.

### `user_org_assignments` — CORE-DB-005

`user_id`, `tenant_id`, `company_id`, nullable `factory_id`, nullable `unit_id`, nullable `floor_id`, nullable `line_id`, nullable `department_id`, `effective_from`, `effective_to`, `is_primary`, `status`, grant/revoke metadata. Overlapping duplicates and any scope whose parent chain/tenant does not match are rejected.

### `roles`, `permissions`, `role_permissions` — CORE-DB-006

Roles have stable code, name, scope type, status. Permissions have immutable code and module/action metadata. Join records are unique by role and permission.

### `user_role_assignments` — CORE-DB-007

Stores user, role, organization scope, effective dates, grant/revoke actor, reason, and status. Assignment scope cannot exceed user organization assignment.

### `system_settings` — CORE-DB-008

Stores key, typed value, scope type/scope ID, validation metadata, effective period, sensitivity flag, and version. Secret values use an external secret store/reference.

### `audit_events` — CORE-DB-009

Append-only: event ID, occurred time, actor, action, entity type/ID, company/factory scope, before/after redacted JSON, reason, IP/device/session metadata, correlation ID. Index actor/time, entity/time, scope/time, and correlation ID.

### `privileged_access_requests` — CORE-DB-010

Stores immutable request intent plus controlled state: request ID, tenant/organization scope, MC class, maker, target, requested role/permissions, effective period, reason, ticket/incident reference, state, checker/decision/reason/time, approval expiry, request version/hash, apply attempt/result/time, emergency expiry/review metadata and correlation ID. Maker/checker/target separation, 24-hour approval expiry, one-time atomic application and optimistic version checks require explicit constraints. Secret/authenticator values are prohibited; every transition is also an append-only `AUD-PRIV` event.

### `user_provisioning_records` — CORE-DB-011

Logical provenance/reconciliation record for DEC-025/029/033/034/037: canonical user, tenant, source type (`LOCAL_INVITATION`, future approved `HR` or `SCIM`), source system and immutable subject/event reference, requester, structured reason, sponsor, intended scope/effective period, invitation/request/clearance state, source version/event time, processing/idempotency key, reconciliation status/reason, predecessor/superseded invitation or sponsored-grant reference and audit timestamps. Source subject uniqueness remains tenant/source scoped while normalized verified login/email resolves globally; ambiguous or out-of-order linkage cannot update or authorize the user. Invitation/reset tokens and MFA material use approved one-way verifiers/separate secret boundaries and never audit payloads. Exact separation into identity, tenant membership, invitation, clearance, successor-grant, factor, reset, session, event and reconciliation tables belongs to RP-003.

## Retention

DEC-023 assigns every event exactly one approved lifecycle class:

| Class | Event/record boundary | Hot/searchable | Total retention |
|---|---|---:|---:|
| `AUD-SEC` | Login, failure, session, token and MFA authentication telemetry | 12 months | 2 years |
| `AUD-PRIV` | RBAC, scope, bootstrap/recovery, secret/configuration, export, hold and purge actions | 24 months | 7 years |
| `AUD-CORE` | Core user, organization, master-data and configuration lifecycle | 12 months | 7 years |
| `AUD-TXN` | Approved transaction, inventory, production genealogy, quality and shipment audit | 24 months | 7 years |
| `AUD-STAT` | Finance, tax, payroll, customs, bond, commercial and compliance evidence | 24 months | 12 years or a longer applicable legal/contract/hold period |
| `AUD-OPS` | Non-audit debug, performance and application logs | 30 days | Maximum 90 days unless promoted to governed incident evidence |

Hot data uses time partitioning. Required archive packages use encrypted private object storage with tenant/scope, schema version, event range, record count, checksum and signed manifest. Legal hold prevents archive expiry and purge. Purge is allowed only after expiry, absence of hold/dispute/investigation and successful archive verification; privileged/statutory purge requires maker-checker approval, and its immutable purge certificate is retained for 7 years. Exact columns, partitions, indexes, archive format, lifecycle rules and purge jobs remain subject to the RP-003 physical dictionary and specialist conformance gate.

RP-003 candidate maps physical objects/constraints to the atomic `CORE-FR-101..231`, `CORE-NFR-101..148`, workflow state/error contract and permission/scope boundary in the linked controlled files. DBA/Security/Architecture conformance and Project Owner gate acceptance remain required. No file is migration authority.
