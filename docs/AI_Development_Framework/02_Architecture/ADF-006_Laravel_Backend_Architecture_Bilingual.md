# ADF-006: Laravel Backend Architecture

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-006
  Version       1.0
  Folder        02_Architecture
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the standard Laravel backend architecture for all ERP modules.

ERP-এর সকল Module-এর জন্য Standard Laravel Backend Architecture নির্ধারণ
করা।

# 2. Objectives

-   Modular architecture
-   Clear separation of concerns
-   Reusable business logic
-   Testable code
-   Consistent AI-generated implementation

# 3. Architecture Overview

Request → Route → Middleware → Form Request Validation → Controller →
Service → Repository → Model → API Resource → Response

# 4. Module Structure

``` text
Modules/
└── PurchaseOrder/
    ├── Controllers/
    ├── Requests/
    ├── Services/
    ├── Repositories/
    ├── DTO/
    ├── Policies/
    ├── Resources/
    ├── Events/
    ├── Jobs/
    └── Tests/
```

# 5. Layer Responsibilities

-   Routes: endpoint registration only
-   Middleware: authentication & request filtering
-   Form Requests: validation
-   Controllers: orchestration only
-   Services: business logic
-   Repositories: data access
-   Models: ORM mapping
-   Resources: API transformation

# 6. DTO & Resource Layer

-   DTOs transfer validated data between layers.
-   API Resources standardize JSON responses.
-   Never expose Eloquent models directly.

# 7. Policy & Authorization

-   RBAC enforced via Policies/Gates.
-   Authorization before business actions.
-   No permission logic inside controllers.

# 8. Events, Jobs & Queue

-   Events for domain notifications.
-   Jobs for long-running tasks.
-   Queue for asynchronous processing.
-   Retry and failure handling required.

# 9. Exception Handling

-   Centralized exception handler.
-   Standard error response format.
-   Log unexpected exceptions.
-   Never expose stack traces in production.

# 10. Dependency Injection Rules

-   Constructor injection preferred.
-   Depend on interfaces where possible.
-   Avoid service locator pattern.

# 11. Validation Rules

-   Thin controllers
-   No business logic in models
-   Repository pattern followed
-   Transactions for critical operations
-   Tests accompany new features

# 12. Acceptance Criteria

-   Every module follows this architecture.
-   Responsibilities remain separated.
-   APIs are consistent.
-   Code is maintainable and testable.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
