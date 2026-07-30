# RP-005 Executable-Case and Atomic-RTM Plan / Executable Case ও Atomic RTM পরিকল্পনা

| Field | Value |
|---|---|
| Plan ID | BRG-RP-005-PLAN |
| Version | 2.0.0 |
| Date | 2026-07-29 |
| Status | OPTION A REMEDIATION CONSTRUCTED — ACCOUNTABLE RE-REVIEW PENDING; NOT EXECUTED |
| Scope | Documentation-only case specifications, atomic traceability and evidence governance |
| Executable test/code authority | NOT GRANTED |
| Application/SQL/infrastructure authority | NOT GRANTED |
| Remediation authority | User instruction `Option A complete koro`, 2026-07-29; limited to the previously presented Option A documentation scope |

## 1. Purpose and boundary

RP-005 will convert the controlled Core requirements and approved OpenAPI contract into independently executable written case specifications and one-row-per-atomic-requirement traceability. “Executable case” means a reviewer or tester can execute the documented preconditions, data, steps and expected outcomes without guessing; it does **not** authorize PHPUnit, Pest, Playwright, k6, SQL scripts, fixtures, CI jobs or application code.

Authority order:

> Approved decisions → RP-002 atomic requirements/workflows/permissions/UI → RP-003 physical/security contracts → RP-004 frozen OpenAPI → approved RP-005 cases/atomic RTM → later automation/implementation authority.

## 2. Controlled input baseline

| Input | RP-005 baseline |
|---|---|
| Business requirements | `CORE-BR-001..006` — 6 atomic rows |
| Functional requirements | `CORE-FR-101..231` — 131 atomic rows |
| Non-functional requirements | `CORE-NFR-101..148` — 48 atomic rows |
| Total atomic requirement topics | 185; deterministic `AT-{REQUIREMENT-ID}` |
| Rules/errors | `CORE-RULE-001..031`; `CORE-ERR-001..036` |
| UI topics | `CORE-UI-001..016` |
| Physical contract | `CORE-DB-101..149`, constraint/index/RLS/settings/audit controls and migration-order documentation |
| API contract | Frozen 110 included operations across 107 paths; `CORE-API-117/145` tombstoned |
| Legacy acceptance topics | `CORE-AC-001..022` / `CORE-TC-001..022`; meaning must be preserved or explicitly superseded |
| Carried risks | RP003 implementation-validation findings and `RP004-REV-F-003/F-004` |

## 3. Out of scope

- Test source code, feature/unit/integration/browser/load-test scripts or runnable collections.
- Database DDL/DML, migrations, seeds, factories or production-like datasets.
- Application routes, controllers, validation classes, policies, middleware or UI components.
- CI/CD workflows, containers, monitoring or infrastructure.
- Claiming runtime PASS/FAIL evidence without a separately authorized execution environment.
- Changing approved requirement, DB, API, permission, workflow or vocabulary meaning.

## 4. Required deliverables after decision approval

| Deliverable | Required content |
|---|---|
| RP005-D01 Case governance catalogue | Stable case IDs, case families, lifecycle, supersession and non-reuse rules |
| RP005-D02 Executable case specification | Objective, authority, layer, priority, preconditions, actor/scope, deterministic data, steps, expected HTTP/body/DB/audit/UI result, cleanup and evidence slots |
| RP005-D03 Atomic RTM | Exactly one primary row per `CORE-BR/FR/NFR` ID with expanded exact references; no range-only authority |
| RP005-D04 Operation-case matrix | 110 API operations → positive/validation/auth/scope/state/concurrency/idempotency/audit cases as applicable |
| RP005-D05 DB/security case matrix | Table/constraint/RLS/role/context/secret/retention/index topics → positive and negative cases |
| RP005-D06 UI/accessibility matrix | UI topic → allowed/denied/loading/empty/error/conflict/localization/accessibility cases |
| RP005-D07 NFR/performance model | DEC-027 workload, dataset, warm-up, steady/peak/soak, metrics, security-correctness gates and reproducibility |
| RP005-D08 Legacy disposition register | `CORE-TC-001..022` retained, decomposed or superseded without ID reuse |
| RP005-D09 Validation report | Counts, uniqueness, coverage, dangling/orphan/range checks, link validation and secret scan |
| RP005-D10 Governed fixture catalogue | Concrete tenant/actor/resource/version/time values and exact secret-provider references |
| RP005-D11 Exact operation case catalogue | One success and one distinct case per applicable operation/error pair |
| RP005-D12 Exact NFR catalogue | DEC-027 dataset/workload/threshold/calculation cases |
| RP005-D13 Exact-case atomic RTM addendum | 185/185 requirements resolved to explicit operation/NFR/control case IDs |
| RP005-D10 Review evidence pack | QA, Product/Business, Security, Architecture and Backend recommendations/findings |

## 5. Minimum case contract

Every case record must include:

1. Stable case ID and title.
2. Case family and layer: contract, service, database, RLS/security, UI/component, E2E, performance or operational evidence.
3. Exact requirement/acceptance-topic authority.
4. Applicable rule, error, permission/scope, UI, DB and API IDs.
5. Priority/risk and positive/negative/security/boundary classification.
6. Preconditions and environment assumptions.
7. Named actor/system identity and tenant/organization context.
8. Deterministic data setup description using symbolic fixtures only.
9. Numbered actions with exact method/path/input where applicable.
10. Expected status, stable error/code, safe body, persistence/rollback, audit and UI result.
11. Cleanup/isolation rule and repeatability expectation.
12. Automation candidate, evidence location and execution status fields, initially `NOT EXECUTED`.

## 6. Mandatory case families

| Family | Minimum variants where applicable |
|---|---|
| Functional/API | Positive, validation, missing resource, lifecycle conflict and exact response contract |
| Authentication | Anonymous, valid identity, expired/revoked session, MFA/step-up, recovery and enumeration resistance |
| Authorization/scope | Allowed, missing permission, wrong tenant, wrong hierarchy, inactive/expired assignment and grantable-scope denial |
| Maker-checker | Valid independent checker, self-approval denial, stale target/version, expiry, reject/cancel and one-time apply |
| Concurrency/idempotency | Fresh/stale `If-Match`, same-key same-payload replay, same-key different-payload conflict and concurrent admission |
| Database/RLS | FK/unique/check/exclusion positive-negative, wrong-context rejection, pooled-context cleanup and global/tenant role separation |
| Secrets/PII/audit | Response/log/audit redaction, immutable event, correlation provenance, legal hold/retention/purge boundary |
| UI/accessibility | Allowed/denied action, loading/empty/error/conflict, keyboard/focus, localization and safe field display |
| Performance | Steady, peak, export, soak, recovery, three-run reproducibility and correctness/security under load |

## 7. Atomic RTM schema

| Column group | Required fields |
|---|---|
| Requirement | Requirement ID, deterministic acceptance topic, title, priority, actor/scope |
| Contract | Rule/workflow/error IDs, permission/scope, UI IDs, DB/control IDs, API operation IDs |
| Cases | Primary positive case, negative cases, security/scope cases, boundary/concurrency/performance cases |
| Evidence | Planned layer, automation candidate, execution status, evidence reference, reviewer status |
| Governance | Source version/hash, supersession note, residual finding and owner/due milestone |

One requirement owns one primary RTM row. Many-to-many references are explicit lists or child mapping rows; a compact range cannot substitute for exact expansion.

## 8. Work packages and dependency order

| WP | Work package | Entry gate | Exit evidence |
|---|---|---|---|
| RP005-WP01 | Freeze decisions and source hashes | DEC-001..010 approved | Decision register and immutable baseline |
| RP005-WP02 | Build exact ID registries | WP01 | 185 acceptance topics, 110 operations and controlled cross-layer IDs parsed |
| RP005-WP03 | Dispose legacy 22 cases | WP02 | Retain/decompose/supersede map; no ID meaning drift |
| RP005-WP04 | Construct atomic RTM skeleton | WP02 | 185 unique primary rows; zero missing/duplicate requirement IDs |
| RP005-WP05 | Author functional/security/DB/UI case specifications | WP03–04 | Independently executable written cases and exact mappings |
| RP005-WP06 | Author NFR/performance evidence model | WP04 | Reproducible workloads and measurable pass criteria |
| RP005-WP07 | Cross-layer reconciliation | WP05–06 | 110-operation matrix; DB/API/UI/permission/error coverage |
| RP005-WP08 | Automated documentation validation | WP07 | Zero orphan/dangling/range-only/broken-link/duplicate-ID defects |
| RP005-WP09 | Specialist review and remediation | WP08 | QA/Product/Security/Architecture/Backend decisions and findings |
| RP005-WP10 | Project Owner gate decision | WP09 | RP-005 documentation acceptance or correction; no implementation authority |

## 9. Validation gates

- Exactly 185 primary atomic requirement rows and 185 deterministic acceptance topics.
- Every in-scope requirement has at least one positive case and applicable negative/security/boundary cases.
- All 110 included API operations have applicable case-family disposition; tombstones are not revived.
- Every referenced ID exists in its controlled catalogue; dangling references = 0.
- Duplicate case IDs, duplicate primary requirement rows and case-ID reuse = 0.
- Range-only mappings = 0; all ranges expanded before conformance calculation.
- Critical security/scope/maker-checker/RLS topics have explicit denial/rollback evidence topics.
- Legacy `CORE-TC-001..022` disposition is complete and meaning-preserving.
- Local links/fences parse, secret/credential patterns are absent and no executable artifact is introduced.
- Documentation validation must not claim runtime tests passed.

## 10. Review gates

| Gate | Accountable disciplines | Decision boundary |
|---|---|---|
| Case executability | QA + Backend | Written case can be executed without inference |
| Business acceptance | Product/Business | Workflow and expected outcomes match approved business intent |
| Security coverage | Security | Auth/scope/tenant/maker-checker/secret/audit negative coverage sufficient |
| Architecture traceability | Architecture | Cross-layer references and module boundaries coherent |
| RP-005 acceptance | Project Owner/User | Permission to prepare RP-006 planning only; no test execution or implementation |

A single non-independent reviewer may be used only after explicit exception/authorization; independence limitations and maximum conditional status must be recorded.

## 11. Stop conditions

Stop and request direction if a decision is unapproved, a test expectation would change an approved contract, exact authority is absent, a High/Critical gap exists, executable artifacts are requested without authority, or real PII/credentials/environments would be required.

## 12. Immediate next action

The approved decisions and Option A remediation produced the [185-row atomic RTM](RP-005_ATOMIC_RTM_Bilingual.md), [364 preserved requirement narratives](RP-005_EXECUTABLE_CASE_SPECIFICATIONS_Bilingual.md), [governed fixtures](RP-005_GOVERNED_FIXTURE_CATALOG_Bilingual.md), [exact operation cases](RP-005_EXACT_OPERATION_CASE_CATALOG_Bilingual.md), [exact NFR cases](RP-005_EXACT_NFR_CASE_CATALOG_Bilingual.md), [exact-case RTM addendum](RP-005_EXACT_CASE_ATOMIC_RTM_ADDENDUM_Bilingual.md), [legacy disposition](RP-005_LEGACY_CASE_DISPOSITION_Bilingual.md), [companion matrices](RP-005_COMPANION_COVERAGE_MATRICES_Bilingual.md) and [validation evidence](RP-005_VALIDATION_EVIDENCE_Bilingual.md). Next action is accountable specialist re-review; executable testing remains `NOT GRANTED`.

## 13. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-28 | Created documentation-only RP-005 executable-case and atomic-RTM planning package after RP-004 conditional accountable review | PLAN/DECISION REVIEW REQUIRED; EXECUTION NOT GRANTED |
| 1.1.0 | 2026-07-28 | Recorded DEC-001..010 approvals and completed documentation-only RTM/case/matrix construction with clean structural precheck | CONTENT COMPLETE; SPECIALIST REVIEW PENDING; TEST EXECUTION NOT GRANTED |
