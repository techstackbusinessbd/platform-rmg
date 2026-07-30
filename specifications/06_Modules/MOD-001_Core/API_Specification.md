# Core Module API Specification

Status: ALIGNMENT DRAFT — RP-002 v1.2 corrected upstream contract available; machine-readable OpenAPI remains RP-004-blocked  
Version: 0.4.0  
Decision references: RUN-DEC-003, RUN-DEC-004, RUN-DEC-005, RUN-DEC-011, RUN-DEC-012, DEC-025, DEC-028..037

## Authority warning

This Markdown file is not the API authority and does not define the complete Core endpoint set. The approved machine-readable OpenAPI will be authoritative. No endpoint below may be implemented until it has a unique `CORE-API-*`/`operationId`, atomic requirement, permission, tenant scope, validation, error, audit and test mapping in the approved OpenAPI/RTM.

## Approved authentication channel boundaries

| Client | Contract boundary |
|---|---|
| First-party React web | Laravel Sanctum stateful secure cookie/session plus CSRF; no bearer token exposed to browser code |
| First-party Flutter mobile | Separate scoped, expiring, device-associated and revocable Sanctum token contract; not specified in this draft |
| External OAuth2 integration | Laravel Passport only after an approved integration requirement and dependency review |

Custom JWT, public self-registration and default/shared administrator credentials are prohibited.

DEC-025 requires the current Core slice to use named local invitation. Future HR/SCIM endpoints require a separately approved integration contract, authenticated source, idempotency/version controls and reconciliation; SSO login or IdP group claims cannot create ERP roles or organization scope.

## Draft web-session operations

### POST `/api/v1/auth/login`

- **Draft purpose:** Authenticate an eligible named web user and establish/rotate a Sanctum session cookie.
- **Precondition:** CSRF cookie/handshake and approved rate-limit policy.
- **Request example:**

  ```json
  {
    "login": "named.user@example.invalid",
    "password": "<user-supplied-secret>"
  }
  ```

- **Draft success example (`200`):**

  ```json
  {
    "success": true,
    "code": "AUTHENTICATED",
    "message": "Authentication completed",
    "data": {
      "user": {
        "id": "019c0000-0000-7000-8000-000000000001",
        "display_name": "Named User",
        "status": "ACTIVE"
      }
    },
    "meta": {}
  }
  ```

- **Security:** Password/token/secret never appears in response or audit payload. The session cookie is `HttpOnly`, `Secure` in production and governed by the approved `SameSite`/domain policy.
- **Required errors:** `401`, `403`, `422`, `429` and safe `5xx` envelope.

### GET `/api/v1/auth/me`

- **Draft purpose:** Return the authenticated named user, active tenant context, allowed organization contexts, roles and atomic permissions.
- **Authentication:** Stateful Sanctum web session cookie.
- **Tenant rule:** Returned assignments and permissions are server-derived and limited to active authorized scope.
- **Identifiers:** UUIDv7 strings.

### POST `/api/v1/auth/logout`

- **Draft purpose:** Invalidate the current web session, rotate CSRF state as applicable and record a redacted audit event.
- **Response:** Stable machine code plus locale-aware human message; no credential value.

## Explicitly missing from this draft

- Bootstrap invitation/activation operations and protected CLI boundary.
- Routine named-user invitation/reissue/revoke/activate, provisioning provenance and reconciliation operations.
- Future HR/SCIM joiner/mover/leaver event contract; excluded until its integration is separately approved.
- Mobile token issue/list/revoke/device lifecycle.
- Organization hierarchy CRUD/status operations.
- User, assignment, role, permission and setting operations.
- Tenant-context switch operation.
- Audit query/export operations.
- Pagination/filter/sort, idempotency and optimistic-concurrency schemas.
- Standard component schemas and complete error catalog.
- Operation-level permission/scope/audit/rate-limit/test mappings.

These gaps are blockers, not developer implementation choices.

RP-004 must use the atomic `CORE-FR-101..231`, `CORE-NFR-101..148`, atomic permission catalogue and `CORE-ERR-001..036` meanings. It may not revive superseded compound `CORE-FR-001..021` as operation authority or expose protected bootstrap as application RBAC/API.
