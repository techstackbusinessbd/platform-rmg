# Document ID: COL-APP-003 — CORE-MIG-004 Exact Column Approval

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | COL-APP-003 |
| Version | 1.1.0 |
| Date/timezone | 2026-07-30, Asia/Dhaka |
| Decision authority | DEC-062 |
| Migration | `CORE-MIG-004 / 2026_07_30_000004_core_004_rbac_and_typed_scopes.php` |
| Tables | CORE-DB-110 and CORE-DB-126..132 |
| Status | SYSTEM OWNER EXACT COLUMN APPROVAL COMPLETE |
| Code/DDL status | NOT AUTHORED / NOT EXECUTED |

## 1. Purpose

DEC-062 অনুযায়ী RBAC, access-control এবং typed-scope table migration-এর exact column approval নেওয়া। সব columns Core Physical Data Dictionary v1.3.0 থেকে resolved। Proposed additional columns `NONE`.

## 2. Shared exact profiles and typed scope

| Profile | Exact columns |
|---|---|
| `PF-TENANT-MUTABLE` | `id uuidv7!`; `tenant_id uuidv7!`; `created_at tstz!`; `created_by uuidv7?`; `updated_at tstz!`; `updated_by uuidv7?`; `version_no integer! =1` |
| `PF-GLOBAL-MUTABLE` | `id uuidv7!`; `created_at tstz!`; `created_by uuidv7?`; `updated_at tstz!`; `updated_by uuidv7?`; `version_no integer! =1` |
| `PF-STATUS` | `status varchar(32)!` |
| `PF-EFFECTIVE` | `effective_from tstz!`; `effective_to tstz?`; `effective_range tstzrange! GENERATED` |
| `PF-DECISION` | `decision_at tstz?`; `decided_by uuidv7?`; `decision_reason varchar(1000)?` |

Exact typed scope path means: `scope_type varchar(32)!`, `company_id uuidv7?`, `factory_id uuidv7?`, `unit_id uuidv7?`, `floor_id uuidv7?`, `line_id uuidv7?`, `department_id uuidv7?`, `scope_key varchar(255)! GENERATED`. It does not authorize a generic target/parent JSON or polymorphic ID column.

## 3. Exact table manifests

### 3.1 CORE-DB-110 `membership_org_assignments`

Profiles: `PF-TENANT-MUTABLE`, `PF-STATUS`, `PF-EFFECTIVE`.

Domain columns: `tenant_membership_id uuidv7!`, exact typed scope path, `is_primary boolean! =false`, `grant_reason varchar(1000)!`, `granted_by uuidv7!`, `revoked_at tstz?`, `revoked_by uuidv7?`, `revoke_reason varchar(1000)?`.

Proposed additional columns: **NONE**.

### 3.2 CORE-DB-126 `roles`

Profiles: `PF-TENANT-MUTABLE`, `PF-STATUS`.

Domain columns: `code varchar(64)!`, `name_en varchar(200)!`, `name_bn varchar(200)?`, `description varchar(1000)?`, `risk_class varchar(16)!`, `max_scope_type varchar(32)!`, `is_system_template boolean! =false`, `deactivated_at tstz?`, `deactivation_reason varchar(1000)?`.

Proposed additional columns: **NONE**.

### 3.3 CORE-DB-127 `permissions`

Profiles: `PF-GLOBAL-MUTABLE`, `PF-STATUS`.

Domain columns: `code varchar(128)!`, `module_code varchar(64)!`, `action_code varchar(64)!`, `risk_class varchar(16)!`, `max_scope_type varchar(32)!`, `description varchar(1000)!`, `introduced_version varchar(32)!`, `retired_at tstz?`.

Proposed additional columns: **NONE**. This is a release-controlled catalogue; approval does not authorize permission seed rows.

### 3.4 CORE-DB-128 `role_permissions`

Profiles: `PF-TENANT-MUTABLE`, `PF-STATUS`, `PF-EFFECTIVE`.

Domain columns: `role_id uuidv7!`, `permission_id uuidv7!`, `grant_reason varchar(1000)!`, `granted_by uuidv7!`, `revoked_at tstz?`, `revoked_by uuidv7?`, `revoke_reason varchar(1000)?`.

Proposed additional columns: **NONE**.

### 3.5 CORE-DB-129 `membership_role_assignments`

Profiles: `PF-TENANT-MUTABLE`, `PF-STATUS`, `PF-EFFECTIVE`.

Domain columns: `tenant_membership_id uuidv7!`, `role_id uuidv7!`, exact typed scope path, `access_request_id uuidv7?`, `grant_reason varchar(1000)!`, `granted_by uuidv7!`, `revoked_at tstz?`, `revoked_by uuidv7?`, `revoke_reason varchar(1000)?`.

Proposed additional columns: **NONE**.

### 3.6 CORE-DB-130 `access_requests`

Profiles: `PF-TENANT-MUTABLE`, `PF-STATUS`, `PF-EFFECTIVE`, `PF-DECISION`.

Domain columns: `request_type varchar(32)!`, `control_class varchar(16)!`, `maker_membership_id uuidv7!`, `target_membership_id uuidv7!`, `checker_membership_id uuidv7?`, `role_id uuidv7?`, `permission_id uuidv7?`, exact typed scope path, `reason varchar(1000)!`, `ticket_reference varchar(128)?`, `request_hash varchar(255)!`, `approval_expires_at tstz?`, `applied_at tstz?`, `apply_result varchar(32)?`, `correlation_id uuidv7!`.

Proposed additional columns: **NONE**.

### 3.7 CORE-DB-131 `emergency_access_grants`

Profiles: `PF-TENANT-MUTABLE`, `PF-STATUS`, `PF-EFFECTIVE`.

Domain columns: `incident_reference varchar(128)!`, `incident_commander_membership_id uuidv7!`, `target_membership_id uuidv7!`, `role_id uuidv7?`, `permission_bundle_json jsonb!`, exact typed scope path, `reason varchar(1000)!`, `activated_at tstz!`, `auto_revoke_at tstz!`, `revoked_at tstz?`, `review_due_at tstz!`, `reviewed_at tstz?`, `reviewed_by_membership_id uuidv7?`, `review_result varchar(32)?`, `correlation_id uuidv7!`.

Proposed additional columns: **NONE**. `permission_bundle_json` remains schema/version constrained and cannot carry hidden scope authority.

### 3.8 CORE-DB-132 `access_recertifications`

Profiles: `PF-TENANT-MUTABLE`, `PF-STATUS`, `PF-DECISION`.

Domain columns: `membership_role_assignment_id uuidv7?`, `membership_org_assignment_id uuidv7?`, `emergency_access_grant_id uuidv7?`, `sponsored_access_grant_id uuidv7?`, `risk_class varchar(16)!`, `owner_membership_id uuidv7!`, `due_at tstz!`, `reviewer_membership_id uuidv7?`, `decision varchar(32)?`, `next_due_at tstz?`, `correlation_id uuidv7!`.

Proposed additional columns: **NONE**. Named check requires exactly one of the four typed target IDs.

## 4. Integrity, API, security and testing impact

- Named checks/composite FKs and generated typed-scope integrity are finalized in `CORE-MIG-009` without adding columns outside this manifest.
- Exclusion/workload indexes are governed by `CORE-MIG-010`; RLS/roles/grants by `CORE-MIG-011`.
- Column approval does not authorize access APIs, permission catalogue seed, default roles or role assignments.
- Required tests include cross-tenant FK rejection, scope-type/path consistency, maker-checker separation, exactly-one recertification target, effective-range overlap and RLS fail-closed behavior.

## 5. System Owner decision

Approval statement recorded:

> I approve COL-APP-003 v1.0.0 exact columns for CORE-DB-110, 126, 127, 128, 129, 130, 131 and 132; additional columns NONE.

Recorded authority: System Owner explicit approval in the project conversation on 2026-07-30, Asia/Dhaka. Scope interpretation: exact column contract only; migration code/execution remains subject to DR-002 runtime gates.

| Decision | Status |
|---|---|
| Exact eight-table column manifest | APPROVED — SYSTEM OWNER, 2026-07-30 |
| Additional columns | NONE PROPOSED |
| Migration authoring/execution | NOT AUTHORIZED BY THIS DOCUMENT ALONE |

## 6. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Published DEC-062 exact column approval package for CORE-MIG-004 | OWNER DECISION PENDING |
| 1.1.0 | 2026-07-30 | Recorded System Owner exact approval of v1.0.0 eight-table manifest; additional columns NONE | OWNER APPROVED — COLUMN CONTRACT ONLY |
