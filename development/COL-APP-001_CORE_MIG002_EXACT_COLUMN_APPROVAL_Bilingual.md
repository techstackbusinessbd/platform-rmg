# Document ID: COL-APP-001 — CORE-MIG-002 Exact Column Approval

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | COL-APP-001 |
| Version | 1.1.0 |
| Date/timezone | 2026-07-30, Asia/Dhaka |
| Decision authority | DEC-062 |
| Migration | `CORE-MIG-002 / 2026_07_30_000002_core_002_identity_and_membership_roots.php` |
| Tables | CORE-DB-101, 102, 103, 144 and 149 |
| Status | SYSTEM OWNER EXACT COLUMN APPROVAL COMPLETE |
| Code/DDL status | NOT AUTHORED / NOT EXECUTED |

## 1. Purpose

DEC-062 অনুযায়ী `CORE-MIG-002` authoring-এর আগে exact table/column approval নেওয়া। নিচের mandatory/profile এবং domain columns existing approved Core Physical Data Dictionary v1.3.0 থেকে resolved। নতুন বা inferred কোনো column যোগ করা হয়নি।

## 2. Notation

- `!` = NOT NULL; `?` = nullable; `=value` = database default.
- `uuidv7` = PostgreSQL UUID supplied by trusted application/system boundary.
- `tstz` = `timestamp(6) with time zone`.
- FK/unique/check definitions and deferred constraint order remain Physical DB Control Catalogue authority.

## 3. Exact column manifests

### 3.1 CORE-DB-101 `tenants`

Mandatory/profile columns:

| Column | Type/null/default |
|---|---|
| `id` | `uuidv7!` |
| `created_at` | `tstz!` |
| `created_by` | `uuidv7?` |
| `updated_at` | `tstz!` |
| `updated_by` | `uuidv7?` |
| `version_no` | `integer! =1` |

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `code` | `varchar(32)!` |
| `name_en` | `varchar(200)!` |
| `name_bn` | `varchar(200)?` |
| `status` | `varchar(32)!` |
| `default_timezone` | `varchar(64)!` |
| `default_locale` | `varchar(16)!` |
| `deactivated_at` | `tstz?` |
| `deactivated_by` | `uuidv7?` |
| `deactivation_reason` | `varchar(1000)?` |

Proposed additional columns: **NONE**.

### 3.2 CORE-DB-102 `canonical_identities`

Mandatory/profile columns: `id uuidv7!`, `created_at tstz!`, `created_by uuidv7?`, `updated_at tstz!`, `updated_by uuidv7?`, `version_no integer! =1`.

Approved domain columns:

| Column | Type/null/default | Security purpose |
|---|---|---|
| `identity_type` | `varchar(32)!` | controlled identity classification |
| `pii_ciphertext` | `bytea!` | encrypted PII |
| `pii_nonce` | `bytea!` | authenticated-encryption nonce |
| `pii_auth_tag` | `bytea!` | authenticated-encryption tag |
| `pii_algorithm` | `varchar(32)!` | encryption algorithm record |
| `pii_key_version` | `integer!` | key rotation evidence |
| `encrypted_data_key_reference` | `varchar(255)!` | wrapped data-key reference |
| `display_name` | `varchar(200)!` | approved display projection |
| `identity_status` | `varchar(32)!` | controlled lifecycle |
| `email_verified_at` | `tstz?` | verification evidence |
| `security_hold_until` | `tstz?` | bounded security hold |
| `security_hold_reason` | `varchar(64)?` | controlled reason |
| `locked_at` | `tstz?` | lock evidence |
| `lock_reason` | `varchar(1000)?` | lock explanation |
| `last_authenticated_at` | `tstz?` | security activity |
| `deactivated_at` | `tstz?` | lifecycle evidence |

Proposed additional columns: **NONE**. Raw email, phone, login or unversioned blind-index columns are explicitly prohibited.

### 3.3 CORE-DB-103 `tenant_memberships`

Mandatory/profile columns: `id uuidv7!`, `tenant_id uuidv7!`, `created_at tstz!`, `created_by uuidv7?`, `updated_at tstz!`, `updated_by uuidv7?`, `version_no integer! =1`, `status varchar(32)!`, `effective_from tstz!`, `effective_to tstz?`, `effective_range tstzrange! GENERATED`.

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `canonical_identity_id` | `uuidv7!` |
| `membership_type` | `varchar(32)!` |
| `display_name_override` | `varchar(200)?` |
| `source_type` | `varchar(32)!` |
| `sponsor_membership_id` | `uuidv7?` |
| `contract_reference` | `varchar(128)?` |
| `suspended_at` | `tstz?` |
| `suspended_by` | `uuidv7?` |
| `suspension_reason` | `varchar(1000)?` |
| `deactivated_at` | `tstz?` |
| `deactivated_by` | `uuidv7?` |
| `deactivation_reason` | `varchar(1000)?` |

Proposed additional columns: **NONE**.

### 3.4 CORE-DB-144 `bootstrap_states`

Mandatory/profile columns: `id uuidv7!`, `created_at tstz!`, `created_by uuidv7?`, `updated_at tstz!`, `updated_by uuidv7?`, `version_no integer! =1`.

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `environment_key_hash` | `varchar(255)!` non-reversible hash |
| `bootstrap_status` | `varchar(32)!` |
| `active_invitation_id` | `uuidv7?` |
| `enabled_at` | `tstz?` |
| `enabled_by_system_actor` | `varchar(64)?` |
| `approved_ticket_reference` | `varchar(128)?` |
| `invitation_issued_at` | `tstz?` |
| `activated_at` | `tstz?` |
| `setup_completed_at` | `tstz?` |
| `sealed_at` | `tstz?` |
| `sealed_reason` | `varchar(64)?` |
| `correlation_id` | `uuidv7?` |

Proposed additional columns: **NONE**. Bootstrap token/verifier/operator credential storage is prohibited.

### 3.5 CORE-DB-149 `identity_blind_index_versions`

Mandatory/profile columns: `id uuidv7!`, `created_at tstz!`, `created_by uuidv7?`, `updated_at tstz!`, `updated_by uuidv7?`, `version_no integer! =1`, `effective_from tstz!`, `effective_to tstz?`, `effective_range tstzrange! GENERATED`.

Approved domain columns:

| Column | Type/null/default |
|---|---|
| `canonical_identity_id` | `uuidv7!` |
| `index_kind` | `varchar(16)!` |
| `key_version` | `integer!` |
| `blind_index` | `varchar(255)!` non-reversible keyed-HMAC |
| `is_primary` | `boolean! =false` |
| `backfilled_at` | `tstz?` |
| `retired_at` | `tstz?` |
| `retirement_approval_request_id` | `uuidv7?` |

Proposed additional columns: **NONE**. Raw normalized identity and HMAC key storage is prohibited.

## 4. Database/API/security/testing impact

- Database: five tables, approved columns only; named constraints are added in the governed MIG-009 sequence where deferred.
- API: approval does not authorize endpoint implementation or direct table exposure.
- Security: encrypted PII, versioned blind indexes, no default account/credential and protected bootstrap state remain mandatory.
- Testing: schema inventory must assert exact column equality—missing and unexpected columns both fail.

## 5. System Owner decision

Approval statement recorded:

> I approve COL-APP-001 v1.0.0 exact columns for CORE-DB-101, 102, 103, 144 and 149; additional columns NONE.

Recorded authority: System Owner explicit approval in the project conversation on 2026-07-30, Asia/Dhaka. Scope interpretation: exact column contract only; migration code/execution remains subject to DR-002 runtime gates.

| Decision | Status |
|---|---|
| Exact five-table column manifest | APPROVED — SYSTEM OWNER, 2026-07-30 |
| Additional columns | NONE PROPOSED |
| Migration authoring/execution | NOT AUTHORIZED BY THIS DOCUMENT ALONE |

## 6. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Published DEC-062 exact column approval package for CORE-MIG-002 | OWNER DECISION PENDING |
| 1.1.0 | 2026-07-30 | Recorded System Owner exact approval of v1.0.0 five-table manifest; additional columns NONE | OWNER APPROVED — COLUMN CONTRACT ONLY |
