# Document ID: COL-APP-002 — CORE-MIG-003 Exact Column Approval

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | COL-APP-002 |
| Version | 1.1.0 |
| Date/timezone | 2026-07-30, Asia/Dhaka |
| Decision authority | DEC-062 |
| Migration | `CORE-MIG-003 / 2026_07_30_000003_core_003_typed_organization_hierarchy.php` |
| Tables | CORE-DB-104..109 |
| Status | SYSTEM OWNER EXACT COLUMN APPROVAL COMPLETE |
| Code/DDL status | NOT AUTHORED / NOT EXECUTED |

## 1. Purpose

DEC-062 অনুযায়ী typed organization hierarchy migration authoring-এর আগে exact table/column approval নেওয়া। সব columns Core Physical Data Dictionary v1.3.0 থেকে resolved; proposed additional columns `NONE`.

## 2. Shared mandatory/profile columns

সব ছয়টি table-এ `PF-TENANT-MUTABLE` এবং `PF-STATUS` অনুযায়ী:

| Column | Type/null/default |
|---|---|
| `id` | `uuidv7!` |
| `tenant_id` | `uuidv7!` |
| `created_at` | `tstz!` |
| `created_by` | `uuidv7?` |
| `updated_at` | `tstz!` |
| `updated_by` | `uuidv7?` |
| `version_no` | `integer! =1` |
| `status` | `varchar(32)!` |

Normal application writes require named actor; nullable actor columns are limited to approved system/migration provenance with audit evidence.

## 3. Exact table manifests

### 3.1 CORE-DB-104 `companies`

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `code` | `varchar(32)!` |
| `name_en` | `varchar(200)!` |
| `name_bn` | `varchar(200)?` |
| `legal_name` | `varchar(300)!` |
| `timezone` | `varchar(64)!` |
| `base_currency` | `varchar(3)!` |
| `deactivated_at` | `tstz?` |
| `deactivated_by` | `uuidv7?` |
| `deactivation_reason` | `varchar(1000)?` |

Proposed additional columns: **NONE**.

### 3.2 CORE-DB-105 `factories`

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `company_id` | `uuidv7!` |
| `code` | `varchar(32)!` |
| `name_en` | `varchar(200)!` |
| `name_bn` | `varchar(200)?` |
| `address_json` | `jsonb?` with approved schema/version constraint |
| `timezone_override` | `varchar(64)?` |
| `deactivated_at` | `tstz?` |
| `deactivated_by` | `uuidv7?` |
| `deactivation_reason` | `varchar(1000)?` |

Proposed additional columns: **NONE**. `address_json` is already an approved dictionary column and cannot become an unrestricted metadata container.

### 3.3 CORE-DB-106 `units`

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `company_id` | `uuidv7!` |
| `factory_id` | `uuidv7!` |
| `code` | `varchar(32)!` |
| `name_en` | `varchar(200)!` |
| `name_bn` | `varchar(200)?` |
| `deactivated_at` | `tstz?` |
| `deactivated_by` | `uuidv7?` |
| `deactivation_reason` | `varchar(1000)?` |

Proposed additional columns: **NONE**.

### 3.4 CORE-DB-107 `floors`

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `company_id` | `uuidv7!` |
| `factory_id` | `uuidv7!` |
| `unit_id` | `uuidv7!` |
| `code` | `varchar(32)!` |
| `name_en` | `varchar(200)!` |
| `name_bn` | `varchar(200)?` |
| `deactivated_at` | `tstz?` |
| `deactivated_by` | `uuidv7?` |
| `deactivation_reason` | `varchar(1000)?` |

Proposed additional columns: **NONE**.

### 3.5 CORE-DB-108 `lines`

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `company_id` | `uuidv7!` |
| `factory_id` | `uuidv7!` |
| `unit_id` | `uuidv7!` |
| `code` | `varchar(32)!` |
| `name_en` | `varchar(200)!` |
| `name_bn` | `varchar(200)?` |
| `deactivated_at` | `tstz?` |
| `deactivated_by` | `uuidv7?` |
| `deactivation_reason` | `varchar(1000)?` |

Proposed additional columns: **NONE**. `floor_id` এবং generic organization-parent column explicitly prohibited.

### 3.6 CORE-DB-109 `departments`

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `company_id` | `uuidv7!` |
| `factory_id` | `uuidv7!` |
| `unit_id` | `uuidv7!` |
| `code` | `varchar(32)!` |
| `name_en` | `varchar(200)!` |
| `name_bn` | `varchar(200)?` |
| `deactivated_at` | `tstz?` |
| `deactivated_by` | `uuidv7?` |
| `deactivation_reason` | `varchar(1000)?` |

Proposed additional columns: **NONE**. Floor/Line parent/reference columns are explicitly prohibited.

## 4. Relationships and integrity boundary

- `factories.company_id` references `companies` within the same tenant.
- `units.factory_id` references `factories`; `company_id` must match the same tenant/company ancestry.
- `floors`, `lines` and `departments` reference `units` with typed same-tenant ancestry.
- Composite tenant keys, named FKs/checks and uniqueness are governed by the Physical DB Control Catalogue and finalized in `CORE-MIG-009`; this approval does not permit an unlisted relationship column.
- All six tables receive ENABLE/FORCE RLS in the governed `CORE-MIG-011` tranche.

## 5. Database/API/security/testing impact

- Database: six typed hierarchy tables; no polymorphic or silent parent columns.
- API: column approval does not authorize organization endpoints.
- Security: tenant composite integrity plus later FORCE RLS remain mandatory.
- Testing: exact schema equality, duplicate-code scope, cross-tenant FK rejection and typed ancestry cases are required.

## 6. System Owner decision

Approval statement recorded:

> I approve COL-APP-002 v1.0.0 exact columns for CORE-DB-104, 105, 106, 107, 108 and 109; additional columns NONE.

Recorded authority: System Owner explicit approval in the project conversation on 2026-07-30, Asia/Dhaka. Scope interpretation: exact column contract only; migration code/execution remains subject to DR-002 runtime gates.

| Decision | Status |
|---|---|
| Exact six-table column manifest | APPROVED — SYSTEM OWNER, 2026-07-30 |
| Additional columns | NONE PROPOSED |
| Migration authoring/execution | NOT AUTHORIZED BY THIS DOCUMENT ALONE |

## 7. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Published DEC-062 exact column approval package for CORE-MIG-003 | OWNER DECISION PENDING |
| 1.1.0 | 2026-07-30 | Recorded System Owner exact approval of v1.0.0 six-table manifest; additional columns NONE | OWNER APPROVED — COLUMN CONTRACT ONLY |
