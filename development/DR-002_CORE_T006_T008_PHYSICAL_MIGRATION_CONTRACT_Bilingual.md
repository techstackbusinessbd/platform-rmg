# Document ID: DR-002 — Core T006..T008 Physical Migration Contract

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | DR-002 |
| Version | 1.2.0 |
| Date/timezone | 2026-07-30, Asia/Dhaka |
| Authority | DEC-061 / DR-001 |
| Status | IMPLEMENTATION-READY DOCUMENTATION CONTRACT — RUNTIME EXECUTION CONDITIONAL |
| Scope | RP006-T006, T007 and T008 physical database tranche |

## 1. Purpose

`CORE-MIG-001..012`-কে gate-preserving Laravel/PostgreSQL implementation sequence-এ রূপান্তর করা। এই document exact files, owned objects, prerequisites, rollback, test and evidence contract নির্ধারণ করে; এটি migration file/DDL/database role তৈরি বা execute করে না।

## 2. Corrected task boundary

| Task | Exact migration range | Purpose | Gate |
|---|---|---|---|
| RP006-T006 | CORE-MIG-001..008 | extension/schema plus base identity, organization, RBAC, auth, provisioning, settings and audit objects | Backend + DBA precheck; no constraints/index/RLS gate bypass |
| RP006-T007 | CORE-MIG-009..010 | named integrity, generated scope/range, exclusion constraints and CORE-IDX-001..039 | DBA + Architecture evidence |
| RP006-T008 | CORE-MIG-011..012 | roles/grants, fail-closed helpers, ENABLE/FORCE RLS, policies and schema-conformance assertions | DBA + Security + Architecture evidence |

Only files for the currently authorized task may exist in the implementation branch. This prevents `php artisan migrate` from silently executing a later gate.

## 3. Exact Laravel migration filenames

| ID | Exact target under `backend/database/migrations/` | Owned object boundary |
|---|---|---|
| CORE-MIG-001 | `2026_07_30_000001_core_001_extensions_and_schemas.php` | approved PostgreSQL extensions, application schemas and migration-only ownership prerequisites |
| CORE-MIG-002 | `2026_07_30_000002_core_002_identity_and_membership_roots.php` | CORE-DB-101..103, CORE-DB-144 and CORE-DB-149 roots; retirement FK deferred to MIG-009 |
| CORE-MIG-003 | `2026_07_30_000003_core_003_typed_organization_hierarchy.php` | CORE-DB-104..109 typed organization hierarchy |
| CORE-MIG-004 | `2026_07_30_000004_core_004_rbac_and_typed_scopes.php` | CORE-DB-110 and CORE-DB-126..132; global permission catalogue table only, no permission seed |
| CORE-MIG-005 | `2026_07_30_000005_core_005_authentication_lifecycles.php` | CORE-DB-111..117 authentication/session objects |
| CORE-MIG-006 | `2026_07_30_000006_core_006_provisioning_lifecycles.php` | CORE-DB-118..125 and CORE-DB-147 provisioning/admission objects |
| CORE-MIG-007 | `2026_07_30_000007_core_007_global_approval_and_settings.php` | CORE-DB-133,134,145,148 global approval/settings boundary |
| CORE-MIG-008 | `2026_07_30_000008_core_008_tenant_and_global_audit.php` | CORE-DB-135..143 and CORE-DB-146 audit/hold/archive/purge/job objects and partition parents |
| CORE-MIG-009 | `2026_07_30_000009_core_009_named_integrity_constraints.php` | all named checks/composite/typed FKs, generated scope/range values and deferred closure |
| CORE-MIG-010 | `2026_07_30_000010_core_010_exclusions_and_workload_indexes.php` | exact exclusion families and CORE-IDX-001..039 |
| CORE-MIG-011 | `2026_07_30_000011_core_011_rls_helpers_policies_and_grants.php` | database roles, privilege revocation, trusted context helpers and literal RLS policies |
| CORE-MIG-012 | `2026_07_30_000012_core_012_schema_conformance_assertions.php` | fail-fast PostgreSQL catalogue assertions; no business/reference/demo data |

Laravel migrations use anonymous classes and may use `Schema` only where it exactly represents the approved PostgreSQL contract. PostgreSQL-specific generated columns, ranges, exclusion constraints, partitions, RLS, grants and catalogue assertions use reviewed parameter-free SQL statements inside the migration; no runtime/user input enters DDL.

DEC-068 exact schema disposition: Core application tables are schema-qualified in `public`; trusted context functions use `app_context`. MIG-001 creates `btree_gist` and `app_context` prerequisites only. Roles, grants, ownership hardening, helper functions and RLS remain exclusively in MIG-011.

## 4. Column and constraint authority

- Column/type/nullability/default/sensitivity/retention authority: `Physical_Data_Dictionary.md` v1.3.0.
- Code/check/FK/index/RLS/role/partition authority: `Physical_DB_Control_Catalog.md` v1.3.0.
- Object-to-requirement/test authority: `Physical_DB_Traceability.md` v1.3.0 and RP-005 exact-case addendum.
- If Laravel/PostgreSQL feasibility requires changing any name/type/constraint, implementation stops and creates a controlled delta; migration code never silently resolves it.
- No migration inserts permission, tenant, user, bootstrap account, role, setting, sample or business data.
- DEC-062 gate applies before authoring every listed migration: the exact per-table column manifest must separate required approved columns from any proposed additional column. No out-of-contract column may enter the migration without the System Owner's explicit approval against that table and column list.

## 5. Transaction and lock contract

1. MIG-001..009, MIG-011 and MIG-012 run transactionally where PostgreSQL permits.
2. MIG-010 index operations requiring `CONCURRENTLY` are split into an explicitly non-transactional Laravel migration path; development/test may use regular creation only when the evidence records the difference and production plan remains concurrent.
3. `lock_timeout`, `statement_timeout` and expected lock level are captured per migration run; timeout fails the deployment without retry loops that hide blocking.
4. Partition parents exist before policies/index templates; future partitions are created only by controlled jobs/migrations and receive required indexes/policies.
5. Application containers remain stopped or compatibility-gated during incompatible schema transitions.

## 6. Rollback and recovery

| Range | Development/test rollback | Production treatment |
|---|---|---|
| MIG-001 | remove only unused project-owned schema objects; extension removal guarded/manual | forward fix or restore; never remove a shared extension by assumption |
| MIG-002..008 | reverse dependency order only on empty/synthetic environment | forward corrective migration; destructive rollback requires backup/restore decision |
| MIG-009..010 | drop only exact named constraints/indexes after dependency check | forward replacement; concurrent index remediation where applicable |
| MIG-011 | revoke grants/drop policies/helpers in exact reverse order while application stopped | emergency security rollback plus restore/forward fix evidence |
| MIG-012 | assertion migration has no business-state rollback | replace/fix failing schema; never suppress assertion |

Before any destructive `down()`, the migration verifies environment classification and absence of non-synthetic protected data. Production `down()` may throw a controlled irreversible exception instead of discarding history.

## 7. Required test/evidence matrix

| Gate | Required evidence |
|---|---|
| T006-G1 | clean PostgreSQL 18.4 apply of MIG-001..008; exact table/column/type/nullability/default inventory |
| T006-G2 | reverse-to-zero on isolated synthetic database and second clean re-apply |
| T006-G3 | no seed/default administrator/reference data; secret/PII scan clean |
| T007-G1 | every named FK/check/exclusion/index exists once and matches catalogue |
| T007-G2 | positive/negative composite-tenant FK, status, overlap and concurrency cases |
| T008-G1 | runtime roles are non-owner, `NOBYPASSRLS`, least privilege; schema owner has no application credential |
| T008-G2 | missing/malformed/wrong-tenant context fails closed for SELECT/INSERT/UPDATE/DELETE |
| T008-G3 | pool reuse cannot retain tenant/actor/correlation context |
| T008-G4 | MIG-012 catalogue assertions pass and fail predictably against deliberate isolated drift |

Each run records Git commit, controlled-manifest hash, container/image digest, PostgreSQL version, command, start/end, exit code, schema fingerprint, row count, sanitized logs and cleanup result.

## 8. Security impact

- Global identity/auth/approval/audit objects are reachable only through their restricted service/database role boundary.
- Tenant tables enable and force RLS; application filtering is defense-in-depth, not tenant authority.
- PII uses approved envelope/blind-index contracts; secret verifiers never appear in logs, errors, audit or fixtures.
- Migration executor credential is deployment-only and absent from application runtime configuration.

## 9. Acceptance criteria

- [ ] Exact 12 filenames and non-reused IDs are preserved.
- [ ] T006/T007/T008 files are introduced only at their own gate.
- [ ] 49/49 CORE-DB and 39/39 CORE-IDX objects/controls resolve without undocumented object.
- [ ] Apply, rollback/reapply, constraint, RLS, pool-reuse and drift assertions produce sanitized evidence.
- [ ] No default credential, account, role assignment, permission seed or business data is created.
- [ ] Any residual change is recorded as a reviewed documentation delta before code.
- [ ] Each table's exact column manifest is presented to the System Owner; every out-of-contract additional column has explicit table-and-column approval before migration completion.

## 10. Current gate

DR-002 documentation contract and AI/owner technical precheck are complete with `PASS-WITH-RISK`; see [DR002-EV-001](evidence/DR002_CORE_T006_T008_ACCOUNTABLE_READINESS_EVIDENCE_2026-07-30_Bilingual.md). Recoverable baseline checkpoint `e4ba21bc8c6f37c45e1954967d5160b8cbb3f1c6` is complete. Runtime authoring is now blocked only on exact MIG-001 application-schema/ownership disposition and recorded DBA/Security/Architecture accountable treatment; execution additionally requires PostgreSQL evidence. Same-person/AI evidence is not independent review.

DEC-062 first table gate: [COL-APP-001 CORE-MIG-002 Exact Column Approval](COL-APP-001_CORE_MIG002_EXACT_COLUMN_APPROVAL_Bilingual.md) — DEC-063 System Owner exact column approval complete; additional columns NONE. Runtime gates remain unchanged.

DEC-062 second table gate: [COL-APP-002 CORE-MIG-003 Exact Column Approval](COL-APP-002_CORE_MIG003_EXACT_COLUMN_APPROVAL_Bilingual.md) — DEC-064 System Owner exact column approval complete; additional columns NONE. Runtime gates remain unchanged.

DEC-062 third table gate: [COL-APP-003 CORE-MIG-004 Exact Column Approval](COL-APP-003_CORE_MIG004_EXACT_COLUMN_APPROVAL_Bilingual.md) — DEC-065 System Owner exact column approval complete; additional columns NONE. Runtime gates remain unchanged.

DEC-062 fourth table gate: [COL-APP-004 CORE-MIG-005 Exact Column Approval](COL-APP-004_CORE_MIG005_EXACT_COLUMN_APPROVAL_Bilingual.md) — DEC-066 approved; additional columns NONE.

DEC-062 compact batch gate: [COL-APP-005 CORE-MIG-006..008 Batch Exact Column Approval](COL-APP-005_CORE_MIG006_008_BATCH_COLUMN_APPROVAL_Bilingual.md) — DEC-067 approved for 23 tables; additional columns NONE. All 49 Core table column manifests are now owner-approved; runtime gates remain.

## 11. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Corrected T006/T007/T008 gate overlap and defined exact physical migration contract | REVIEW-READY |
| 1.1.0 | 2026-07-30 | Linked semantic validation/accountable precheck and retained runtime conditions | PASS-WITH-RISK; RUNTIME CONDITIONAL |
| 1.2.0 | 2026-07-30 | Applied DEC-062 exact additional-column owner-approval gate to Core migrations | OWNER-APPROVED DATABASE GOVERNANCE |
