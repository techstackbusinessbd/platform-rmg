# Module Implementation Pack Standard / মডিউল বাস্তবায়ন প্যাক মানদণ্ড

Status: CONTROLLED TEMPLATE — DOES NOT APPROVE MODULE CONTENT  
Version: 1.0.0

Every bounded context/capability must provide the following controlled artifacts before implementation.

| Artifact | Minimum deterministic content |
|---|---|
| README | scope, exclusions, dependencies, owners, status, decisions |
| Functional Requirements | atomic IDs, actor, trigger, pre/post-condition, acceptance |
| Business Rules & Workflows | states, transitions, guards, exception/reversal and diagrams |
| Database Specification | entities, keys, constraints, indexes, audit, tenant/scope, retention |
| API Specification | versioned operations, schemas, auth/scope, errors, idempotency, pagination |
| UI Specification | route, fields, actions, loading/empty/error/permission/conflict states, accessibility |
| Role/Permission Matrix | atomic permission, role, organization/data scope, maker-checker class |
| Reports & Notifications | formula/grain/filter/freshness/owner and event/template/recipient rules |
| Acceptance Testing | exact fixtures, request/action, assertions, cleanup, negative/security/performance cases |
| RTM | one row per atomic requirement to workflow/data/API/UI/permission/test/evidence |
| Open Issues | decision ID, options, recommendation, impact, owner, due/status |
| Implementation Plan | task IDs, dependency order, mutation targets, test/evidence/rollback and approval gate |

## Semantic gate

IDs and links passing is necessary but insufficient. No executable contract may depend on `TBD`, generic aliases, unspecified fixtures/assertions, implicit permissions or unapproved business values. Each exception must be a named decision with accountable approval.

## ID pattern

Use a stable module prefix and non-reused sequence: `<PREFIX>-FR-###`, `BR`, `WF`, `DB`, `API`, `UI`, `PERM`, `RPT`, `EVT`, `TC`, `NFR`, `ISSUE`. Renaming requires an alias/deprecation record so traceability is not broken.
