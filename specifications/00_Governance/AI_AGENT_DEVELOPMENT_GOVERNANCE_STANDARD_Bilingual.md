# AI Agent Development Governance Standard / AI Agent উন্নয়ন শাসনমান

Status: CONTROLLED DRAFT — PROCEDURAL STANDARD; NO NEW IMPLEMENTATION AUTHORITY  
Version: 1.0.0  
Date: 2026-07-29

## Purpose / উদ্দেশ্য

এই standard AI agent-কে approved requirement থেকে নিরাপদ, traceable ও reviewable delivery করতে বাধ্য করে। এটি কোনো business rule, production execution বা module implementation approve করে না।

## Authority order / কর্তৃত্বের ক্রম

1. Explicit owner approval and approved decision records.
2. Approved scope and controlled specifications.
3. Approved module pack and atomic RTM.
4. Source BRS/SRS/SOP for context; conflict হলে controlled decision ছাড়া অনুমান নয়।
5. Code is implementation evidence, not requirements authority.

## Mandatory task manifest

প্রতি change-set শুরু হওয়ার আগে agent একটি task manifest তৈরি/উদ্ধৃত করবে:

| Field | Requirement |
|---|---|
| Task ID | Unique, immutable ID |
| Purpose | Business outcome and non-goals |
| Authority | Approved decision/specification references |
| Mutation targets | Exact files/directories allowed |
| Architecture impact | Boundary, dependency and event impact |
| Database impact | Objects, constraints, indexes, migration/rollback; `NONE` হলে কারণ |
| API impact | Operation/schema/error/idempotency impact; `NONE` হলে কারণ |
| Security impact | Authn, authz, scope, PII, audit and threat impact |
| Tests | Exact unit/integration/security/UI/evidence expectations |
| Stop conditions | Ambiguity, authority conflict, failed gate, secret/data risk |
| Rollback | Reversible steps and data recovery boundary |
| Approval class | No approval / owner / business / architecture / security / DBA / legal |

## Execution protocol

1. Read scope, decisions, module pack, open issues and RTM before edits.
2. Validate every referenced ID and dependency; missing authority is a stop condition.
3. Change only declared mutation targets. Unrelated user changes remain untouched.
4. Do not invent business values, workflow states, permissions, retention, SLA, financial logic or statutory rules.
5. Database-first applies to data-bearing features, but prose SQL is never execution authority.
6. API-first means approved OpenAPI is the machine contract; implementation and tests must remain traceable to operation IDs.
7. Security is fail-closed: tenant/org/buyer/data scope is enforced server-side and tested negatively.
8. Approved transactions are append-only or changed through approved revise/void/reversal/correction flows.
9. Each task ends with command, environment, result, artifact/hash where applicable, deviations and residual risk evidence.
10. Agent precheck is not independent approval. Required human/specialist approval must retain named accountability.

## Human approval boundary

Approval is mandatory before the agent selects or changes:

- product scope, priority, timeline or acceptance of material risk;
- business workflow, formula, state transition, ownership or exception;
- security/permission/privacy/retention/cryptography policy;
- architecture topology, integration authority or new material dependency;
- schema/migration/destructive data operation;
- legal, payroll, tax, finance, export or compliance rule;
- production deploy, credential use, external messaging or irreversible operation.

## Definition of Ready

A feature is implementation-ready only when scope, atomic requirements, workflow, data contract, API contract, UI states, permissions, error catalogue, tests/RTM, dependencies, rollback and accountable approvals are complete. `TBD`, unresolved conflict or generic test aliases fail readiness.

## Definition of Done

Done requires code review, lint/type/build, unit/integration/security tests, migration rehearsal when applicable, traceability, audit/logging evidence, documentation synchronization, rollback proof and acceptance evidence. Structural counts alone are not semantic acceptance.

## Current authorization note

RP-008 authorization remains limited to its recorded T001..T005 boundary. This standard does not authorize T006+, migrations, DDL, RLS, seed, authentication/business features, ERP modules or production execution.
