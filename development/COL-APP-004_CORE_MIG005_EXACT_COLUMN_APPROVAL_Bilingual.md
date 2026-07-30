# Document ID: COL-APP-004 — CORE-MIG-005 Exact Column Approval

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | COL-APP-004 |
| Version | 1.1.0 |
| Date/timezone | 2026-07-30, Asia/Dhaka |
| Decision authority | DEC-062 |
| Migration | `CORE-MIG-005 / 2026_07_30_000005_core_005_authentication_lifecycles.php` |
| Tables | CORE-DB-111..117 |
| Status | SYSTEM OWNER EXACT COLUMN APPROVAL COMPLETE |
| Code/DDL status | NOT AUTHORED / NOT EXECUTED |

## 1. Purpose

DEC-062 অনুযায়ী password, MFA/authenticator, recovery, reset এবং session lifecycle table-এর exact column approval নেওয়া। সব columns Core Physical Data Dictionary v1.3.0 থেকে resolved; proposed additional columns `NONE`.

## 2. Exact shared profiles

| Profile | Exact columns |
|---|---|
| `PF-GLOBAL-MUTABLE` | `id uuidv7!`; `created_at tstz!`; `created_by uuidv7?`; `updated_at tstz!`; `updated_by uuidv7?`; `version_no integer! =1` |
| `PF-GLOBAL-IMMUTABLE` | `id uuidv7!`; `created_at tstz!`; `created_by uuidv7?` |
| `PF-STATUS` | `status varchar(32)!` |
| `PF-REDACTED-SOURCE` | `ip_address inet?`; `user_agent varchar(512)?`; `device_fingerprint_hash varchar(255)?` |

Normal writes require named actor provenance. Secret verifiers, plaintext seed/key/code and raw device fingerprints may never appear in logs, audit payloads or API responses.

## 3. Exact table manifests

### 3.1 CORE-DB-111 `password_credentials`

Profile: `PF-GLOBAL-MUTABLE`.

Domain columns: `canonical_identity_id uuidv7!`, `verifier varchar(255)!`, `algorithm varchar(32)!`, `parameters_json jsonb!`, `verifier_version integer!`, `password_changed_at tstz!`, `force_change boolean! =false`, `force_change_reason varchar(64)?`, `credential_status varchar(32)!`.

Proposed additional columns: **NONE**. One current row per canonical identity.

### 3.2 CORE-DB-112 `password_history`

Profile: `PF-GLOBAL-IMMUTABLE`.

Domain columns: `canonical_identity_id uuidv7!`, `verifier varchar(255)!`, `algorithm varchar(32)!`, `parameters_json jsonb!`, `verifier_version integer!`, `replaced_at tstz!`, `ordinal smallint!`.

Proposed additional columns: **NONE**. Exactly previous ordinals 1..5 are retained.

### 3.3 CORE-DB-113 `authenticators`

Profiles: `PF-GLOBAL-MUTABLE`, `PF-STATUS`.

Domain columns: `canonical_identity_id uuidv7!`, `factor_type varchar(32)!`, `display_name varchar(100)!`, `webauthn_credential_id_hash varchar(255)?`, `webauthn_public_key bytea?`, `webauthn_sign_count bigint?`, `webauthn_aaguid uuid?`, `totp_seed_ciphertext bytea?`, `totp_nonce bytea?`, `totp_auth_tag bytea?`, `totp_algorithm varchar(32)?`, `totp_key_version integer?`, `totp_encrypted_data_key_reference varchar(255)?`, `enrolled_at tstz!`, `last_used_at tstz?`, `revoked_at tstz?`, `revoked_by uuidv7?`, `revoke_reason varchar(1000)?`.

Proposed additional columns: **NONE**. Plaintext TOTP seed/key/QR content is prohibited.

### 3.4 CORE-DB-114 `recovery_code_sets`

Profiles: `PF-GLOBAL-MUTABLE`, `PF-STATUS`.

Domain columns: `canonical_identity_id uuidv7!`, `set_version integer!`, `issued_at tstz!`, `issued_by uuidv7!`, `acknowledged_at tstz?`, `revoked_at tstz?`, `revoked_reason varchar(64)?`.

Proposed additional columns: **NONE**.

### 3.5 CORE-DB-115 `recovery_codes`

Profile: `PF-GLOBAL-IMMUTABLE`.

Domain columns: `recovery_code_set_id uuidv7!`, `code_ordinal smallint!`, `verifier varchar(255)!`, `consumed_at tstz?`, `consumed_session_id uuidv7?`, `revoked_at tstz?`.

Proposed additional columns: **NONE**. Exactly code ordinals 1..10 per set; plaintext recovery codes are prohibited.

### 3.6 CORE-DB-116 `password_reset_requests`

Profiles: `PF-GLOBAL-MUTABLE`, `PF-STATUS`, `PF-REDACTED-SOURCE`.

Domain columns: `canonical_identity_id uuidv7!`, `verifier varchar(255)!`, `requested_at tstz!`, `issued_at tstz!`, `expires_at tstz!`, `consumed_at tstz?`, `superseded_by_id uuidv7?`, `revoked_at tstz?`, `correlation_id uuidv7!`, `delivery_channel varchar(32)!`, `delivery_reference_hash varchar(255)?`.

Proposed additional columns: **NONE**.

### 3.7 CORE-DB-117 `web_sessions`

Profiles: `PF-GLOBAL-MUTABLE`, `PF-STATUS`, `PF-REDACTED-SOURCE`.

Domain columns: `canonical_identity_id uuidv7!`, `tenant_membership_id uuidv7?`, `current_org_assignment_id uuidv7?`, `session_verifier varchar(255)!`, `session_class varchar(32)!`, `issued_at tstz!`, `last_used_at tstz!`, `idle_expires_at tstz!`, `absolute_expires_at tstz!`, `revoked_at tstz?`, `revoked_by uuidv7?`, `revoke_reason varchar(64)?`, `correlation_id uuidv7!`.

Proposed additional columns: **NONE**. Current organization assignment requires a valid matching tenant membership.

## 4. Integrity, API, security and testing impact

- Named checks/FKs are finalized in `CORE-MIG-009`; indexes in `CORE-MIG-010`; restricted roles/grants in `CORE-MIG-011`.
- Column approval does not authorize authentication endpoints, credentials, bootstrap account or seed data.
- Authenticator-type checks must prevent mixed WebAuthn/TOTP material; recovery/reset/session verifiers remain non-reversible.
- Required tests include current-password uniqueness, five-history bound, authenticator field exclusivity, one-time recovery/reset consumption, expiry/revocation, session membership consistency and secret/log scanning.

## 5. System Owner decision

Approval statement recorded through approved batch:

> I approve COL-APP-004 v1.0.0 and COL-APP-005 v1.0.0 exact column manifests; additional columns NONE.

Recorded authority: System Owner explicit approval on 2026-07-30, Asia/Dhaka. Scope is exact columns only; runtime gates remain.

| Decision | Status |
|---|---|
| Exact seven-table column manifest | APPROVED — SYSTEM OWNER, 2026-07-30 |
| Additional columns | NONE PROPOSED |
| Migration authoring/execution | NOT AUTHORIZED BY THIS DOCUMENT ALONE |

## 6. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Published DEC-062 exact column approval package for CORE-MIG-005 | OWNER DECISION PENDING |
| 1.1.0 | 2026-07-30 | Recorded System Owner batch approval; additional columns NONE | OWNER APPROVED — COLUMN CONTRACT ONLY |
