# RP-003 Core Physical Data Dictionary Plan / Core Physical Data Dictionary পরিকল্পনা

| Field | Value |
|---|---|
| Plan ID | BRG-RP-003-PLAN |
| Version | 1.3.0 |
| Status | ENGINEERING-FEASIBILITY REMEDIATION COMPLETE — structural/semantic validation clean; formal specialist sign-off pending |
| Date | 2026-07-27 |
| Authority | Project Owner accepted RP-002 v1.2 desk-conformance result; formal specialist sign-off remains pending |
| Scope | Documentation planning only |
| Implementation authority | NOT GRANTED |
| Required execution approval | Project Owner/User after atomic database-design decisions and plan review |
| Required artifact approval | DBA + Security + Architecture |

## 1. Objective / উদ্দেশ্য

RP-002 v1.2-এর approved/corrected Core requirements, workflows, permissions, UI states এবং security controls-কে একটি reviewable physical PostgreSQL data-dictionary package-এ রূপান্তরের পরিকল্পনা করা। এই plan কোনো table, column, type, constraint, index, RLS policy, migration বা seed নিজে approve/implement করে না।

## 2. Authoritative inputs

- [Decision Register](../specifications/00_Governance/Decision_Register.md)
- [Database Standards](../specifications/03_Database/Database_Standards.md)
- [Core Functional Requirements](../specifications/06_Modules/MOD-001_Core/Functional_Requirements.md)
- [Requirement Traceability Catalogue](../specifications/06_Modules/MOD-001_Core/Requirement_Traceability_Catalog.md)
- [Core Business Rules and Workflows](../specifications/06_Modules/MOD-001_Core/Business_Rules_Workflows.md)
- [Core Role/Permission Matrix](../specifications/06_Modules/MOD-001_Core/Role_Permission_Matrix.md)
- [Core Logical Database Specification](../specifications/06_Modules/MOD-001_Core/Database_Specification.md)
- [Security Baseline](../specifications/10_Security/Security_Baseline.md)
- [Bootstrap Readiness Review](BOOTSTRAP_READINESS_GATE_REVIEW_Bilingual.md)

Authority order: approved decisions and RP-002 atomic contracts → Database Standards → RP-003 approved physical dictionary → later RP-004/RP-005 mappings. A logical summary, framework convention or example cannot silently define a physical contract.

## 3. Explicit boundaries

### Included in RP-003 planning

- Platform-global canonical identity and tenant membership separation.
- Tenant/Company/Factory/Unit/Floor/Line/Department physical hierarchy.
- User organization/role assignments and effective periods.
- Password verifier metadata boundary, reset, authenticator, recovery and session state storage.
- Routine invitation, dispatch evidence, escalation clearance, reconciliation and sponsored successor grants.
- Roles, permissions, classified access requests, emergency access and recertification.
- Controlled settings/version/effective-period storage.
- Audit events, export evidence, legal hold, purge request/certificate and DEC-023 lifecycle classes.
- Composite tenant isolation, RLS, concurrency/version, indexes, retention and migration ordering.

### Excluded

- Laravel migrations, models, seeders or SQL execution.
- OpenAPI schemas/operations; these belong to RP-004.
- Executable database/API/security tests; these belong to RP-005.
- Line-to-Floor operational association; first affected Production/Planning module owns it.
- Buyer assignment/scope; MOD-002 owns it under DEC-026.
- HR/SCIM/SSO adapter implementation.
- Production sizing, RTO/RPO, backup or monitoring decisions under OPEN-POL-008/009.
- Business-module and transaction tables outside Foundation/Core.

## 4. Required RP-003 deliverables

| Deliverable | Required content | Completion evidence |
|---|---|---|
| RP003-D01 Physical dictionary | One section per approved physical table and every exact column | No implicit type/default/nullability/referential action |
| RP003-D02 Relationship/constraint catalogue | PK, FK, composite tenant FK, unique, check, exclusion and referential action | Named constraints; cross-tenant/circular/overlap cases traced |
| RP003-D03 Index/query catalogue | Named index, column order, uniqueness, predicate/include where approved, query/API rationale and expected cardinality | Every index has a use case; every critical query has an index decision |
| RP003-D04 RLS matrix | Table, tenant applicability, FORCE RLS, `USING`, `WITH CHECK`, context source and system-job behavior | Missing/wrong tenant cases fail closed; runtime role cannot bypass RLS |
| RP003-D05 Sensitivity/secret matrix | Classification, encryption/hash/reference/masking, audit snapshot/redaction rule | Password/token/MFA/PII leakage boundary explicit |
| RP003-D06 Lifecycle/retention matrix | Status set, effective interval, deactivation/revoke/supersede, DEC-023 class, hot/archive/purge/hold rule | No hard-delete or purge default by assumption |
| RP003-D07 Volume/partition plan | Initial volume, annual growth, hot size, partition/archive trigger and BIGINT exception evidence | Each high-volume table has quantified planning assumption and owner |
| RP003-D08 Migration/seed sequence | Proposed migration name/order, dependencies, forward/rollback boundary and controlled reference seed ownership | No migration authored; dependency graph reviewable |
| RP003-D09 DB traceability matrix | Physical table/column/constraint/RLS/index → FR/NFR/rule/error/permission/acceptance topic | Zero orphan physical object and zero unmapped critical requirement |
| RP003-D10 Review record | DBA, Security and Architecture findings/resolution/sign-off | Named role, date, version, scope and residual risk |

## 5. Mandatory per-table dictionary template

Each physical table section must include:

1. Stable `CORE-DB-*` physical ID, table name, purpose and owning bounded context.
2. Tenant/global boundary and RLS applicability.
3. Estimated initial rows, annual growth, read/write pattern and retention class.
4. Every column: name, PostgreSQL type, length/precision/scale, nullable, default, generation/normalization owner, sensitivity and source requirement.
5. Primary key strategy and UUIDv7/BIGINT/composite justification.
6. Every FK with exact columns, referenced unique key and `ON UPDATE`/`ON DELETE` action.
7. Named unique/check/exclusion constraints and protected business invariant.
8. Named indexes with ordered columns, predicate/include and query/cardinality rationale.
9. RLS `USING`/`WITH CHECK` intent, context source and privileged/system-job behavior.
10. Lifecycle state set, allowed database-level invariants, version/concurrency and immutable-history rule.
11. Encryption/hash/masking/redaction and prohibited audit/log content.
12. Retention/archive/legal-hold/purge rule.
13. Proposed migration order and reference-seed policy.
14. FR/NFR/rule/error/permission/acceptance-topic mappings.
15. DBA/Security/Architecture review state.

Terms such as `etc.`, framework default, reasonable type, normal index or later decision are prohibited in the review-ready dictionary.

## 6. Work-package sequence

| Work package | Scope | Entry condition | Exit condition |
|---|---|---|---|
| RP003-WP01 | Authority inventory and atomic DB decision closure | This plan accepted | Required DB decisions explicitly approved; no hidden model choice |
| RP003-WP02 | Global identity, tenant membership, credentials, MFA/reset/session | WP01 decisions approved | Identity uniqueness, secret boundaries, lifecycle and RLS review-ready |
| RP003-WP03 | Organization hierarchy and assignments | WP01 decisions approved | Composite parent isolation, sibling Floor/Line/Department and effective intervals explicit |
| RP003-WP04 | Provisioning, invitation, clearance, reconciliation and sponsored grants | WP02/03 draft boundaries stable | Immutable predecessor/successor, rate/escalation and source idempotency explicit |
| RP003-WP05 | Roles, permissions, access approval, emergency and recertification | WP02/03 boundaries stable | Grantable scope, maker-checker and expiry constraints explicit |
| RP003-WP06 | Settings and audit governance | WP01 decisions approved | Versioned settings, append-only audit, hold/purge/retention physical rules explicit |
| RP003-WP07 | Cross-cutting constraints, indexes, RLS, sensitivity, volume and migration order | WP02..06 drafted | Cross-table catalogue and traceability zero-gap candidate |
| RP003-WP08 | Automated structural validation and specialist review | WP02..07 review-ready | Validation clean; DBA/Security/Architecture findings resolved and signed |
| RP003-WP09 | RP-003 gate recommendation | WP08 complete | Project Owner receives PASS/FAIL evidence; no implementation implied |

Work packages may be drafted in parallel only after shared atomic decisions are approved; cross-cutting merge and review remain sequential.

## 7. Atomic database-decision queue

No option below is selected by this plan. Each topic requires A/B/C comparison, impact and explicit approval before affected dictionary execution.

| Order | Decision ID | Atomic decision | Blocks |
|---:|---|---|---|
| 1 | RP003-SUB-001 | Canonical identity and tenant-membership physical separation/table boundary | WP02, WP04, WP05 and RLS model |
| 2 | RP003-SUB-002 | Organization storage: typed tables versus generalized node model | WP03 and downstream scope FKs |
| 3 | RP003-SUB-003 | Organization-assignment scope storage: typed nullable FKs versus normalized scope target | WP03, WP05 and RLS/index strategy |
| 4 | RP003-SUB-004 | Controlled-code storage: database enum, check constraint or reference table | Every lifecycle table and migrations |
| 5 | RP003-SUB-005 | Effective-period overlap enforcement strategy | Assignments, sponsored grants and settings |
| 6 | RP003-SUB-006 | PostgreSQL RLS runtime tenant-context mechanism and system-job boundary | Every tenant-scoped table |
| 7 | RP003-SUB-007 | Authentication secret/factor/reset/session physical separation and verifier metadata | WP02 and Security review |
| 8 | RP003-SUB-008 | Invitation/provisioning/reconciliation/clearance/successor-grant table decomposition | WP04 and idempotency/retention |
| 9 | RP003-SUB-009 | Audit event key, partition and legal-hold/purge physical strategy | WP06/07 and DEC-023 evidence |
| 10 | RP003-SUB-010 | Typed setting-value storage strategy | WP06 and later API schema |

First required decision: `RP003-SUB-001`. Selecting later table/column detail before this decision risks identity/tenant/RLS redesign.

## 8. Validation plan

Planning and later dictionary validation must prove:

- Unique physical `CORE-DB-*` identifiers and table/constraint/index/policy names.
- Every current `CORE-FR-101..231`, applicable `CORE-NFR-101..148`, rule and stable error has a physical mapping or explicit non-persistence disposition.
- Every tenant-scoped parent exposes the exact composite unique key required by child composite FK.
- No cross-tenant FK path, global-identity authorization inference or Line-to-Floor Core association.
- All state/effective-period/uniqueness invariants have an application-only versus database-enforced decision.
- RLS is enabled/forced where applicable and runtime roles cannot own/bypass protected tables.
- Every index maps to a known read/write/query pattern; duplicate/redundant indexes are identified.
- Secret/verifier/PII/audit redaction boundaries match DEC-021/022/023/029/032/036.
- Retention/hold/purge precedence is explicit and destructive migration/seed authority is absent.
- Markdown links, tables, IDs and traceability references are structurally clean.

## 9. Review and approval gates

| Gate | Reviewer | Required evidence | Authority created |
|---|---|---|---|
| Plan acceptance | Project Owner/User | Scope, sequence, decision queue and exclusions | Permission to present atomic decision options only |
| Design decision approval | Project Owner/User plus affected specialist | Options/impact/recommendation | Authority to apply selected choice to RP-003 draft only |
| Dictionary conformance | DBA + Security + Architecture | Complete D01..D10 and resolved findings | RP-003 artifact acceptance candidate |
| RP-003 gate acceptance | Project Owner/User | Named specialist sign-off and validation report | Permission to plan RP-004; no coding authority |

Project Owner desk acceptance cannot be recorded as DBA/Security/Architecture sign-off. Agent review may produce a conformance candidate, never a fabricated named approval.

## 10. Stop conditions

Stop and request direction when:

- an atomic database decision lacks explicit approval;
- a physical choice would change DEC-029 canonical identity or DEC-030 hierarchy;
- a required physical invariant cannot be expressed consistently across application, constraint and RLS boundaries;
- RP-003 scope expands into buyer, HR integration, production association, OpenAPI or implementation;
- specialist review finds an unresolved high/critical security or integrity risk.

## 11. Immediate next action

RP-003 v1.3 engineering-feasibility remediation DEC-057..060 অনুযায়ী complete। Prior technical blocker এবং latest engineering findings-এর disposition:

| Check | Result |
|---|---|
| Typed session/recertification references | PASS — DEC-048 |
| Generated scope/range and exact GiST exclusions | PASS — DEC-049 |
| Explicit workload-derived indexes | PASS — DEC-050/058/059; CORE-IDX-001..039 |
| Fail-closed context, exact RLS policies/roles and split audit | PASS — DEC-051 |
| Identity normalization, blind indexes and PII envelope | PASS — DEC-052 |
| Authenticated TOTP envelope and rotation metadata | PASS — DEC-053 |
| Serialized exact rolling-24-hour invitation admission | PASS — DEC-054; CORE-DB-147 |
| Separate global/tenant settings | PASS — DEC-055; CORE-DB-134/145 |
| Immutable ordered migration manifest | PASS — DEC-056; CORE-MIG-001..012 |
| Web-session composite target tuple | REMEDIATED — exact `(tenant_membership_id,id)` unique target; tenant ownership remains separately composite-enforced |
| Complete technical-code classification | REMEDIATED — DEC-057 ENUM/CATALOGUE/STANDARD matrix and named enforcement |
| Global privileged approval | REMEDIATED — DEC-058; CORE-DB-148 and enforceable global-setting approval FK |
| Blind-index dual-key rotation | REMEDIATED — DEC-059; CORE-DB-149 active/previous version rows and governed retirement |
| Laravel/PostgreSQL RLS integration | REMEDIATED AS DOCUMENTATION CONTRACT — DEC-060; transaction-local request/job boundaries; implementation/testing pending |

Next permitted action is validation rerun followed by named DBA, Security, Architecture and affected Backend/Product review/sign-off of the controlled v1.3 package. Engineering desk remediation is not formal specialist approval and does not authorize RP-004 execution, code, migration, DDL, seed or implementation.

## 12. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-27 | Created documentation-only RP-003 planning package after Project Owner accepted RP-002 v1.2 desk-conformance result | PLANNING AUTHORIZED; EXECUTION NOT AUTHORIZED |
| 1.1.0 | 2026-07-27 | Recorded DEC-038..047 synchronization and validation-complete 44-table physical dictionary/control/traceability execution | CONTENT COMPLETE; SPECIALIST CONFORMANCE PENDING |
| 1.2.0 | 2026-07-27 | Synchronized DEC-048..056 and executed RP-003 v1.1 documentation-only technical remediation with 47-table inventory and exact control records | DESK-CONFORMANCE CANDIDATE; FORMAL SPECIALIST SIGN-OFF PENDING |
| 1.3.0 | 2026-07-28 | Synchronized DEC-057..060 and applied ENG-H01..H06 documentation-only engineering-feasibility remediation with 49-table inventory and Laravel/RLS contract | STRUCTURAL/SEMANTIC VALIDATION CLEAN; FORMAL SPECIALIST SIGN-OFF PENDING |
