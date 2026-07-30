# RP-005 Governed Fixture Catalogue / নিয়ন্ত্রিত Fixture Catalogue

| Field | Value |
|---|---|
| Document ID | RP005-D10 |
| Version | 1.0.0 |
| Status | DOCUMENTATION REMEDIATION COMPLETE — RUNTIME NOT EXECUTED |
| Authority | RP005-DEC-008 Option A; RP005-REV-F-004/F-005 treatment scope |

## 1. Purpose and boundary

This catalogue replaces ambiguous aliases with deterministic, non-production values. `${...}` values are exact secret-provider references, not literal credentials. Real PII, production secrets and reusable authenticators remain prohibited. Every run uses `run_id=RP005-RUN-0001`, fixed clock `2026-08-01T04:00:00Z`, locale `bn-BD`, timezone `Asia/Dhaka` and correlation ID `018f0000-0000-7000-8000-000000009001`.

## 2. Organization fixtures

| ID | UUID | Tenant | State | Exact attributes |
|---|---|---|---|---|
| `TENANT-A` | `018f0000-0000-7000-8000-000000000001` | self | ACTIVE | code `TEN-A`; name `RP005 Tenant A`; timezone `Asia/Dhaka` |
| `TENANT-B` | `018f0000-0000-7000-8000-000000000002` | self | ACTIVE | code `TEN-B`; deliberately unauthorized |
| `COMPANY-A` | `018f0000-0000-7000-8000-000000000101` | TENANT-A | ACTIVE; version 1 | code `COM-A`; currency `BDT` |
| `COMPANY-B` | `018f0000-0000-7000-8000-000000000102` | TENANT-B | ACTIVE; version 1 | cross-tenant denial target |
| `FACTORY-A` | `018f0000-0000-7000-8000-000000000201` | TENANT-A/COMPANY-A | ACTIVE; version 1 | code `FAC-A` |
| `UNIT-A` | `018f0000-0000-7000-8000-000000000301` | FACTORY-A | ACTIVE; version 1 | code `UNT-A` |
| `DEPARTMENT-A` | `018f0000-0000-7000-8000-000000000401` | UNIT-A | ACTIVE; version 1 | code `DEP-A` |
| `FLOOR-A` | `018f0000-0000-7000-8000-000000000501` | UNIT-A | ACTIVE; version 1 | code `FLR-A` |
| `LINE-A` | `018f0000-0000-7000-8000-000000000601` | UNIT-A; no floor parent | ACTIVE; version 1 | code `LIN-A` |

## 3. Actor and security fixtures

| ID | Exact identity/scope | Expected use |
|---|---|---|
| `ACTOR-ALLOWED` | user `018f0000-0000-7000-8000-000000000701`; TENANT-A/COMPANY-A grant; required atomic permission; session `${RP005_TEST_SESSION_ALLOWED}` | success cases |
| `ACTOR-NO-PERMISSION` | user `018f0000-0000-7000-8000-000000000702`; same scope; permission absent | `PERMISSION_DENIED` |
| `ACTOR-WRONG-TENANT` | user `018f0000-0000-7000-8000-000000000703`; TENANT-B only | `SCOPE_DENIED` against TENANT-A target |
| `ACTOR-CHECKER` | user `018f0000-0000-7000-8000-000000000704`; independent checker; five-minute WebAuthn step-up | MC-1/MC-2 approval |
| `ACTOR-EXPIRED-SESSION` | allowed identity with session absolute expiry `2026-08-01T03:59:59Z` | `SESSION_EXPIRED` |
| `ACTOR-REVOKED-SESSION` | allowed identity with revoked session at `2026-08-01T03:55:00Z` | `SESSION_REVOKED` |

Secret references: `${RP005_TEST_SECRET_VALID_PASSWORD}`, `${RP005_TEST_SECRET_INVALID_PASSWORD}`, `${RP005_TEST_CSRF_ALLOWED}`, `${RP005_TEST_SESSION_ALLOWED}`, `${RP005_TEST_SECRET_RESET_TOKEN}`, `${RP005_TEST_SECRET_TOTP}`, `${RP005_TEST_SECRET_WEBAUTHN_ASSERTION}`. The harness must resolve them from an isolated test secret provider and must never print them.

## 4. Version, request and lifecycle fixtures

| Fixture | Exact value |
|---|---|
| Current ETag | `"v1"` |
| Stale ETag | `"v0"` |
| Idempotency success key | `rp005-run-0001-operation-success` |
| Replay-same key | same key and byte-identical payload |
| Replay-conflict key | same key with `reason=RP-005 conflicting replay` |
| Valid start/end | `2026-08-01T04:00:00Z` / `2026-08-31T04:00:00Z` |
| Invalid period | end `2026-08-01T03:59:59Z` |
| Active invitation | ID `018f0000-0000-7000-8000-000000001101`; expires `2026-08-01T04:30:00Z` |
| Expired invitation | ID `018f0000-0000-7000-8000-000000001102`; expired `2026-08-01T03:59:59Z` |
| Pending approval | request `018f0000-0000-7000-8000-000000001201`; version 1; maker ACTOR-ALLOWED |
| Legal hold | `018f0000-0000-7000-8000-000000002301`; ACTIVE over audit class/date range |

## 5. Exact isolation and cleanup

1. Create one database/schema namespace or transaction-owned fixture set identified by `RP005-RUN-0001`.
2. Set tenant context from the authenticated membership; request-supplied tenant values are never authority.
3. After each error case, compare row counts, version values and audit business-event count to the pre-request snapshot; delta must be zero except the explicitly required redacted security-attempt event.
4. After a success case, assert exactly the operation-specific row/version transition and one correlation-linked redacted audit event where the operation is a business/security mutation.
5. Cleanup mutable test rows in reverse foreign-key order. Preserve immutable evidence and mark it retired with the run ID.

## 6. Validation checklist

- [x] Tenant, actor, resource, version, time and correlation values are concrete.
- [x] Secrets use exact non-printable provider references.
- [x] Wrong-tenant, missing-permission, expired-session and stale-version fixtures are distinct.
- [x] Cleanup and immutable-evidence treatment are deterministic.
- [ ] Runtime fixture creation and cleanup evidence — NOT EXECUTED; implementation authority required.

## 7. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-29 | Added deterministic governed fixtures for Option A remediation | DOCUMENTATION COMPLETE; NOT EXECUTED |
