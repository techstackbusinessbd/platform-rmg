# ATP-006: Service Layer Template

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ATP-006
  Version       1.0
  Folder        08_AI_Templates
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a standard template for implementing the Service Layer in
compliance with the AI Development Framework (ADF).

ADF অনুসরণ করে Service Layer বাস্তবায়নের জন্য একটি Standard Template প্রদান
করা।

# 2. Standard Folder Structure

app/ - Services/ - Contracts/ - Implementations/

tests/ - Unit/Services/

# 3. Standard Files

-   Service Interface
-   Service Implementation
-   DTO (if applicable)
-   Exception Classes
-   Service Tests

# 4. Service Class Template

Responsibilities: - Business rules - Workflow orchestration -
Transaction coordination - Event dispatching - Repository interaction

The service must not contain presentation logic.

# 5. Business Logic Template

-   Validate business rules
-   Apply domain policies
-   Coordinate repositories
-   Return domain results
-   Keep methods cohesive

# 6. Transaction Management Template

-   Use transactions for multi-step writes
-   Roll back on failure
-   Log critical failures
-   Avoid nested transactions unless justified

# 7. Validation & Exception Handling

-   Accept validated input
-   Throw domain-specific exceptions
-   Avoid exposing internal details
-   Return standardized errors

# 8. Event & Dependency Injection

Events: - Dispatch domain events after successful commits

Dependency Injection: - Constructor injection - Depend on interfaces -
Avoid service locators

# 9. Testing Template

Generate: - Unit tests - Business rule tests - Transaction tests -
Exception tests - Event dispatch tests

# 10. Validation Checklist

-   Business logic isolated
-   Controllers remain thin
-   Repositories used correctly
-   Transactions applied where required
-   Tests included
-   Documentation updated

# 11. Acceptance Criteria

-   Service layer follows ADF standards.
-   Business logic is centralized.
-   Code is maintainable and testable.
-   Generated artifacts are production-ready.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
