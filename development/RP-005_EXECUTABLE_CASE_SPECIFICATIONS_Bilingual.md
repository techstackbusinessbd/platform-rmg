# RP-005 Executable Written Case Specifications / লিখিত Executable Cases

| Field | Value |
|---|---|
| Version | 2.0.0 |
| Status | REQUIREMENT-LEVEL CASE NARRATIVES — EXACT EXECUTION CONTRACTS ADDED; NOT EXECUTED |
| New cases | 364 (`CORE-TC-023..CORE-TC-386`) |
| Runtime PASS/FAIL evidence | NONE |
| Executable test/code authority | NOT GRANTED |

These 364 records preserve requirement-level acceptance narratives and their original stable IDs. They are not standalone execution authority. Concrete values are governed by the [Fixture Catalogue](RP-005_GOVERNED_FIXTURE_CATALOG_Bilingual.md); separately countable API success/error/security/state cases are in the [Exact Operation Case Catalogue](RP-005_EXACT_OPERATION_CASE_CATALOG_Bilingual.md); DEC-027 cases are in the [Exact NFR Catalogue](RP-005_EXACT_NFR_CASE_CATALOG_Bilingual.md); and every atomic requirement resolves through the [Exact-Case Atomic RTM Addendum](RP-005_EXACT_CASE_ATOMIC_RTM_ADDENDUM_Bilingual.md). When this file uses a symbolic alias, the catalogue's exact value is mandatory. Real PII, literal credentials and secrets are prohibited.

## CORE-TC-023 — CORE-BR-001 — PRIMARY

- Authority: `AT-CORE-BR-001` — All ERP data access must be restricted to the user's authorized tenant and organization scope.
- Profile: `META-BR`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-101`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “All ERP data access must be restricted to the user's authorized tenant and organization scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-024 — CORE-BR-002 — PRIMARY

- Authority: `AT-CORE-BR-002` — User capabilities must be controlled by atomic permissions grouped through roles.
- Profile: `META-BR`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-127`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “User capabilities must be controlled by atomic permissions grouped through roles.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-025 — CORE-BR-003 — PRIMARY

- Authority: `AT-CORE-BR-003` — Security- and business-significant changes must be traceable without overwriting history.
- Profile: `META-BR`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-135`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Security- and business-significant changes must be traceable without overwriting history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-026 — CORE-BR-004 — PRIMARY

- Authority: `AT-CORE-BR-004` — Organization and access master data must be reused consistently by every module.
- Profile: `META-BR`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-101`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Organization and access master data must be reused consistently by every module.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-027 — CORE-BR-005 — PRIMARY

- Authority: `AT-CORE-BR-005` — Routine identities must follow DEC-025/028 governed provisioning without allowing an external source to grant ERP authorization.
- Profile: `META-BR`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Routine identities must follow DEC-025/028 governed provisioning without allowing an external source to grant ERP authorization.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-028 — CORE-BR-006 — PRIMARY

- Authority: `AT-CORE-BR-006` — Foundation/Core performance must be reproducible and accepted against DEC-027 rather than an unqualified average response time.
- Profile: `META-BR`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Foundation/Core performance must be reproducible and accepted against DEC-027 rather than an unqualified average response time.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-029 — CORE-FR-101 — PRIMARY

- Authority: `AT-CORE-FR-101` — An authorized user can list organization nodes inside the active authorized scope.
- Profile: `META-ORG`
- Exact API/system target: GET `/api/v1/organizations` (`CORE-API-153`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-101`, `CORE-DB-104`, `CORE-DB-105`, `CORE-DB-106`, `CORE-DB-107`, `CORE-DB-108`, `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized user can list organization nodes inside the active authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-030 — CORE-FR-102 — PRIMARY

- Authority: `AT-CORE-FR-102` — An authorized user can view one organization node inside the active authorized scope.
- Profile: `META-ORG`
- Exact API/system target: GET `/api/v1/organizations/{organization_type}/{organization_id}` (`CORE-API-154`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-101`, `CORE-DB-104`, `CORE-DB-105`, `CORE-DB-106`, `CORE-DB-107`, `CORE-DB-108`, `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized user can view one organization node inside the active authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-031 — CORE-FR-103 — PRIMARY

- Authority: `AT-CORE-FR-103` — An authorized administrator can create one company inside the tenant.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/companies` (`CORE-API-155`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one company inside the tenant.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-032 — CORE-FR-104 — PRIMARY

- Authority: `AT-CORE-FR-104` — An authorized administrator can update editable fields of one company.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/companies/{company_id}` (`CORE-API-156`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one company.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-033 — CORE-FR-105 — PRIMARY

- Authority: `AT-CORE-FR-105` — An authorized administrator can activate one eligible inactive company.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/companies/{company_id}/activate` (`CORE-API-157`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive company.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-034 — CORE-FR-106 — PRIMARY

- Authority: `AT-CORE-FR-106` — An authorized administrator can deactivate one eligible active company with reason.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/companies/{company_id}/deactivate` (`CORE-API-158`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active company with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-035 — CORE-FR-107 — PRIMARY

- Authority: `AT-CORE-FR-107` — An authorized administrator can create one factory under an active company.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/factories` (`CORE-API-159`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-105`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one factory under an active company.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-036 — CORE-FR-108 — PRIMARY

- Authority: `AT-CORE-FR-108` — An authorized administrator can update editable fields of one factory.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/factories/{factory_id}` (`CORE-API-160`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-105`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one factory.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-037 — CORE-FR-109 — PRIMARY

- Authority: `AT-CORE-FR-109` — An authorized administrator can activate one eligible inactive factory.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/factories/{factory_id}/activate` (`CORE-API-161`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-105`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive factory.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-038 — CORE-FR-110 — PRIMARY

- Authority: `AT-CORE-FR-110` — An authorized administrator can deactivate one eligible active factory with reason.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/factories/{factory_id}/deactivate` (`CORE-API-162`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-105`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active factory with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-039 — CORE-FR-111 — PRIMARY

- Authority: `AT-CORE-FR-111` — An authorized administrator can create one unit under an active factory.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/units` (`CORE-API-163`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-106`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one unit under an active factory.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-040 — CORE-FR-112 — PRIMARY

- Authority: `AT-CORE-FR-112` — An authorized administrator can update editable fields of one unit.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/units/{unit_id}` (`CORE-API-164`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-106`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-041 — CORE-FR-113 — PRIMARY

- Authority: `AT-CORE-FR-113` — An authorized administrator can activate one eligible inactive unit.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/units/{unit_id}/activate` (`CORE-API-165`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-106`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-042 — CORE-FR-114 — PRIMARY

- Authority: `AT-CORE-FR-114` — An authorized administrator can deactivate one eligible active unit with reason.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/units/{unit_id}/deactivate` (`CORE-API-166`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-106`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active unit with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-043 — CORE-FR-115 — PRIMARY

- Authority: `AT-CORE-FR-115` — An authorized administrator can create one department under an active unit.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/departments` (`CORE-API-167`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one department under an active unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-044 — CORE-FR-116 — PRIMARY

- Authority: `AT-CORE-FR-116` — An authorized administrator can update editable fields of one department.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/departments/{department_id}` (`CORE-API-168`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one department.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-045 — CORE-FR-117 — PRIMARY

- Authority: `AT-CORE-FR-117` — An authorized administrator can activate one eligible inactive department.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/departments/{department_id}/activate` (`CORE-API-169`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive department.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-046 — CORE-FR-118 — PRIMARY

- Authority: `AT-CORE-FR-118` — An authorized administrator can deactivate one eligible active department with reason.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/departments/{department_id}/deactivate` (`CORE-API-170`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active department with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-047 — CORE-FR-119 — PRIMARY

- Authority: `AT-CORE-FR-119` — The system rejects an organization relationship whose required parent does not exist.
- Profile: `META-ORG`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`, `CORE-DB-105`, `CORE-DB-106`, `CORE-DB-107`, `CORE-DB-108`, `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system rejects an organization relationship whose required parent does not exist.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-048 — CORE-FR-120 — PRIMARY

- Authority: `AT-CORE-FR-120` — The system rejects a circular organization relationship.
- Profile: `META-ORG`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system rejects a circular organization relationship.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-049 — CORE-FR-121 — PRIMARY

- Authority: `AT-CORE-FR-121` — The system rejects a cross-tenant or cross-company relationship that violates the approved hierarchy.
- Profile: `META-ORG`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`, `CORE-DB-105`, `CORE-DB-106`, `CORE-DB-107`, `CORE-DB-108`, `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system rejects a cross-tenant or cross-company relationship that violates the approved hierarchy.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-050 — CORE-FR-122 — PRIMARY

- Authority: `AT-CORE-FR-122` — An authorized installation process can read the current initialization state without exposing a bootstrap secret.
- Profile: `META-AUTH`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-144`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized installation process can read the current initialization state without exposing a bootstrap secret.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-051 — CORE-FR-123 — PRIMARY

- Authority: `AT-CORE-FR-123` — An authorized protected CLI operator can issue the one-time named bootstrap invitation defined by DEC-019/035.
- Profile: `META-AUTH`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized protected CLI operator can issue the one-time named bootstrap invitation defined by DEC-019/035.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-052 — CORE-FR-124 — PRIMARY

- Authority: `AT-CORE-FR-124` — The intended bootstrap administrator can activate before the 30-minute bootstrap invitation expires.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/bootstrap/activate` (`CORE-API-101`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The intended bootstrap administrator can activate before the 30-minute bootstrap invitation expires.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-053 — CORE-FR-125 — PRIMARY

- Authority: `AT-CORE-FR-125` — Successful initial setup atomically retires bootstrap capability.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/bootstrap/activate` (`CORE-API-101`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Successful initial setup atomically retires bootstrap capability.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-054 — CORE-FR-126 — PRIMARY

- Authority: `AT-CORE-FR-126` — An eligible named web user can authenticate through the approved Sanctum stateful session channel.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-111`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An eligible named web user can authenticate through the approved Sanctum stateful session channel.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-055 — CORE-FR-127 — PRIMARY

- Authority: `AT-CORE-FR-127` — The system rejects authentication for an invalid, held, locked, suspended, deactivated, expired or tenant-ineligible identity without account enumeration.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-103`, `CORE-DB-111`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system rejects authentication for an invalid, held, locked, suspended, deactivated, expired or tenant-ineligible identity without account enumeration.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-056 — CORE-FR-128 — PRIMARY

- Authority: `AT-CORE-FR-128` — An authenticated user can log out and invalidate the current server session.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/logout` (`CORE-API-104`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user can log out and invalidate the current server session.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-057 — CORE-FR-129 — PRIMARY

- Authority: `AT-CORE-FR-129` — An eligible user can request a password-reset message without revealing whether an account exists.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An eligible user can request a password-reset message without revealing whether an account exists.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-058 — CORE-FR-130 — PRIMARY

- Authority: `AT-CORE-FR-130` — An eligible user can complete a valid single-use password reset before expiry.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`, `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An eligible user can complete a valid single-use password reset before expiry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-059 — CORE-FR-131 — PRIMARY

- Authority: `AT-CORE-FR-131` — An authenticated user can change their password after satisfying current-secret and reauthentication controls.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-change` (`CORE-API-107`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user can change their password after satisfying current-secret and reauthentication controls.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-060 — CORE-FR-132 — PRIMARY

- Authority: `AT-CORE-FR-132` — A user can enroll an authenticator allowed for their DEC-022 tier.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “A user can enroll an authenticator allowed for their DEC-022 tier.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-061 — CORE-FR-133 — PRIMARY

- Authority: `AT-CORE-FR-133` — A user can complete an approved MFA challenge for authentication or privileged step-up.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “A user can complete an approved MFA challenge for authentication or privileged step-up.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-062 — CORE-FR-134 — PRIMARY

- Authority: `AT-CORE-FR-134` — An authorized recovery workflow can replace a lost authenticator without bypassing DEC-022/024 separation controls.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/reject` (`CORE-API-116`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized recovery workflow can replace a lost authenticator without bypassing DEC-022/024 separation controls.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-063 — CORE-FR-135 — PRIMARY

- Authority: `AT-CORE-FR-135` — An authenticated user can list their active sessions without viewing credential material.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user can list their active sessions without viewing credential material.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-064 — CORE-FR-136 — PRIMARY

- Authority: `AT-CORE-FR-136` — An authenticated user can revoke one of their active sessions.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/sessions/{session_id}/revoke` (`CORE-API-119`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user can revoke one of their active sessions.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-065 — CORE-FR-137 — PRIMARY

- Authority: `AT-CORE-FR-137` — An authorized administrator can revoke a target user's active sessions with reason and audit.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/users/{user_id}/sessions/revoke` (`CORE-API-120`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can revoke a target user's active sessions with reason and audit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-066 — CORE-FR-138 — PRIMARY

- Authority: `AT-CORE-FR-138` — An authenticated user can list only active organization contexts assigned to them.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/me` (`CORE-API-103`); GET `/api/v1/contexts` (`CORE-API-121`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-110`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user can list only active organization contexts assigned to them.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-067 — CORE-FR-139 — PRIMARY

- Authority: `AT-CORE-FR-139` — An authenticated user can switch to one authorized organization context and create the required audit event.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/context-switches` (`CORE-API-122`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user can switch to one authorized organization context and create the required audit event.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-068 — CORE-FR-140 — PRIMARY

- Authority: `AT-CORE-FR-140` — An authorized operator can issue a named routine invitation with source, requester, structured business reason, applicable sponsor/reference, intended organization scope/profile and effective period.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations` (`CORE-API-124`); GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations` (`CORE-API-126`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-118`, `CORE-DB-119`, `CORE-DB-125`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized operator can issue a named routine invitation with source, requester, structured business reason, applicable sponsor/reference, intended organization scope/profile and effective period.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-069 — CORE-FR-141 — PRIMARY

- Authority: `AT-CORE-FR-141` — The system attempts approved-channel dispatch within 5 minutes of routine invitation issuance.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations` (`CORE-API-126`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-120`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system attempts approved-channel dispatch within 5 minutes of routine invitation issuance.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-070 — CORE-FR-142 — PRIMARY

- Authority: `AT-CORE-FR-142` — The system records delivered, failed or unknown provider outcome within 30 minutes and alerts operator/sponsor on failed or unknown outcome.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-120`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system records delivered, failed or unknown provider outcome within 30 minutes and alerts operator/sponsor on failed or unknown outcome.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-071 — CORE-FR-143 — PRIMARY

- Authority: `AT-CORE-FR-143` — An authorized operator can reissue with reason; reissue atomically revokes the prior pending invitation and enforces three attempts per rolling 24 hours.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations` (`CORE-API-124`); GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations/{invitation_id}/reissue` (`CORE-API-127`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-120`, `CORE-DB-125`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized operator can reissue with reason; reissue atomically revokes the prior pending invitation and enforces three attempts per rolling 24 hours.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-072 — CORE-FR-144 — PRIMARY

- Authority: `AT-CORE-FR-144` — An authorized operator can revoke one pending routine invitation with reason.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations` (`CORE-API-124`); GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations/{invitation_id}/revoke` (`CORE-API-128`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-125`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized operator can revoke one pending routine invitation with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-073 — CORE-FR-145 — PRIMARY

- Authority: `AT-CORE-FR-145` — The system expires an unconsumed routine invitation 24 hours after issuance.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations/{invitation_id}/reissue` (`CORE-API-127`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-125`, `CORE-DB-143`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system expires an unconsumed routine invitation 24 hours after issuance.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-074 — CORE-FR-146 — PRIMARY

- Authority: `AT-CORE-FR-146` — The intended user can activate once through a valid routine invitation after identity, source, scope, role request and MFA-tier validation.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/invitations/{invitation_id}/activate` (`CORE-API-129`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-118`, `CORE-DB-119`, `CORE-DB-125`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The intended user can activate once through a valid routine invitation after identity, source, scope, role request and MFA-tier validation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-075 — CORE-FR-147 — PRIMARY

- Authority: `AT-CORE-FR-147` — The system quarantines ambiguous/duplicate/stale/out-of-order identity data without linking or elevating an account.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/invitations/{invitation_id}/activate` (`CORE-API-129`); GET `/api/v1/identity-reconciliation-cases` (`CORE-API-135`); GET `/api/v1/identity-reconciliation-cases/{case_id}` (`CORE-API-136`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-118`, `CORE-DB-122`, `CORE-DB-123`, `CORE-DB-125`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system quarantines ambiguous/duplicate/stale/out-of-order identity data without linking or elevating an account.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-076 — CORE-FR-148 — PRIMARY

- Authority: `AT-CORE-FR-148` — An explicitly authorized reviewer can resolve one quarantined identity case with reason and immutable evidence.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/identity-reconciliation-cases` (`CORE-API-135`); GET `/api/v1/identity-reconciliation-cases/{case_id}` (`CORE-API-136`); POST `/api/v1/identity-reconciliation-cases/{case_id}/resolve` (`CORE-API-137`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-122`, `CORE-DB-123`, `CORE-DB-125`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An explicitly authorized reviewer can resolve one quarantined identity case with reason and immutable evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-077 — CORE-FR-149 — PRIMARY

- Authority: `AT-CORE-FR-149` — An authorized user can list users only inside their active authorized organization scope.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/users` (`CORE-API-138`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized user can list users only inside their active authorized organization scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-078 — CORE-FR-150 — PRIMARY

- Authority: `AT-CORE-FR-150` — An authorized user can view one user profile only inside their active authorized organization scope.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/users/{user_id}` (`CORE-API-139`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized user can view one user profile only inside their active authorized organization scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-079 — CORE-FR-151 — PRIMARY

- Authority: `AT-CORE-FR-151` — An authorized administrator can suspend one active user immediately with reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/suspend` (`CORE-API-140`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can suspend one active user immediately with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-080 — CORE-FR-152 — PRIMARY

- Authority: `AT-CORE-FR-152` — An authorized security action can lock one user immediately with reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/lock` (`CORE-API-141`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized security action can lock one user immediately with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-081 — CORE-FR-153 — PRIMARY

- Authority: `AT-CORE-FR-153` — An authorized administrator can unlock one eligible locked user after revalidation.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/unlock` (`CORE-API-142`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can unlock one eligible locked user after revalidation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-082 — CORE-FR-154 — PRIMARY

- Authority: `AT-CORE-FR-154` — An authorized administrator can deactivate one user immediately with reason while retaining historical references.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/deactivate` (`CORE-API-143`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one user immediately with reason while retaining historical references.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-083 — CORE-FR-155 — PRIMARY

- Authority: `AT-CORE-FR-155` — An authorized workflow can reinstate one eligible user through the applicable DEC-024 class.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/reinstate` (`CORE-API-144`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized workflow can reinstate one eligible user through the applicable DEC-024 class.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-084 — CORE-FR-156 — PRIMARY

- Authority: `AT-CORE-FR-156` — The system notifies a sponsored non-employee's sponsor 14 and 3 days before access expiry.
- Profile: `META-PROV`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-124`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system notifies a sponsored non-employee's sponsor 14 and 3 days before access expiry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-085 — CORE-FR-157 — PRIMARY

- Authority: `AT-CORE-FR-157` — The system automatically deactivates sponsored non-employee access at the earlier contract end or 90-day grant limit.
- Profile: `META-PROV`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-124`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system automatically deactivates sponsored non-employee access at the earlier contract end or 90-day grant limit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-086 — CORE-FR-158 — PRIMARY

- Authority: `AT-CORE-FR-158` — Authoritative offboarding revokes sessions/tokens and pending invitations/access requests while retaining history.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/invitations/{invitation_id}/activate` (`CORE-API-129`); POST `/api/v1/users/{user_id}/suspend` (`CORE-API-140`); POST `/api/v1/users/{user_id}/deactivate` (`CORE-API-143`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Authoritative offboarding revokes sessions/tokens and pending invitations/access requests while retaining history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-087 — CORE-FR-159 — PRIMARY

- Authority: `AT-CORE-FR-159` — An authenticated user can view their own profile, effective roles and authorized contexts.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/auth/me` (`CORE-API-103`); GET `/api/v1/contexts` (`CORE-API-121`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-110`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user can view their own profile, effective roles and authorized contexts.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-088 — CORE-FR-160 — PRIMARY

- Authority: `AT-CORE-FR-160` — An authorized administrator can grant one organization assignment inside their grantable scope with effective period and reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/organization-assignments` (`CORE-API-146`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`, `CORE-DB-129`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can grant one organization assignment inside their grantable scope with effective period and reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-089 — CORE-FR-161 — PRIMARY

- Authority: `AT-CORE-FR-161` — An authorized administrator can change the effective period of one non-sponsored organization assignment through the applicable approval class; sponsored renewal must use a successor grant.
- Profile: `META-PROV`
- Exact API/system target: PATCH `/api/v1/users/{user_id}/organization-assignments/{assignment_id}` (`CORE-API-147`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`, `CORE-DB-129`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can change the effective period of one non-sponsored organization assignment through the applicable approval class; sponsored renewal must use a successor grant.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-090 — CORE-FR-162 — PRIMARY

- Authority: `AT-CORE-FR-162` — An authorized administrator can revoke one organization assignment immediately with reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/organization-assignments/{assignment_id}/revoke` (`CORE-API-148`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`, `CORE-DB-129`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can revoke one organization assignment immediately with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-091 — CORE-FR-163 — PRIMARY

- Authority: `AT-CORE-FR-163` — The system stops an expired organization assignment from authorizing access.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/organization-assignments/{assignment_id}/revoke` (`CORE-API-148`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-110`, `CORE-DB-129`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system stops an expired organization assignment from authorizing access.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-092 — CORE-FR-164 — PRIMARY

- Authority: `AT-CORE-FR-164` — An authorized user can list roles and atomic permissions inside their visible scope.
- Profile: `META-RBAC`
- Exact API/system target: GET `/api/v1/roles` (`CORE-API-179`); GET `/api/v1/permissions` (`CORE-API-180`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`, `CORE-DB-127`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized user can list roles and atomic permissions inside their visible scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-093 — CORE-FR-165 — PRIMARY

- Authority: `AT-CORE-FR-165` — An authorized security administrator can create one named role inside an allowed scope.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles` (`CORE-API-181`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can create one named role inside an allowed scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-094 — CORE-FR-166 — PRIMARY

- Authority: `AT-CORE-FR-166` — An authorized security administrator can update editable metadata of one role.
- Profile: `META-RBAC`
- Exact API/system target: PATCH `/api/v1/roles/{role_id}` (`CORE-API-182`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can update editable metadata of one role.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-095 — CORE-FR-167 — PRIMARY

- Authority: `AT-CORE-FR-167` — An authorized security administrator can activate one eligible role.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/activate` (`CORE-API-183`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can activate one eligible role.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-096 — CORE-FR-168 — PRIMARY

- Authority: `AT-CORE-FR-168` — An authorized security administrator can deactivate one eligible role without deleting assignment history.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/deactivate` (`CORE-API-184`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can deactivate one eligible role without deleting assignment history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-097 — CORE-FR-169 — PRIMARY

- Authority: `AT-CORE-FR-169` — An authorized security administrator can attach one grantable atomic permission to one role.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/permissions` (`CORE-API-185`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-127`, `CORE-DB-128`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can attach one grantable atomic permission to one role.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-098 — CORE-FR-170 — PRIMARY

- Authority: `AT-CORE-FR-170` — An authorized security administrator can detach one atomic permission from one role.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/permissions/{permission_id}/detach` (`CORE-API-186`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-127`, `CORE-DB-128`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can detach one atomic permission from one role.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-099 — CORE-FR-171 — PRIMARY

- Authority: `AT-CORE-FR-171` — An authorized maker can submit one role/permission/scope grant or elevation request with target, delta, effective period and reason.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests` (`CORE-API-187`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized maker can submit one role/permission/scope grant or elevation request with target, delta, effective period and reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-100 — CORE-FR-172 — PRIMARY

- Authority: `AT-CORE-FR-172` — The maker can cancel one pending access request that has not been applied.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests/{request_id}/cancel` (`CORE-API-188`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The maker can cancel one pending access request that has not been applied.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-101 — CORE-FR-173 — PRIMARY

- Authority: `AT-CORE-FR-173` — An independent authorized non-target checker can approve one eligible MC-1/MC-2 request after required step-up.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests/{request_id}/approve` (`CORE-API-189`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An independent authorized non-target checker can approve one eligible MC-1/MC-2 request after required step-up.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-102 — CORE-FR-174 — PRIMARY

- Authority: `AT-CORE-FR-174` — An independent authorized non-target checker can reject one pending MC-1/MC-2 request with reason.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests/{request_id}/reject` (`CORE-API-190`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An independent authorized non-target checker can reject one pending MC-1/MC-2 request with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-103 — CORE-FR-175 — PRIMARY

- Authority: `AT-CORE-FR-175` — The system can atomically apply one approved, unchanged, unexpired access request once.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests/{request_id}/approve` (`CORE-API-189`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-129`, `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system can atomically apply one approved, unchanged, unexpired access request once.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-104 — CORE-FR-176 — PRIMARY

- Authority: `AT-CORE-FR-176` — An authorized actor can immediately revoke/reduce/lock/suspend/deactivate through MC-0 with reason, notification and audit.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/deactivate` (`CORE-API-184`); POST `/api/v1/roles/{role_id}/permissions/{permission_id}/detach` (`CORE-API-186`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-128`, `CORE-DB-129`, `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized actor can immediately revoke/reduce/lock/suspend/deactivate through MC-0 with reason, notification and audit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-105 — CORE-FR-177 — PRIMARY

- Authority: `AT-CORE-FR-177` — The system rejects self-grant, self-approval and checker-as-target requests.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests` (`CORE-API-187`); POST `/api/v1/access-requests/{request_id}/approve` (`CORE-API-189`); POST `/api/v1/access-requests/{request_id}/reject` (`CORE-API-190`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system rejects self-grant, self-approval and checker-as-target requests.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-106 — CORE-FR-178 — PRIMARY

- Authority: `AT-CORE-FR-178` — The system rejects any grant or approval beyond the actor's grantable permission or organization scope.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests` (`CORE-API-187`); POST `/api/v1/access-requests/{request_id}/approve` (`CORE-API-189`); POST `/api/v1/access-requests/{request_id}/reject` (`CORE-API-190`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`, `CORE-DB-128`, `CORE-DB-129`, `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system rejects any grant or approval beyond the actor's grantable permission or organization scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-107 — CORE-FR-179 — PRIMARY

- Authority: `AT-CORE-FR-179` — An authorized Incident Commander can activate one DEC-024 restricted emergency-access grant with incident reference and Tier-1 step-up.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/emergency-access-grants` (`CORE-API-191`); GET `/api/v1/emergency-access-grants/{grant_id}` (`CORE-API-192`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-131`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized Incident Commander can activate one DEC-024 restricted emergency-access grant with incident reference and Tier-1 step-up.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-108 — CORE-FR-180 — PRIMARY

- Authority: `AT-CORE-FR-180` — The system automatically revokes emergency access no later than 60 minutes after activation.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/emergency-access-grants` (`CORE-API-191`); GET `/api/v1/emergency-access-grants/{grant_id}` (`CORE-API-192`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-131`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system automatically revokes emergency access no later than 60 minutes after activation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-109 — CORE-FR-181 — PRIMARY

- Authority: `AT-CORE-FR-181` — An independent Security reviewer can record the required emergency-access review within 4 hours.
- Profile: `META-RBAC`
- Exact API/system target: GET `/api/v1/emergency-access-grants/{grant_id}` (`CORE-API-192`); POST `/api/v1/emergency-access-grants/{grant_id}/reviews` (`CORE-API-193`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-131`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An independent Security reviewer can record the required emergency-access review within 4 hours.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-110 — CORE-FR-182 — PRIMARY

- Authority: `AT-CORE-FR-182` — The system schedules and records MC-1 90-day and MC-2 180-day access recertification.
- Profile: `META-RBAC`
- Exact API/system target: GET `/api/v1/access-recertifications` (`CORE-API-194`); GET `/api/v1/access-recertifications/{recertification_id}` (`CORE-API-195`); POST `/api/v1/access-recertifications/{recertification_id}/decisions` (`CORE-API-196`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-132`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system schedules and records MC-1 90-day and MC-2 180-day access recertification.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-111 — CORE-FR-183 — PRIMARY

- Authority: `AT-CORE-FR-183` — An authorized user can view non-secret setting metadata and effective value inside their scope.
- Profile: `META-SET`
- Exact API/system target: GET `/api/v1/settings` (`CORE-API-197`); GET `/api/v1/settings/{setting_key}` (`CORE-API-198`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-133`, `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized user can view non-secret setting metadata and effective value inside their scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-112 — CORE-FR-184 — PRIMARY

- Authority: `AT-CORE-FR-184` — An authorized administrator can create one typed setting draft with scope, validation and effective period.
- Profile: `META-SET`
- Exact API/system target: POST `/api/v1/setting-versions` (`CORE-API-199`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-133`, `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one typed setting draft with scope, validation and effective period.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-113 — CORE-FR-185 — PRIMARY

- Authority: `AT-CORE-FR-185` — An authorized administrator can update one unapplied setting draft using optimistic version control.
- Profile: `META-SET`
- Exact API/system target: PATCH `/api/v1/setting-versions/{version_id}` (`CORE-API-200`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update one unapplied setting draft using optimistic version control.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-114 — CORE-FR-186 — PRIMARY

- Authority: `AT-CORE-FR-186` — An authorized workflow can activate one validated setting version without overwriting prior history.
- Profile: `META-SET`
- Exact API/system target: POST `/api/v1/setting-versions/{version_id}/activate` (`CORE-API-201`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized workflow can activate one validated setting version without overwriting prior history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-115 — CORE-FR-187 — PRIMARY

- Authority: `AT-CORE-FR-187` — An authorized workflow can deactivate one setting version with reason and effective time.
- Profile: `META-SET`
- Exact API/system target: POST `/api/v1/setting-versions/{version_id}/deactivate` (`CORE-API-202`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized workflow can deactivate one setting version with reason and effective time.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-116 — CORE-FR-188 — PRIMARY

- Authority: `AT-CORE-FR-188` — The system appends one redacted security/business-significant audit event with actor, action, scope, entity, time and correlation ID.
- Profile: `META-AUD`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-135`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system appends one redacted security/business-significant audit event with actor, action, scope, entity, time and correlation ID.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-117 — CORE-FR-189 — PRIMARY

- Authority: `AT-CORE-FR-189` — An authorized auditor can search audit events using approved filters inside authorized scope.
- Profile: `META-AUD`
- Exact API/system target: GET `/api/v1/audit-events` (`CORE-API-203`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-135`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized auditor can search audit events using approved filters inside authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-118 — CORE-FR-190 — PRIMARY

- Authority: `AT-CORE-FR-190` — An authorized auditor can view one audit-event detail inside authorized scope.
- Profile: `META-AUD`
- Exact API/system target: GET `/api/v1/audit-events/{event_id}` (`CORE-API-204`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-135`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized auditor can view one audit-event detail inside authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-119 — CORE-FR-191 — PRIMARY

- Authority: `AT-CORE-FR-191` — An authorized auditor can request one filtered asynchronous audit export inside authorized scope.
- Profile: `META-AUD`
- Exact API/system target: POST `/api/v1/audit-export-jobs` (`CORE-API-205`); GET `/api/v1/audit-export-jobs/{job_id}` (`CORE-API-206`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-138`, `CORE-DB-142`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized auditor can request one filtered asynchronous audit export inside authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-120 — CORE-FR-192 — PRIMARY

- Authority: `AT-CORE-FR-192` — An authorized auditor can download one completed unexpired export and create a download audit event.
- Profile: `META-AUD`
- Exact API/system target: GET `/api/v1/audit-export-jobs/{job_id}` (`CORE-API-206`); GET `/api/v1/audit-export-jobs/{job_id}/download` (`CORE-API-207`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-138`, `CORE-DB-142`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized auditor can download one completed unexpired export and create a download audit event.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-121 — CORE-FR-193 — PRIMARY

- Authority: `AT-CORE-FR-193` — An authorized Legal/Compliance maker and independent Security checker can place one legal hold with defined scope and evidence.
- Profile: `META-AUD`
- Exact API/system target: POST `/api/v1/legal-holds` (`CORE-API-208`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-136`, `CORE-DB-137`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized Legal/Compliance maker and independent Security checker can place one legal hold with defined scope and evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-122 — CORE-FR-194 — PRIMARY

- Authority: `AT-CORE-FR-194` — An authorized Legal/Compliance maker and independent Security checker can remove one legal hold with reason and evidence.
- Profile: `META-AUD`
- Exact API/system target: POST `/api/v1/legal-holds/{hold_id}/remove` (`CORE-API-209`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-136`, `CORE-DB-137`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized Legal/Compliance maker and independent Security checker can remove one legal hold with reason and evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-123 — CORE-FR-195 — PRIMARY

- Authority: `AT-CORE-FR-195` — An authorized maker can submit one eligible audit-purge request with dry-run manifest and lifecycle evidence.
- Profile: `META-AUD`
- Exact API/system target: POST `/api/v1/audit-purge-requests` (`CORE-API-210`); GET `/api/v1/audit-purge-requests/{request_id}` (`CORE-API-211`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-137`, `CORE-DB-138`, `CORE-DB-139`, `CORE-DB-140`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized maker can submit one eligible audit-purge request with dry-run manifest and lifecycle evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-124 — CORE-FR-196 — PRIMARY

- Authority: `AT-CORE-FR-196` — The system can execute one approved eligible purge atomically/boundedly and retain the immutable purge certificate.
- Profile: `META-AUD`
- Exact API/system target: GET `/api/v1/audit-purge-requests/{request_id}` (`CORE-API-211`); POST `/api/v1/audit-purge-requests/{request_id}/approve` (`CORE-API-212`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-137`, `CORE-DB-138`, `CORE-DB-139`, `CORE-DB-140`, `CORE-DB-141`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system can execute one approved eligible purge atomically/boundedly and retain the immutable purge certificate.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-125 — CORE-FR-197 — PRIMARY

- Authority: `AT-CORE-FR-197` — An authorized administrator can create one floor under an active unit.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/floors` (`CORE-API-171`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-107`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one floor under an active unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-126 — CORE-FR-198 — PRIMARY

- Authority: `AT-CORE-FR-198` — An authorized administrator can update editable fields of one floor.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/floors/{floor_id}` (`CORE-API-172`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-107`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one floor.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-127 — CORE-FR-199 — PRIMARY

- Authority: `AT-CORE-FR-199` — An authorized administrator can activate one eligible inactive floor.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/floors/{floor_id}/activate` (`CORE-API-173`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-107`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive floor.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-128 — CORE-FR-200 — PRIMARY

- Authority: `AT-CORE-FR-200` — An authorized administrator can deactivate one eligible active floor with reason and active-child/assignment impact validation.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/floors/{floor_id}/deactivate` (`CORE-API-174`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-107`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active floor with reason and active-child/assignment impact validation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-129 — CORE-FR-201 — PRIMARY

- Authority: `AT-CORE-FR-201` — An authorized administrator can create one line under an active unit.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/lines` (`CORE-API-175`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-108`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one line under an active unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-130 — CORE-FR-202 — PRIMARY

- Authority: `AT-CORE-FR-202` — An authorized administrator can update editable fields of one line.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/lines/{line_id}` (`CORE-API-176`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-108`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one line.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-131 — CORE-FR-203 — PRIMARY

- Authority: `AT-CORE-FR-203` — An authorized administrator can activate one eligible inactive line.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/lines/{line_id}/activate` (`CORE-API-177`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-108`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive line.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-132 — CORE-FR-204 — PRIMARY

- Authority: `AT-CORE-FR-204` — An authorized administrator can deactivate one eligible active line with reason and active-assignment impact validation.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/lines/{line_id}/deactivate` (`CORE-API-178`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-108`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active line with reason and active-assignment impact validation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-133 — CORE-FR-205 — PRIMARY

- Authority: `AT-CORE-FR-205` — The protected installation operator can issue bootstrap only through the explicitly enabled CLI boundary with approved ticket, intended identity, tenant scope and reason.
- Profile: `META-AUTH`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-119`, `CORE-DB-144`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The protected installation operator can issue bootstrap only through the explicitly enabled CLI boundary with approved ticket, intended identity, tenant scope and reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-134 — CORE-FR-206 — PRIMARY

- Authority: `AT-CORE-FR-206` — The system rejects CLI bootstrap issuance when bootstrap is disabled, already completed or already has an active invitation.
- Profile: `META-AUTH`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system rejects CLI bootstrap issuance when bootstrap is disabled, already completed or already has an active invitation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-135 — CORE-FR-207 — PRIMARY

- Authority: `AT-CORE-FR-207` — Successful initial setup permanently seals routine bootstrap and exposes no application permission or UI action that can re-enable it.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/bootstrap/activate` (`CORE-API-101`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Successful initial setup permanently seals routine bootstrap and exposes no application permission or UI action that can re-enable it.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-136 — CORE-FR-208 — PRIMARY

- Authority: `AT-CORE-FR-208` — An eligible password-reset request creates at most one current 15-minute single-use reset verifier and supersedes any prior current verifier.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An eligible password-reset request creates at most one current 15-minute single-use reset verifier and supersedes any prior current verifier.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-137 — CORE-FR-209 — PRIMARY

- Authority: `AT-CORE-FR-209` — Password-reset request and completion return account-enumeration-safe public outcomes while recording stable internal result and audit evidence.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Password-reset request and completion return account-enumeration-safe public outcomes while recording stable internal result and audit evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-138 — CORE-FR-210 — PRIMARY

- Authority: `AT-CORE-FR-210` — Successful password reset revokes existing web sessions and mobile tokens, does not remove enrolled MFA, and does not automatically authenticate the user.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Successful password reset revokes existing web sessions and mobile tokens, does not remove enrolled MFA, and does not automatically authenticate the user.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-139 — CORE-FR-211 — PRIMARY

- Authority: `AT-CORE-FR-211` — A Tier-1 user must enroll at least two independent WebAuthn authenticators, including one hardware/roaming key, before unrestricted activation.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “A Tier-1 user must enroll at least two independent WebAuthn authenticators, including one hardware/roaming key, before unrestricted activation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-140 — CORE-FR-212 — PRIMARY

- Authority: `AT-CORE-FR-212` — A Tier-2 user must enroll an approved WebAuthn or controlled transitional TOTP authenticator before tier-required access.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “A Tier-2 user must enroll an approved WebAuthn or controlled transitional TOTP authenticator before tier-required access.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-141 — CORE-FR-213 — PRIMARY

- Authority: `AT-CORE-FR-213` — A Tier-3 user is challenged when an approved risk trigger or Security-forced challenge applies.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “A Tier-3 user is challenged when an approved risk trigger or Security-forced challenge applies.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-142 — CORE-FR-214 — PRIMARY

- Authority: `AT-CORE-FR-214` — An authenticated user with five-minute reauthentication and existing-factor step-up can enroll an additional approved authenticator.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/authenticators/{authenticator_id}/revoke` (`CORE-API-111`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user with five-minute reauthentication and existing-factor step-up can enroll an additional approved authenticator.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-143 — CORE-FR-215 — PRIMARY

- Authority: `AT-CORE-FR-215` — The system prevents factor removal that would leave a Tier-1 identity with fewer than two approved independent authenticators.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticators/{authenticator_id}/revoke` (`CORE-API-111`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system prevents factor removal that would leave a Tier-1 identity with fewer than two approved independent authenticators.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-144 — CORE-FR-216 — PRIMARY

- Authority: `AT-CORE-FR-216` — The system issues exactly 10 new single-use recovery codes of at least 128 random bits and revokes every prior unused code set.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/recovery-code-sets` (`CORE-API-113`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-114`, `CORE-DB-115`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system issues exactly 10 new single-use recovery codes of at least 128 random bits and revokes every prior unused code set.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-145 — CORE-FR-217 — PRIMARY

- Authority: `AT-CORE-FR-217` — A Tier-1 administrative MFA recovery requires a named maker, independent Security checker, verified identity, reason, ticket/reference and five-minute Tier-1 step-up.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/reject` (`CORE-API-116`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`, `CORE-DB-114`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “A Tier-1 administrative MFA recovery requires a named maker, independent Security checker, verified identity, reason, ticket/reference and five-minute Tier-1 step-up.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-146 — CORE-FR-218 — PRIMARY

- Authority: `AT-CORE-FR-218` — Approved MFA reset revokes affected sessions/tokens and the previous factor and keeps the identity restricted until replacement enrollment completes.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`, `CORE-DB-114`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Approved MFA reset revokes affected sessions/tokens and the previous factor and keeps the identity restricted until replacement enrollment completes.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-147 — CORE-FR-219 — PRIMARY

- Authority: `AT-CORE-FR-219` — An authenticated user can see each current session's safe device/client, issue/last-used time, context, expiry and lifecycle state.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/sessions` (`CORE-API-118`); POST `/api/v1/sessions/{session_id}/revoke` (`CORE-API-119`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authenticated user can see each current session's safe device/client, issue/last-used time, context, expiry and lifecycle state.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-148 — CORE-FR-220 — PRIMARY

- Authority: `AT-CORE-FR-220` — The system ends a session at its class-specific idle timeout without relying on a client warning.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system ends a session at its class-specific idle timeout without relying on a client warning.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-149 — CORE-FR-221 — PRIMARY

- Authority: `AT-CORE-FR-221` — The system ends a session at its class-specific absolute timeout without allowing activity to extend it.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system ends a session at its class-specific absolute timeout without allowing activity to extend it.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-150 — CORE-FR-222 — PRIMARY

- Authority: `AT-CORE-FR-222` — The system atomically enforces the class-specific concurrent-session maximum and visibly/auditably evicts the oldest eligible session.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system atomically enforces the class-specific concurrent-session maximum and visibly/auditably evicts the oldest eligible session.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-151 — CORE-FR-223 — PRIMARY

- Authority: `AT-CORE-FR-223` — The system rotates the session identifier at login, privilege/context elevation and at least every 60 minutes of active use.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/context-switches` (`CORE-API-122`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system rotates the session identifier at login, privilege/context elevation and at least every 60 minutes of active use.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-152 — CORE-FR-224 — PRIMARY

- Authority: `AT-CORE-FR-224` — Password change/reset, suspension/deactivation, role/scope reduction and security-incident action revoke every affected session after successful commit.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/logout` (`CORE-API-104`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); POST `/api/v1/sessions/{session_id}/revoke` (`CORE-API-119`); POST `/api/v1/users/{user_id}/sessions/revoke` (`CORE-API-120`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Password change/reset, suspension/deactivation, role/scope reduction and security-incident action revoke every affected session after successful commit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-153 — CORE-FR-225 — PRIMARY

- Authority: `AT-CORE-FR-225` — An authorized provisioning operator can submit one invitation-escalation clearance request with root cause, verified destination, corrective action, sponsor revalidation where applicable and reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/invitation-clearance-requests` (`CORE-API-130`); GET `/api/v1/invitation-clearance-requests` (`CORE-API-131`); GET `/api/v1/invitation-clearance-requests/{request_id}` (`CORE-API-132`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-121`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An authorized provisioning operator can submit one invitation-escalation clearance request with root cause, verified destination, corrective action, sponsor revalidation where applicable and reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-154 — CORE-FR-226 — PRIMARY

- Authority: `AT-CORE-FR-226` — An independent Security Administrator can approve or reject one current invitation-clearance request without being requester or target.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitation-clearance-requests` (`CORE-API-131`); GET `/api/v1/invitation-clearance-requests/{request_id}` (`CORE-API-132`); POST `/api/v1/invitation-clearance-requests/{request_id}/approve` (`CORE-API-133`); POST `/api/v1/invitation-clearance-requests/{request_id}/reject` (`CORE-API-134`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-121`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An independent Security Administrator can approve or reject one current invitation-clearance request without being requester or target.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-155 — CORE-FR-227 — PRIMARY

- Authority: `AT-CORE-FR-227` — Approved clearance removes `ReviewRequired` but never overrides the rolling 24-hour attempt maximum and never automatically issues an invitation.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitation-clearance-requests/{request_id}` (`CORE-API-132`); POST `/api/v1/invitation-clearance-requests/{request_id}/approve` (`CORE-API-133`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-121`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “Approved clearance removes `ReviewRequired` but never overrides the rolling 24-hour attempt maximum and never automatically issues an invitation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-156 — CORE-FR-228 — PRIMARY

- Authority: `AT-CORE-FR-228` — A sponsor can request one successor sponsored-access grant with revalidated identity/business need, reason, scope/profile, start/end and contract/reference.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/sponsored-access-successor-requests` (`CORE-API-149`); GET `/api/v1/sponsored-access-successor-requests/{request_id}` (`CORE-API-150`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-118`, `CORE-DB-124`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “A sponsor can request one successor sponsored-access grant with revalidated identity/business need, reason, scope/profile, start/end and contract/reference.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-157 — CORE-FR-229 — PRIMARY

- Authority: `AT-CORE-FR-229` — An independent authorized checker can approve or reject one successor grant under its DEC-024 risk class.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/sponsored-access-successor-requests/{request_id}` (`CORE-API-150`); POST `/api/v1/sponsored-access-successor-requests/{request_id}/approve` (`CORE-API-151`); POST `/api/v1/sponsored-access-successor-requests/{request_id}/reject` (`CORE-API-152`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-124`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “An independent authorized checker can approve or reject one successor grant under its DEC-024 risk class.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-158 — CORE-FR-230 — PRIMARY

- Authority: `AT-CORE-FR-230` — The system activates an approved future-dated successor grant only at its effective time and preserves the predecessor as immutable history.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/sponsored-access-successor-requests/{request_id}/approve` (`CORE-API-151`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-124`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system activates an approved future-dated successor grant only at its effective time and preserves the predecessor as immutable history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-159 — CORE-FR-231 — PRIMARY

- Authority: `AT-CORE-FR-231` — The system applies normal expiry/revocation when no approved successor grant is effective at predecessor expiry.
- Profile: `META-PROV`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-124`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Re-read affected state and verify no unrelated tenant, resource, history or secret-bearing field changed.
- Expected results:
  - The evidence proves exactly: “The system applies normal expiry/revocation when no approved successor grant is effective at predecessor expiry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-160 — CORE-NFR-101 — PRIMARY

- Authority: `AT-CORE-NFR-101` — Every protected request enforces server-side atomic permission.
- Profile: `META-NFR-QUAL`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-127`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Every protected request enforces server-side atomic permission.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-161 — CORE-NFR-102 — PRIMARY

- Authority: `AT-CORE-NFR-102` — Every tenant/organization-scoped request fails closed when valid context is absent.
- Profile: `META-NFR-QUAL`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-101`, `CORE-DB-118`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Every tenant/organization-scoped request fails closed when valid context is absent.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-162 — CORE-NFR-103 — PRIMARY

- Authority: `AT-CORE-NFR-103` — Concurrent updates use an approved version/conflict mechanism and never silently overwrite newer state.
- Profile: `META-NFR-QUAL`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-134`, `CORE-DB-145`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Concurrent updates use an approved version/conflict mechanism and never silently overwrite newer state.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-163 — CORE-NFR-104 — PRIMARY

- Authority: `AT-CORE-NFR-104` — DEC-027 simple detail/reference reads meet P50/P95/P99 of 300/750/1500 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 simple detail/reference reads meet P50/P95/P99 of 300/750/1500 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-164 — CORE-NFR-105 — PRIMARY

- Authority: `AT-CORE-NFR-105` — DEC-027 normal paginated list/search meets P50/P95/P99 of 600/1500/3000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 normal paginated list/search meets P50/P95/P99 of 600/1500/3000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-165 — CORE-NFR-106 — PRIMARY

- Authority: `AT-CORE-NFR-106` — DEC-027 normal create/update/status commands meet P50/P95/P99 of 500/1500/3000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 normal create/update/status commands meet P50/P95/P99 of 500/1500/3000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-166 — CORE-NFR-107 — PRIMARY

- Authority: `AT-CORE-NFR-107` — DEC-027 login/context switch meets P50/P95/P99 of 750/2000/3000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/contexts` (`CORE-API-121`); POST `/api/v1/context-switches` (`CORE-API-122`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 login/context switch meets P50/P95/P99 of 750/2000/3000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-167 — CORE-NFR-108 — PRIMARY

- Authority: `AT-CORE-NFR-108` — DEC-027 complex audit query meets P50/P95/P99 of 1500/3000/5000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 complex audit query meets P50/P95/P99 of 1500/3000/5000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-168 — CORE-NFR-109 — PRIMARY

- Authority: `AT-CORE-NFR-109` — DEC-027 Core UI interactive-ready meets P50/P95/P99 of 1500/3000/5000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 Core UI interactive-ready meets P50/P95/P99 of 1500/3000/5000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-169 — CORE-NFR-110 — PRIMARY

- Authority: `AT-CORE-NFR-110` — Unexpected server errors remain below 0.5% under the approved workload.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Unexpected server errors remain below 0.5% under the approved workload.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-170 — CORE-NFR-111 — PRIMARY

- Authority: `AT-CORE-NFR-111` — Unexpected timeouts remain zero under the approved workload.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Unexpected timeouts remain zero under the approved workload.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-171 — CORE-NFR-112 — PRIMARY

- Authority: `AT-CORE-NFR-112` — Authorization and data-scope exposure remain zero under every approved load level.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Authorization and data-scope exposure remain zero under every approved load level.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-172 — CORE-NFR-113 — PRIMARY

- Authority: `AT-CORE-NFR-113` — A 100,000-row authorized export starts within 30 seconds and completes within 5 minutes.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-142`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “A 100,000-row authorized export starts within 30 seconds and completes within 5 minutes.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-173 — CORE-NFR-114 — PRIMARY

- Authority: `AT-CORE-NFR-114` — A two-hour steady soak has no resource leak and no more than 20% sustained latency degradation.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “A two-hour steady soak has no resource leak and no more than 20% sustained latency degradation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-174 — CORE-NFR-115 — PRIMARY

- Authority: `AT-CORE-NFR-115` — Steady-state P95 recovers within 5 minutes after approved peak load ends.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Steady-state P95 recovers within 5 minutes after approved peak load ends.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-175 — CORE-NFR-116 — PRIMARY

- Authority: `AT-CORE-NFR-116` — Audit events are append-only to application actors and cannot be updated through normal APIs.
- Profile: `META-NFR-QUAL`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-123`, `CORE-DB-125`, `CORE-DB-135`, `CORE-DB-141`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Audit events are append-only to application actors and cannot be updated through normal APIs.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-176 — CORE-NFR-117 — PRIMARY

- Authority: `AT-CORE-NFR-117` — User-facing labels and messages support `en-BD` and `bn-BD` while technical codes remain stable English.
- Profile: `META-NFR-QUAL`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “User-facing labels and messages support `en-BD` and `bn-BD` while technical codes remain stable English.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-177 — CORE-NFR-118 — PRIMARY

- Authority: `AT-CORE-NFR-118` — Core UI controls meet the approved keyboard, focus, label, error-association and contrast accessibility baseline.
- Profile: `META-NFR-QUAL`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Core UI controls meet the approved keyboard, focus, label, error-association and contrast accessibility baseline.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-178 — CORE-NFR-119 — PRIMARY

- Authority: `AT-CORE-NFR-119` — Authentication secrets, invitation tokens, MFA material and reset values never appear in API responses, logs or audit payloads.
- Profile: `META-NFR-QUAL`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/auth/me` (`CORE-API-103`); POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/auth/authenticators` (`CORE-API-108`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-133`, `CORE-DB-135`, `CORE-DB-145`, `CORE-DB-146`, `CORE-DB-148`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Authentication secrets, invitation tokens, MFA material and reset values never appear in API responses, logs or audit payloads.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-179 — CORE-NFR-120 — PRIMARY

- Authority: `AT-CORE-NFR-120` — Password input accepts 15 through at least 128 Unicode code points without silent truncation, permits spaces/paste/password managers and imposes no composition mixture.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password input accepts 15 through at least 128 Unicode code points without silent truncation, permits spaces/paste/password managers and imposes no composition mixture.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-180 — CORE-NFR-121 — PRIMARY

- Authority: `AT-CORE-NFR-121` — Password validation rejects common, contextual and known-compromised values and prohibits hint/security-question recovery.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password validation rejects common, contextual and known-compromised values and prohibits hint/security-question recovery.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-181 — CORE-NFR-122 — PRIMARY

- Authority: `AT-CORE-NFR-122` — Password verification uses deployment-calibrated Argon2id with unique salt/versioned cost and blocks reuse of the previous five password values.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`, `CORE-DB-112`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password verification uses deployment-calibrated Argon2id with unique salt/versioned cost and blocks reuse of the previous five password values.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-182 — CORE-NFR-123 — PRIMARY

- Authority: `AT-CORE-NFR-123` — Passwords do not expire periodically; forced change occurs only for compromise evidence, account recovery or authorized security action.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Passwords do not expire periodically; forced change occurs only for compromise evidence, account recovery or authorized security action.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-183 — CORE-NFR-124 — PRIMARY

- Authority: `AT-CORE-NFR-124` — Every failed login applies account plus IP/device-aware throttling with enumeration-safe response and audit telemetry.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Every failed login applies account plus IP/device-aware throttling with enumeration-safe response and audit telemetry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-184 — CORE-NFR-125 — PRIMARY

- Authority: `AT-CORE-NFR-125` — Five consecutive login failures apply progressive server delay and a safe user-visible warning.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Five consecutive login failures apply progressive server delay and a safe user-visible warning.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-185 — CORE-NFR-126 — PRIMARY

- Authority: `AT-CORE-NFR-126` — Ten failures within 15 minutes apply a 15-minute authentication hold; a repeated threshold after release applies a one-hour hold and Security alert.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Ten failures within 15 minutes apply a 15-minute authentication hold; a repeated threshold after release applies a one-hour hold and Security alert.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-186 — CORE-NFR-127 — PRIMARY

- Authority: `AT-CORE-NFR-127` — Normal-user web sessions enforce 30-minute idle, 8-hour absolute and maximum five active sessions.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Normal-user web sessions enforce 30-minute idle, 8-hour absolute and maximum five active sessions.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-187 — CORE-NFR-128 — PRIMARY

- Authority: `AT-CORE-NFR-128` — Privileged-administrator web sessions enforce 15-minute idle, 4-hour absolute and maximum two active sessions.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Privileged-administrator web sessions enforce 15-minute idle, 4-hour absolute and maximum two active sessions.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-188 — CORE-NFR-129 — PRIMARY

- Authority: `AT-CORE-NFR-129` — Separately approved support/break-glass sessions enforce 5-minute idle, 1-hour absolute and maximum one active session.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Separately approved support/break-glass sessions enforce 5-minute idle, 1-hour absolute and maximum one active session.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-189 — CORE-NFR-130 — PRIMARY

- Authority: `AT-CORE-NFR-130` — Initial Core provides no persistent remember-me session and uses host-only HttpOnly cookies, Secure under TLS and SameSite=Lax unless separately reviewed.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Initial Core provides no persistent remember-me session and uses host-only HttpOnly cookies, Secure under TLS and SameSite=Lax unless separately reviewed.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-190 — CORE-NFR-131 — PRIMARY

- Authority: `AT-CORE-NFR-131` — Privileged actions require authentication age no more than five minutes plus the approved MFA factor; failure creates no partial action.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-change` (`CORE-API-107`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/authenticators/{authenticator_id}/revoke` (`CORE-API-111`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`); POST `/api/v1/auth/recovery-code-sets` (`CORE-API-113`); POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/reject` (`CORE-API-116`); POST `/api/v1/users/{user_id}/sessions/revoke` (`CORE-API-120`); POST `/api/v1/context-switches` (`CORE-API-122`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Privileged actions require authentication age no more than five minutes plus the approved MFA factor; failure creates no partial action.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-191 — CORE-NFR-132 — PRIMARY

- Authority: `AT-CORE-NFR-132` — Tier-1 authentication is phishing-resistant WebAuthn/FIDO2; TOTP alone, SMS/voice OTP, email OTP, security questions and unmatched push cannot satisfy it.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Tier-1 authentication is phishing-resistant WebAuthn/FIDO2; TOTP alone, SMS/voice OTP, email OTP, security questions and unmatched push cannot satisfy it.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-192 — CORE-NFR-133 — PRIMARY

- Authority: `AT-CORE-NFR-133` — TOTP uses six decimal digits, a 30-second step, maximum plus/minus one-step window, replay rejection and encrypted-at-rest seed.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`); POST `/api/v1/auth/recovery-code-sets` (`CORE-API-113`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “TOTP uses six decimal digits, a 30-second step, maximum plus/minus one-step window, replay rejection and encrypted-at-rest seed.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-193 — CORE-NFR-134 — PRIMARY

- Authority: `AT-CORE-NFR-134` — WebAuthn private keys and biometric templates never reach the ERP server; authenticator secrets/QR/OTP are never logged or audited.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “WebAuthn private keys and biometric templates never reach the ERP server; authenticator secrets/QR/OTP are never logged or audited.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-194 — CORE-NFR-135 — PRIMARY

- Authority: `AT-CORE-NFR-135` — Recovery-code verifiers are securely hashed, displayed once, immediately invalidated after use and throttled/audited without code value.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-114`, `CORE-DB-115`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Recovery-code verifiers are securely hashed, displayed once, immediately invalidated after use and throttled/audited without code value.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-195 — CORE-NFR-136 — PRIMARY

- Authority: `AT-CORE-NFR-136` — Password-reset tokens expire after 15 minutes, are cryptographically random/single-use, store no raw token and use trusted configured TLS URLs.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password-reset tokens expire after 15 minutes, are cryptographically random/single-use, store no raw token and use trusted configured TLS URLs.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-196 — CORE-NFR-137 — PRIMARY

- Authority: `AT-CORE-NFR-137` — Reset request and completion are account plus IP/device rate-limited and have equivalent response/timing for existing and non-existing identities.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Reset request and completion are account plus IP/device rate-limited and have equivalent response/timing for existing and non-existing identities.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-197 — CORE-NFR-138 — PRIMARY

- Authority: `AT-CORE-NFR-138` — Normal, privileged and support session expiry/revocation/eviction is server-authoritative, user-visible where safe and auditable.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`); POST `/api/v1/users/{user_id}/sessions/revoke` (`CORE-API-120`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Normal, privileged and support session expiry/revocation/eviction is server-authoritative, user-visible where safe and auditable.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-198 — CORE-NFR-139 — PRIMARY

- Authority: `AT-CORE-NFR-139` — Password input is accepted and verified in full, and documented Unicode handling round-trip tests prove that a valid secret is not silently normalized or changed.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password input is accepted and verified in full, and documented Unicode handling round-trip tests prove that a valid secret is not silently normalized or changed.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-199 — CORE-NFR-140 — PRIMARY

- Authority: `AT-CORE-NFR-140` — No administrator, support user, API, log or audit view can reveal or recover a password or password verifier; only the governed reset lifecycle is available.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-111`, `CORE-DB-112`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “No administrator, support user, API, log or audit view can reveal or recover a password or password verifier; only the governed reset lifecycle is available.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-200 — CORE-NFR-141 — PRIMARY

- Authority: `AT-CORE-NFR-141` — Successful authentication resets the account consecutive-failure counter while retaining suspicious-source security telemetry.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-146`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Successful authentication resets the account consecutive-failure counter while retaining suspicious-source security telemetry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-201 — CORE-NFR-142 — PRIMARY

- Authority: `AT-CORE-NFR-142` — A detected privileged-account authentication attack generates an immediate Security alert and risk-review event without revealing account existence publicly.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-146`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “A detected privileged-account authentication attack generates an immediate Security alert and risk-review event without revealing account existence publicly.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-202 — CORE-NFR-143 — PRIMARY

- Authority: `AT-CORE-NFR-143` — Authentication hold expires only at its approved time or through authorized recovery; ordinary throttling never becomes an ungoverned permanent manual lockout.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Authentication hold expires only at its approved time or through authorized recovery; ordinary throttling never becomes an ungoverned permanent manual lockout.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-203 — CORE-NFR-144 — PRIMARY

- Authority: `AT-CORE-NFR-144` — The authenticator allowlist is hardware FIDO2/WebAuthn key, approved platform/synced WebAuthn passkey, Tier-2 transitional TOTP and recovery-only saved code; SMS/voice OTP, authentication email OTP, security questions and push without number matching are prohibited in their approved boundaries.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “The authenticator allowlist is hardware FIDO2/WebAuthn key, approved platform/synced WebAuthn passkey, Tier-2 transitional TOTP and recovery-only saved code; SMS/voice OTP, authentication email OTP, security questions and push without number matching are prohibited in their approved boundaries.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-204 — CORE-NFR-145 — PRIMARY

- Authority: `AT-CORE-NFR-145` — Authenticator enrollment, removal, reset and recovery-code regeneration record factor type/name/status/created/last-used public metadata and generate verified-channel user notification plus immutable audit without secret material.
- Profile: `META-NFR-SEC`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/authenticators/{authenticator_id}/revoke` (`CORE-API-111`); POST `/api/v1/auth/recovery-code-sets` (`CORE-API-113`); POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/reject` (`CORE-API-116`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`, `CORE-DB-114`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Authenticator enrollment, removal, reset and recovery-code regeneration record factor type/name/status/created/last-used public metadata and generate verified-channel user notification plus immutable audit without secret material.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-205 — CORE-NFR-146 — PRIMARY

- Authority: `AT-CORE-NFR-146` — Tier-1 recovery applies 24-hour elevated monitoring and blocks role/secret/scope change during the approved cooling period unless a separately approved emergency override applies.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Tier-1 recovery applies 24-hour elevated monitoring and blocks role/secret/scope change during the approved cooling period unless a separately approved emergency override applies.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-206 — CORE-NFR-147 — PRIMARY

- Authority: `AT-CORE-NFR-147` — Argon2id cost is benchmarked in the approved deployment environment and increased only through a versioned controlled verifier-migration process.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`, `CORE-DB-112`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Argon2id cost is benchmarked in the approved deployment environment and increased only through a versioned controlled verifier-migration process.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-207 — CORE-NFR-148 — PRIMARY

- Authority: `AT-CORE-NFR-148` — Tier-2 recovery requires an existing authenticator or password plus one single-use recovery code and verified identity/context; Tier-3 recovery follows governed password reset/identity verification and neither path can create privileged access.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`, `CORE-DB-114`, `CORE-DB-115`
- UI target: No direct Core UI topic
- Classification/status: `PRIMARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select valid in-scope state and boundary values; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Tier-2 recovery requires an existing authenticator or password plus one single-use recovery code and verified identity/context; Tier-3 recovery follows governed password reset/identity verification and neither path can create privileged access.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-208 — CORE-FR-101 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-101` — An authorized user can list organization nodes inside the active authorized scope.
- Profile: `META-ORG`
- Exact API/system target: GET `/api/v1/organizations` (`CORE-API-153`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-101`, `CORE-DB-104`, `CORE-DB-105`, `CORE-DB-106`, `CORE-DB-107`, `CORE-DB-108`, `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized user can list organization nodes inside the active authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-209 — CORE-FR-102 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-102` — An authorized user can view one organization node inside the active authorized scope.
- Profile: `META-ORG`
- Exact API/system target: GET `/api/v1/organizations/{organization_type}/{organization_id}` (`CORE-API-154`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-101`, `CORE-DB-104`, `CORE-DB-105`, `CORE-DB-106`, `CORE-DB-107`, `CORE-DB-108`, `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized user can view one organization node inside the active authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-210 — CORE-FR-103 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-103` — An authorized administrator can create one company inside the tenant.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/companies` (`CORE-API-155`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one company inside the tenant.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-211 — CORE-FR-104 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-104` — An authorized administrator can update editable fields of one company.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/companies/{company_id}` (`CORE-API-156`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one company.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-212 — CORE-FR-105 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-105` — An authorized administrator can activate one eligible inactive company.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/companies/{company_id}/activate` (`CORE-API-157`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive company.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-213 — CORE-FR-106 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-106` — An authorized administrator can deactivate one eligible active company with reason.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/companies/{company_id}/deactivate` (`CORE-API-158`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active company with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-214 — CORE-FR-107 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-107` — An authorized administrator can create one factory under an active company.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/factories` (`CORE-API-159`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-105`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one factory under an active company.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-215 — CORE-FR-108 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-108` — An authorized administrator can update editable fields of one factory.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/factories/{factory_id}` (`CORE-API-160`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-105`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one factory.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-216 — CORE-FR-109 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-109` — An authorized administrator can activate one eligible inactive factory.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/factories/{factory_id}/activate` (`CORE-API-161`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-105`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive factory.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-217 — CORE-FR-110 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-110` — An authorized administrator can deactivate one eligible active factory with reason.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/factories/{factory_id}/deactivate` (`CORE-API-162`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-105`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active factory with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-218 — CORE-FR-111 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-111` — An authorized administrator can create one unit under an active factory.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/units` (`CORE-API-163`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-106`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one unit under an active factory.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-219 — CORE-FR-112 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-112` — An authorized administrator can update editable fields of one unit.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/units/{unit_id}` (`CORE-API-164`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-106`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-220 — CORE-FR-113 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-113` — An authorized administrator can activate one eligible inactive unit.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/units/{unit_id}/activate` (`CORE-API-165`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-106`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-221 — CORE-FR-114 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-114` — An authorized administrator can deactivate one eligible active unit with reason.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/units/{unit_id}/deactivate` (`CORE-API-166`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-106`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active unit with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-222 — CORE-FR-115 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-115` — An authorized administrator can create one department under an active unit.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/departments` (`CORE-API-167`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one department under an active unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-223 — CORE-FR-116 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-116` — An authorized administrator can update editable fields of one department.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/departments/{department_id}` (`CORE-API-168`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one department.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-224 — CORE-FR-117 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-117` — An authorized administrator can activate one eligible inactive department.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/departments/{department_id}/activate` (`CORE-API-169`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive department.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-225 — CORE-FR-118 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-118` — An authorized administrator can deactivate one eligible active department with reason.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/departments/{department_id}/deactivate` (`CORE-API-170`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active department with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-226 — CORE-FR-119 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-119` — The system rejects an organization relationship whose required parent does not exist.
- Profile: `META-ORG`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`, `CORE-DB-105`, `CORE-DB-106`, `CORE-DB-107`, `CORE-DB-108`, `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system rejects an organization relationship whose required parent does not exist.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-227 — CORE-FR-120 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-120` — The system rejects a circular organization relationship.
- Profile: `META-ORG`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system rejects a circular organization relationship.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-228 — CORE-FR-121 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-121` — The system rejects a cross-tenant or cross-company relationship that violates the approved hierarchy.
- Profile: `META-ORG`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-104`, `CORE-DB-105`, `CORE-DB-106`, `CORE-DB-107`, `CORE-DB-108`, `CORE-DB-109`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system rejects a cross-tenant or cross-company relationship that violates the approved hierarchy.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-229 — CORE-FR-122 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-122` — An authorized installation process can read the current initialization state without exposing a bootstrap secret.
- Profile: `META-AUTH`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-144`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized installation process can read the current initialization state without exposing a bootstrap secret.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-230 — CORE-FR-123 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-123` — An authorized protected CLI operator can issue the one-time named bootstrap invitation defined by DEC-019/035.
- Profile: `META-AUTH`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized protected CLI operator can issue the one-time named bootstrap invitation defined by DEC-019/035.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-231 — CORE-FR-124 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-124` — The intended bootstrap administrator can activate before the 30-minute bootstrap invitation expires.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/bootstrap/activate` (`CORE-API-101`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The intended bootstrap administrator can activate before the 30-minute bootstrap invitation expires.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-232 — CORE-FR-125 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-125` — Successful initial setup atomically retires bootstrap capability.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/bootstrap/activate` (`CORE-API-101`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “Successful initial setup atomically retires bootstrap capability.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-233 — CORE-FR-126 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-126` — An eligible named web user can authenticate through the approved Sanctum stateful session channel.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-111`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An eligible named web user can authenticate through the approved Sanctum stateful session channel.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-234 — CORE-FR-127 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-127` — The system rejects authentication for an invalid, held, locked, suspended, deactivated, expired or tenant-ineligible identity without account enumeration.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-103`, `CORE-DB-111`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system rejects authentication for an invalid, held, locked, suspended, deactivated, expired or tenant-ineligible identity without account enumeration.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-235 — CORE-FR-128 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-128` — An authenticated user can log out and invalidate the current server session.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/logout` (`CORE-API-104`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user can log out and invalidate the current server session.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-236 — CORE-FR-129 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-129` — An eligible user can request a password-reset message without revealing whether an account exists.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An eligible user can request a password-reset message without revealing whether an account exists.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-237 — CORE-FR-130 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-130` — An eligible user can complete a valid single-use password reset before expiry.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`, `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An eligible user can complete a valid single-use password reset before expiry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-238 — CORE-FR-131 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-131` — An authenticated user can change their password after satisfying current-secret and reauthentication controls.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-change` (`CORE-API-107`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user can change their password after satisfying current-secret and reauthentication controls.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-239 — CORE-FR-132 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-132` — A user can enroll an authenticator allowed for their DEC-022 tier.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “A user can enroll an authenticator allowed for their DEC-022 tier.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-240 — CORE-FR-133 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-133` — A user can complete an approved MFA challenge for authentication or privileged step-up.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “A user can complete an approved MFA challenge for authentication or privileged step-up.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-241 — CORE-FR-134 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-134` — An authorized recovery workflow can replace a lost authenticator without bypassing DEC-022/024 separation controls.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/reject` (`CORE-API-116`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized recovery workflow can replace a lost authenticator without bypassing DEC-022/024 separation controls.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-242 — CORE-FR-135 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-135` — An authenticated user can list their active sessions without viewing credential material.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user can list their active sessions without viewing credential material.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-243 — CORE-FR-136 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-136` — An authenticated user can revoke one of their active sessions.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/sessions/{session_id}/revoke` (`CORE-API-119`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user can revoke one of their active sessions.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-244 — CORE-FR-137 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-137` — An authorized administrator can revoke a target user's active sessions with reason and audit.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/users/{user_id}/sessions/revoke` (`CORE-API-120`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can revoke a target user's active sessions with reason and audit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-245 — CORE-FR-138 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-138` — An authenticated user can list only active organization contexts assigned to them.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/me` (`CORE-API-103`); GET `/api/v1/contexts` (`CORE-API-121`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-110`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user can list only active organization contexts assigned to them.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-246 — CORE-FR-139 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-139` — An authenticated user can switch to one authorized organization context and create the required audit event.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/context-switches` (`CORE-API-122`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user can switch to one authorized organization context and create the required audit event.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-247 — CORE-FR-140 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-140` — An authorized operator can issue a named routine invitation with source, requester, structured business reason, applicable sponsor/reference, intended organization scope/profile and effective period.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations` (`CORE-API-124`); GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations` (`CORE-API-126`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-118`, `CORE-DB-119`, `CORE-DB-125`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized operator can issue a named routine invitation with source, requester, structured business reason, applicable sponsor/reference, intended organization scope/profile and effective period.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-248 — CORE-FR-141 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-141` — The system attempts approved-channel dispatch within 5 minutes of routine invitation issuance.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations` (`CORE-API-126`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-120`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system attempts approved-channel dispatch within 5 minutes of routine invitation issuance.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-249 — CORE-FR-142 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-142` — The system records delivered, failed or unknown provider outcome within 30 minutes and alerts operator/sponsor on failed or unknown outcome.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-120`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system records delivered, failed or unknown provider outcome within 30 minutes and alerts operator/sponsor on failed or unknown outcome.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-250 — CORE-FR-143 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-143` — An authorized operator can reissue with reason; reissue atomically revokes the prior pending invitation and enforces three attempts per rolling 24 hours.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations` (`CORE-API-124`); GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations/{invitation_id}/reissue` (`CORE-API-127`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-120`, `CORE-DB-125`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized operator can reissue with reason; reissue atomically revokes the prior pending invitation and enforces three attempts per rolling 24 hours.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-251 — CORE-FR-144 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-144` — An authorized operator can revoke one pending routine invitation with reason.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations` (`CORE-API-124`); GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations/{invitation_id}/revoke` (`CORE-API-128`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-125`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized operator can revoke one pending routine invitation with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-252 — CORE-FR-145 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-145` — The system expires an unconsumed routine invitation 24 hours after issuance.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitations/{invitation_id}` (`CORE-API-125`); POST `/api/v1/invitations/{invitation_id}/reissue` (`CORE-API-127`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-125`, `CORE-DB-143`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system expires an unconsumed routine invitation 24 hours after issuance.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-253 — CORE-FR-146 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-146` — The intended user can activate once through a valid routine invitation after identity, source, scope, role request and MFA-tier validation.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/invitations/{invitation_id}/activate` (`CORE-API-129`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-118`, `CORE-DB-119`, `CORE-DB-125`, `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The intended user can activate once through a valid routine invitation after identity, source, scope, role request and MFA-tier validation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-254 — CORE-FR-147 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-147` — The system quarantines ambiguous/duplicate/stale/out-of-order identity data without linking or elevating an account.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/invitations/{invitation_id}/activate` (`CORE-API-129`); GET `/api/v1/identity-reconciliation-cases` (`CORE-API-135`); GET `/api/v1/identity-reconciliation-cases/{case_id}` (`CORE-API-136`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-118`, `CORE-DB-122`, `CORE-DB-123`, `CORE-DB-125`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system quarantines ambiguous/duplicate/stale/out-of-order identity data without linking or elevating an account.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-255 — CORE-FR-148 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-148` — An explicitly authorized reviewer can resolve one quarantined identity case with reason and immutable evidence.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/identity-reconciliation-cases` (`CORE-API-135`); GET `/api/v1/identity-reconciliation-cases/{case_id}` (`CORE-API-136`); POST `/api/v1/identity-reconciliation-cases/{case_id}/resolve` (`CORE-API-137`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-122`, `CORE-DB-123`, `CORE-DB-125`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An explicitly authorized reviewer can resolve one quarantined identity case with reason and immutable evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-256 — CORE-FR-149 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-149` — An authorized user can list users only inside their active authorized organization scope.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/users` (`CORE-API-138`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized user can list users only inside their active authorized organization scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-257 — CORE-FR-150 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-150` — An authorized user can view one user profile only inside their active authorized organization scope.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/users/{user_id}` (`CORE-API-139`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized user can view one user profile only inside their active authorized organization scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-258 — CORE-FR-151 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-151` — An authorized administrator can suspend one active user immediately with reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/suspend` (`CORE-API-140`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can suspend one active user immediately with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-259 — CORE-FR-152 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-152` — An authorized security action can lock one user immediately with reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/lock` (`CORE-API-141`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized security action can lock one user immediately with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-260 — CORE-FR-153 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-153` — An authorized administrator can unlock one eligible locked user after revalidation.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/unlock` (`CORE-API-142`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can unlock one eligible locked user after revalidation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-261 — CORE-FR-154 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-154` — An authorized administrator can deactivate one user immediately with reason while retaining historical references.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/deactivate` (`CORE-API-143`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one user immediately with reason while retaining historical references.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-262 — CORE-FR-155 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-155` — An authorized workflow can reinstate one eligible user through the applicable DEC-024 class.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/reinstate` (`CORE-API-144`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized workflow can reinstate one eligible user through the applicable DEC-024 class.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-263 — CORE-FR-156 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-156` — The system notifies a sponsored non-employee's sponsor 14 and 3 days before access expiry.
- Profile: `META-PROV`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-124`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system notifies a sponsored non-employee's sponsor 14 and 3 days before access expiry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-264 — CORE-FR-157 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-157` — The system automatically deactivates sponsored non-employee access at the earlier contract end or 90-day grant limit.
- Profile: `META-PROV`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-124`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system automatically deactivates sponsored non-employee access at the earlier contract end or 90-day grant limit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-265 — CORE-FR-158 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-158` — Authoritative offboarding revokes sessions/tokens and pending invitations/access requests while retaining history.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/invitations/{invitation_id}/activate` (`CORE-API-129`); POST `/api/v1/users/{user_id}/suspend` (`CORE-API-140`); POST `/api/v1/users/{user_id}/deactivate` (`CORE-API-143`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “Authoritative offboarding revokes sessions/tokens and pending invitations/access requests while retaining history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-266 — CORE-FR-159 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-159` — An authenticated user can view their own profile, effective roles and authorized contexts.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/auth/me` (`CORE-API-103`); GET `/api/v1/contexts` (`CORE-API-121`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-110`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user can view their own profile, effective roles and authorized contexts.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-267 — CORE-FR-160 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-160` — An authorized administrator can grant one organization assignment inside their grantable scope with effective period and reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/organization-assignments` (`CORE-API-146`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`, `CORE-DB-129`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can grant one organization assignment inside their grantable scope with effective period and reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-268 — CORE-FR-161 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-161` — An authorized administrator can change the effective period of one non-sponsored organization assignment through the applicable approval class; sponsored renewal must use a successor grant.
- Profile: `META-PROV`
- Exact API/system target: PATCH `/api/v1/users/{user_id}/organization-assignments/{assignment_id}` (`CORE-API-147`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`, `CORE-DB-129`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can change the effective period of one non-sponsored organization assignment through the applicable approval class; sponsored renewal must use a successor grant.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-269 — CORE-FR-162 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-162` — An authorized administrator can revoke one organization assignment immediately with reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/organization-assignments/{assignment_id}/revoke` (`CORE-API-148`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`, `CORE-DB-129`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can revoke one organization assignment immediately with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-270 — CORE-FR-163 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-163` — The system stops an expired organization assignment from authorizing access.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/users/{user_id}/organization-assignments/{assignment_id}/revoke` (`CORE-API-148`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-103`, `CORE-DB-110`, `CORE-DB-129`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system stops an expired organization assignment from authorizing access.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-271 — CORE-FR-164 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-164` — An authorized user can list roles and atomic permissions inside their visible scope.
- Profile: `META-RBAC`
- Exact API/system target: GET `/api/v1/roles` (`CORE-API-179`); GET `/api/v1/permissions` (`CORE-API-180`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`, `CORE-DB-127`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized user can list roles and atomic permissions inside their visible scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-272 — CORE-FR-165 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-165` — An authorized security administrator can create one named role inside an allowed scope.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles` (`CORE-API-181`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can create one named role inside an allowed scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-273 — CORE-FR-166 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-166` — An authorized security administrator can update editable metadata of one role.
- Profile: `META-RBAC`
- Exact API/system target: PATCH `/api/v1/roles/{role_id}` (`CORE-API-182`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can update editable metadata of one role.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-274 — CORE-FR-167 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-167` — An authorized security administrator can activate one eligible role.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/activate` (`CORE-API-183`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can activate one eligible role.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-275 — CORE-FR-168 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-168` — An authorized security administrator can deactivate one eligible role without deleting assignment history.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/deactivate` (`CORE-API-184`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-126`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can deactivate one eligible role without deleting assignment history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-276 — CORE-FR-169 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-169` — An authorized security administrator can attach one grantable atomic permission to one role.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/permissions` (`CORE-API-185`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-127`, `CORE-DB-128`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can attach one grantable atomic permission to one role.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-277 — CORE-FR-170 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-170` — An authorized security administrator can detach one atomic permission from one role.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/permissions/{permission_id}/detach` (`CORE-API-186`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-127`, `CORE-DB-128`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized security administrator can detach one atomic permission from one role.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-278 — CORE-FR-171 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-171` — An authorized maker can submit one role/permission/scope grant or elevation request with target, delta, effective period and reason.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests` (`CORE-API-187`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized maker can submit one role/permission/scope grant or elevation request with target, delta, effective period and reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-279 — CORE-FR-172 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-172` — The maker can cancel one pending access request that has not been applied.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests/{request_id}/cancel` (`CORE-API-188`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The maker can cancel one pending access request that has not been applied.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-280 — CORE-FR-173 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-173` — An independent authorized non-target checker can approve one eligible MC-1/MC-2 request after required step-up.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests/{request_id}/approve` (`CORE-API-189`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An independent authorized non-target checker can approve one eligible MC-1/MC-2 request after required step-up.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-281 — CORE-FR-174 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-174` — An independent authorized non-target checker can reject one pending MC-1/MC-2 request with reason.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests/{request_id}/reject` (`CORE-API-190`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An independent authorized non-target checker can reject one pending MC-1/MC-2 request with reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-282 — CORE-FR-175 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-175` — The system can atomically apply one approved, unchanged, unexpired access request once.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests/{request_id}/approve` (`CORE-API-189`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-129`, `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system can atomically apply one approved, unchanged, unexpired access request once.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-283 — CORE-FR-176 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-176` — An authorized actor can immediately revoke/reduce/lock/suspend/deactivate through MC-0 with reason, notification and audit.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/roles/{role_id}/deactivate` (`CORE-API-184`); POST `/api/v1/roles/{role_id}/permissions/{permission_id}/detach` (`CORE-API-186`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-128`, `CORE-DB-129`, `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized actor can immediately revoke/reduce/lock/suspend/deactivate through MC-0 with reason, notification and audit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-284 — CORE-FR-177 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-177` — The system rejects self-grant, self-approval and checker-as-target requests.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests` (`CORE-API-187`); POST `/api/v1/access-requests/{request_id}/approve` (`CORE-API-189`); POST `/api/v1/access-requests/{request_id}/reject` (`CORE-API-190`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system rejects self-grant, self-approval and checker-as-target requests.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-285 — CORE-FR-178 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-178` — The system rejects any grant or approval beyond the actor's grantable permission or organization scope.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/access-requests` (`CORE-API-187`); POST `/api/v1/access-requests/{request_id}/approve` (`CORE-API-189`); POST `/api/v1/access-requests/{request_id}/reject` (`CORE-API-190`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-110`, `CORE-DB-128`, `CORE-DB-129`, `CORE-DB-130`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system rejects any grant or approval beyond the actor's grantable permission or organization scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-286 — CORE-FR-179 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-179` — An authorized Incident Commander can activate one DEC-024 restricted emergency-access grant with incident reference and Tier-1 step-up.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/emergency-access-grants` (`CORE-API-191`); GET `/api/v1/emergency-access-grants/{grant_id}` (`CORE-API-192`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-131`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized Incident Commander can activate one DEC-024 restricted emergency-access grant with incident reference and Tier-1 step-up.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-287 — CORE-FR-180 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-180` — The system automatically revokes emergency access no later than 60 minutes after activation.
- Profile: `META-RBAC`
- Exact API/system target: POST `/api/v1/emergency-access-grants` (`CORE-API-191`); GET `/api/v1/emergency-access-grants/{grant_id}` (`CORE-API-192`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-131`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system automatically revokes emergency access no later than 60 minutes after activation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-288 — CORE-FR-181 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-181` — An independent Security reviewer can record the required emergency-access review within 4 hours.
- Profile: `META-RBAC`
- Exact API/system target: GET `/api/v1/emergency-access-grants/{grant_id}` (`CORE-API-192`); POST `/api/v1/emergency-access-grants/{grant_id}/reviews` (`CORE-API-193`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-131`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An independent Security reviewer can record the required emergency-access review within 4 hours.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-289 — CORE-FR-182 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-182` — The system schedules and records MC-1 90-day and MC-2 180-day access recertification.
- Profile: `META-RBAC`
- Exact API/system target: GET `/api/v1/access-recertifications` (`CORE-API-194`); GET `/api/v1/access-recertifications/{recertification_id}` (`CORE-API-195`); POST `/api/v1/access-recertifications/{recertification_id}/decisions` (`CORE-API-196`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-132`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system schedules and records MC-1 90-day and MC-2 180-day access recertification.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-290 — CORE-FR-183 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-183` — An authorized user can view non-secret setting metadata and effective value inside their scope.
- Profile: `META-SET`
- Exact API/system target: GET `/api/v1/settings` (`CORE-API-197`); GET `/api/v1/settings/{setting_key}` (`CORE-API-198`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-133`, `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized user can view non-secret setting metadata and effective value inside their scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-291 — CORE-FR-184 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-184` — An authorized administrator can create one typed setting draft with scope, validation and effective period.
- Profile: `META-SET`
- Exact API/system target: POST `/api/v1/setting-versions` (`CORE-API-199`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-133`, `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one typed setting draft with scope, validation and effective period.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-292 — CORE-FR-185 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-185` — An authorized administrator can update one unapplied setting draft using optimistic version control.
- Profile: `META-SET`
- Exact API/system target: PATCH `/api/v1/setting-versions/{version_id}` (`CORE-API-200`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update one unapplied setting draft using optimistic version control.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-293 — CORE-FR-186 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-186` — An authorized workflow can activate one validated setting version without overwriting prior history.
- Profile: `META-SET`
- Exact API/system target: POST `/api/v1/setting-versions/{version_id}/activate` (`CORE-API-201`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized workflow can activate one validated setting version without overwriting prior history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-294 — CORE-FR-187 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-187` — An authorized workflow can deactivate one setting version with reason and effective time.
- Profile: `META-SET`
- Exact API/system target: POST `/api/v1/setting-versions/{version_id}/deactivate` (`CORE-API-202`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-134`, `CORE-DB-145`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized workflow can deactivate one setting version with reason and effective time.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-295 — CORE-FR-188 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-188` — The system appends one redacted security/business-significant audit event with actor, action, scope, entity, time and correlation ID.
- Profile: `META-AUD`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-135`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system appends one redacted security/business-significant audit event with actor, action, scope, entity, time and correlation ID.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-296 — CORE-FR-189 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-189` — An authorized auditor can search audit events using approved filters inside authorized scope.
- Profile: `META-AUD`
- Exact API/system target: GET `/api/v1/audit-events` (`CORE-API-203`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-135`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized auditor can search audit events using approved filters inside authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-297 — CORE-FR-190 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-190` — An authorized auditor can view one audit-event detail inside authorized scope.
- Profile: `META-AUD`
- Exact API/system target: GET `/api/v1/audit-events/{event_id}` (`CORE-API-204`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-135`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized auditor can view one audit-event detail inside authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-298 — CORE-FR-191 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-191` — An authorized auditor can request one filtered asynchronous audit export inside authorized scope.
- Profile: `META-AUD`
- Exact API/system target: POST `/api/v1/audit-export-jobs` (`CORE-API-205`); GET `/api/v1/audit-export-jobs/{job_id}` (`CORE-API-206`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-138`, `CORE-DB-142`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized auditor can request one filtered asynchronous audit export inside authorized scope.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-299 — CORE-FR-192 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-192` — An authorized auditor can download one completed unexpired export and create a download audit event.
- Profile: `META-AUD`
- Exact API/system target: GET `/api/v1/audit-export-jobs/{job_id}` (`CORE-API-206`); GET `/api/v1/audit-export-jobs/{job_id}/download` (`CORE-API-207`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-138`, `CORE-DB-142`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized auditor can download one completed unexpired export and create a download audit event.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-300 — CORE-FR-193 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-193` — An authorized Legal/Compliance maker and independent Security checker can place one legal hold with defined scope and evidence.
- Profile: `META-AUD`
- Exact API/system target: POST `/api/v1/legal-holds` (`CORE-API-208`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-136`, `CORE-DB-137`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized Legal/Compliance maker and independent Security checker can place one legal hold with defined scope and evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-301 — CORE-FR-194 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-194` — An authorized Legal/Compliance maker and independent Security checker can remove one legal hold with reason and evidence.
- Profile: `META-AUD`
- Exact API/system target: POST `/api/v1/legal-holds/{hold_id}/remove` (`CORE-API-209`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-136`, `CORE-DB-137`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized Legal/Compliance maker and independent Security checker can remove one legal hold with reason and evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-302 — CORE-FR-195 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-195` — An authorized maker can submit one eligible audit-purge request with dry-run manifest and lifecycle evidence.
- Profile: `META-AUD`
- Exact API/system target: POST `/api/v1/audit-purge-requests` (`CORE-API-210`); GET `/api/v1/audit-purge-requests/{request_id}` (`CORE-API-211`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-137`, `CORE-DB-138`, `CORE-DB-139`, `CORE-DB-140`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized maker can submit one eligible audit-purge request with dry-run manifest and lifecycle evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-303 — CORE-FR-196 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-196` — The system can execute one approved eligible purge atomically/boundedly and retain the immutable purge certificate.
- Profile: `META-AUD`
- Exact API/system target: GET `/api/v1/audit-purge-requests/{request_id}` (`CORE-API-211`); POST `/api/v1/audit-purge-requests/{request_id}/approve` (`CORE-API-212`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-137`, `CORE-DB-138`, `CORE-DB-139`, `CORE-DB-140`, `CORE-DB-141`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system can execute one approved eligible purge atomically/boundedly and retain the immutable purge certificate.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-304 — CORE-FR-197 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-197` — An authorized administrator can create one floor under an active unit.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/floors` (`CORE-API-171`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-107`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one floor under an active unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-305 — CORE-FR-198 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-198` — An authorized administrator can update editable fields of one floor.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/floors/{floor_id}` (`CORE-API-172`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-107`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one floor.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-306 — CORE-FR-199 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-199` — An authorized administrator can activate one eligible inactive floor.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/floors/{floor_id}/activate` (`CORE-API-173`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-107`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive floor.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-307 — CORE-FR-200 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-200` — An authorized administrator can deactivate one eligible active floor with reason and active-child/assignment impact validation.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/floors/{floor_id}/deactivate` (`CORE-API-174`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-107`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active floor with reason and active-child/assignment impact validation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-308 — CORE-FR-201 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-201` — An authorized administrator can create one line under an active unit.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/lines` (`CORE-API-175`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-108`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can create one line under an active unit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-309 — CORE-FR-202 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-202` — An authorized administrator can update editable fields of one line.
- Profile: `META-ORG`
- Exact API/system target: PATCH `/api/v1/lines/{line_id}` (`CORE-API-176`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-108`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can update editable fields of one line.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-310 — CORE-FR-203 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-203` — An authorized administrator can activate one eligible inactive line.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/lines/{line_id}/activate` (`CORE-API-177`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-108`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can activate one eligible inactive line.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-311 — CORE-FR-204 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-204` — An authorized administrator can deactivate one eligible active line with reason and active-assignment impact validation.
- Profile: `META-ORG`
- Exact API/system target: POST `/api/v1/lines/{line_id}/deactivate` (`CORE-API-178`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-108`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized administrator can deactivate one eligible active line with reason and active-assignment impact validation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-312 — CORE-FR-205 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-205` — The protected installation operator can issue bootstrap only through the explicitly enabled CLI boundary with approved ticket, intended identity, tenant scope and reason.
- Profile: `META-AUTH`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-119`, `CORE-DB-144`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The protected installation operator can issue bootstrap only through the explicitly enabled CLI boundary with approved ticket, intended identity, tenant scope and reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-313 — CORE-FR-206 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-206` — The system rejects CLI bootstrap issuance when bootstrap is disabled, already completed or already has an active invitation.
- Profile: `META-AUTH`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system rejects CLI bootstrap issuance when bootstrap is disabled, already completed or already has an active invitation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-314 — CORE-FR-207 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-207` — Successful initial setup permanently seals routine bootstrap and exposes no application permission or UI action that can re-enable it.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/bootstrap/activate` (`CORE-API-101`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-119`, `CORE-DB-144`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “Successful initial setup permanently seals routine bootstrap and exposes no application permission or UI action that can re-enable it.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-315 — CORE-FR-208 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-208` — An eligible password-reset request creates at most one current 15-minute single-use reset verifier and supersedes any prior current verifier.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An eligible password-reset request creates at most one current 15-minute single-use reset verifier and supersedes any prior current verifier.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-316 — CORE-FR-209 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-209` — Password-reset request and completion return account-enumeration-safe public outcomes while recording stable internal result and audit evidence.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “Password-reset request and completion return account-enumeration-safe public outcomes while recording stable internal result and audit evidence.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-317 — CORE-FR-210 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-210` — Successful password reset revokes existing web sessions and mobile tokens, does not remove enrolled MFA, and does not automatically authenticate the user.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “Successful password reset revokes existing web sessions and mobile tokens, does not remove enrolled MFA, and does not automatically authenticate the user.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-318 — CORE-FR-211 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-211` — A Tier-1 user must enroll at least two independent WebAuthn authenticators, including one hardware/roaming key, before unrestricted activation.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “A Tier-1 user must enroll at least two independent WebAuthn authenticators, including one hardware/roaming key, before unrestricted activation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-319 — CORE-FR-212 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-212` — A Tier-2 user must enroll an approved WebAuthn or controlled transitional TOTP authenticator before tier-required access.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “A Tier-2 user must enroll an approved WebAuthn or controlled transitional TOTP authenticator before tier-required access.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-320 — CORE-FR-213 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-213` — A Tier-3 user is challenged when an approved risk trigger or Security-forced challenge applies.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “A Tier-3 user is challenged when an approved risk trigger or Security-forced challenge applies.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-321 — CORE-FR-214 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-214` — An authenticated user with five-minute reauthentication and existing-factor step-up can enroll an additional approved authenticator.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/authenticators/{authenticator_id}/revoke` (`CORE-API-111`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user with five-minute reauthentication and existing-factor step-up can enroll an additional approved authenticator.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-322 — CORE-FR-215 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-215` — The system prevents factor removal that would leave a Tier-1 identity with fewer than two approved independent authenticators.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticators/{authenticator_id}/revoke` (`CORE-API-111`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system prevents factor removal that would leave a Tier-1 identity with fewer than two approved independent authenticators.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-323 — CORE-FR-216 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-216` — The system issues exactly 10 new single-use recovery codes of at least 128 random bits and revokes every prior unused code set.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/recovery-code-sets` (`CORE-API-113`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-114`, `CORE-DB-115`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system issues exactly 10 new single-use recovery codes of at least 128 random bits and revokes every prior unused code set.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-324 — CORE-FR-217 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-217` — A Tier-1 administrative MFA recovery requires a named maker, independent Security checker, verified identity, reason, ticket/reference and five-minute Tier-1 step-up.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/reject` (`CORE-API-116`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`, `CORE-DB-114`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “A Tier-1 administrative MFA recovery requires a named maker, independent Security checker, verified identity, reason, ticket/reference and five-minute Tier-1 step-up.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-325 — CORE-FR-218 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-218` — Approved MFA reset revokes affected sessions/tokens and the previous factor and keeps the identity restricted until replacement enrollment completes.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`, `CORE-DB-114`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “Approved MFA reset revokes affected sessions/tokens and the previous factor and keeps the identity restricted until replacement enrollment completes.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-326 — CORE-FR-219 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-219` — An authenticated user can see each current session's safe device/client, issue/last-used time, context, expiry and lifecycle state.
- Profile: `META-AUTH`
- Exact API/system target: GET `/api/v1/sessions` (`CORE-API-118`); POST `/api/v1/sessions/{session_id}/revoke` (`CORE-API-119`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authenticated user can see each current session's safe device/client, issue/last-used time, context, expiry and lifecycle state.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-327 — CORE-FR-220 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-220` — The system ends a session at its class-specific idle timeout without relying on a client warning.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system ends a session at its class-specific idle timeout without relying on a client warning.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-328 — CORE-FR-221 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-221` — The system ends a session at its class-specific absolute timeout without allowing activity to extend it.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system ends a session at its class-specific absolute timeout without allowing activity to extend it.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-329 — CORE-FR-222 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-222` — The system atomically enforces the class-specific concurrent-session maximum and visibly/auditably evicts the oldest eligible session.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system atomically enforces the class-specific concurrent-session maximum and visibly/auditably evicts the oldest eligible session.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-330 — CORE-FR-223 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-223` — The system rotates the session identifier at login, privilege/context elevation and at least every 60 minutes of active use.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/context-switches` (`CORE-API-122`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system rotates the session identifier at login, privilege/context elevation and at least every 60 minutes of active use.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-331 — CORE-FR-224 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-224` — Password change/reset, suspension/deactivation, role/scope reduction and security-incident action revoke every affected session after successful commit.
- Profile: `META-AUTH`
- Exact API/system target: POST `/api/v1/auth/logout` (`CORE-API-104`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); POST `/api/v1/sessions/{session_id}/revoke` (`CORE-API-119`); POST `/api/v1/users/{user_id}/sessions/revoke` (`CORE-API-120`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “Password change/reset, suspension/deactivation, role/scope reduction and security-incident action revoke every affected session after successful commit.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-332 — CORE-FR-225 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-225` — An authorized provisioning operator can submit one invitation-escalation clearance request with root cause, verified destination, corrective action, sponsor revalidation where applicable and reason.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/invitation-clearance-requests` (`CORE-API-130`); GET `/api/v1/invitation-clearance-requests` (`CORE-API-131`); GET `/api/v1/invitation-clearance-requests/{request_id}` (`CORE-API-132`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-121`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An authorized provisioning operator can submit one invitation-escalation clearance request with root cause, verified destination, corrective action, sponsor revalidation where applicable and reason.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-333 — CORE-FR-226 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-226` — An independent Security Administrator can approve or reject one current invitation-clearance request without being requester or target.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitation-clearance-requests` (`CORE-API-131`); GET `/api/v1/invitation-clearance-requests/{request_id}` (`CORE-API-132`); POST `/api/v1/invitation-clearance-requests/{request_id}/approve` (`CORE-API-133`); POST `/api/v1/invitation-clearance-requests/{request_id}/reject` (`CORE-API-134`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-121`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An independent Security Administrator can approve or reject one current invitation-clearance request without being requester or target.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-334 — CORE-FR-227 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-227` — Approved clearance removes `ReviewRequired` but never overrides the rolling 24-hour attempt maximum and never automatically issues an invitation.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/invitation-clearance-requests/{request_id}` (`CORE-API-132`); POST `/api/v1/invitation-clearance-requests/{request_id}/approve` (`CORE-API-133`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-121`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “Approved clearance removes `ReviewRequired` but never overrides the rolling 24-hour attempt maximum and never automatically issues an invitation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-335 — CORE-FR-228 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-228` — A sponsor can request one successor sponsored-access grant with revalidated identity/business need, reason, scope/profile, start/end and contract/reference.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/sponsored-access-successor-requests` (`CORE-API-149`); GET `/api/v1/sponsored-access-successor-requests/{request_id}` (`CORE-API-150`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-118`, `CORE-DB-124`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “A sponsor can request one successor sponsored-access grant with revalidated identity/business need, reason, scope/profile, start/end and contract/reference.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-336 — CORE-FR-229 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-229` — An independent authorized checker can approve or reject one successor grant under its DEC-024 risk class.
- Profile: `META-PROV`
- Exact API/system target: GET `/api/v1/sponsored-access-successor-requests/{request_id}` (`CORE-API-150`); POST `/api/v1/sponsored-access-successor-requests/{request_id}/approve` (`CORE-API-151`); POST `/api/v1/sponsored-access-successor-requests/{request_id}/reject` (`CORE-API-152`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-124`, `CORE-DB-125`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “An independent authorized checker can approve or reject one successor grant under its DEC-024 risk class.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-337 — CORE-FR-230 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-230` — The system activates an approved future-dated successor grant only at its effective time and preserves the predecessor as immutable history.
- Profile: `META-PROV`
- Exact API/system target: POST `/api/v1/sponsored-access-successor-requests/{request_id}/approve` (`CORE-API-151`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-124`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system activates an approved future-dated successor grant only at its effective time and preserves the predecessor as immutable history.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-338 — CORE-FR-231 — NEGATIVE_OR_BOUNDARY

- Authority: `AT-CORE-FR-231` — The system applies normal expiry/revocation when no approved successor grant is effective at predecessor expiry.
- Profile: `META-PROV`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-124`, `CORE-DB-125`, `CORE-DB-143`
- UI target: No direct Core UI topic
- Classification/status: `NEGATIVE_OR_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Apply the invalid/out-of-scope/stale/replay variant and verify fail-closed behavior.
- Expected results:
  - The evidence proves exactly: “The system applies normal expiry/revocation when no approved successor grant is effective at predecessor expiry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Version, hierarchy, tenant, maker-checker and idempotency boundaries are enforced wherever mapped.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-339 — CORE-NFR-101 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-101` — Every protected request enforces server-side atomic permission.
- Profile: `META-NFR-QUAL`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-127`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Every protected request enforces server-side atomic permission.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-340 — CORE-NFR-102 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-102` — Every tenant/organization-scoped request fails closed when valid context is absent.
- Profile: `META-NFR-QUAL`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-101`, `CORE-DB-118`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Every tenant/organization-scoped request fails closed when valid context is absent.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-341 — CORE-NFR-103 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-103` — Concurrent updates use an approved version/conflict mechanism and never silently overwrite newer state.
- Profile: `META-NFR-QUAL`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-134`, `CORE-DB-145`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Concurrent updates use an approved version/conflict mechanism and never silently overwrite newer state.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-342 — CORE-NFR-104 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-104` — DEC-027 simple detail/reference reads meet P50/P95/P99 of 300/750/1500 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 simple detail/reference reads meet P50/P95/P99 of 300/750/1500 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-343 — CORE-NFR-105 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-105` — DEC-027 normal paginated list/search meets P50/P95/P99 of 600/1500/3000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 normal paginated list/search meets P50/P95/P99 of 600/1500/3000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-344 — CORE-NFR-106 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-106` — DEC-027 normal create/update/status commands meet P50/P95/P99 of 500/1500/3000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: No public API; execute/observe the mapped protected CLI, scheduled-system, UI, database or control boundary.
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Invoke or observe the exact mapped non-API control through its future authorized harness.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 normal create/update/status commands meet P50/P95/P99 of 500/1500/3000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-345 — CORE-NFR-107 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-107` — DEC-027 login/context switch meets P50/P95/P99 of 750/2000/3000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/contexts` (`CORE-API-121`); POST `/api/v1/context-switches` (`CORE-API-122`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 login/context switch meets P50/P95/P99 of 750/2000/3000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-346 — CORE-NFR-108 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-108` — DEC-027 complex audit query meets P50/P95/P99 of 1500/3000/5000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 complex audit query meets P50/P95/P99 of 1500/3000/5000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-347 — CORE-NFR-109 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-109` — DEC-027 Core UI interactive-ready meets P50/P95/P99 of 1500/3000/5000 ms.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “DEC-027 Core UI interactive-ready meets P50/P95/P99 of 1500/3000/5000 ms.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-348 — CORE-NFR-110 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-110` — Unexpected server errors remain below 0.5% under the approved workload.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Unexpected server errors remain below 0.5% under the approved workload.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-349 — CORE-NFR-111 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-111` — Unexpected timeouts remain zero under the approved workload.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Unexpected timeouts remain zero under the approved workload.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-350 — CORE-NFR-112 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-112` — Authorization and data-scope exposure remain zero under every approved load level.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Authorization and data-scope exposure remain zero under every approved load level.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-351 — CORE-NFR-113 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-113` — A 100,000-row authorized export starts within 30 seconds and completes within 5 minutes.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-142`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “A 100,000-row authorized export starts within 30 seconds and completes within 5 minutes.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-352 — CORE-NFR-114 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-114` — A two-hour steady soak has no resource leak and no more than 20% sustained latency degradation.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “A two-hour steady soak has no resource leak and no more than 20% sustained latency degradation.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-353 — CORE-NFR-115 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-115` — Steady-state P95 recovers within 5 minutes after approved peak load ends.
- Profile: `META-NFR-PERF`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Steady-state P95 recovers within 5 minutes after approved peak load ends.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-354 — CORE-NFR-116 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-116` — Audit events are append-only to application actors and cannot be updated through normal APIs.
- Profile: `META-NFR-QUAL`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-123`, `CORE-DB-125`, `CORE-DB-135`, `CORE-DB-141`, `CORE-DB-146`, `CORE-DB-148`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Audit events are append-only to application actors and cannot be updated through normal APIs.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-355 — CORE-NFR-117 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-117` — User-facing labels and messages support `en-BD` and `bn-BD` while technical codes remain stable English.
- Profile: `META-NFR-QUAL`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “User-facing labels and messages support `en-BD` and `bn-BD` while technical codes remain stable English.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-356 — CORE-NFR-118 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-118` — Core UI controls meet the approved keyboard, focus, label, error-association and contrast accessibility baseline.
- Profile: `META-NFR-QUAL`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Core UI controls meet the approved keyboard, focus, label, error-association and contrast accessibility baseline.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-357 — CORE-NFR-119 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-119` — Authentication secrets, invitation tokens, MFA material and reset values never appear in API responses, logs or audit payloads.
- Profile: `META-NFR-QUAL`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/auth/me` (`CORE-API-103`); POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/auth/authenticators` (`CORE-API-108`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-133`, `CORE-DB-135`, `CORE-DB-145`, `CORE-DB-146`, `CORE-DB-148`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Authentication secrets, invitation tokens, MFA material and reset values never appear in API responses, logs or audit payloads.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-358 — CORE-NFR-120 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-120` — Password input accepts 15 through at least 128 Unicode code points without silent truncation, permits spaces/paste/password managers and imposes no composition mixture.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password input accepts 15 through at least 128 Unicode code points without silent truncation, permits spaces/paste/password managers and imposes no composition mixture.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-359 — CORE-NFR-121 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-121` — Password validation rejects common, contextual and known-compromised values and prohibits hint/security-question recovery.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password validation rejects common, contextual and known-compromised values and prohibits hint/security-question recovery.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-360 — CORE-NFR-122 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-122` — Password verification uses deployment-calibrated Argon2id with unique salt/versioned cost and blocks reuse of the previous five password values.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`, `CORE-DB-112`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password verification uses deployment-calibrated Argon2id with unique salt/versioned cost and blocks reuse of the previous five password values.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-361 — CORE-NFR-123 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-123` — Passwords do not expire periodically; forced change occurs only for compromise evidence, account recovery or authorized security action.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Passwords do not expire periodically; forced change occurs only for compromise evidence, account recovery or authorized security action.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-362 — CORE-NFR-124 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-124` — Every failed login applies account plus IP/device-aware throttling with enumeration-safe response and audit telemetry.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Every failed login applies account plus IP/device-aware throttling with enumeration-safe response and audit telemetry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-363 — CORE-NFR-125 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-125` — Five consecutive login failures apply progressive server delay and a safe user-visible warning.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-147`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Five consecutive login failures apply progressive server delay and a safe user-visible warning.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-364 — CORE-NFR-126 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-126` — Ten failures within 15 minutes apply a 15-minute authentication hold; a repeated threshold after release applies a one-hour hold and Security alert.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Ten failures within 15 minutes apply a 15-minute authentication hold; a repeated threshold after release applies a one-hour hold and Security alert.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-365 — CORE-NFR-127 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-127` — Normal-user web sessions enforce 30-minute idle, 8-hour absolute and maximum five active sessions.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Normal-user web sessions enforce 30-minute idle, 8-hour absolute and maximum five active sessions.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-366 — CORE-NFR-128 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-128` — Privileged-administrator web sessions enforce 15-minute idle, 4-hour absolute and maximum two active sessions.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Privileged-administrator web sessions enforce 15-minute idle, 4-hour absolute and maximum two active sessions.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-367 — CORE-NFR-129 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-129` — Separately approved support/break-glass sessions enforce 5-minute idle, 1-hour absolute and maximum one active session.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Separately approved support/break-glass sessions enforce 5-minute idle, 1-hour absolute and maximum one active session.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-368 — CORE-NFR-130 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-130` — Initial Core provides no persistent remember-me session and uses host-only HttpOnly cookies, Secure under TLS and SameSite=Lax unless separately reviewed.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Initial Core provides no persistent remember-me session and uses host-only HttpOnly cookies, Secure under TLS and SameSite=Lax unless separately reviewed.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-369 — CORE-NFR-131 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-131` — Privileged actions require authentication age no more than five minutes plus the approved MFA factor; failure creates no partial action.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-change` (`CORE-API-107`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/authenticators/{authenticator_id}/revoke` (`CORE-API-111`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`); POST `/api/v1/auth/recovery-code-sets` (`CORE-API-113`); POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/reject` (`CORE-API-116`); POST `/api/v1/users/{user_id}/sessions/revoke` (`CORE-API-120`); POST `/api/v1/context-switches` (`CORE-API-122`); POST `/api/v1/auth/reauthentication` (`CORE-API-123`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Privileged actions require authentication age no more than five minutes plus the approved MFA factor; failure creates no partial action.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-370 — CORE-NFR-132 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-132` — Tier-1 authentication is phishing-resistant WebAuthn/FIDO2; TOTP alone, SMS/voice OTP, email OTP, security questions and unmatched push cannot satisfy it.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Tier-1 authentication is phishing-resistant WebAuthn/FIDO2; TOTP alone, SMS/voice OTP, email OTP, security questions and unmatched push cannot satisfy it.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-371 — CORE-NFR-133 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-133` — TOTP uses six decimal digits, a 30-second step, maximum plus/minus one-step window, replay rejection and encrypted-at-rest seed.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`); POST `/api/v1/auth/recovery-code-sets` (`CORE-API-113`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “TOTP uses six decimal digits, a 30-second step, maximum plus/minus one-step window, replay rejection and encrypted-at-rest seed.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-372 — CORE-NFR-134 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-134` — WebAuthn private keys and biometric templates never reach the ERP server; authenticator secrets/QR/OTP are never logged or audited.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “WebAuthn private keys and biometric templates never reach the ERP server; authenticator secrets/QR/OTP are never logged or audited.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-373 — CORE-NFR-135 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-135` — Recovery-code verifiers are securely hashed, displayed once, immediately invalidated after use and throttled/audited without code value.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-114`, `CORE-DB-115`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Recovery-code verifiers are securely hashed, displayed once, immediately invalidated after use and throttled/audited without code value.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-374 — CORE-NFR-136 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-136` — Password-reset tokens expire after 15 minutes, are cryptographically random/single-use, store no raw token and use trusted configured TLS URLs.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password-reset tokens expire after 15 minutes, are cryptographically random/single-use, store no raw token and use trusted configured TLS URLs.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-375 — CORE-NFR-137 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-137` — Reset request and completion are account plus IP/device rate-limited and have equivalent response/timing for existing and non-existing identities.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-116`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Reset request and completion are account plus IP/device rate-limited and have equivalent response/timing for existing and non-existing identities.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-376 — CORE-NFR-138 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-138` — Normal, privileged and support session expiry/revocation/eviction is server-authoritative, user-visible where safe and auditable.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); GET `/api/v1/sessions` (`CORE-API-118`); POST `/api/v1/users/{user_id}/sessions/revoke` (`CORE-API-120`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-117`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Normal, privileged and support session expiry/revocation/eviction is server-authoritative, user-visible where safe and auditable.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-377 — CORE-NFR-139 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-139` — Password input is accepted and verified in full, and documented Unicode handling round-trip tests prove that a valid secret is not silently normalized or changed.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Password input is accepted and verified in full, and documented Unicode handling round-trip tests prove that a valid secret is not silently normalized or changed.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-378 — CORE-NFR-140 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-140` — No administrator, support user, API, log or audit view can reveal or recover a password or password verifier; only the governed reset lifecycle is available.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/password-reset-requests` (`CORE-API-105`); POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-111`, `CORE-DB-112`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “No administrator, support user, API, log or audit view can reveal or recover a password or password verifier; only the governed reset lifecycle is available.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-379 — CORE-NFR-141 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-141` — Successful authentication resets the account consecutive-failure counter while retaining suspicious-source security telemetry.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-146`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Successful authentication resets the account consecutive-failure counter while retaining suspicious-source security telemetry.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-380 — CORE-NFR-142 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-142` — A detected privileged-account authentication attack generates an immediate Security alert and risk-review event without revealing account existence publicly.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-102`, `CORE-DB-146`, `CORE-DB-149`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “A detected privileged-account authentication attack generates an immediate Security alert and risk-review event without revealing account existence publicly.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-381 — CORE-NFR-143 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-143` — Authentication hold expires only at its approved time or through authorized recovery; ordinary throttling never becomes an ungoverned permanent manual lockout.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: Non-persistent or cross-cutting disposition
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Authentication hold expires only at its approved time or through authorized recovery; ordinary throttling never becomes an ungoverned permanent manual lockout.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-382 — CORE-NFR-144 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-144` — The authenticator allowlist is hardware FIDO2/WebAuthn key, approved platform/synced WebAuthn passkey, Tier-2 transitional TOTP and recovery-only saved code; SMS/voice OTP, authentication email OTP, security questions and push without number matching are prohibited in their approved boundaries.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/login` (`CORE-API-102`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/mfa-challenges/{challenge_id}/verify` (`CORE-API-112`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “The authenticator allowlist is hardware FIDO2/WebAuthn key, approved platform/synced WebAuthn passkey, Tier-2 transitional TOTP and recovery-only saved code; SMS/voice OTP, authentication email OTP, security questions and push without number matching are prohibited in their approved boundaries.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-383 — CORE-NFR-145 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-145` — Authenticator enrollment, removal, reset and recovery-code regeneration record factor type/name/status/created/last-used public metadata and generate verified-channel user notification plus immutable audit without secret material.
- Profile: `META-NFR-SEC`
- Exact API/system target: GET `/api/v1/auth/authenticators` (`CORE-API-108`); POST `/api/v1/auth/authenticator-enrollments` (`CORE-API-109`); POST `/api/v1/auth/authenticator-enrollments/{enrollment_id}/complete` (`CORE-API-110`); POST `/api/v1/auth/authenticators/{authenticator_id}/revoke` (`CORE-API-111`); POST `/api/v1/auth/recovery-code-sets` (`CORE-API-113`); POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/reject` (`CORE-API-116`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`, `CORE-DB-114`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Authenticator enrollment, removal, reset and recovery-code regeneration record factor type/name/status/created/last-used public metadata and generate verified-channel user notification plus immutable audit without secret material.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-384 — CORE-NFR-146 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-146` — Tier-1 recovery applies 24-hour elevated monitoring and blocks role/secret/scope change during the approved cooling period unless a separately approved emergency override applies.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Tier-1 recovery applies 24-hour elevated monitoring and blocks role/secret/scope change during the approved cooling period unless a separately approved emergency override applies.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-385 — CORE-NFR-147 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-147` — Argon2id cost is benchmarked in the approved deployment environment and increased only through a versioned controlled verifier-migration process.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/password-resets` (`CORE-API-106`); POST `/api/v1/auth/password-change` (`CORE-API-107`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-111`, `CORE-DB-112`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Argon2id cost is benchmarked in the approved deployment environment and increased only through a versioned controlled verifier-migration process.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

## CORE-TC-386 — CORE-NFR-148 — MEASURABLE_BOUNDARY

- Authority: `AT-CORE-NFR-148` — Tier-2 recovery requires an existing authenticator or password plus one single-use recovery code and verified identity/context; Tier-3 recovery follows governed password reset/identity verification and neither path can create privileged access.
- Profile: `META-NFR-SEC`
- Exact API/system target: POST `/api/v1/auth/mfa-recovery-requests` (`CORE-API-114`); POST `/api/v1/auth/mfa-recovery-requests/{request_id}/approve` (`CORE-API-115`)
- Rule/error authority: No direct rule/error mapping; requirement assertion governs
- Physical/control target: `CORE-DB-113`, `CORE-DB-114`, `CORE-DB-115`
- UI target: No direct Core UI topic
- Classification/status: `MEASURABLE_BOUNDARY`; MUST; `PLANNED / NOT EXECUTED`
- Preconditions:
  1. Create an isolated symbolic dataset containing `TENANT-A` and, when scope denial applies, `TENANT-B`.
  2. Establish `ACTOR-ALLOWED` with the exact mapped permission/scope and `ACTOR-DENIED` without it.
  3. Set resource lifecycle/version/clock to the documented starting state; correlation ID is fixed and observable.
  4. Select invalid/out-of-scope/stale/replay/threshold boundary selected from the mapped contract; populate only fields allowed by the frozen operation schema.
- Steps:
  1. Verify precondition state and record symbolic fixture/version identifiers.
  2. Send the exact mapped request(s) above through the documented authentication channel.
  3. Capture status, stable code, safe response projection, persistence/rollback, authorization decision and correlation/audit result.
  4. Repeat the measured workload/boundary and calculate the exact controlled threshold without averaging away failures.
- Expected results:
  - The evidence proves exactly: “Tier-2 recovery requires an existing authenticator or password plus one single-use recovery code and verified identity/context; Tier-3 recovery follows governed password reset/identity verification and neither path can create privileged access.”
  - The observed response/control result matches the mapped rule/error, API schema, DB/control and UI disposition.
  - Denied or invalid behavior produces no partial state and does not disclose unauthorized existence or secret/PII fields.
  - Successful state change emits redacted audit/correlation evidence; read-only behavior creates no unauthorized mutation.
  - Measured result satisfies the exact NFR threshold and every security/correctness gate.
- Cleanup/isolation: future authorized harness removes only test-owned mutable data, resets actor/context/clock and preserves immutable evidence references.
- Evidence fields: run ID `UNASSIGNED`; environment/version hash `UNASSIGNED`; result `NOT EXECUTED`; evidence URI `UNASSIGNED`.

