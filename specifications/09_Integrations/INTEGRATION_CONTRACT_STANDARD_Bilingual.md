# Integration Contract Standard / ইন্টিগ্রেশন কনট্রাক্ট মান

Status: CONTROLLED TEMPLATE — SYSTEM-SPECIFIC APPROVAL REQUIRED  
Version: 1.0.0

Each integration contract must state: ID/owner, business purpose, system of record, direction, protocol/version, authentication/authorization, tenant/data scope, schema and compatibility policy, PII/classification, encryption, idempotency, ordering, timeout/retry/backoff/dead-letter, rate limit, correlation/audit, SLA/freshness, reconciliation, monitoring/on-call, sandbox/test fixtures, cutover, rollback and termination/data-retention rules.

## Mandatory failure behaviour

- Authentication, signature, scope or schema failure is rejected and audited.
- Retriable and terminal errors are explicitly classified; unlimited retry is prohibited.
- Financial, stock, genealogy or compliance-impacting delivery uses durable outbox/inbox or an approved equivalent.
- Replay is idempotent; partial success has a deterministic reconciliation path.
- Secrets never appear in source, logs, fixtures or evidence.
- FPA-006 approval is required before a listed external system becomes implementation scope.
