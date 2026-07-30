# API-003: Master Data APIs Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   API-003
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define REST APIs for ERP master data management including CRUD
operations, validation and standard responses.

ERP-এর Master Data Management-এর জন্য REST API Specification নির্ধারণ করা।

# 2. Scope

-   Company API
-   Factory API
-   Unit API
-   Buyer API
-   Supplier API
-   Employee API
-   Item API
-   Warehouse API
-   Style API

# 3. Standard CRUD Endpoints

  Method   Endpoint                  Purpose
  -------- ------------------------- -------------------
  GET      /api/v1/{resource}        List
  GET      /api/v1/{resource}/{id}   Details
  POST     /api/v1/{resource}        Create
  PUT      /api/v1/{resource}/{id}   Update
  DELETE   /api/v1/{resource}/{id}   Deactivate/Delete

# 4. Example Resources

-   /api/v1/companies
-   /api/v1/factories
-   /api/v1/buyers
-   /api/v1/suppliers
-   /api/v1/items
-   /api/v1/employees
-   /api/v1/warehouses

# 5. Example Request

``` json
{
  "code":"BUY001",
  "name":"ABC Buyer",
  "status":"ACTIVE"
}
```

# 6. Example Success Response

``` json
{
  "success":true,
  "message":"Master data saved successfully",
  "data":{"id":101}
}
```

# 7. Validation Rules

-   Business code must be unique.
-   Mandatory fields cannot be empty.
-   Parent entities must exist.
-   Inactive master records cannot be referenced by new transactions.

# 8. Error Codes

-   VALIDATION_ERROR
-   DUPLICATE_CODE
-   RECORD_NOT_FOUND
-   ACCESS_DENIED
-   INTERNAL_SERVER_ERROR

# 9. Security

-   JWT authentication required.
-   RBAC enforced.
-   Audit log for create, update and delete operations.

# 10. Acceptance Criteria

-   CRUD operations function correctly.
-   Validation rules are enforced.
-   Standard responses are returned.
-   Audit trail is maintained.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
