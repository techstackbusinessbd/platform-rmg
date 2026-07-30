# RP-004 Decisions 002–010 Options / RP-004 সিদ্ধান্ত ০০২–০১০ বিকল্প

| Field | Value |
|---|---|
| Document ID | RP004-DEC-OPTIONS-002-010 |
| Version | 1.1.0 |
| Date | 2026-07-28 |
| Status | RP004-DEC-002..010 RECOMMENDED OPTIONS APPROVED — documentation-only authoring authorized; implementation not granted |
| Authority | RP004-DEC-001 Option B approved; remaining representation/governance decisions require explicit approval |
| OpenAPI authoring authority | NOT GRANTED |
| Implementation authority | NOT GRANTED |

## 1. Decision boundary

এই options package future machine-readable contract-এর representation ও governance নির্ধারণ করবে। Approval documentation-only RP-004 authoring authority তৈরি করতে পারে, কিন্তু application implementation authority নয়। Existing DEC/API/Security/RP-003 authority কোনো option দিয়ে দুর্বল বা প্রতিস্থাপন করা যাবে না।

## 2. RP004-DEC-002 — OpenAPI dialect, layout and identifier convention

Official OpenAPI publications currently list 3.2.0, 3.1.2 and 3.0.4 among published versions: [OpenAPI Specification index](https://spec.openapis.org/oas/).

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | OpenAPI 3.2.0; modular source and bundled release | Latest standard and features | Toolchain compatibility/maturity must be proven before use |
| B | OpenAPI 3.1.2; modular source and bundled release; `CORE-API-*` inventory ID plus unique verb-first `operationId` | Modern JSON Schema alignment with more established tooling than 3.2 | Does not use newest 3.2 features |
| C | OpenAPI 3.0.4; modular source and bundled release | Broad legacy-tool compatibility | Weaker modern JSON Schema alignment and later upgrade cost |

**Recommendation: Option B.** Pin 3.1.2 until the approved parser/linter/generator matrix proves 3.2.0 support; a future version change is a governed contract decision.

## 3. RP004-DEC-003 — Authentication security-scheme representation

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | Separate stateful-cookie/CSRF web scheme, scoped mobile bearer scheme and disabled-until-approved OAuth2 scheme | Matches DEC-003 and channel-specific threats; no browser bearer leakage | More explicit per-operation security metadata |
| B | Stateful-cookie web scheme only in initial document | Small contract | Mobile boundary becomes invisible/inconsistent with approved architecture |
| C | One bearer scheme for web/mobile/external clients | Simple tooling | Violates approved first-party web cookie boundary and increases token exposure |

**Recommendation: Option A.** External OAuth2 components remain excluded/disabled until an approved integration exists.

## 4. RP004-DEC-004 — Tenant/context selection contract

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | Server-derived current context stored in authenticated session; explicit authorized context-switch command; every operation revalidates membership/scope | Matches RP-003 transaction-local context and prevents request-supplied authority | Stateful context-switch and session rotation require careful concurrency tests |
| B | Required tenant/context headers on every request | Stateless-looking and visible | Client-supplied values risk becoming authorization evidence; leakage/confusion risk |
| C | Tenant/context embedded in every resource path | Visible tenancy | Duplicates server scope checks and causes path proliferation/information exposure |

**Recommendation: Option A.** Optional correlation/request headers are provenance only, never tenant authority.

## 5. RP004-DEC-005 — Idempotency and replay contract

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | Idempotency key mandatory for every mutation | Uniform rule | Unnecessary storage/complexity for naturally idempotent or interactive commands |
| B | Mandatory for externally retried creates, invitations, approvals/apply, exports and other classified replay-sensitive commands; deterministic N/A for others | Risk-based and matches retry exposure | Requires explicit per-operation classification |
| C | Leave idempotency to implementation | Flexible | Non-deterministic clients, duplicate actions and audit ambiguity |

**Recommendation: Option B.** Key scope binds actor, tenant, operation and normalized request fingerprint; mismatched replay returns conflict and no second mutation.

## 6. RP004-DEC-006 — Optimistic concurrency representation

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | Strong ETag on mutable resource projection and mandatory `If-Match` for versioned mutations; stale request maps CORE-ERR-006/409 | Standard HTTP concurrency semantics; body remains business-focused | Clients must retain ETag; command endpoints need exact target-version binding |
| B | Required `expected_version` in every mutation body | Explicit in JSON | Pollutes command schemas and is easy to apply inconsistently |
| C | Both header and body version | Redundant verification | Duplication/mismatch complexity without proportional value |

**Recommendation: Option A.** Approval/apply commands also bind approved target version/hash in their governed evidence.

## 7. RP004-DEC-007 — Pagination, filtering and sorting

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | API Standards `page`/`per_page`, bounded maximum, explicit typed filter/sort allowlists and deterministic tie-breaker | Consistent with approved standard and simple Core administration UI | Deep high-volume scans are inefficient and must be bounded/exported |
| B | Cursor pagination everywhere | Stable large-stream traversal | More client complexity and unnecessary for small reference lists |
| C | Page-based admin resources plus cursor audit/event streams | Workload-optimized | Two pagination contracts and more components/tests |

**Recommendation: Option A** for RP-004 Core operations. Large audit datasets use bounded filters/asynchronous export; cursor adoption requires a later measured exception.

## 8. RP004-DEC-008 — Success/error envelope and stable error mapping

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | Preserve approved success/error envelopes; add exact HTTP status, `CORE-ERR-*`, safe field-errors, correlation ID and retry/conflict metadata | Matches API Standards and current clients; deterministic Core semantics | Custom envelope needs disciplined reusable components |
| B | RFC 9457 Problem Details for errors; existing success envelope | Standards-based errors | Changes approved error shape and creates migration/review work |
| C | Support both formats by operation/client | Flexible | Client ambiguity and duplicated tests/contracts |

**Recommendation: Option A.** Any future Problem Details migration requires an explicit versioned API decision.

## 9. RP004-DEC-009 — Audit, rate-limit and sensitivity metadata

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | Put all governance metadata in custom OpenAPI extensions | Machine-readable in one file | Large vendor-extension surface and tool portability concerns |
| B | Keep all governance only in companion matrices | Human-review friendly | Machine-readable contract cannot enforce coverage directly |
| C | Hybrid: minimal registered project extensions for permission/scope/rate-limit/audit/sensitivity IDs plus detailed companion matrices linked by `CORE-API-*` | Machine validation plus readable evidence; avoids embedding sensitive operational detail | Requires cross-file consistency validation |

**Recommendation: Option C.** Extensions contain stable classifications/IDs only—no secrets, credentials, internal topology or sensitive evidence.

## 10. RP004-DEC-010 — Breaking-change, deprecation and generated-artifact governance

| Option | Contract | Advantage | Disadvantage |
|---|---|---|---|
| A | One manually maintained OpenAPI file; reviewer judgment for changes | Simple initially | Merge conflict, drift and weak repeatable breaking-change detection |
| B | Modular controlled source, deterministic bundled release, parser/lint/reference/semantic-diff gates, immutable release hash, deprecation window and explicit major-version decision | Scalable, reviewable and reproducible | Requires approved tooling and release discipline |
| C | Generate authority from framework routes/code | Fast after coding | Reverses contract-first governance and hides business/security omissions |

**Recommendation: Option B.** Source modules are authoritative before approval; bundled artifact becomes the signed release representation. Generated clients/docs never replace the approved source contract.

## 11. Recommended decision batch and effect

| Decision | Recommended option | Resulting documentation authority |
|---|---|---|
| RP004-DEC-002 | B | OpenAPI 3.1.2 modular/bundled representation and stable ID convention |
| RP004-DEC-003 | A | Channel-separated security schemes |
| RP004-DEC-004 | A | Server-derived session context plus explicit context switch |
| RP004-DEC-005 | B | Risk-classified idempotency/replay contract |
| RP004-DEC-006 | A | ETag/If-Match optimistic concurrency |
| RP004-DEC-007 | A | Bounded page/per_page and typed allowlists |
| RP004-DEC-008 | A | Existing envelopes plus exact Core error mapping |
| RP004-DEC-009 | C | Minimal machine extensions plus companion evidence matrices |
| RP004-DEC-010 | B | Modular source, deterministic bundle and semantic governance |

Batch approval authorizes completion of remaining staged inventory, final reconciliation/freeze and preparation of the documentation-only OpenAPI source package. It does not authorize application code, SQL, migrations, seeds, executable tests, infrastructure or deployment.

## 12. Required approval statement

```text
RP004-DEC-002 Option B approved.
RP004-DEC-003 Option A approved.
RP004-DEC-004 Option A approved.
RP004-DEC-005 Option B approved.
RP004-DEC-006 Option A approved.
RP004-DEC-007 Option A approved.
RP004-DEC-008 Option A approved.
RP004-DEC-009 Option C approved.
RP004-DEC-010 Option B approved.

Approved scope:
Complete remaining staged operation inventory, final reconciliation/freeze,
and documentation-only OpenAPI source package preparation.

Application implementation authority:
NOT GRANTED.

SQL/migration/seed/infrastructure authority:
NOT GRANTED.
```

## 13. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-28 | Created A/B/C options and recommended batch for RP004-DEC-002..010 | PROJECT OWNER DECISIONS REQUIRED |
| 1.1.0 | 2026-07-28 | Recorded Project Owner approval of DEC-002 B, 003 A, 004 A, 005 B, 006 A, 007 A, 008 A, 009 C and 010 B | DOCUMENTATION INVENTORY/OPENAPI PREPARATION AUTHORIZED; APPLICATION IMPLEMENTATION NOT GRANTED |
