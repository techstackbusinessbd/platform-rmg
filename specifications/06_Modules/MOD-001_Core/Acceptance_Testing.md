# Core Acceptance Criteria and Tests

Status: LEGACY UMBRELLA CATALOGUE — RP-005 disposition and written atomic cases constructed; specialist review pending

| AC ID | Acceptance criterion | Test ID |
|---|---|---|
| CORE-AC-001 | A scoped organization administrator cannot view or modify another company's records. | CORE-TC-001 |
| CORE-AC-002 | A factory cannot be assigned to a different company through API manipulation. | CORE-TC-002 |
| CORE-AC-003 | A user with no active organization assignment cannot enter a tenant context. | CORE-TC-003 |
| CORE-AC-004 | A security administrator cannot grant a permission or scope they do not possess. | CORE-TC-004 |
| CORE-AC-005 | Suspending a user blocks new authenticated activity and records actor, reason, and timestamp. | CORE-TC-005 |
| CORE-AC-006 | Revoking a role invalidates effective authorization without deleting history. | CORE-TC-006 |
| CORE-AC-007 | The last active system administrator cannot remove their final administrative access. | CORE-TC-007 |
| CORE-AC-008 | Every role, scope, and user-status change produces an immutable redacted audit event. | CORE-TC-008 |
| CORE-AC-009 | Audit search and export return only records inside the auditor's authorized scope. | CORE-TC-009 |
| CORE-AC-010 | A stale administrative update returns a version conflict and does not overwrite newer data. | CORE-TC-010 |
| CORE-AC-011 | Deactivated organization records remain visible in historical references but cannot receive new transactions. | CORE-TC-011 |
| CORE-AC-012 | API validation, authorization, and error envelopes follow the shared API contract. | CORE-TC-012 |
| CORE-AC-013 | A routine local invitation is bound to the intended named identity, is single use and expiring, and reissue revokes the prior pending invitation. | CORE-TC-013 |
| CORE-AC-014 | Ambiguous, duplicate, stale or out-of-order provisioning identity data fails closed without linking or elevating an account. | CORE-TC-014 |
| CORE-AC-015 | SSO login, IdP groups and HR/SCIM attributes cannot directly grant ERP roles, permissions or organization scope. | CORE-TC-015 |
| CORE-AC-016 | Authoritative offboarding disables access, revokes active sessions/tokens and pending requests, and retains historical identity references. | CORE-TC-016 |
| CORE-AC-017 | The fixed DEC-027 dataset, environment and steady/peak request mix achieve every operation-class P50/P95/P99 threshold. | CORE-TC-017 |
| CORE-AC-018 | Unexpected server errors remain below 0.5%, unexpected timeouts are zero, and authorization/tenant-scope correctness has zero failures under load. | CORE-TC-018 |
| CORE-AC-019 | A 100,000-row authorized export starts within 30 seconds and completes within 5 minutes without exceeding caller scope. | CORE-TC-019 |
| CORE-AC-020 | A two-hour steady soak has no resource leak and no more than 20% sustained latency degradation. | CORE-TC-020 |
| CORE-AC-021 | After approved peak load ends, steady-state P95 recovers within 5 minutes. | CORE-TC-021 |
| CORE-AC-022 | Three reproducible runs record complete evidence; the median run passes every performance threshold and every run passes correctness/security gates. | CORE-TC-022 |

## Mandatory test variants

Each permission-sensitive test covers allowed, unauthenticated, unauthorized-role, wrong-tenant, inactive-assignment, and expired-assignment cases where applicable.

The current cases predate the RP-002 v1.2 atomic catalogue. They remain evidence topics, not complete traceability. RP-005 must map or supersede each case against `CORE-FR-101..231`, `CORE-NFR-101..148`, `CORE-ERR-001..036`, deterministic `AT-{REQUIREMENT-ID}` topics, permissions, UI states and RP-004 operations without reusing a test ID for a different assertion.

RP-005 preserves these 22 IDs as umbrella topics in the [Legacy Case Disposition](../../../development/RP-005_LEGACY_CASE_DISPOSITION_Bilingual.md) and defines planned atomic cases in the [Written Case Specifications](../../../development/RP-005_EXECUTABLE_CASE_SPECIFICATIONS_Bilingual.md). No case has been executed.
