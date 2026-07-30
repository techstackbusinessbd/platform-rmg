# ADF-015: REST API Contract Standard

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-015
  Version       1.0
  Folder        04_Contracts
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define a unified REST API contract for all ERP services to ensure
consistency, interoperability and predictable AI-generated APIs.

ERP-এর সকল REST API-এর জন্য একীভূত Contract নির্ধারণ করা।

# 2. Objectives

-   Consistent API design
-   Predictable request/response format
-   Easier integration
-   Secure communication
-   Versioned interfaces

# 3. REST Design Principles

-   Resource-oriented URLs
-   Stateless communication
-   Standard HTTP methods
-   Consistent status codes
-   JSON payloads only

# 4. URL & Resource Standards

Base URL: `/api/v1`

Examples: - /api/v1/purchase-orders - /api/v1/suppliers -
/api/v1/inventory-items

Use kebab-case plural resource names.

# 5. HTTP Methods

-   GET → Retrieve
-   POST → Create
-   PUT/PATCH → Update
-   DELETE → Remove (or Soft Delete)

# 6. Request Standards

-   Content-Type: application/json
-   Authorization: Bearer Token
-   Validate all input
-   Support pagination/filtering where applicable

# 7. Standard Success Response

``` json
{
  "success": true,
  "message": "Operation completed successfully",
  "data": {},
  "meta": {}
}
```

# 8. Standard Error Response

``` json
{
  "success": false,
  "message": "Validation failed",
  "errors": {},
  "error_code": "VALIDATION_ERROR"
}
```

# 9. Pagination, Filtering & Sorting

-   page
-   per_page
-   search
-   sort_by
-   sort_order
-   filters\[\]

Return pagination metadata with every paginated response.

# 10. Authentication & Rate Limiting

-   Bearer token authentication
-   RBAC authorization
-   HTTPS only
-   Rate limiting enabled
-   Expired tokens return 401

# 11. API Versioning

-   Version in URL (`/api/v1`)
-   Breaking changes require new version
-   Deprecation notice before removal

# 12. Validation Rules

-   Standard response format used
-   Correct HTTP status codes
-   Authentication enforced
-   Inputs validated
-   APIs documented

# 13. Acceptance Criteria

-   All APIs follow one contract.
-   Responses are consistent.
-   Versioning strategy is enforced.
-   AI-generated APIs remain interoperable.

# 14. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
