# RP-004 Core Machine-Readable OpenAPI Plan / Core Machine-Readable OpenAPI পরিকল্পনা

| Field | Value |
|---|---|
| Plan ID | BRG-RP-004-PLAN |
| Version | 1.7.0 |
| Date | 2026-07-28 |
| Status | CONDITIONAL ACCOUNTABLE MULTIDISCIPLINARY REVIEW COMPLETE — PASS-WITH-RISK; IMPLEMENTATION NOT GRANTED |
| Authority | Project Owner Abdul Khaled accepted RP-003 GE-001 conditional documentation gate as PASS-WITH-RISK and authorized RP-004 planning only |
| Scope | Planning and review-gate definition only |
| Implementation authority | NOT GRANTED |
| OpenAPI authoring authority | NOT GRANTED |
| Plan approval | Project Owner Abdul Khaled; approved 2026-07-28, Asia/Dhaka |
| Required execution approval | Separate Project Owner/User approval of each atomic API decision before affected documentation execution |
| Required artifact review | Backend + Security + Architecture + Product/Business + QA |

## 1. Objective / উদ্দেশ্য

RP-002 atomic Core requirements/workflows/permissions/errors এবং RP-003 accepted physical contracts-কে একটি future machine-readable OpenAPI 3.x contract-এ রূপান্তরের controlled planning package তৈরি করা। এই plan operation scope, authority order, deliverables, work packages, decisions, validation এবং review gates নির্ধারণ করে। এটি কোনো OpenAPI YAML/JSON, endpoint implementation, controller, request class, resource, route, code, SQL, migration, seed, test বা infrastructure তৈরি/অনুমোদন করে না।

## 2. Authoritative inputs

- [Decision Register](../specifications/00_Governance/Decision_Register.md)
- [API Standards](../specifications/04_API/API_Standards.md)
- [System Architecture](../specifications/02_Architecture/System_Architecture.md)
- [Security Baseline](../specifications/10_Security/Security_Baseline.md)
- [Core Functional Requirements](../specifications/06_Modules/MOD-001_Core/Functional_Requirements.md)
- [Core Business Rules and Workflows](../specifications/06_Modules/MOD-001_Core/Business_Rules_Workflows.md)
- [Core Role/Permission Matrix](../specifications/06_Modules/MOD-001_Core/Role_Permission_Matrix.md)
- [Core Requirement Traceability Catalogue](../specifications/06_Modules/MOD-001_Core/Requirement_Traceability_Catalog.md)
- [Core API Alignment Draft](../specifications/06_Modules/MOD-001_Core/API_Specification.md)
- [Physical Data Dictionary](../specifications/06_Modules/MOD-001_Core/Physical_Data_Dictionary.md)
- [Physical DB Control Catalogue](../specifications/06_Modules/MOD-001_Core/Physical_DB_Control_Catalog.md)
- [Physical DB Traceability](../specifications/06_Modules/MOD-001_Core/Physical_DB_Traceability.md)
- [Laravel/PostgreSQL RLS Integration Contract](RP-003_LARAVEL_RLS_INTEGRATION_CONTRACT_Bilingual.md)
- [RP-003 Specialist Review Evidence Pack](RP-003_SPECIALIST_REVIEW_EVIDENCE_PACK_Bilingual.md)
- [Bootstrap Readiness Review](BOOTSTRAP_READINESS_GATE_REVIEW_Bilingual.md)

Authority order:

> Approved decisions → RP-002 atomic requirements/workflows/permissions/errors → RP-003 physical/security contracts → API Standards → approved RP-004 machine-readable OpenAPI → RP-005 executable cases/RTM → implementation.

Markdown examples, framework conventions, UI assumptions or database columns cannot silently create an API operation or public field.

## 3. Entry-state assessment

| Input area | Current state | RP-004 consequence |
|---|---|---|
| Atomic requirement authority | `CORE-FR-101..231`, `CORE-NFR-101..148` available | Every operation/schema/control requires exact atomic mappings |
| Stable Core errors | `CORE-ERR-001..036` available | Error responses must map exact meanings without inventing codes |
| Permission/scope authority | Atomic permission catalogue and typed organization scope available | Every protected operation requires permission and server-derived scope mapping |
| Physical DB authority | RP-003 49-table package conditionally accepted PASS-WITH-RISK | API must not bypass lifecycle, RLS, approval, secret or concurrency contracts |
| Current Core API draft | Three draft web-auth operations; explicit missing-operation list | Alignment aid only; not authoritative or complete |
| Machine-readable OpenAPI | Absent | RP-004 execution deliverable; not created by this plan |
| Executable API cases/atomic RTM | Absent | RP-005 deliverable; RP-004 must expose deterministic test topics/mappings |

## 4. Planning scope

### Included

- Foundation/Core operation inventory and explicit excluded-operation register.
- First-party web authentication/session, invitation/provisioning, membership, typed organization, RBAC/access-governance, settings and audit/export contract planning.
- Operation-level permission, organization scope, maker-checker, tenant context, audit, rate-limit, idempotency and optimistic-concurrency metadata.
- Request/response/error/pagination/filter/sort schemas and field-exposure classification.
- Stable `CORE-API-*` ID and `operationId` governance.
- Atomic FR/NFR/rule/error/permission/physical-object/test-topic traceability.
- Lint, reference, coverage, security and breaking-change validation planning.
- Named specialist review, finding resolution and Project Owner gate calculation.

### Excluded

- OpenAPI YAML/JSON or generated documentation.
- Laravel routes, controllers, middleware, policies, requests, resources or services.
- SQL, migrations, models, seeders, factories or database execution.
- Executable tests, mocks, fixtures, CI pipelines or code generation.
- Buyer scope before MOD-002, Line-to-Floor production association, HR/SCIM adapter or unapproved OAuth2 integration.
- Production URLs, credentials, certificates, CORS origins, infrastructure, RTO/RPO, monitoring or deployment configuration.
- Business-module operations outside Foundation/Core.

## 5. Required future RP-004 deliverables

| Deliverable | Required content | Acceptance evidence |
|---|---|---|
| RP004-D01 Operation inventory | One row per candidate operation: stable ID, method/path intent, actor, requirement, lifecycle command/query and inclusion status | No anonymous, duplicate or orphan operation; exclusions have authority/rationale |
| RP004-D02 OpenAPI document | Future machine-readable OpenAPI 3.x contract with version/info/servers/security/tags/paths/components | Parser and agreed linter clean; no unresolved reference |
| RP004-D03 Schema catalogue | Request, response, identifier, status, error, pagination, filter and concurrency schemas | Required/nullable/readOnly/writeOnly/format/enum rules explicit |
| RP004-D04 Security matrix | Authentication channel, permission, tenant/scope resolution, maker-checker, step-up and sensitive-field exposure per operation | Unauthenticated/unauthorized/wrong-scope cases deterministic and fail closed |
| RP004-D05 Behavior matrix | Validation, idempotency, optimistic concurrency, rate limit, pagination/filter/sort, caching and command semantics | Each applicable concern has exact operation-level value or N/A rationale |
| RP004-D06 Error catalogue mapping | HTTP status, stable `CORE-ERR-*`, safe message, field errors and retry/conflict metadata | No undocumented error; secret/PII-safe response examples |
| RP004-D07 Audit/telemetry map | Audit action/result, actor/tenant/scope/correlation provenance and prohibited payload fields | Every security/business mutation and sensitive read has deterministic audit intent |
| RP004-D08 Physical-contract map | Operation/schema field → RP-003 table/column/control or explicit non-persistence boundary | No API field bypasses RLS, approval, lifecycle, sensitivity or retention authority |
| RP004-D09 Atomic traceability | Operation/schema/error/security rule → FR/NFR/rule/permission/acceptance topic and future RP-005 case topic | Zero unmapped in-scope atomic requirement and zero orphan public contract |
| RP004-D10 Review evidence | Backend/Security/Architecture/Product/QA findings, resolution, versions/hashes and recommendation | Named accountable review; no AI-fabricated approval |

## 6. Mandatory per-operation planning record

Every future operation must define:

1. Stable `CORE-API-*` ID and unique `operationId`.
2. Exact HTTP method/path, bounded-context tag and command/query purpose.
3. Atomic FR/NFR/rule/workflow/error/permission authority.
4. Actor and approved authentication channel.
5. Server-derived tenant and organization-scope rule; request scope is never authorization evidence.
6. Request path/query/header/body schema with required/nullability/format/length/enum rules.
7. Success status/envelope/schema and safe field-exposure classification.
8. Exact error statuses and `CORE-ERR-*` mappings.
9. Permission, maker-checker, step-up/MFA and separation-of-duty requirements.
10. Idempotency, optimistic concurrency and replay behavior or justified N/A.
11. Pagination/filter/sort allowlists and maximums or justified N/A.
12. Rate-limit class and retry semantics.
13. Audit event/action/result/correlation content and secret/PII exclusions.
14. RP-003 table/control dependencies without exposing storage internals as public authority.
15. Acceptance topics and required positive/negative/security/concurrency cases for RP-005.

Terms such as `standard validation`, `normal error`, `admin access`, `as needed`, `etc.` or framework default are prohibited in a review-ready operation record.

## 7. Work-package sequence

| Work package | Scope | Entry condition | Exit condition |
|---|---|---|---|
| RP004-WP01 | Authority inventory, legacy-draft disposition and atomic decision closure | Plan accepted | In-scope atomic sources and required API decisions approved |
| RP004-WP02 | Common OpenAPI structure/components and contract conventions | WP01 decisions approved | Shared identifiers, envelopes, errors, pagination, concurrency and security schemes review-ready |
| RP004-WP03 | Authentication, session, bootstrap/invitation and provisioning contracts | WP02 stable | Channel, secret, admission, recovery and lifecycle boundaries explicit |
| RP004-WP04 | Tenant, membership and typed organization contracts | WP02 stable | Server-derived scope and hierarchy operations explicit without buyer/production expansion |
| RP004-WP05 | Role, permission, assignment, access-request, emergency and recertification contracts | WP02/04 stable | Permission/scope/maker-checker/expiry semantics explicit |
| RP004-WP06 | Setting and audit/export contracts | WP02/05 stable | Global/tenant approval, sensitivity, export and retention boundaries explicit |
| RP004-WP07 | Cross-cutting security, error, audit, idempotency and physical/atomic traceability merge | WP03..06 drafted | Zero-gap conformance candidate |
| RP004-WP08 | Parser/lint/structural validation and named specialist review | WP07 complete | Validation clean; findings resolved or treatment-approved |
| RP004-WP09 | RP-004 gate recommendation | WP08 complete | Project Owner receives evidence; RP-005 planning only may be considered |

## 8. Atomic API-decision queue

This plan selects no new option. Each decision requires options, impact, recommendation and explicit approval before affected OpenAPI authoring.

| Order | Decision ID | Decision required | Blocks |
|---:|---|---|---|
| 1 | RP004-DEC-001 | Exact Core operation inventory and explicit exclusions, including protected CLI versus API boundaries | **OPTION B APPROVED** — staged inventory plus final reconciliation/freeze |
| 2 | RP004-DEC-002 | OpenAPI dialect/version, document layout and stable `CORE-API-*`/`operationId` naming | WP02 and validation tooling |
| 3 | RP004-DEC-003 | Web/mobile/external authentication security-scheme representation and CSRF/session semantics | WP02/03 |
| 4 | RP004-DEC-004 | Tenant/context selection contract, authorized context switch and response projection | WP03..06 security boundary |
| 5 | RP004-DEC-005 | Command idempotency key, replay window and stored-result/conflict behavior | Mutating operations and RP-005 concurrency cases |
| 6 | RP004-DEC-006 | Optimistic-concurrency representation and stale-write response contract | Mutable lifecycle resources |
| 7 | RP004-DEC-007 | Pagination, filtering, sorting and maximum-page contract | Collection operations and performance acceptance |
| 8 | RP004-DEC-008 | Standard success/error envelope and `CORE-ERR-*`/HTTP-status mapping rules | Every operation/schema |
| 9 | RP004-DEC-009 | Operation-level audit/rate-limit/sensitive-field extension or companion-matrix representation | Security review and traceability |
| 10 | RP004-DEC-010 | Breaking-change, deprecation and generated-artifact governance | Approval, versioning and later implementation |

Approved API Standards and DEC-003/009/012/021..060 constrain the options; RP-004 decisions may clarify representation but cannot replace those authorities.

## 9. Validation plan

Future execution validation must prove:

- Exactly one stable ID and `operationId` per included operation; no duplicate method/path.
- Machine-readable document parses and all internal references resolve.
- Every in-scope atomic FR/NFR/rule/permission/error maps to an operation/schema/control or explicit non-API disposition.
- Every public operation maps back to authority and required RP-005 acceptance topics.
- Request/response schemas have no unresolved nullable/required/type/format/enum contradiction.
- Authentication, permission and tenant/organization scope are operation-specific and fail closed.
- No password, verifier, token, MFA secret, raw PII, blind index, encryption metadata or internal approval evidence leaks through public schemas/examples.
- Status/error predicates align with controlled RP-003 vocabularies.
- Idempotency, replay and optimistic-concurrency semantics are deterministic where applicable.
- Pagination/filter/sort fields and maximums are explicit; sensitive or unindexed arbitrary query is prohibited.
- Audit/correlation metadata is deterministic without placing secrets/PII in logs.
- RP-003 global/tenant boundaries, RLS, maker-checker, lifecycle, retention and non-FK boundaries are preserved.
- No buyer, HR/SCIM, production association, infrastructure value or business-module operation enters Core by implication.
- No code, SQL, migration, seed, executable test or infrastructure artifact is hidden in the RP-004 documentation package.

## 10. Review and approval gates

| Gate | Reviewer/approver | Required evidence | Authority created |
|---|---|---|---|
| Plan acceptance | Project Owner/User | Scope, deliverables, sequence, decisions, risks and exclusions | Permission to present RP004-DEC-001..010 options only |
| Atomic decision approval | Project Owner plus affected Backend/Security/Architecture/Product/QA | Options, impact, recommendation and source authority | Permission to apply approved representation to documentation draft only |
| OpenAPI conformance | Backend + Security + Architecture + Product/Business + QA | D01..D10, validation report, hashes and resolved findings | RP-004 artifact acceptance candidate |
| RP-004 gate acceptance | Project Owner/User | Named review evidence and residual risks | Permission to plan RP-005 only; no implementation authority |

GE-001 applies only to the recorded RP-003 conditional internal review. It does not automatically authorize a non-independent RP-004 review or waive RP-004 reviewers.

## 11. Risks and controls

| Risk | Impact | Planning control |
|---|---|---|
| Markdown draft treated as authority | Incomplete/unsafe endpoint implementation | Explicitly supersede only through approved machine-readable contract |
| CRUD inferred from tables | Business/security contract leakage | Require atomic operation authority and lifecycle command rationale |
| Request-supplied tenant/scope trusted | Cross-tenant exposure | Server-derived context plus operation security matrix |
| Physical fields exposed wholesale | Secret/PII/internal-control leakage | Allowlisted public schemas and sensitivity review |
| Error/status vocabulary drift | Client and workflow incompatibility | Exact `CORE-ERR-*` and RP-003 code-set mapping |
| RP-004 expands into implementation | Unauthorized code/contract lock-in | Stop conditions and separate execution/artifact gates |
| RP-003 Low findings ignored | Later integration failure | Carry applicable RP003-REV-F-001..009 into RP-004/RP-005 dependencies |

## 12. Stop conditions

Stop and request direction if:

- an RP004-DEC decision lacks explicit approval;
- an operation lacks atomic requirement/permission/workflow authority;
- API behavior would weaken RP-003 RLS, maker-checker, secret, lifecycle or global/tenant boundaries;
- buyer scope, HR/SCIM, production association, external OAuth2 or business-module scope is introduced;
- machine-readable OpenAPI authoring is requested without separate execution approval;
- a High/Critical security, privacy, tenant-isolation or implementability finding remains unresolved;
- RP-004 work expands into code, SQL, migration, seed, executable tests or infrastructure.

## 13. Immediate next action

Project Owner Abdul Khaled approved the plan, DEC-001..010 and Slice 8 REC-001..006. The 110-operation OpenAPI package passed structural and technical review; Abdul Khaled then recorded Backend, Security, Architecture and Product/Business `PASS-WITH-RISK` decisions against the frozen hashes in the [accountable review pack](RP-004_ACCOUNTABLE_REVIEW_EVIDENCE_PACK_Bilingual.md). Next permitted action is RP-005 documentation planning only. No application implementation permission exists.

## 14. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.5.0 | 2026-07-28 | Recorded REC-001..006 approval and authority to freeze 110 operations and author documentation-only OpenAPI source/bundle and matrices | APPROVED DOCUMENTATION EXECUTION; IMPLEMENTATION NOT GRANTED |
| 1.6.0 | 2026-07-28 | Closed RP004-REV-F-001/F-002 through operation-specific closed schemas and exact behavior metadata; recorded AI-assisted specialist PASS-WITH-RISK recommendation | TECHNICAL REVIEW COMPLETE; FORMAL HUMAN APPROVAL PENDING; IMPLEMENTATION NOT GRANTED |
| 1.7.0 | 2026-07-28 | Recorded named accountable four-discipline PASS-WITH-RISK decisions and approved Low treatment against frozen OpenAPI hashes | CONDITIONAL INTERNAL RP-004 REVIEW COMPLETE; IMPLEMENTATION NOT GRANTED |
| 1.0.0 | 2026-07-28 | Created documentation-only RP-004 machine-readable OpenAPI planning package after RP-003 conditional documentation PASS-WITH-RISK gate acceptance | PLAN REVIEW REQUIRED; OPENAPI AUTHORING AND IMPLEMENTATION NOT GRANTED |
| 1.1.0 | 2026-07-28 | Recorded Project Owner Abdul Khaled plan approval and authorized preparation/review of RP004-DEC-001 options only | PLAN APPROVED; DEC-001 OPTION SELECTION PENDING; OPENAPI AUTHORING/IMPLEMENTATION NOT GRANTED |
| 1.2.0 | 2026-07-28 | Recorded RP004-DEC-001 Option B approval and opened staged documentation-only operation inventory execution | STAGED INVENTORY IN PROGRESS; OPENAPI AUTHORING/IMPLEMENTATION NOT GRANTED |
| 1.3.0 | 2026-07-28 | Published RP004-DEC-002..010 A/B/C options and recommended batch after Slice 1 inventory extraction | DEC-002..010 APPROVAL PENDING; OPENAPI AUTHORING/IMPLEMENTATION NOT GRANTED |
| 1.4.0 | 2026-07-28 | Recorded DEC-002..010 approvals, completed 112-candidate/131-FR staged inventory and published six Slice 8 reconciliation choices | RECONCILIATION APPROVAL PENDING; APPLICATION IMPLEMENTATION NOT GRANTED |
