# ATP-005: REST API Template

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ATP-005
  Version       1.0
  Folder        08_AI_Templates
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a standard template for implementing REST APIs that comply with
the AI Development Framework (ADF).

ADF অনুসরণ করে REST API তৈরির জন্য একটি Standard Template প্রদান করা।

# 2. Standard Folder Structure

backend/ - routes/ - app/Http/Controllers/ - app/Http/Requests/ -
app/Http/Resources/ - app/Services/ - tests/Feature/API/

# 3. Standard Endpoint Template

-   GET /resources
-   GET /resources/{id}
-   POST /resources
-   PUT/PATCH /resources/{id}
-   DELETE /resources/{id}

# 4. Request Template

Include: - Validation rules - Authorization - Sanitization - DTO mapping
(if applicable)

# 5. Response Template

Standard JSON: - success - message - data - meta - errors

# 6. Error Response Template

Include: - HTTP status - Error code - Message - Validation details -
Trace ID (if applicable)

# 7. Authentication & Authorization

-   Bearer token/JWT or Sanctum
-   RBAC
-   Policy enforcement
-   Rate limiting

# 8. Pagination, Filtering & Versioning

-   Cursor or page pagination
-   Filtering
-   Sorting
-   Search
-   API versioning (/api/v1)

# 9. OpenAPI/Swagger Documentation

Document: - Endpoints - Parameters - Schemas - Responses -
Authentication - Examples

# 10. Validation Checklist

-   REST conventions followed
-   Consistent responses
-   Error handling verified
-   Documentation updated
-   API tests included

# 11. Acceptance Criteria

-   API follows ADF standards.
-   Responses are consistent.
-   Documentation is complete.
-   Generated artifacts are production-ready.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
