# RP-003 Laravel/PostgreSQL RLS Integration Contract / Laravel–RLS সমন্বয় চুক্তি

| Field | Value |
|---|---|
| Contract ID | RP003-ENG-006 |
| Version | 1.0.0 |
| Date | 2026-07-28 |
| Status | DOCUMENTATION-ONLY CONTRACT — specialist conformance and implementation approval pending |
| Authority | DEC-043, DEC-051 and DEC-060 |
| Applies to | Foundation/Core Laravel commands, queries, queue jobs and schedulers using tenant-scoped PostgreSQL tables |
| Implementation authority | NOT GRANTED |

## 1. Security invariant

Tenant-scoped SQL may execute only inside an explicit database transaction whose transaction-local PostgreSQL context was set by a trusted server boundary and verified before the first tenant-table statement. Client-supplied tenant, actor or correlation values are never database authority.

```text
Global authentication
→ authorized active tenant-membership resolution
→ begin tenant database transaction
→ SET LOCAL validated tenant/actor/correlation context
→ verify context read-back
→ execute scoped permission + domain command/query
→ write required audit/provenance
→ commit or roll back atomically
```

## 2. Connection and role separation

| Boundary | Database role | Permitted use |
|---|---|---|
| Tenant application command/query | `core_app_runtime` | Tenant tables through exact grants and FORCE-RLS policies |
| Tenant queue/scheduler attempt | `core_job_runtime` | Job-type-specific tenant grants; no bypass or owner rights |
| Global authentication/security | `core_auth_security` | Canonical identity, credentials, sessions, blind-index versions and global security audit only |
| Global maker-checker | `core_global_approval` | CORE-DB-148 request/decision/apply operations only |
| Migration | `core_migration_executor` | Controlled deployment only; never an application credential |

One application request may use the global authentication boundary before a tenant transaction, but role/connection state may not be silently inherited between the two boundaries. Tenant roles cannot read global secret tables; global roles do not receive tenant business-table authority.

## 3. Required Laravel responsibilities

Names below are stable responsibility names, not generated source files.

| Responsibility | Mandatory behavior |
|---|---|
| `AuthenticatedPrincipalResolver` | Resolve canonical identity/session through the global auth boundary without inferring tenant authority |
| `AuthorizedTenantContextResolver` | Resolve one active tenant membership and permitted organization assignment from server-side records; reject client-only tenant claims |
| `TenantDatabaseTransaction` | Begin transaction, set all context with transaction-local semantics, read back/verify, run one command/query unit, commit or roll back |
| `ScopedAuthorizationService` | Enforce permission ∩ active membership ∩ organization scope before domain mutation/query; RLS remains defense in depth |
| `TenantJobEnvelope` | Carry tenant ID, originating actor/system actor, correlation ID, job type and immutable target reference; no user-token impersonation |
| `GlobalSecurityTransaction` | Use restricted global role for auth/PII/blind-index work and global audit; never set a fake tenant |
| `ContextLeakGuard` | Assert no session-level tenant GUC exists before checkout/use and no context remains after commit/rollback/error |

## 4. Exact transaction-context contract

1. Transaction starts before any tenant-scoped query, including read-only list/detail queries.
2. Trusted server values are validated UUIDs and are applied with transaction-local semantics equivalent to `set_config(name,value,true)`/`SET LOCAL`.
3. Required keys are `app.tenant_id`, `app.actor_id` and `app.correlation_id`; system work uses a documented system actor plus originating actor when available.
4. `app.tenant_id` is authorization context. Actor/correlation values are provenance only and cannot widen access.
5. The boundary reads `app_context.require_tenant_id()` back before domain SQL; mismatch or NULL aborts with the stable tenant-context error.
6. Nested application transactions may join the established identical context but cannot replace it. A different tenant request inside the same transaction is rejected.
7. Retry restarts the entire transaction and re-establishes/revalidates context; partial retry inside an old transaction is prohibited.
8. Commit/rollback ends all local context. Session-level `SET app.*` is prohibited.
9. Long-lived streaming/cursor responses cannot hold the tenant transaction open; authorized results must be bounded/materialized or use a separately approved streaming contract.
10. Raw connection access outside these boundaries is prohibited by architecture/static-analysis rules.

## 5. HTTP request behavior

| Request type | Required boundary |
|---|---|
| Login/reset/MFA/session bootstrap | Global security transaction; tenant authorization only after identity/session success |
| Tenant-scoped query | Authenticate globally, resolve authorized membership, execute entire query in `TenantDatabaseTransaction` |
| Tenant-scoped mutation | Same boundary plus expected-version/idempotency/permission validation and audit in one commit |
| Global setting/security mutation | `GlobalSecurityTransaction` plus approved CORE-DB-148 request under `core_global_approval` |
| Public/health endpoint | No tenant role/table access; separately allowlisted projection only |

Framework middleware may resolve authentication, but a middleware flag alone is not sufficient: repository/application-service access to tenant tables must be structurally reachable only through `TenantDatabaseTransaction`.

## 6. Queue and scheduler behavior

1. Dispatch happens only after the originating business transaction commits unless the message is an outbox record in that same commit.
2. Payload carries identifiers and provenance, never serialized authorization objects, secrets or raw PII.
3. Each worker attempt opens a fresh transaction, validates the tenant/job authority and sets transaction-local context before target access.
4. Worker does not trust stale user permission. It revalidates current required authority or uses an explicitly approved system-job permission.
5. Retry uses the same idempotency/correlation lineage but a new attempt record and new transaction context.
6. Cross-tenant batch work decomposes into one tenant transaction per unit; a single transaction cannot switch tenant context.
7. Scheduler discovery of due tenants uses an approved global projection/operations boundary, then dispatches isolated tenant jobs.

## 7. Pooling, failure and observability

- Pool checkout begins with no `app.*` session context; leak detection is a hard error.
- Transaction-local context is the primary cleanup guarantee; abnormal connection state causes connection discard, not reuse.
- Logs contain correlation ID and non-sensitive tenant/actor identifiers under approved masking; SQL bindings, PII, verifiers and HMAC values are not logged.
- Context-set/read-back failure, missing tenant, wrong tenant, unauthorized membership and RLS denial have distinct internal stable errors but safe external responses.
- Metrics separate authentication-boundary failure, authorization denial, context failure and database/RLS denial without high-cardinality raw PII labels.

## 8. Mandatory RP-005 evidence

- Missing/blank/malformed tenant context read/write denial.
- Wrong-tenant read, insert, update and delete denial across all 33 tenant tables plus later additions.
- Runtime/job role owner/superuser/BYPASSRLS negative assertions.
- Same connection sequential Tenant A/Tenant B leak test after commit, rollback and exception.
- Nested same-context success and different-context rejection.
- Queue retry and cross-tenant batch isolation.
- Global auth role denied tenant tables; tenant role denied global secrets/blind indexes/global approvals.
- Transaction retry re-establishes context and preserves idempotency.
- Context/log/telemetry secret and PII leakage scan.

## 9. Bootstrap handoff requirements

RP-006 must name the actual Laravel integration classes/providers, connection names, static architecture rules, transaction/retry policy, queue middleware and test harness that implement these responsibilities. Package/framework compatibility must be proven against the locked Laravel/PHP/PostgreSQL versions.

Until RP-003 specialist acceptance, RP-004/RP-005 completion, RP-006 approval and explicit execution authority, this contract does not permit creating middleware, service providers, connections, roles, policies or tests.

## 10. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-28 | Recorded DEC-060 transaction-bound tenant context, separate global security/approval roles, queue/scheduler isolation and leak-test contract | DOCUMENTATION-ONLY; SPECIALIST CONFORMANCE PENDING |
