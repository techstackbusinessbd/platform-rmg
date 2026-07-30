# Database Standards

Status: CONTROLLED DRAFT — RUN-DEC-004 and RUN-DEC-005 synchronized; physical dictionaries/DBA approval pending  
Baseline version: 1.2.0

## Naming

- PostgreSQL `snake_case` identifiers
- Plural table names
- Primary key: `id`
- Foreign key: `<parent>_id`
- Unique business identifier: explicit `<entity>_code` or `<entity>_number`
- Index: `idx_<table>_<columns>`
- Unique constraint: `uq_<table>_<columns>`
- Foreign-key constraint: `fk_<child>_<parent>`

## Standard columns

Scoped business tables normally include:

| Column | Type | Rule |
|---|---|---|
| `id` | UUIDv7 by default | Required for business, externally referenced and genealogy entities |
| `id` | `bigint` by approved exception | Internal high-volume technical rows only; volume/lifecycle/partition/external-reference rationale and DBA approval required |
| `tenant_id` | UUIDv7 FK | Required on every tenant-scoped business row |
| `company_id` | FK | Required for company-scoped data |
| `factory_id` | FK nullable | Required for factory-scoped data |
| `unit_id` | FK nullable | Required for unit-scoped data |
| `status` | controlled code | No arbitrary status text |
| `created_at`, `updated_at` | timestamp with timezone | Framework managed |
| `created_by`, `updated_by` | FK user | Required for controlled data |
| `version_no` | integer | Required for revision-controlled records |

Transactional and approved records use `voided_at`, `voided_by`, and `void_reason` instead of hard delete. Master data may use `is_active` and deactivation metadata.

## Integrity rules

- Foreign keys are enforced unless an ADR documents an exceptional integration staging table.
- Quantities use fixed precision numeric types, never floating point.
- Currency values store amount and currency code.
- Business dates and timestamps are distinct fields where meaning differs.
- Tenant keys participate in unique constraints when uniqueness is tenant-scoped.
- Tenant-scoped parent tables expose a unique `(tenant_id, id)` key and child references use composite tenant foreign keys where needed to prevent cross-tenant relationships.
- Applicable tenant-scoped transactional and sensitive tables enable and force PostgreSQL RLS with both `USING` and `WITH CHECK` policies.
- Runtime application roles are not table owners, superusers or `BYPASSRLS` roles.
- Missing/invalid tenant context fails closed; application filtering alone is not sufficient.
- Status transitions are validated in the application and protected by database constraints where practical.
- Pure relationship tables may use approved composite primary keys where lifecycle and audit requirements allow.

## Migration rules

- One purposeful schema change per migration.
- Migrations are forward-safe and reversible where data loss is not involved.
- Destructive migrations require backup, impact analysis, phased rollout, and approval.
- Seeders contain controlled reference data only; sample/demo data uses separate factories.
- Production data must never be embedded in source-controlled seeders.
- DEC-062 applies to the full project: before a table-creation or table-alteration migration is authored, the exact column manifest must distinguish mandatory standard/scope/audit columns, approved domain columns and proposed additional columns.
- Necessary standard and already-approved physical-dictionary columns remain required where applicable. Any column outside the approved table contract requires explicit System Owner approval against the exact table name and exact column list before it may enter a migration.
- Framework convenience, anticipated future use, generic metadata/JSON containers or inferred reporting needs do not authorize an additional column.
- Without the DEC-062 approval record, the additional column remains `PENDING OWNER APPROVAL`; the migration may not be executed or declared complete.
- DEC-070 requires a per-table pre-create approval sheet containing the complete column list and an explicit `NEW / ADDITIONAL COLUMNS: <list>` or `NONE` decision. Both the full list and new-column decision require System Owner approval before migration authoring/execution.
- Any approved column add/remove/rename/retype/default/nullability change invalidates the prior table manifest until a revised complete list is re-approved.

## Data-dictionary template

Every implemented table must record: purpose, owner, scope, columns, types, length/precision/scale, nullability, defaults, UUID generation ownership, keys, referential actions, constraints, indexes and query rationale, RLS policies, retention, sensitivity, volume/growth, source requirement, API owner, and migration name/order.

No Core migration may be authored from the current logical table summaries; an approved Core physical data dictionary is required first.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-26 | Established controlled database baseline | CONTROLLED DRAFT |
| 1.1.0 | 2026-07-30 | Added DEC-062 exact additional-column System Owner approval gate for all migrations | OWNER-APPROVED GOVERNANCE RULE |
| 1.2.0 | 2026-07-30 | Added DEC-070 full pre-create column list and explicit new-column decision gate | OWNER-APPROVED GOVERNANCE RULE |
