# RP-006: Foundation Bootstrap Execution Plan / Foundation Bootstrap বাস্তবায়ন পরিকল্পনা

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | BRG-RP-006 |
| Version | 1.0.0 |
| Folder | `development/` |
| Language | বাংলা + English technical terms |
| Status | T001..T005 COMPLETE — DEC-061/DR-001 DOCUMENTATION CONTINUATION ACTIVE; T006+ RUNTIME CONDITIONAL |
| Scope | Foundation/Core only under DEC-020 |
| Depends on | RP-001..005 controlled documentation and accountable conformance |
| Implementation authority | RP-008 — GO FOR T001..T005 ONLY |

## 1. Purpose / উদ্দেশ্য

এই plan Foundation/Core-এর approved requirements, physical database contract, OpenAPI এবং exact test contract-কে task-level implementation sequence-এ রূপান্তর করে। এটি কোনো application scaffold, dependency installation, SQL/DDL, migration, seed, test runner, container বা infrastructure তৈরি করে না। প্রতিটি mutation target এখানে proposed future target; RP-007 এবং Project Owner-এর exact execution approval ছাড়া target পরিবর্তন করা যাবে না।

## 2. Concept and delivery boundary

প্রথম vertical slice প্রমাণ করবে:

```text
Protected bootstrap
→ Tenant/company/factory/unit/floor/line/department
→ Named invitation and identity lifecycle
→ Authentication/MFA/session/context
→ Roles, permissions, scoped assignments and approvals
→ Settings and immutable audit lifecycle
→ React administration UI
→ Automated security, contract and operational evidence
```

Excluded: Merchandising onward business modules, production data, payroll, external HR/SCIM, OAuth integration, offline/mobile implementation, production cloud provisioning and AI.

## 3. Mandatory pre-code impact statement

| Concern | Foundation/Core impact |
|---|---|
| Purpose | Establish reusable tenancy, identity, authorization, settings and audit foundation |
| Architecture | Monorepo; Laravel modular monolith; React web; PostgreSQL system of record; Redis cache/queue only |
| Database | Execute only approved `CORE-MIG-001..012` ordering and `CORE-DB-101..149` contracts after DBA gate |
| API | Implement only frozen 110-operation OpenAPI; source contract precedes controller behavior |
| Security | Fail-closed tenant context, PostgreSQL RLS, atomic permissions, MFA/step-up, maker-checker and redacted audit |
| Testing | Exact RP-005 fixtures, 110 success cases, 711 error/security/state cases and 10 NFR cases; runtime results start NOT EXECUTED |

## 4. Controlled inputs

- `specifications/00_Governance/Decision_Register.md`
- `specifications/00_Governance/Scope_Matrix.md`
- `specifications/00_Governance/Technology_Baseline.md`
- `specifications/02_Architecture/System_Architecture.md`
- `specifications/06_Modules/MOD-001_Core/`
- `specifications/06_Modules/MOD-001_Core/openapi/`
- `development/RP-003_*`
- `development/RP-004_*`
- `development/RP-005_*`

Conflict authority: approved decision → approved scope → controlled specification → source BRS/SRS/SOP → development guidance. Draft guidance cannot override a controlled approved baseline.

Resolved governance conflict: on 2026-07-29 `.agents/AGENTS.md` was synchronized to the approved Laravel 13.x/PHP 8.5.x baseline and `.agents/SYS-003` was synchronized to DEC-019/035 named one-time expiring invitation with no default credential. This closes that conflict only; implementation still must not begin until the RP-004/RP-005/RP-006 accountable review gate and complete RP-007 approval record are closed.

## 5. Proposed repository mutation boundary

| Target | Permitted purpose after separate approval |
|---|---|
| `/backend` | Laravel API/application, migrations and backend tests |
| `/web` | React TypeScript application and frontend tests |
| `/infrastructure` | Docker/Compose/configuration templates only |
| `/.github/workflows` | CI validation/build/security workflows |
| `/docs` | Source documents remain preserved; no silent rewrite |
| `/specifications` | Contract synchronization only through approved change control |
| `/development/evidence` | Sanitized execution manifests/results after authorized runs |

No other root target is implicitly authorized. Secret files, production credentials and real PII are prohibited.

## 6. Task-level dependency plan

| Task | Purpose and exact future targets | Dependencies | Required evidence | Gate/owner |
|---|---|---|---|---|
| `RP006-T001` | Record exact PHP/Laravel/Node/React/PostgreSQL/Redis/Docker compatibility; future lockfiles and image digests | RP-007 GO | compatibility matrix; digest/lock manifest | Architecture + DevOps |
| `RP006-T002` | Create approved monorepo scaffold in `/backend`, `/web`, `/infrastructure`; no business feature | T001 | tree manifest; build/lint commands | Engineering + Architecture |
| `RP006-T003` | Add `.env.example`, secret-provider names, configuration validation and safe defaults | T002 | secret scan; missing-config failure test | Security + DevOps |
| `RP006-T004` | Add local/CI Compose services and health/readiness contracts | T002-T003 | isolated startup/teardown and health evidence | DevOps |
| `RP006-T005` | Add protected-branch CI checks: formatting, static analysis, tests, dependency/SAST/secret scan, image attestability | T002-T004 | workflow run evidence | DevOps + Security |
| `RP006-T006` | Implement only `CORE-MIG-001..008` exact files from DR-002 under `/backend/database/migrations` | T001-T005; current physical contract/accountable gate | clean apply, reverse-to-zero/reapply, exact schema inventory, no-seed proof | DBA + Backend |
| `RP006-T007` | Implement `CORE-MIG-009..010`: composite/typed FKs, checks, generated scope/range, exclusions and `CORE-IDX-001..039` | T006 | catalogue parity and PostgreSQL constraint/index/concurrency tests | DBA + Backend + Architecture |
| `RP006-T008` | Implement `CORE-MIG-011..012`: roles/grants, FORCE-RLS policies/helpers and conformance assertions; transaction-local context/pool cleanup application boundary | T006-T007 | positive/wrong-tenant/malformed-context/pool-reuse/drift tests | DBA + Security + Backend + Architecture |
| `RP006-T009` | Implement protected bootstrap issuance/activation/seal without default credentials | T008 | bootstrap lifecycle, expiry, re-bootstrap-denial and audit tests | Security + Backend |
| `RP006-T010` | Implement password, WebAuthn/TOTP, recovery, login throttling, session and context lifecycle | T008-T009 | RP-005 auth/error cases; secret/redaction evidence | Security + Backend |
| `RP006-T011` | Implement tenant/company/factory/unit/floor/line/department services and APIs | T008-T010 | hierarchy, inactive-parent, stale-version, cross-tenant tests | Backend + DBA |
| `RP006-T012` | Implement invitation, clearance, identity reconciliation and sponsored-successor lifecycle | T010-T011 | separation, expiry, duplicate identity and lifecycle tests | Backend + Security |
| `RP006-T013` | Implement roles, permissions, assignments, access requests, emergency access and recertification | T010-T012 | grantability, MC-0/1/2, last-admin and step-up tests | Security + Backend |
| `RP006-T014` | Implement global/tenant settings version lifecycle | T008-T013 | scope, optimistic concurrency and audit tests | Backend + Security |
| `RP006-T015` | Implement audit query/export/hold/purge lifecycle and immutable certificate evidence | T008-T014 | retention, hold, purge, export and redaction tests | Compliance + Security + DBA |
| `RP006-T016` | Implement all frozen OpenAPI operations and enforce source/bundle contract tests | T009-T015 | 110/110 operation parity and schema evidence | Backend + QA |
| `RP006-T017` | Implement React auth/admin vertical slice in `/web`; permission-aware navigation and approved field/action/state contracts | T010-T016 | component, accessibility and E2E evidence | Frontend/UX + QA |
| `RP006-T018` | Execute exact RP-005 functional/security/database/contract cases | T006-T017 | per-case immutable run/result/evidence URI | QA + Security + DBA |
| `RP006-T019` | Execute DEC-027 steady/peak/recovery/soak/export profiles | T018; reference environment available | three-run calculation and sanitized metrics | Performance QA + DevOps |
| `RP006-T020` | Validate backup/restore, migration rollback, deployment rollback, smoke tests and operational handoff | T018-T019 | timed restore/rollback/smoke evidence | DevOps + DBA + Operations |
| `RP006-T021` | Foundation/Core UAT and release-readiness review | T020 | signed UAT, residual-risk register, release decision | Product/Business + Project Owner |

## 7. Planned verification command contract

Commands below are documentation only and must run only after exact execution approval. Approved container/service names and files must match RP006-T002/T004; any difference requires plan revision.

| Check | Planned command | Required outcome/evidence |
|---|---|---|
| PHP dependency contract | `composer validate --strict --working-dir=backend` | exit 0; lock/manifests consistent |
| Backend static analysis | `composer --working-dir=backend run analyse` | exit 0; zero configured error |
| Backend formatting | `composer --working-dir=backend run format-check` | exit 0; no diff |
| Backend tests | `composer --working-dir=backend run test` | exit 0; per-suite counts and report artifact |
| Route/OpenAPI parity | `composer --working-dir=backend run contract-test` | 110/110 operations; zero method/path/schema drift |
| Frontend install | `npm.cmd --prefix web ci` | exact lock resolved; exit 0 |
| Frontend lint/typecheck | `npm.cmd --prefix web run lint` and `npm.cmd --prefix web run typecheck` | exit 0; zero lint/type error |
| Frontend component tests | `npm.cmd --prefix web run test` | exit 0; report artifact |
| Frontend production build | `npm.cmd --prefix web run build` | exit 0; immutable build manifest |
| Compose validation | `docker compose -f infrastructure/compose.local.yml config --quiet` | exit 0; no unresolved variable |
| Isolated environment start | `docker compose -f infrastructure/compose.local.yml up -d --build` | all required services healthy within approved timeout |
| Migration status | `docker compose -f infrastructure/compose.local.yml exec -T backend php artisan migrate:status` | only the currently authorized range is present: T006 `001..008`, T007 adds `009..010`, T008 adds `011..012` |
| Authorized migration | `docker compose -f infrastructure/compose.local.yml exec -T backend php artisan migrate --force` | exit 0; no later-gate file is present; schema fingerprint matches the authorized DR-002 range |
| Smoke/health | `docker compose -f infrastructure/compose.local.yml exec -T backend php artisan test --testsuite=Smoke` | health/readiness/auth isolation checks pass |
| Teardown | `docker compose -f infrastructure/compose.local.yml down --volumes --remove-orphans` | only approved ephemeral local project volumes removed; evidence retained outside volumes |

Network/dependency installation, migration and volume teardown are mutations; approval must explicitly cover them. The exact resolved package versions, image digests and command outputs become evidence rather than being guessed in this plan.

## 8. API implementation rules

1. OpenAPI `operationId`, method/path, request schema, response schema, success status, error catalogue, permission scope, audit metadata, idempotency and concurrency metadata are authority.
2. Controller validates transport only; application/service layer owns use case; domain/module layer protects lifecycle; repository/query layer enforces scope; database RLS remains defense in depth.
3. Every protected request derives tenant/context server-side. Client tenant IDs cannot widen authorization.
4. Error response must use exact `x-error-status-map` and stable code; unauthorized behavior exposes no forbidden existence or PII.
5. Contract change stops implementation and returns through controlled RP-004/RP-005 change review.

## 9. Database and transaction rules

- PostgreSQL is authoritative; Redis cannot own business truth.
- Each mutation is one bounded transaction with authorization and expected-version check before state change.
- Audit/outbox intent is atomic with business state; external side effects occur after commit and are idempotent.
- Approved history is append/supersede/revoke/deactivate/void/purge by governed lifecycle; ordinary overwrite/hard delete is prohibited.
- RLS context is transaction-local, cleared on success/error and proven safe under pooled connection reuse.
- Migration rollback cannot silently discard approved history; incompatible reversal requires restore/forward-fix decision evidence.

## 10. Security requirements

- Sanctum secure cookie/session for first-party web; CSRF protection and session rotation.
- Approved mobile token behavior remains contract-only until mobile scope is separately authorized.
- Tier-1 WebAuthn requirements, controlled TOTP, recovery, five-minute step-up and maker-checker apply exactly.
- Secrets, password/token/verifier/TOTP/WebAuthn private data, encryption material and raw PII are absent from logs, audit and test evidence.
- Every permission and scope decision fails closed; missing context is denial, not global access.

## 11. Test and evidence requirements

Each authorized run records case ID, run ID, environment/hash, fixture version, exact request, actual response, state diff, audit evidence, cleanup, tester/date and result. A case cannot be PASS with a blank artifact, mismatched environment or unverified cleanup. Expected denials are reported separately from unexpected errors.

Minimum release evidence:

- 110/110 OpenAPI success cases executed;
- every applicable exact error/security/state case executed;
- 185/185 atomic requirements covered with no orphan;
- 49/49 physical DB objects and all RLS policies verified;
- migration/rollback and backup/restore verified;
- zero critical/high unaccepted security defect;
- three-run DEC-027 acceptance;
- UAT and accountable approvals recorded.

## 12. Rollback and stop conditions

Stop immediately when an approved decision conflicts, a required owner is absent, source/bundle parity breaks, schema drift appears, tenant isolation fails, secret/PII enters evidence, migration loses data, or a runtime result cannot be reproduced. Preserve evidence, mark affected tasks `BLOCKED`, and do not bypass with a developer assumption.

## 13. Acceptance criteria

- [x] Purpose, architecture, DB, API, security and testing impact documented.
- [x] Exact dependency-ordered task plan and future mutation targets documented.
- [x] Evidence, rollback, stop and ownership gates documented.
- [x] Planned verification commands and expected evidence documented.
- [x] Foundation/Core boundary preserved.
- [x] No application/SQL/migration/seed/infrastructure artifact created.
- [x] Conditional internal Engineering, DevOps, Security, DBA and Product review recorded through RP-008 for T001..T005 only.
- [x] RP-007/RP-008 GO and exact T001..T005 implementation scope approved.

## 14. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-29 | Created task-level Foundation/Core bootstrap plan under Option A | REVIEW-READY; EXECUTION NOT AUTHORIZED |
| 1.1.0 | 2026-07-29 | Recorded RP-008 conditional internal review and exact Project Owner execution authority | GO — T001..T005 ONLY |
| 1.2.0 | 2026-07-29 | Completed T001..T005 foundation scaffold/config/CI and linked execution evidence | PASS-WITH-RISK; T006+ NO-GO |
| 1.3.0 | 2026-07-30 | Synchronized DEC-061/DR-001 and corrected T006/T007/T008 migration ranges through DR-002 to prevent later-gate execution | DOCUMENTATION CONTINUATION ACTIVE; RUNTIME CONDITIONAL |

Execution evidence: [RP006-T001..T005 Execution Evidence](evidence/RP006_T001_T005_EXECUTION_EVIDENCE_2026-07-29_Bilingual.md).
