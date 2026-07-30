# API Standards

Status: CONTROLLED DRAFT — approved auth/tenant/UUID/language decisions synchronized; OpenAPI and Architecture approval pending  
Baseline version: 1.0.0

## Base contract

- Base path: `/api/v1`
- Content type: `application/json`
- Resource names: plural kebab-case
- Authentication and authorization are enforced independently.
- Every response carries `X-Correlation-ID` or echoes the accepted request correlation ID.
- Business/external identifiers use UUIDv7 string schemas unless an approved technical exception applies.
- Machine field names, status and error codes remain stable English; human messages may be localized to `en-BD` or `bn-BD`.

## Authentication channels

| Client | Approved API authentication boundary |
|---|---|
| First-party React web | Laravel Sanctum stateful secure cookie/session plus CSRF; bearer token is not returned to browser code |
| First-party Flutter mobile | Scoped, expiring, device-associated and revocable Sanctum bearer token |
| Approved external OAuth2 client | Laravel Passport only after integration approval and dependency review |
| Background job | Trusted queue/service context with tenant, actor/system identity and correlation provenance |

Custom JWT and browser token storage in `localStorage`/readable storage are prohibited.

## Success envelope

```json
{
  "success": true,
  "message": "Operation completed successfully",
  "code": "OPERATION_COMPLETED",
  "data": {},
  "meta": {}
}
```

## Error envelope

```json
{
  "success": false,
  "message": "Validation failed",
  "error_code": "VALIDATION_ERROR",
  "errors": {"field": ["Reason"]},
  "correlation_id": "uuid"
}
```

## Required behaviors

| Concern | Contract |
|---|---|
| Validation | `422` with field errors |
| Unauthenticated | `401` |
| Unauthorized | `403`; do not hide authorization failure inside `404` unless security policy requires it |
| Missing resource | `404` |
| Conflict | `409` for duplicate/idempotency/version conflict |
| Rate limit | `429` with retry metadata |
| Server error | `500` with safe message and correlation ID |
| Pagination | `page`, `per_page`; maximum must be configured |
| Sorting | Explicit allowlist only |
| Filtering | Explicit typed filters only |
| Idempotency | Required for scan ingestion and externally retried creates |

## Resource lifecycle

- `POST` creates a resource or command.
- `GET` reads resources.
- `PATCH` applies partial controlled changes.
- `DELETE` is not exposed for approved transactional records; use explicit cancel/void commands.
- Approval and workflow actions use explicit command endpoints such as `/orders/{id}/approve`.
- Context-changing request data is never trusted as authorization evidence; tenant/company/factory/unit scope is resolved and revalidated server-side.
- High-risk mutation completion is server-authoritative and uses conflict/idempotency controls where applicable.

## API specification template

Each endpoint records requirement ID, permission, tenant scope, method/path, inputs, validation, outputs, errors, audit events, idempotency, rate limit, and acceptance tests. OpenAPI is the machine-readable authority after approval.

The current Core Markdown API is a draft alignment aid, not machine-readable authority. No endpoint may be implemented until the corresponding approved OpenAPI operation exists.
