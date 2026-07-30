# Core Physical Database Control Catalogue

Status: ENGINEERING-FEASIBILITY REMEDIATION COMPLETE — structural/semantic validation clean; formal specialist sign-off pending  
Version: 1.3.0  
Companion authority: [Physical Data Dictionary](Physical_Data_Dictionary.md)  
Implementation authority: NOT GRANTED

## 1. Global physical rules

1. Every non-partitioned table uses named primary key `pk_<table>` on `id`; `audit_events` and `global_security_audit_events` use `(lifecycle_class, occurred_at, event_id)` partition-compatible PKs.
2. UUIDv7 collision is rejected by the applicable PK/unique constraint. No integer fallback exists.
3. Every declared FK uses `ON UPDATE RESTRICT ON DELETE RESTRICT`; cascading delete is prohibited across RP-003 Core tables.
4. Tenant child/parent relationships use a parent `uq_<parent>_tenant_id_id` and a child composite FK beginning with `tenant_id`; a single-column parent ID never proves tenant isolation.
5. All mutable controlled rows enforce `ck_<table>_version_positive` (`version_no >= 1`). Optimistic update increments by one after expected-version match.
6. Every `PF-EFFECTIVE` table enforces `ck_<table>_effective_order` (`effective_to IS NULL OR effective_to > effective_from`) and uses UTC half-open `[from,to)` semantics.
7. All stable code columns reject blank/whitespace and use named allowed-set checks below; application labels are not stored as codes.
8. Runtime application/database job roles are not owners, superusers or `BYPASSRLS`. Schema owner is migration-only and has no application credential.
9. Tenant RLS context is transaction-local `app.tenant_id`; `app.actor_id` and `app.correlation_id` are provenance only. Exact helper/role/policy records are in section 5; missing, blank or malformed context fails closed.
10. Every tenant table enables and forces RLS. Exact SELECT/INSERT/UPDATE/DELETE policy names and expressions are in section 5.3; generic policy inference is prohibited.
11. Global Security tables have no tenant RLS and are inaccessible to ordinary runtime resource roles; only narrowly granted authentication/security service functions/roles may read required columns. Public/API responses remain enumeration-safe.
12. No ordinary application role may `UPDATE`/`DELETE` immutable tables or `audit_events`; governed purge uses a separate maintenance role only after approved manifest.
13. Application, queue and scheduler integration must follow the documentation-only [Laravel/PostgreSQL RLS Integration Contract](../../../development/RP-003_LARAVEL_RLS_INTEGRATION_CONTRACT_Bilingual.md): explicit transaction, transaction-local context, read-back verification, no tenant switching and separate global security/approval roles.

## 2. Controlled code sets

| Set | Exact values |
|---|---|
| `TENANT_STATUS` | `ACTIVE`, `INACTIVE` |
| `IDENTITY_TYPE` | `PERSON`, `SERVICE_IDENTITY` |
| `IDENTITY_STATUS` | `ACTIVE`, `LOCKED`, `HELD`, `DEACTIVATED` |
| `MEMBERSHIP_TYPE` | `EMPLOYEE`, `CONTRACTOR`, `AUDITOR`, `BUYER_REPRESENTATIVE`, `OTHER_NON_EMPLOYEE` |
| `POPULATION_TYPE` | `EMPLOYEE`, `SPONSORED_NON_EMPLOYEE` |
| `SOURCE_TYPE` | `LOCAL_INVITATION`, `HR`, `SCIM`, `MANUAL_EXCEPTION` |
| `MEMBERSHIP_STATUS` | `INVITED`, `ACTIVE`, `SUSPENDED`, `DEACTIVATED`, `EXPIRED` |
| `ORG_STATUS` | `DRAFT`, `ACTIVE`, `INACTIVE` |
| `SCOPE_TYPE` | `TENANT`, `COMPANY`, `FACTORY`, `UNIT`, `FLOOR`, `LINE`, `DEPARTMENT` |
| `CREDENTIAL_STATUS` | `ACTIVE`, `FORCE_CHANGE`, `REVOKED` |
| `FACTOR_TYPE` | `WEBAUTHN_HARDWARE`, `WEBAUTHN_PASSKEY`, `TOTP` |
| `FACTOR_STATUS` | `ENROLLMENT_PENDING`, `ACTIVE`, `REVOKED` |
| `RECOVERY_SET_STATUS` | `ACTIVE`, `SUPERSEDED`, `REVOKED` |
| `RESET_REQUEST_STATUS` | `REQUESTED`, `ISSUED`, `CONSUMED`, `EXPIRED`, `SUPERSEDED`, `REVOKED` |
| `REQUEST_STATUS` | `DRAFT`, `PENDING_APPROVAL`, `APPROVED`, `REJECTED`, `EXPIRED`, `CANCELLED`, `APPLIED`, `FAILED` |
| `ACCESS_REQUEST_TYPE` | `ROLE_GRANT`, `ROLE_REVOKE`, `PERMISSION_GRANT`, `PERMISSION_REVOKE`, `SCOPE_GRANT`, `SCOPE_REDUCE`, `REINSTATEMENT` |
| `INVITATION_STATUS` | `PENDING_DISPATCH`, `DELIVERED`, `DELIVERY_FAILED`, `EXPIRED`, `REVOKED`, `CONSUMED`, `REVIEW_REQUIRED`, `CLEARED` |
| `INVITATION_KIND` | `BOOTSTRAP`, `ROUTINE` |
| `INVITATION_ADMISSION_ATTEMPT_KIND` | `INITIAL_ISSUE`, `REISSUE_AFTER_FAILURE`, `REISSUE_AFTER_EXPIRY`, `ISSUE_AFTER_CLEARANCE` |
| `ADMISSION_DECISION` | `ALLOWED`, `REJECTED` |
| `ADMISSION_DECISION_REASON` | `WITHIN_LIMIT`, `ROLLING_LIMIT_EXCEEDED`, `REVIEW_REQUIRED`, `CLEARANCE_REQUIRED`, `INVALID_STATE` |
| `DELIVERY_OUTCOME` | `DELIVERED`, `FAILED`, `UNKNOWN` |
| `RECONCILIATION_STATUS` | `QUARANTINED`, `UNDER_REVIEW`, `LINKED`, `REJECTED` |
| `GRANT_STATUS` | `PENDING_APPROVAL`, `APPROVED`, `SCHEDULED`, `ACTIVE`, `REJECTED`, `EXPIRED`, `REVOKED`, `CANCELLED` |
| `ASSIGNMENT_STATUS` | `DRAFT`, `PENDING_APPROVAL`, `APPROVED`, `SCHEDULED`, `ACTIVE`, `EXPIRED`, `REVOKED`, `CANCELLED` |
| `RECERTIFICATION_STATUS` | `PENDING_REVIEW`, `COMPLETED`, `CANCELLED` |
| `ROLE_STATUS` | `DRAFT`, `ACTIVE`, `INACTIVE` |
| `DEFINITION_STATUS` | `DRAFT`, `ACTIVE`, `RETIRED` |
| `CONTROL_CLASS` | `MC-0`, `MC-1`, `MC-2` |
| `RISK_CLASS` | `STANDARD`, `SENSITIVE`, `CRITICAL` |
| `SENSITIVITY_CLASS` | `PUBLIC`, `INTERNAL`, `SENSITIVE`, `SECRET` |
| `SESSION_CLASS` | `NORMAL`, `PRIVILEGED`, `SUPPORT` |
| `SESSION_STATUS` | `ACTIVE`, `IDLE_EXPIRED`, `ABSOLUTE_EXPIRED`, `USER_REVOKED`, `ADMIN_REVOKED`, `LIMIT_EVICTED`, `SECURITY_TERMINATED` |
| `SETTING_VALUE_TYPE` | `TEXT`, `BOOLEAN`, `INTEGER`, `NUMERIC`, `TIMESTAMP`, `JSON`, `SECRET_REFERENCE` |
| `SETTING_VERSION_STATUS` | `DRAFT`, `VALIDATED`, `SCHEDULED`, `ACTIVE`, `SUPERSEDED`, `INACTIVE` |
| `AUDIT_CLASS` | `AUD-SEC`, `AUD-PRIV`, `AUD-CORE`, `AUD-TXN`, `AUD-STAT`, `AUD-OPS` |
| `HOLD_STATUS` | `PENDING_APPROVAL`, `ACTIVE`, `REMOVAL_PENDING`, `REMOVED`, `REJECTED` |
| `JOB_STATUS` | `REQUESTED`, `AUTHORIZED`, `QUEUED`, `PROCESSING`, `COMPLETED`, `FAILED`, `EXPIRED` |
| `APPLY_RESULT` | `APPLIED`, `FAILED`, `STALE_TARGET`, `EXPIRED_APPROVAL` |
| `RECERTIFICATION_DECISION` | `RETAIN`, `REDUCE`, `REVOKE` |
| `EMERGENCY_REVIEW_RESULT` | `COMPLIANT`, `NONCOMPLIANT`, `ESCALATED` |
| `GLOBAL_APPROVAL_REQUEST_TYPE` | `GLOBAL_SETTING_CHANGE`, `SECURITY_CONFIGURATION_CHANGE`, `BLIND_INDEX_KEY_RETIREMENT`, `REBOOTSTRAP` |
| `GLOBAL_APPROVAL_TARGET_TYPE` | `SETTING_DEFINITION`, `SECURITY_CONTROL`, `BLIND_INDEX_KEY_VERSION`, `BOOTSTRAP_STATE` |
| `BLIND_INDEX_KIND` | `LOGIN`, `EMAIL`, `PHONE` |
| `AUDIT_RESULT_CODE` | `SUCCESS`, `FAILURE`, `DENIED`, `PARTIAL` |
| `PURGE_ELIGIBILITY_CODE` | `ELIGIBLE`, `RETENTION_ACTIVE`, `LEGAL_HOLD`, `ARCHIVE_REQUIRED`, `INTEGRITY_FAILED` |
| `PURGE_RESULT_CODE` | `PURGED`, `SKIPPED_HOLD`, `SKIPPED_CHANGED`, `FAILED` |
| `JOB_RESULT_CODE` | `SUCCESS`, `FAILURE`, `PARTIAL`, `CANCELLED` |
| `LEGAL_HOLD_TARGET_TYPE` | `LIFECYCLE_CLASS`, `ENTITY`, `TIME_RANGE`, `ORGANIZATION_SCOPE` |
| `BOOTSTRAP_STATUS` | `UNINITIALIZED`, `INVITATION_ISSUED`, `ACTIVATED`, `SETUP_COMPLETED`, `SEALED` |

Adding/removing/renaming a value requires approved specification and migration revision. No PostgreSQL enum is implied.

### 2.1 Exact status-set assignment

Every `PF-STATUS` table uses the following named set; no generic or inferred state vocabulary is permitted. Overdue recertification is derived from `status='PENDING_REVIEW' AND due_at < transaction_timestamp()` and is not a separately persisted state.

| Status set | Exact tables |
|---|---|
| `TENANT_STATUS` | `tenants` |
| `IDENTITY_STATUS` | `canonical_identities` through its explicit `identity_status` column |
| `MEMBERSHIP_STATUS` | `tenant_memberships` |
| `ORG_STATUS` | `companies`, `factories`, `units`, `floors`, `lines`, `departments` |
| `ASSIGNMENT_STATUS` | `membership_org_assignments`, `role_permissions`, `membership_role_assignments` |
| `FACTOR_STATUS` | `authenticators` |
| `RECOVERY_SET_STATUS` | `recovery_code_sets` |
| `RESET_REQUEST_STATUS` | `password_reset_requests` |
| `SESSION_STATUS` | `web_sessions` |
| `REQUEST_STATUS` | `provisioning_requests`, `invitation_clearance_requests`, `access_requests`, `audit_purge_requests`, `global_approval_requests` |
| `INVITATION_STATUS` | `invitations` |
| `RECONCILIATION_STATUS` | `identity_reconciliation_cases` |
| `GRANT_STATUS` | `sponsored_access_grants`, `emergency_access_grants` |
| `ROLE_STATUS` | `roles` |
| `RECERTIFICATION_STATUS` | `access_recertifications` |
| `DEFINITION_STATUS` | `permissions`, `setting_definitions` |
| `SETTING_VERSION_STATUS` | `tenant_setting_versions`, `global_setting_versions` |
| `HOLD_STATUS` | `legal_holds` |
| `JOB_STATUS` | `audit_export_jobs` |

`bootstrap_states` retains its table-specific set in section 3. Immutable event/evidence tables without `PF-STATUS` use their explicit outcome/decision codes rather than a synthetic lifecycle status.

### 2.2 Complete `code(n)` classification and enforcement

Every physical `code(n)` column belongs to exactly one class below. `ENUM` uses the named set in section 2 through a literal table-specific `ck_<table>_<column>` constraint. `CATALOGUE` rejects blank/whitespace and enforces `^[A-Z][A-Z0-9_.-]*$`; its permitted values come from the named release-controlled/configured catalogue, not a hidden database enum. `STANDARD` uses the cited external standard plus a named format check.

| Class | Exact columns | Named authority/check |
|---|---|---|
| ENUM | `canonical_identities.identity_type`; `tenant_memberships.membership_type`; provisioning `population_type/source_type`; reconciliation `source_type`; `invitations.invitation_kind`; admission `attempt_kind/decision/decision_reason`; global approval `request_type/control_class/target_type/apply_result`; blind-index `index_kind`; all section-2.1 status columns | Corresponding named sets above; `control_class` uses `CONTROL_CLASS` |
| ENUM | `access_requests.request_type/control_class/apply_result`; `access_recertifications.decision`; `emergency_access_grants.review_result`; delivery `outcome`; audit `lifecycle_class/result_code`; purge `eligibility_code/result_code`; `legal_hold_targets.target_type`; `bootstrap_states.bootstrap_status`; setting `value_type`; role/permission `risk_class/max_scope_type`; session `session_class`; authenticator `factor_type` | Exact matching named section-2 set; `ACCESS_REQUEST_TYPE` and `GLOBAL_APPROVAL_REQUEST_TYPE` remain separate |
| CATALOGUE | tenant/org/role/permission/setting `code`/`key`; `module_code`, `action_code`, `owner_module`, `requested_profile_code`, `profile_code`, `event_type`, `aggregate_type`, `entity_type`, `target_type`, `job_type`, `system_actor`, `reason_category`, `quarantine_reason`, `evidence_type`, `sealed_reason`, `force_change_reason`, revoke/review reasons | Named owner catalogue; stable uppercase technical code; source/version and owner required before seed/API use |
| CATALOGUE | `source_system`, delivery `channel/provider`, `delivery_channel`, `security_hold_reason`, `apply_result` where table-specific outcome extends the approved base, `previous_state/new_state` event snapshots | Provider/integration/workflow catalogue; unknown value rejected at command boundary and audit snapshot retains the accepted stable code |
| STANDARD | `default_timezone/timezone/timezone_override` | Valid IANA TZDB identifier; database format/nonblank check plus application/library resolution test |
| STANDARD | `default_locale` | Approved BCP-47 subset; normalized canonical tag |
| STANDARD | `base_currency` | ISO 4217 uppercase three-letter code |
| STANDARD | password `algorithm`; `pii_algorithm`; `totp_algorithm` | Security-approved algorithm allowlist and exact parameters; password baseline requires `ARGON2ID`; envelope value must match the authenticated-encryption implementation contract |
| STANDARD | `introduced_version`, `json_schema_version` | Approved immutable release/schema-version format |

The same column cannot be treated as free-form text in code or API. A new enumerated value requires controlled specification and forward migration; a new catalogue value requires its named owner, stable code and applicable approval/seed evidence.

### 2.3 Literal enumerated column-to-set map

| Exact physical column(s) | Required set |
|---|---|
| `tenants.status` | `TENANT_STATUS` |
| `canonical_identities.identity_type`; `.identity_status` | `IDENTITY_TYPE`; `IDENTITY_STATUS` |
| `tenant_memberships.membership_type`; `.source_type`; `.status` | `MEMBERSHIP_TYPE`; `SOURCE_TYPE`; `MEMBERSHIP_STATUS` |
| `companies.status`, `factories.status`, `units.status`, `floors.status`, `lines.status`, `departments.status`; `membership_org_assignments.status`, `role_permissions.status`, `membership_role_assignments.status`; every typed-scope `scope_type` | `ORG_STATUS`; `ASSIGNMENT_STATUS`; `SCOPE_TYPE` |
| `password_credentials.credential_status` | `CREDENTIAL_STATUS` |
| `authenticators.factor_type`; `.status`; `recovery_code_sets.status` | `FACTOR_TYPE`; `FACTOR_STATUS`; `RECOVERY_SET_STATUS` |
| `password_reset_requests.status`; `web_sessions.status`; `.session_class` | `RESET_REQUEST_STATUS`; `SESSION_STATUS`; `SESSION_CLASS` |
| `provisioning_requests.status`; `.population_type`; `.source_type` | `REQUEST_STATUS`; `POPULATION_TYPE`; `SOURCE_TYPE` |
| `invitations.status`; `.invitation_kind`; `invitation_delivery_attempts.outcome` | `INVITATION_STATUS`; `INVITATION_KIND`; `DELIVERY_OUTCOME` |
| `invitation_clearance_requests.status`; `identity_reconciliation_cases.status`; `.source_type` | `REQUEST_STATUS`; `RECONCILIATION_STATUS`; `SOURCE_TYPE` |
| `sponsored_access_grants.status`; `emergency_access_grants.status` | `GRANT_STATUS` |
| `roles.status`; `.risk_class`; `.max_scope_type`; `permissions.status`; `.risk_class`; `.max_scope_type` | `ROLE_STATUS`; `RISK_CLASS`; `SCOPE_TYPE`; `DEFINITION_STATUS`; `RISK_CLASS`; `SCOPE_TYPE` |
| `access_requests.status`; `.request_type`; `.control_class`; `.apply_result` | `REQUEST_STATUS`; `ACCESS_REQUEST_TYPE`; `CONTROL_CLASS`; `APPLY_RESULT` |
| `emergency_access_grants.review_result` | `EMERGENCY_REVIEW_RESULT` |
| `access_recertifications.status`; `.risk_class`; `.decision` | `RECERTIFICATION_STATUS`; `RISK_CLASS`; `RECERTIFICATION_DECISION` |
| `setting_definitions.status`; `.value_type`; `.scope_type`; `.sensitivity_class` | `DEFINITION_STATUS`; `SETTING_VALUE_TYPE`; `SCOPE_TYPE`; `SENSITIVITY_CLASS` |
| `tenant_setting_versions.status`; `global_setting_versions.status` | `SETTING_VERSION_STATUS` |
| `audit_events.lifecycle_class`, `.result_code`; `global_security_audit_events.lifecycle_class`, `.result_code` | `AUDIT_CLASS`; `AUDIT_RESULT_CODE` |
| `legal_holds.status`; `legal_hold_targets.target_type`; `.lifecycle_class` | `HOLD_STATUS`; `LEGAL_HOLD_TARGET_TYPE`; `AUDIT_CLASS` |
| `audit_purge_requests.status`; `.lifecycle_class` | `REQUEST_STATUS`; `AUDIT_CLASS` |
| `audit_purge_manifest_items.lifecycle_class`; `.eligibility_code`; `.result_code`; `audit_purge_certificates.result_code` | `AUDIT_CLASS`; `PURGE_ELIGIBILITY_CODE`; `PURGE_RESULT_CODE`; `PURGE_RESULT_CODE` |
| `audit_export_jobs.status`; `system_job_executions.result_code` | `JOB_STATUS`; `JOB_RESULT_CODE` |
| `bootstrap_states.bootstrap_status` | `BOOTSTRAP_STATUS` |
| `invitation_admission_attempts.attempt_kind`; `.decision`; `.decision_reason` | `INVITATION_ADMISSION_ATTEMPT_KIND`; `ADMISSION_DECISION`; `ADMISSION_DECISION_REASON` |
| `global_approval_requests.status`; `.request_type`; `.control_class`; `.target_type`; `.apply_result` | `REQUEST_STATUS`; `GLOBAL_APPROVAL_REQUEST_TYPE`; `CONTROL_CLASS`; `GLOBAL_APPROVAL_TARGET_TYPE`; `APPLY_RESULT` |
| `identity_blind_index_versions.index_kind` | `BLIND_INDEX_KIND` |

## 3. Cross-table named integrity catalogue

| Tables | Named constraints and exact invariant |
|---|---|
| `canonical_identities` | `ck_canonical_identities_pii_envelope`; `ck_canonical_identities_identity_type`; `ck_canonical_identities_status`; login/email/phone equality and uniqueness are owned by CORE-DB-149 |
| `tenant_memberships` | `uq_tenant_memberships_tenant_identity` on `(tenant_id,canonical_identity_id)`; effective order; sponsor composite tenant FK; `ck_tenant_memberships_sponsor_required` for sponsored type |
| `companies` | `uq_companies_tenant_code`; `uq_companies_tenant_id_id`; `ck_companies_status` |
| `factories` | `uq_factories_tenant_company_code`; `uq_factories_tenant_id_id`; `fk_factories_tenant_company` on `(tenant_id,company_id)` |
| `units` | `uq_units_tenant_factory_code`; `uq_units_tenant_id_id`; `fk_units_tenant_factory` and redundant company path check through composite parent `(tenant_id,company_id,factory_id)` |
| `floors` | `uq_floors_tenant_unit_code`; `uq_floors_tenant_id_id`; composite `(tenant_id,company_id,factory_id,unit_id)` FK; active parent required at command boundary |
| `lines` | Same typed constraints as floors using `uq_lines_*`/`fk_lines_*`; dictionary/schema check asserts no `floor_id` column |
| `departments` | Same typed constraints as floors using `uq_departments_*`/`fk_departments_*`; no Floor/Line parent |
| `membership_org_assignments` | `ck_membership_org_assignments_scope_path` enforces exact SCOPE_TYPE column combination; `uq_membership_org_assignments_membership_id(tenant_membership_id,id)` exactly supports the web-session typed FK while the assignment's own composite membership FK proves tenant ownership; typed composite leaf FKs; `ex_membership_org_assignments_no_overlap` on membership+scope path+effective range for authorizing states |
| `password_credentials` | `uq_password_credentials_identity`; `ck_password_credentials_argon2id`; verifier nonblank; parameters contain approved version/cost keys |
| `password_history` | `uq_password_history_identity_ordinal`; `ck_password_history_ordinal` 1..5; immutable grants only INSERT/SELECT |
| `authenticators` | `ck_authenticators_factor_one_of` requires WebAuthn public fields XOR the complete TOTP ciphertext/nonce/tag/algorithm/key-version/encrypted-data-key envelope; `uq_authenticators_webauthn_credential_hash`; factor-count invariant uses locked identity transaction |
| `recovery_code_sets` | `uq_recovery_code_sets_identity_version`; one ACTIVE set per identity via partial unique index |
| `recovery_codes` | `uq_recovery_codes_set_ordinal`; ordinal 1..10; consumed and revoked mutually terminal; immutable verifier |
| `password_reset_requests` | one current issued request per identity via partial unique; exact `expires_at = issued_at + 15 minutes`; consumed/superseded/revoked terminal |
| `web_sessions` | `uq_web_sessions_verifier`; `fk_web_sessions_current_assignment_membership` on `(tenant_membership_id,current_org_assignment_id)` to assignment `(tenant_membership_id,id)`; `ck_web_sessions_assignment_membership_required`; expiry ordering `issued_at <= idle_expires_at <= absolute_expires_at` |
| `provisioning_requests` | `uq_provisioning_requests_tenant_idempotency`; structured reason/nonblank; sponsored fields required by population type; typed scope check |
| `invitations` | `uq_invitations_verifier`; `uq_invitations_request_attempt`; one current issue per request partial unique; routine expiry exactly 24h, bootstrap exactly 30m; admission requires CORE-DB-147 serialized ledger decision |
| `invitation_delivery_attempts` | one attempt/outcome row per invitation+provider attempt ordinal (derived ordering); outcome time not before attempted; immutable |
| `invitation_clearance_requests` | maker/checker/target separation; sponsor evidence when sponsored; request hash immutable after submit; approval cannot update invitation/attempt rows directly |
| `identity_reconciliation_cases` | `uq_reconciliation_source_event` on tenant/source/system/subject/event/version; candidate/conflict cannot be same; linked requires decision evidence |
| `identity_reconciliation_evidence` | `uq_reconciliation_evidence_hash`; case tenant composite FK; immutable |
| `sponsored_access_grants` | predecessor same membership/tenant; predecessor immutable; max interval 90 days and contract-end application validation; `ex_sponsored_access_grants_no_overlap` for approved/scheduled/active equivalent scope/profile |
| `provisioning_events` | `uq_provisioning_events_tenant_idempotency`; immutable; previous/new state consistency validated against aggregate workflow |
| `roles` | `uq_roles_tenant_code`; system template code immutable; risk/max scope check |
| `permissions` | `uq_permissions_code`; release-controlled immutable code/module/action/risk/scope after introduction |
| `role_permissions` | `ex_role_permissions_no_overlap` for role+permission effective range; grantable containment application validation |
| `membership_role_assignments` | typed scope check; composite membership/role tenant FKs; `ex_membership_role_assignments_no_overlap` on membership+role+scope+effective range |
| `access_requests` | exactly one role/permission delta target as allowed request type; maker != target != checker; request hash/approval 24h; one-time applied state |
| `emergency_access_grants` | exact `auto_revoke_at <= activated_at + 60 minutes`; review due `<= activated_at + 4 hours`; prohibited permission bundle validation; typed scope check |
| `access_recertifications` | `ck_access_recertifications_exactly_one_target` over the four typed target FKs; four tenant-composite FKs; target-specific partial unique due indexes; decision requires reviewer/time; next due 90/180 days by class |
| `setting_definitions` | `uq_setting_definitions_key`; value type/sensitivity checks; explicit `tenant_override_allowed` defaults false and governs CORE-DB-134; JSON requires schema id/version; secret-reference flag matches type |
| `tenant_setting_versions` | `ck_tenant_setting_versions_one_value`; typed scope check; generated scope key/range; exact exclusion in section 5.4 |
| `global_setting_versions` | `ck_global_setting_versions_one_value`; constant generated `GLOBAL` scope key; exact exclusion in section 5.4 |
| `audit_events` | tenant ID mandatory without exception; partitioned PK; FORCE RLS; no UPDATE/DELETE grants; redacted JSON secret scanner |
| `global_security_audit_events` | no tenant column; restricted global-security role only; partitioned PK; no UPDATE/DELETE grants; redacted JSON secret scanner |
| `invitation_admission_attempts` | immutable; `threshold > 0`; count non-negative; `window_started_at = attempted_at - interval '24 hours'`; ALLOWED requires a preallocated invitation ID and deferred FK satisfaction by commit; serialized tenant/limit-key transaction lock |
| `legal_holds` | `uq_legal_holds_tenant_case`; maker != checker; active/removal transitions require decision; no ordinary delete |
| `legal_hold_targets` | `uq_legal_hold_targets_hold_hash`; target-type one-of check; time order; immutable |
| `audit_archive_manifests` | `uq_archive_manifest_object_version`; positive count; range order; verified/signature required |
| `audit_purge_requests` | maker != checker; range order; manifest/checksum frozen at submit; approval invalid if candidate/hold state changes |
| `audit_purge_manifest_items` | `uq_purge_manifest_event`; immutable eligibility identity; purge result set only by maintenance job |
| `audit_purge_certificates` | `uq_purge_certificate_request`; nonnegative counts and before = purged + remaining; immutable seven-year evidence |
| `audit_export_jobs` | filter hash immutable after authorization; expiry after completion and object deletion max 30d; downloads separately audited |
| `system_job_executions` | `uq_system_job_tenant_type_idempotency`; attempt positive; completion/result consistency; immutable |
| `bootstrap_states` | `uq_bootstrap_states_environment`; exact status check `UNINITIALIZED`, `INVITATION_ISSUED`, `ACTIVATED`, `SETUP_COMPLETED`, `SEALED`; at most one active invitation; SEALED is terminal and requires `sealed_at` |
| `global_approval_requests` | `ck_global_approval_request_type`, `_control_class`, `_target_type`, `_apply_result`; maker/checker distinct; MC-1/MC-2 checker required; request/target hashes immutable after submit; approval maximum 24h; apply once only when approved, unexpired and target hash unchanged |
| `identity_blind_index_versions` | `uq_identity_blind_index_value(index_kind,key_version,blind_index)`; `uq_identity_blind_index_identity_version(canonical_identity_id,index_kind,key_version)`; one current primary per identity/index kind; positive key version; retirement requires backfill verification and approved CORE-DB-148 request |

### 3.1 Exact foreign-key and intentional-non-FK register

Every FK below uses `ON UPDATE RESTRICT ON DELETE RESTRICT`. Every table using a shared profile also has literal `fk_<table>_created_by_identity` and, where present, `fk_<table>_updated_by_identity` to `canonical_identities(id)`; every tenant profile has `fk_<table>_tenant` from `tenant_id` to `tenants(id)`. These names are expanded with the literal table name in the migration catalogue and are schema-conformance assertions, not optional conventions.

Tenant parents expose the literal `uq_<table>_tenant_id_id(tenant_id,id)` name after replacing `<table>` with that table's exact physical name. Hierarchy parents additionally expose `uq_factories_tenant_company_id(tenant_id,company_id,id)`, `uq_units_tenant_company_factory_id(tenant_id,company_id,factory_id,id)`, `uq_floors_tenant_company_factory_unit_id(tenant_id,company_id,factory_id,unit_id,id)`, `uq_lines_tenant_company_factory_unit_id(tenant_id,company_id,factory_id,unit_id,id)` and `uq_departments_tenant_company_factory_unit_id(tenant_id,company_id,factory_id,unit_id,id)`. This makes every composite target below concrete.

| Child table | Exact named FK(s), child columns and target |
|---|---|
| `tenants` | `fk_tenants_deactivated_by_identity(deactivated_by) → canonical_identities(id)` |
| `tenant_memberships` | `fk_tenant_memberships_identity(canonical_identity_id) → canonical_identities(id)`; `fk_tenant_memberships_sponsor(tenant_id,sponsor_membership_id) → tenant_memberships(tenant_id,id)`; suspended/deactivated actor FKs to `canonical_identities(id)` |
| `companies` | `fk_companies_deactivated_by_identity(deactivated_by) → canonical_identities(id)` |
| `factories` | `fk_factories_tenant_company(tenant_id,company_id) → companies(tenant_id,id)`; deactivated actor FK to `canonical_identities(id)` |
| `units` | `fk_units_tenant_factory_path(tenant_id,company_id,factory_id) → factories(tenant_id,company_id,id)`; deactivated actor FK to `canonical_identities(id)` |
| `floors` | `fk_floors_tenant_unit_path(tenant_id,company_id,factory_id,unit_id) → units(tenant_id,company_id,factory_id,id)`; `fk_floors_deactivated_by_identity(deactivated_by) → canonical_identities(id)` |
| `lines` | `fk_lines_tenant_unit_path(tenant_id,company_id,factory_id,unit_id) → units(tenant_id,company_id,factory_id,id)`; deactivated actor FK to `canonical_identities(id)`; no Floor FK |
| `departments` | `fk_departments_tenant_unit_path(tenant_id,company_id,factory_id,unit_id) → units(tenant_id,company_id,factory_id,id)`; deactivated actor FK to `canonical_identities(id)` |
| `membership_org_assignments` | `fk_org_assignments_membership(tenant_id,tenant_membership_id) → tenant_memberships(tenant_id,id)`; exact nullable typed path FKs `fk_org_assignments_company`, `_factory`, `_unit`, `_floor`, `_line`, `_department` use tenant plus all required ancestor columns; grant/revoke actor FKs to `canonical_identities(id)` |
| `password_credentials` | `fk_password_credentials_identity(canonical_identity_id) → canonical_identities(id)` |
| `password_history` | `fk_password_history_identity(canonical_identity_id) → canonical_identities(id)` |
| `authenticators` | `fk_authenticators_identity(canonical_identity_id) → canonical_identities(id)`; `fk_authenticators_revoked_by_identity(revoked_by) → canonical_identities(id)` |
| `recovery_code_sets` | `fk_recovery_code_sets_identity(canonical_identity_id) → canonical_identities(id)`; `fk_recovery_code_sets_issued_by_identity(issued_by) → canonical_identities(id)` |
| `recovery_codes` | `fk_recovery_codes_set(recovery_code_set_id) → recovery_code_sets(id)`; `fk_recovery_codes_consumed_session(consumed_session_id) → web_sessions(id)` |
| `password_reset_requests` | `fk_password_reset_identity(canonical_identity_id) → canonical_identities(id)`; `fk_password_reset_superseded_by(superseded_by_id) → password_reset_requests(id)` |
| `web_sessions` | `fk_web_sessions_identity(canonical_identity_id) → canonical_identities(id)`; `fk_web_sessions_membership(tenant_membership_id) → tenant_memberships(id)`; `fk_web_sessions_current_assignment_membership(tenant_membership_id,current_org_assignment_id) → membership_org_assignments(tenant_membership_id,id)`; revoked actor FK to `canonical_identities(id)` |
| `provisioning_requests` | requester and sponsor use `fk_provisioning_requests_requester(tenant_id,requester_membership_id)` and `fk_provisioning_requests_sponsor(tenant_id,sponsor_membership_id)` to `tenant_memberships(tenant_id,id)`; six typed scope-path FKs follow the exact organization path used by CORE-DB-110 |
| `invitations` | `fk_invitations_request(tenant_id,provisioning_request_id) → provisioning_requests(tenant_id,id)`; `fk_invitations_intended_identity(intended_canonical_identity_id) → canonical_identities(id)`; `fk_invitations_supersedes(tenant_id,supersedes_invitation_id) → invitations(tenant_id,id)`; revoked actor FK to `canonical_identities(id)` |
| `invitation_delivery_attempts` | `fk_invitation_delivery_invitation(tenant_id,invitation_id) → invitations(tenant_id,id)` |
| `invitation_clearance_requests` | `fk_clearance_request(tenant_id,provisioning_request_id) → provisioning_requests(tenant_id,id)`; requester/checker composite FKs to `tenant_memberships(tenant_id,id)` |
| `identity_reconciliation_cases` | `fk_reconciliation_request(tenant_id,provisioning_request_id) → provisioning_requests(tenant_id,id)`; candidate/conflicting identities to `canonical_identities(id)`; reviewer composite FK to `tenant_memberships(tenant_id,id)` |
| `identity_reconciliation_evidence` | `fk_reconciliation_evidence_case(tenant_id,reconciliation_case_id) → identity_reconciliation_cases(tenant_id,id)` |
| `sponsored_access_grants` | membership, sponsor, requester and checker composite FKs to `tenant_memberships(tenant_id,id)`; `fk_sponsored_grants_request(tenant_id,provisioning_request_id) → provisioning_requests(tenant_id,id)`; `fk_sponsored_grants_predecessor(tenant_id,predecessor_grant_id) → sponsored_access_grants(tenant_id,id)`; exact typed scope-path FKs |
| `provisioning_events` | `fk_provisioning_events_actor_identity(actor_identity_id) → canonical_identities(id)`; `fk_provisioning_events_actor_membership(tenant_id,actor_membership_id) → tenant_memberships(tenant_id,id)` |
| `role_permissions` | `fk_role_permissions_role(tenant_id,role_id) → roles(tenant_id,id)`; `fk_role_permissions_permission(permission_id) → permissions(id)`; grant/revoke actor FKs to `canonical_identities(id)` |
| `membership_role_assignments` | `fk_role_assignments_membership(tenant_id,tenant_membership_id) → tenant_memberships(tenant_id,id)`; `fk_role_assignments_role(tenant_id,role_id) → roles(tenant_id,id)`; `fk_role_assignments_access_request(tenant_id,access_request_id) → access_requests(tenant_id,id)`; exact typed scope-path FKs; grant/revoke actor FKs to `canonical_identities(id)` |
| `access_requests` | maker, target and checker composite FKs to `tenant_memberships(tenant_id,id)`; role composite FK to `roles(tenant_id,id)`; permission FK to `permissions(id)`; exact typed scope-path FKs |
| `emergency_access_grants` | incident commander, target and reviewer composite FKs to `tenant_memberships(tenant_id,id)`; role composite FK to `roles(tenant_id,id)`; exact typed scope-path FKs |
| `access_recertifications` | four exact typed targets use tenant-composite FKs to their target tables; owner/reviewer composite FKs to `tenant_memberships(tenant_id,id)` |
| `tenant_setting_versions` | `fk_tenant_settings_definition(setting_definition_id) → setting_definitions(id)`; `fk_tenant_settings_supersedes(tenant_id,supersedes_version_id) → tenant_setting_versions(tenant_id,id)`; `fk_tenant_settings_approval(tenant_id,approval_request_id) → access_requests(tenant_id,id)`; exact typed scope-path FKs; drafted actor FK to `canonical_identities(id)` |
| `audit_events` | `fk_audit_events_actor_identity(actor_identity_id) → canonical_identities(id)`; actor membership and optional organization-path columns use tenant-composite FKs; `fk_audit_events_session(session_id) → web_sessions(id)` |
| `legal_holds` | maker/checker composite FKs to `tenant_memberships(tenant_id,id)` |
| `legal_hold_targets` | `fk_legal_hold_targets_hold(tenant_id,legal_hold_id) → legal_holds(tenant_id,id)`; optional organization-path columns use tenant-composite FKs |
| `audit_archive_manifests` | `fk_archive_manifests_verified_by_identity(verified_by) → canonical_identities(id)` |
| `audit_purge_requests` | maker/checker composite FKs to `tenant_memberships(tenant_id,id)`; `fk_purge_requests_archive(tenant_id,archive_manifest_id) → audit_archive_manifests(tenant_id,id)` |
| `audit_purge_manifest_items` | `fk_purge_items_request(tenant_id,purge_request_id) → audit_purge_requests(tenant_id,id)`; `fk_purge_items_audit_event(lifecycle_class,audit_occurred_at,audit_event_id) → audit_events(lifecycle_class,occurred_at,event_id)` |
| `audit_purge_certificates` | `fk_purge_certificates_request(tenant_id,purge_request_id) → audit_purge_requests(tenant_id,id)`; `fk_purge_certificates_job(tenant_id,executed_by_system_job_id) → system_job_executions(tenant_id,id)` |
| `audit_export_jobs` | requester composite FK to `tenant_memberships(tenant_id,id)` |
| `bootstrap_states` | `fk_bootstrap_states_active_invitation(active_invitation_id) → invitations(id)` |
| `global_setting_versions` | definition/supersedes FKs to `setting_definitions(id)`/`global_setting_versions(id)`; drafted actor FK to `canonical_identities(id)` |
| `global_security_audit_events` | actor identity FK to `canonical_identities(id)`; session FK to `web_sessions(id)` |
| `invitation_admission_attempts` | request, invitation and clearance use tenant-composite FKs to their tenant tables; actor composite FK to `tenant_memberships(tenant_id,id)` |
| `global_approval_requests` | `fk_global_approvals_maker(maker_identity_id)` and `fk_global_approvals_checker(checker_identity_id)` to `canonical_identities(id)` |
| `identity_blind_index_versions` | `fk_blind_indexes_identity(canonical_identity_id) → canonical_identities(id)`; `fk_blind_indexes_retirement_approval(retirement_approval_request_id) → global_approval_requests(id)` |

Intentional non-FKs are limited to `correlation_id`, transport/request IDs, external object/ticket/reference fields and typed event pointers such as `entity_id`, `aggregate_id` and `system_job_executions.target_id`; their type discriminator plus immutable snapshot/hash preserves evidence without coupling retention to a polymorphic FK. `global_setting_versions.approval_request_id` is no longer an intentional non-FK: DEC-058 requires `fk_global_settings_approval(approval_request_id) → global_approval_requests(id)`.

Any shorthand phrase in the table above is non-authoritative unless it resolves through the literal expansion tables below. The concatenated names and column tuples below are the exact physical contract.

### 3.2 Literal typed organization-path FK expansion

For every child root listed in the second table, create each applicable constraint by concatenating the literal root and suffix. Nullable path columns remain nullable, but when present the complete ancestor tuple must match.

| Suffix | Exact child columns | Exact parent target |
|---|---|---|
| `_company` | `(tenant_id,company_id)` | `companies(tenant_id,id)` |
| `_factory` | `(tenant_id,company_id,factory_id)` | `factories(tenant_id,company_id,id)` |
| `_unit` | `(tenant_id,company_id,factory_id,unit_id)` | `units(tenant_id,company_id,factory_id,id)` |
| `_floor` | `(tenant_id,company_id,factory_id,unit_id,floor_id)` | `floors(tenant_id,company_id,factory_id,unit_id,id)` |
| `_line` | `(tenant_id,company_id,factory_id,unit_id,line_id)` | `lines(tenant_id,company_id,factory_id,unit_id,id)` |
| `_department` | `(tenant_id,company_id,factory_id,unit_id,department_id)` | `departments(tenant_id,company_id,factory_id,unit_id,id)` |

| Child table | Literal constraint-name root | Applicable suffixes |
|---|---|---|
| `membership_org_assignments` | `fk_org_assignments_scope` | all six |
| `provisioning_requests` | `fk_provisioning_requests_scope` | all six |
| `sponsored_access_grants` | `fk_sponsored_grants_scope` | all six |
| `membership_role_assignments` | `fk_role_assignments_scope` | all six |
| `access_requests` | `fk_access_requests_scope` | all six |
| `emergency_access_grants` | `fk_emergency_grants_scope` | all six |
| `tenant_setting_versions` | `fk_tenant_settings_scope` | all six |
| `audit_events` | `fk_audit_events_scope` | all six |
| `legal_hold_targets` | `fk_legal_hold_targets_scope` | all six |

Example expansion is literal, not illustrative: `fk_access_requests_scope_factory(tenant_id,company_id,factory_id) → factories(tenant_id,company_id,id)`. Schema conformance must assert all 54 names/tuples and reject any shorter single-ID tenant reference.

### 3.3 Literal actor, membership and approval FK expansion

| Constraint | Exact child columns | Exact target |
|---|---|---|
| `fk_tenant_memberships_suspended_by_identity` | `(suspended_by)` | `canonical_identities(id)` |
| `fk_tenant_memberships_deactivated_by_identity` | `(deactivated_by)` | `canonical_identities(id)` |
| `fk_factories_deactivated_by_identity`; `fk_units_deactivated_by_identity`; `fk_floors_deactivated_by_identity`; `fk_lines_deactivated_by_identity`; `fk_departments_deactivated_by_identity` | each table's `(deactivated_by)` | `canonical_identities(id)` |
| `fk_org_assignments_granted_by_identity`; `fk_org_assignments_revoked_by_identity` | `(granted_by)`; `(revoked_by)` | `canonical_identities(id)` |
| `fk_web_sessions_revoked_by_identity` | `(revoked_by)` | `canonical_identities(id)` |
| `fk_invitations_revoked_by_identity` | `(revoked_by)` | `canonical_identities(id)` |
| `fk_clearance_requester`; `fk_clearance_checker` | `(tenant_id,requested_by_membership_id)`; `(tenant_id,checker_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_reconciliation_candidate`; `fk_reconciliation_conflict` | `(candidate_identity_id)`; `(conflicting_identity_id)` | `canonical_identities(id)` |
| `fk_reconciliation_reviewer` | `(tenant_id,reviewer_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_sponsored_grants_membership`; `_sponsor`; `_requester`; `_checker` | `(tenant_id,tenant_membership_id)`; `(tenant_id,sponsor_membership_id)`; `(tenant_id,requested_by_membership_id)`; `(tenant_id,checker_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_role_permissions_granted_by_identity`; `fk_role_permissions_revoked_by_identity` | `(granted_by)`; `(revoked_by)` | `canonical_identities(id)` |
| `fk_role_assignments_granted_by_identity`; `fk_role_assignments_revoked_by_identity` | `(granted_by)`; `(revoked_by)` | `canonical_identities(id)` |
| `fk_access_requests_maker`; `_target`; `_checker` | `(tenant_id,maker_membership_id)`; `(tenant_id,target_membership_id)`; `(tenant_id,checker_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_access_requests_role`; `fk_access_requests_permission` | `(tenant_id,role_id)`; `(permission_id)` | `roles(tenant_id,id)`; `permissions(id)` |
| `fk_emergency_grants_commander`; `_target`; `_reviewer` | `(tenant_id,incident_commander_membership_id)`; `(tenant_id,target_membership_id)`; `(tenant_id,reviewed_by_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_emergency_grants_role` | `(tenant_id,role_id)` | `roles(tenant_id,id)` |
| `fk_recertifications_role_assignment`; `_org_assignment`; `_emergency_grant`; `_sponsored_grant` | `(tenant_id,membership_role_assignment_id)`; `(tenant_id,membership_org_assignment_id)`; `(tenant_id,emergency_access_grant_id)`; `(tenant_id,sponsored_access_grant_id)` | corresponding target `(tenant_id,id)` |
| `fk_recertifications_owner`; `fk_recertifications_reviewer` | `(tenant_id,owner_membership_id)`; `(tenant_id,reviewer_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_tenant_settings_drafted_by_identity` | `(drafted_by)` | `canonical_identities(id)` |
| `fk_audit_events_actor_membership` | `(tenant_id,actor_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_legal_holds_maker`; `fk_legal_holds_checker` | `(tenant_id,maker_membership_id)`; `(tenant_id,checker_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_purge_requests_maker`; `fk_purge_requests_checker` | `(tenant_id,maker_membership_id)`; `(tenant_id,checker_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_audit_exports_requester` | `(tenant_id,requester_membership_id)` | `tenant_memberships(tenant_id,id)` |
| `fk_global_settings_definition`; `_supersedes`; `_approval`; `_drafted_by_identity` | `(setting_definition_id)`; `(supersedes_version_id)`; `(approval_request_id)`; `(drafted_by)` | `setting_definitions(id)`; `global_setting_versions(id)`; `global_approval_requests(id)`; `canonical_identities(id)` |
| `fk_global_audit_actor_identity`; `fk_global_audit_session` | `(actor_identity_id)`; `(session_id)` | `canonical_identities(id)`; `web_sessions(id)` |
| `fk_admission_request`; `_invitation`; `_clearance`; `_actor` | `(tenant_id,provisioning_request_id)`; `(tenant_id,invitation_id)`; `(tenant_id,clearance_request_id)`; `(tenant_id,actor_membership_id)` | respective tenant table `(tenant_id,id)` |

## 4. Index and query rationale catalogue

All PK/unique/exclusion constraints create their required backing index. The only approved additional workload indexes are the exact `CORE-IDX-001..039` records in section 4.1; no overview alias, inferred normalized-login index, generic JSON GIN or unnamed “normal index” exists.

| Workload family | Exact additional-index authority |
|---|---|
| Tenant/identity/hierarchy and organization-scope resolution | CORE-IDX-001..011 |
| Authentication, reset and session lifecycle | CORE-IDX-012..015 |
| Provisioning, invitation, reconciliation and sponsored-access lifecycle | CORE-IDX-016..023 |
| Role assignment, access approval, emergency and recertification queues | CORE-IDX-024..027 |
| Tenant/global effective settings | CORE-IDX-028..029 |
| Tenant/global audit search and retention scans | CORE-IDX-030..035 |
| System-job due queue and protected bootstrap state | CORE-IDX-036..037 |
| Global approval queue and identity blind-index rotation lookup | CORE-IDX-038..039 |

Tables not covered by those records rely only on their explicitly named PK/unique/exclusion backing indexes until a later approved revision supplies workload evidence. Intended-login equality uses `intended_login_blind_index`; adding a dedicated index requires a new exact catalogue record rather than any normalized-login shortcut.

Index acceptance requires `EXPLAIN`/cardinality evidence in RP-005 or implementation verification. This catalogue does not authorize index creation.

### 4.1 Normative explicit workload-index records

This subsection supersedes any pattern shorthand above. `btree`, ascending order, non-unique and no INCLUDE apply only where the exact row states them; predicates are literal design contracts. Constraint-backing indexes are owned by their named PK/UQ/EX constraints and are not duplicated here. No JSON/JSONB GIN index is approved by default.

| ID | Exact index name | Table; method; ordered keys | INCLUDE / predicate | Workload and acceptance owner |
|---|---|---|---|---|
| CORE-IDX-001 | `idx_tenants_status_code` | tenants; btree; `status ASC, code ASC` | `id,name_en` / none | active tenant resolution; RP-005 lookup |
| CORE-IDX-002 | `idx_canonical_identities_status_last_auth` | canonical_identities; btree; `identity_status ASC,last_authenticated_at DESC,id ASC` | none / none | security-review queue; Security |
| CORE-IDX-003 | `idx_tenant_memberships_identity_active` | tenant_memberships; btree; `canonical_identity_id ASC,status ASC,effective_to ASC` | `tenant_id,id` / `status IN ('INVITED','ACTIVE','SUSPENDED')` | eligible membership resolution |
| CORE-IDX-004 | `idx_tenant_memberships_tenant_status` | tenant_memberships; btree; `tenant_id ASC,status ASC,id ASC` | `canonical_identity_id` / none | tenant user lists and RLS select |
| CORE-IDX-005 | `idx_companies_tenant_status_name` | companies; btree; `tenant_id ASC,status ASC,name_en ASC,id ASC` | none / none | scoped company list |
| CORE-IDX-006 | `idx_factories_tenant_company_status` | factories; btree; `tenant_id ASC,company_id ASC,status ASC,name_en ASC,id ASC` | none / none | company-to-factory tree |
| CORE-IDX-007 | `idx_units_tenant_factory_status` | units; btree; `tenant_id ASC,factory_id ASC,status ASC,name_en ASC,id ASC` | `company_id` / none | factory-to-unit tree |
| CORE-IDX-008 | `idx_floors_tenant_unit_status` | floors; btree; `tenant_id ASC,unit_id ASC,status ASC,name_en ASC,id ASC` | `company_id,factory_id` / none | unit-to-floor tree |
| CORE-IDX-009 | `idx_lines_tenant_unit_status` | lines; btree; `tenant_id ASC,unit_id ASC,status ASC,name_en ASC,id ASC` | `company_id,factory_id` / none | unit-to-line tree; no floor key |
| CORE-IDX-010 | `idx_departments_tenant_unit_status` | departments; btree; `tenant_id ASC,unit_id ASC,status ASC,name_en ASC,id ASC` | `company_id,factory_id` / none | unit-to-department tree |
| CORE-IDX-011 | `idx_org_assignments_member_active` | membership_org_assignments; btree; `tenant_id ASC,tenant_membership_id ASC,status ASC,effective_from DESC` | `scope_key,effective_to` / `status='ACTIVE'` | authorization scope resolution |
| CORE-IDX-012 | `idx_authenticators_identity_active` | authenticators; btree; `canonical_identity_id ASC,status ASC,factor_type ASC,id ASC` | none / `status='ACTIVE'` | MFA challenge/minimum; no ciphertext key |
| CORE-IDX-013 | `idx_password_reset_current` | password_reset_requests; btree; `verifier ASC,status ASC,expires_at ASC` | `canonical_identity_id` / `status='ISSUED'` | single-use reset lookup |
| CORE-IDX-014 | `idx_web_sessions_identity_active` | web_sessions; btree; `canonical_identity_id ASC,last_used_at ASC,id ASC` | `absolute_expires_at,tenant_membership_id` / `status='ACTIVE'` | session cap/list/oldest revoke |
| CORE-IDX-015 | `idx_web_sessions_membership_active` | web_sessions; btree; `tenant_membership_id ASC,id ASC` | `canonical_identity_id` / `status='ACTIVE' AND tenant_membership_id IS NOT NULL` | offboarding revoke |
| CORE-IDX-016 | `idx_provisioning_requests_queue` | provisioning_requests; btree; `tenant_id ASC,status ASC,created_at ASC,id ASC` | `requester_membership_id` / none | governed provisioning queue |
| CORE-IDX-017 | `idx_invitations_current_verifier` | invitations; btree; `verifier ASC,expires_at ASC,id ASC` | `tenant_id,status` / `status IN ('PENDING_DISPATCH','DELIVERED')` | invitation dispatch/consumption |
| CORE-IDX-018 | `idx_invitation_admission_window` | invitation_admission_attempts; btree; `tenant_id ASC,limit_key_hash ASC,attempted_at DESC,id ASC` | `decision,attempt_kind` / none | serialized exact rolling-24h count |
| CORE-IDX-019 | `idx_invitation_delivery_timeline` | invitation_delivery_attempts; btree; `tenant_id ASC,invitation_id ASC,attempted_at ASC,id ASC` | `outcome` / none | delivery evidence |
| CORE-IDX-020 | `idx_clearance_pending` | invitation_clearance_requests; btree; `tenant_id ASC,status ASC,requested_at ASC,id ASC` | `checker_membership_id` / `status='PENDING_APPROVAL'` | maker-checker queue |
| CORE-IDX-021 | `idx_reconciliation_pending` | identity_reconciliation_cases; btree; `tenant_id ASC,status ASC,created_at ASC,id ASC` | `source_system,source_event_reference` / `status IN ('QUARANTINED','UNDER_REVIEW')` | collision review |
| CORE-IDX-022 | `idx_sponsored_grants_expiry` | sponsored_access_grants; btree; `tenant_id ASC,sponsor_membership_id ASC,effective_to ASC,id ASC` | `tenant_membership_id` / `status='ACTIVE'` | expiry reminder/revoke |
| CORE-IDX-023 | `idx_provisioning_events_aggregate` | provisioning_events; btree; `tenant_id ASC,aggregate_type ASC,aggregate_id ASC,occurred_at ASC,id ASC` | `event_type,correlation_id` / none | immutable lifecycle timeline |
| CORE-IDX-024 | `idx_role_assignments_member_active` | membership_role_assignments; btree; `tenant_id ASC,tenant_membership_id ASC,status ASC,effective_from DESC,id ASC` | `role_id,scope_key,effective_to` / `status='ACTIVE'` | permission resolution |
| CORE-IDX-025 | `idx_access_requests_checker_queue` | access_requests; btree; `tenant_id ASC,checker_membership_id ASC,status ASC,created_at ASC,id ASC` | `control_class,target_membership_id` / `status='PENDING_APPROVAL'` | checker queue |
| CORE-IDX-026 | `idx_emergency_grants_auto_revoke` | emergency_access_grants; btree; `auto_revoke_at ASC,id ASC` | `tenant_id,target_membership_id` / `status='ACTIVE'` | expiry worker |
| CORE-IDX-027 | `idx_recertifications_due` | access_recertifications; btree; `tenant_id ASC,due_at ASC,id ASC` | `owner_membership_id,reviewer_membership_id,risk_class` / `status='PENDING_REVIEW'` | due/overdue review queue; overdue is derived from `due_at` |
| CORE-IDX-028 | `idx_tenant_settings_effective` | tenant_setting_versions; btree; `tenant_id ASC,setting_definition_id ASC,scope_key ASC,effective_from DESC,id ASC` | `effective_to,status` / `status IN ('SCHEDULED','ACTIVE')` | tenant override resolution |
| CORE-IDX-029 | `idx_global_settings_effective` | global_setting_versions; btree; `setting_definition_id ASC,effective_from DESC,id ASC` | `effective_to,status` / `status IN ('SCHEDULED','ACTIVE')` | global default resolution |
| CORE-IDX-030 | `idx_audit_tenant_time` | audit_events partition-local; btree; `tenant_id ASC,occurred_at DESC,event_id ASC` | `action_code,result_code,entity_type,entity_id` / none | tenant audit search/RLS |
| CORE-IDX-031 | `idx_audit_correlation_time` | audit_events partition-local; btree; `tenant_id ASC,correlation_id ASC,occurred_at ASC,event_id ASC` | none / none | request timeline |
| CORE-IDX-032 | `brin_audit_occurred_at` | audit_events partition-local; brin; `occurred_at` | none / none | sequential retention scans |
| CORE-IDX-033 | `idx_global_audit_actor_time` | global_security_audit_events partition-local; btree; `actor_identity_id ASC,occurred_at DESC,event_id ASC` | `action_code,result_code` / `actor_identity_id IS NOT NULL` | security investigation |
| CORE-IDX-034 | `idx_global_audit_correlation_time` | global_security_audit_events partition-local; btree; `correlation_id ASC,occurred_at ASC,event_id ASC` | none / none | global auth timeline |
| CORE-IDX-035 | `brin_global_audit_occurred_at` | global_security_audit_events partition-local; brin; `occurred_at` | none / none | sequential retention scans |
| CORE-IDX-036 | `idx_system_jobs_due` | system_job_executions; btree; `tenant_id ASC,scheduled_at ASC,id ASC` | `job_type,result_code` / `completed_at IS NULL` | worker queue |
| CORE-IDX-037 | `idx_bootstrap_states_status` | bootstrap_states; btree; `bootstrap_status ASC,id ASC` | `environment_key_hash` / none | protected readiness/CLI |
| CORE-IDX-038 | `idx_global_approvals_checker_queue` | global_approval_requests; btree; `checker_identity_id ASC,status ASC,created_at ASC,id ASC` | `request_type,control_class,target_type,approval_expires_at` / `status='PENDING_APPROVAL'` | global maker-checker queue |
| CORE-IDX-039 | `idx_blind_indexes_identity_current` | identity_blind_index_versions; btree; `canonical_identity_id ASC,index_kind ASC,is_primary DESC,key_version DESC,id ASC` | `effective_to,retired_at` / `retired_at IS NULL` | active/previous lookup and rotation verification |

## 5. RLS and role matrix

| Table class | RLS | Runtime access rule |
|---|---|---|
| Global public-security restricted: `canonical_identities`, `identity_blind_index_versions`, password/MFA/reset tables | No tenant RLS | Dedicated auth/security service role/function; least columns; no ordinary admin table access |
| Global privileged approval: `global_approval_requests` | No tenant RLS | Dedicated global-approval role/service; maker/checker scope and five-minute step-up enforced; tenant administrators have no implicit access |
| Global release-controlled: `permissions`, global setting definitions | No tenant RLS | Read-only application access to non-secret metadata; writes release/migration governance only |
| `tenants` | No tenant RLS | Current tenant metadata only through server-authorized service projection; no unrestricted list |
| `bootstrap_states` | No tenant RLS | Protected CLI/operations service only; ordinary runtime/admin roles have no read/write grant |
| Every table containing mandatory `tenant_id` | ENABLE + FORCE | `pol_<table>_tenant`; trusted transaction-local tenant equality for read/write |
| `web_sessions` | No tenant RLS on canonical session row | SELF/Security service access; membership context revalidated; tenant admin session list via scoped service projection |
| `audit_events` | ENABLE + FORCE; tenant events only | Exact tenant policies in section 9; global events physically impossible |
| `global_security_audit_events` | No tenant RLS | Restricted authentication-security append and security/audit read roles only |

Migration/maintenance roles are not application roles. Purge maintenance receives bounded procedure/partition privileges only during approved execution; ordinary application roles never receive table DELETE on governed audit.

### 5.1 Trusted context helper contract

| Helper | Exact contract |
|---|---|
| `app_context.current_tenant_id()` | Reads transaction-local `app.tenant_id` only; returns validated UUID; missing/blank/malformed value returns NULL for reads and therefore matches no tenant row. It is `SECURITY INVOKER`, has fixed `search_path=pg_catalog,app_context`, references no tenant table and is executable only by runtime/worker/security roles. |
| `app_context.require_tenant_id()` | Same validation but raises the stable write-context error before a write when context is absent/malformed; never accepts a function argument or client row value as authority. |
| `app_context.current_actor_id()` | Reads and validates transaction-local `app.actor_id`; provenance only, never an authorization predicate. |
| `app_context.current_correlation_id()` | Reads and validates transaction-local `app.correlation_id`; provenance only. |

Only the trusted server transaction boundary may set these GUCs using transaction-local semantics; connection/session persistence is prohibited and pool checkout must begin with no context.

### 5.2 Exact database-role boundary

| Role record | Attributes and permitted boundary |
|---|---|
| `core_schema_owner` | `NOLOGIN`; owns schema objects; used only by controlled migration executor; never granted to runtime identities. |
| `core_migration_executor` | controlled deployment LOGIN; may assume schema owner only during approved deployment; no application credential. |
| `core_app_runtime` | `NOINHERIT`, `NOBYPASSRLS`, non-owner; tenant CRUD only through exact grants/policies; no global security/audit/secret-table direct access. |
| `core_job_runtime` | `NOINHERIT`, `NOBYPASSRLS`, non-owner; same tenant isolation; job-type-specific grants only. |
| `core_auth_security` | `NOINHERIT`, `NOBYPASSRLS`, non-owner; minimum global identity/credential/session operations and global-security-audit append; may unwrap TOTP/PII keys only through controlled service boundary. |
| `core_global_approval` | `NOINHERIT`, `NOBYPASSRLS`, non-owner; minimum global-approval request/decision/apply operations; cannot assume tenant runtime or schema-owner role. |
| `core_audit_reader` | read-only, non-owner, `NOBYPASSRLS`; tenant audit remains RLS-bound; global audit access requires separately granted investigation scope. |
| `core_audit_maintenance` | NOLOGIN activation role; bounded hold-aware archive/purge procedures only; no general runtime membership. |

### 5.3 Exact tenant-policy records

For every row below, RLS state is exactly `ENABLE` and `FORCE`. The four exact policy names are `<root>_sel`, `<root>_ins`, `<root>_upd`, `<root>_del`. SELECT/UPDATE/DELETE `USING` is `tenant_id = app_context.current_tenant_id()`; INSERT/UPDATE `WITH CHECK` is `tenant_id = app_context.require_tenant_id()`. INSERT has no USING; SELECT/DELETE have no WITH CHECK. Immutable tables omit UPDATE/DELETE grants even though fail-closed policies remain catalogued for defense in depth.

| Tenant table | Exact policy root | Mutability |
|---|---|---|
| tenant_memberships | `pol_tenant_memberships_tenant` | mutable |
| companies | `pol_companies_tenant` | mutable |
| factories | `pol_factories_tenant` | mutable |
| units | `pol_units_tenant` | mutable |
| floors | `pol_floors_tenant` | mutable |
| lines | `pol_lines_tenant` | mutable |
| departments | `pol_departments_tenant` | mutable |
| membership_org_assignments | `pol_membership_org_assignments_tenant` | mutable |
| provisioning_requests | `pol_provisioning_requests_tenant` | mutable |
| invitations | `pol_invitations_tenant` | mutable |
| invitation_delivery_attempts | `pol_invitation_delivery_attempts_tenant` | immutable |
| invitation_clearance_requests | `pol_invitation_clearance_requests_tenant` | mutable |
| identity_reconciliation_cases | `pol_identity_reconciliation_cases_tenant` | mutable |
| identity_reconciliation_evidence | `pol_identity_reconciliation_evidence_tenant` | immutable |
| sponsored_access_grants | `pol_sponsored_access_grants_tenant` | mutable |
| provisioning_events | `pol_provisioning_events_tenant` | immutable |
| roles | `pol_roles_tenant` | mutable |
| role_permissions | `pol_role_permissions_tenant` | mutable |
| membership_role_assignments | `pol_membership_role_assignments_tenant` | mutable |
| access_requests | `pol_access_requests_tenant` | mutable |
| emergency_access_grants | `pol_emergency_access_grants_tenant` | mutable |
| access_recertifications | `pol_access_recertifications_tenant` | mutable |
| tenant_setting_versions | `pol_tenant_setting_versions_tenant` | mutable lifecycle/history-preserving |
| audit_events | `pol_audit_events_tenant` | immutable append-only |
| legal_holds | `pol_legal_holds_tenant` | mutable governed lifecycle |
| legal_hold_targets | `pol_legal_hold_targets_tenant` | immutable |
| audit_archive_manifests | `pol_audit_archive_manifests_tenant` | immutable |
| audit_purge_requests | `pol_audit_purge_requests_tenant` | mutable governed lifecycle |
| audit_purge_manifest_items | `pol_audit_purge_manifest_items_tenant` | immutable |
| audit_purge_certificates | `pol_audit_purge_certificates_tenant` | immutable |
| audit_export_jobs | `pol_audit_export_jobs_tenant` | mutable governed lifecycle |
| system_job_executions | `pol_system_job_executions_tenant` | immutable |
| invitation_admission_attempts | `pol_invitation_admission_attempts_tenant` | immutable |

### 5.4 Exact generated range and exclusion records

`btree_gist` is the required reviewed extension for UUID/text equality operators combined with GiST range overlap. Every range is generated from UTC columns with `[)` bounds; application prevalidation remains required.

| Constraint | Table | GiST equality keys + overlap range | Predicate |
|---|---|---|---|
| `ex_org_assignments_no_overlap` | membership_org_assignments | `tenant_id =, tenant_membership_id =, scope_key =, effective_range &&` | `status IN ('ACTIVE','SCHEDULED')` |
| `ex_role_assignments_no_overlap` | membership_role_assignments | `tenant_id =, tenant_membership_id =, role_id =, scope_key =, effective_range &&` | `status IN ('ACTIVE','SCHEDULED')` |
| `ex_role_permissions_no_overlap` | role_permissions | `tenant_id =, role_id =, permission_id =, effective_range &&` | `status IN ('ACTIVE','SCHEDULED')` |
| `ex_sponsored_grants_no_overlap` | sponsored_access_grants | `tenant_id =, tenant_membership_id =, sponsor_membership_id =, scope_key =, effective_range &&` | `status IN ('ACTIVE','APPROVED','SCHEDULED')` |
| `ex_tenant_settings_no_overlap` | tenant_setting_versions | `tenant_id =, setting_definition_id =, scope_key =, effective_range &&` | `status IN ('ACTIVE','SCHEDULED')` |
| `ex_global_settings_no_overlap` | global_setting_versions | `setting_definition_id =, scope_key =, effective_range &&` | `status IN ('ACTIVE','SCHEDULED')` |

## 6. Sensitivity, encryption and audit-snapshot rules

| Classification | Tables/columns | Required protection |
|---|---|---|
| `SECRET-VERIFIER` | password/session/reset/invitation/recovery verifiers | One-way approved verifier; never response/log/audit/export; no similarity search |
| `SECRET-ENCRYPTED` | TOTP seed envelope | Authenticated ciphertext/nonce/tag/algorithm/key version/encrypted data-key; restricted auth-service decrypt; never audit/snapshot |
| `PUBLIC-AUTH-METADATA` | WebAuthn public key/AAGUID/sign count | Restricted Security read; public key is not a secret but remains account-sensitive |
| `PII` | canonical identity login/email/phone and provisioning intended/source subject | DEC-059 versioned keyed-HMAC rows for equality/uniqueness with active/previous lookup; authenticated envelope ciphertext includes explicit algorithm, nonce, tag, key version and encrypted data-key reference; no raw PII in log/audit/error/export |
| `PRIVILEGED` | roles, assignments, approvals, clearance, sponsored grants | RLS, maker-checker, immutable events, 7-year audit lifecycle |
| `LEGAL` | holds, manifests, purge certificates | Restricted Legal/Security scope, immutable evidence, checksums/signature references |
| `STRUCTURED-CONFIG` | setting JSON value | Approved schema/version, size bound, sensitive classification; secrets prohibited |

## 7. Retention/partition/archive controls

- `audit_events` and `global_security_audit_events` partition separately by lifecycle class then UTC month. Partition creation horizon is current month + 3 months; missing partition fails deployment/readiness and cannot route to default.
- `AUD-SEC`: 12 months hot plus archive to 2 years total. `AUD-PRIV`: 24 months hot, 7 years total. `AUD-CORE`: 12 months hot, 7 years. `AUD-TXN`: 24 months hot, 7 years. `AUD-STAT`: 24 months hot, 12 years or longer rule. `AUD-OPS`: 30 days hot, maximum 90 days unless promoted.
- Legal/contract/hold longest rule wins. Mixed held partition cannot be dropped.
- Whole-partition purge requires verified archive where applicable, zero active hold/dispute/investigation and approved manifest proving every row eligible. Otherwise bounded rows/batches only.
- Identity/membership/master/RBAC/provisioning history is retained at least its mapped AUD-CORE/AUD-PRIV period after terminal state; exact privacy/legal extension remains specialist review.
- Active secrets are retained only while required; terminal verifier rows remain non-reversible and follow security evidence lifecycle. Password history remains exactly current previous five, not seven-year credential content.
- Export object expires within 7 days for download and is deleted no later than 30 days; job/audit metadata follows seven-year mapped evidence.
- `global_approval_requests` follow AUD-PRIV seven-year retention after terminal state. Blind-index rows remain for identity lifetime plus required security evidence; retired rows are inaccessible to normal lookup but cannot be deleted before rotation verification and retention approval.

## 8. Immutable proposed migration manifest

This manifest is documentation-only: identifiers and filenames are reserved implementation inputs, not files, executable DDL, seed authority or deployment approval. Applied identifiers/names may never be renamed or reused. Production correction is forward-only; destructive rollback requires separate approval and recovery evidence.

| Order/ID | Reserved proposed filename | Owner | Exact dependency/scope | Rollback class |
|---|---|---|---|---|
| CORE-MIG-001 | `core_001_extensions_and_schemas` | DBA | none; reviewed `btree_gist`, schemas, ownership boundary | guarded/manual |
| CORE-MIG-002 | `core_002_identity_and_membership_roots` | DBA+Security | MIG-001; CORE-DB-101..103 and CORE-DB-149 identity/blind-index/envelope roots; retirement-approval FK added after CORE-MIG-007 | forward corrective |
| CORE-MIG-003 | `core_003_typed_organization_hierarchy` | DBA+Architecture | MIG-002; CORE-DB-104..109 and composite tenant ancestry | forward corrective |
| CORE-MIG-004 | `core_004_rbac_and_typed_scopes` | DBA+Security | MIG-003; CORE-DB-110,126..132 and typed target FKs | forward corrective |
| CORE-MIG-005 | `core_005_authentication_lifecycles` | Security+DBA | MIG-002/004; CORE-DB-111..117, authenticated TOTP envelope, session typed FK | guarded/manual |
| CORE-MIG-006 | `core_006_provisioning_lifecycles` | DBA+Security | MIG-002/004; CORE-DB-118..125,147 including serialized admission ledger | forward corrective |
| CORE-MIG-007 | `core_007_global_approval_and_settings` | DBA+Security+Architecture | MIG-002/004; CORE-DB-148 global approval plus CORE-DB-133,134,145 setting/override boundary | forward corrective |
| CORE-MIG-008 | `core_008_tenant_and_global_audit` | DBA+Security | MIG-001..007; CORE-DB-135..143,146 and separate partitions | guarded/manual |
| CORE-MIG-009 | `core_009_named_integrity_constraints` | DBA | MIG-002..008; generated columns, checks, complete composite/typed FKs including CORE-DB-149 retirement approval | forward corrective |
| CORE-MIG-010 | `core_010_exclusions_and_workload_indexes` | DBA+Architecture | MIG-009; exact exclusions and CORE-IDX-001..039 | guarded/concurrent plan |
| CORE-MIG-011 | `core_011_rls_helpers_policies_and_grants` | Security+DBA | MIG-001..010; helpers, roles, ENABLE/FORCE, exact policies, privilege revocation | guarded/manual |
| CORE-MIG-012 | `core_012_schema_conformance_assertions` | DBA+Security+Architecture | MIG-011; catalog assertions only, no business/demo data | forward corrective |

No user, tenant, invitation, credential, setting value, audit event or bootstrap token is seeded. Stable permission/setting definitions require later RP-004/RP-005 mapping and separate controlled-seed approval.

## 9. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-27 | Created constraints, indexes, RLS, sensitivity, retention, partition and migration-order contract; validation added protected bootstrap-state controls | REVIEW-READY; SPECIALIST CONFORMANCE PENDING |
| 1.1.0 | 2026-07-27 | Applied DEC-048..056 exact typed FKs, generated exclusions, workload indexes, fail-closed RLS/roles, PII/TOTP protection, invitation admission, split setting/audit and immutable migration manifest | DESK-CONFORMANCE PASS; FORMAL SPECIALIST SIGN-OFF PENDING |
| 1.2.0 | 2026-07-28 | Targeted conformance remediation: aligned exact status vocabularies/index predicates, added complete FK/non-FK register, setting override control and provisioning PII envelope metadata | STRUCTURAL/SEMANTIC VALIDATION CLEAN; FORMAL SPECIALIST SIGN-OFF PENDING |
| 1.3.0 | 2026-07-28 | Applied DEC-057..060 engineering-feasibility remediation: complete code classification, literal FK expansion, global approval evidence, dual-key blind-index rotation and integration-boundary references | STRUCTURAL/SEMANTIC VALIDATION CLEAN; FORMAL SPECIALIST SIGN-OFF PENDING |
