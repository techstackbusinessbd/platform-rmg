# ATP-001: Laravel Module Template

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ATP-001
  Version       1.0
  Folder        08_AI_Templates
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a standard template for implementing Laravel ERP modules that
comply with the AI Development Framework (ADF).

ADF অনুসরণ করে Laravel ERP Module তৈরির জন্য একটি Standard Template প্রদান
করা।

# 2. Standard Folder Structure

app/ - Http/ - Controllers/ - Requests/ - Resources/ - Models/ -
Repositories/ - Services/ - Policies/ - Events/ - Jobs/

routes/ - api.php

tests/ - Feature/ - Unit/

# 3. Standard Files

-   Migration
-   Model
-   Repository Interface
-   Repository
-   Service
-   Form Request
-   Controller
-   API Resource
-   Policy
-   Routes
-   Tests

# 4. Controller Template

Responsibilities: - Receive request - Validate input - Call Service -
Return Resource response - No business logic

# 5. Service Template

Responsibilities: - Business rules - Transactions - Event dispatching -
Repository coordination

# 6. Repository Template

Responsibilities: - Database access - Query optimization - Pagination -
Filtering - Sorting

# 7. API Resource Template

Include: - Standard response structure - Relationship loading -
Pagination metadata - Error consistency

# 8. Testing Template

Generate: - Unit tests - Feature tests - Authorization tests -
Validation tests

# 9. Validation Checklist

-   PSR-12 compliant
-   Thin controllers
-   Dependency Injection
-   Repository pattern
-   Tests included
-   Documentation updated

# 10. Acceptance Criteria

-   Module follows ADF architecture.
-   Code is reusable and maintainable.
-   Generated artifacts are production-ready.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
