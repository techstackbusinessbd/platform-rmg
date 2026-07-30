# ADF-011: Laravel Coding Standards

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-011
  Version       1.0
  Folder        03_Standards
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define mandatory Laravel coding standards for all AI-generated backend
code.

ERP Backend-এর সকল AI-generated Laravel Code-এর জন্য বাধ্যতামূলক Coding
Standard নির্ধারণ করা।

# 2. Objectives

-   Maintain code consistency
-   Improve readability
-   Simplify maintenance
-   Encourage testability
-   Follow enterprise best practices

# 3. General Standards

-   Follow PSR-12 coding style
-   Use strict typing where practical
-   Keep methods focused
-   Prefer dependency injection
-   Write self-explanatory code

# 4. Controller Standards

-   Controllers orchestrate requests only
-   No business logic
-   Use Form Requests for validation
-   Return API Resources
-   Delegate processing to Services

# 5. Service Layer Standards

-   Business logic resides in Services
-   One responsibility per service
-   Reusable methods
-   Throw meaningful exceptions
-   Use transactions where required

# 6. Repository Standards

-   Handle all database access
-   Reuse query methods
-   Avoid duplicated queries
-   Return domain objects or collections
-   Never contain business rules

# 7. Model Standards

-   Define relationships
-   Protect mass assignment
-   Use casts
-   Keep models lightweight
-   Avoid complex business logic

# 8. Validation & API Resources

-   Validate with Form Requests
-   Use custom validation messages when needed
-   Standardize API responses with Resources
-   Never expose raw models directly

# 9. Policies, Events & Jobs

-   Enforce authorization through Policies
-   Use Events for domain notifications
-   Queue long-running Jobs
-   Log failures and retries

# 10. Testing & Code Style

-   Create Unit and Feature tests
-   Cover critical business logic
-   Follow consistent naming
-   Document public methods where needed
-   Remove dead code during refactoring

# 11. Validation Rules

-   PSR-12 followed
-   Thin controllers
-   Business logic isolated
-   Tests included
-   Code reviewed before merge

# 12. Acceptance Criteria

-   Backend code follows Laravel standards.
-   Architecture remains consistent.
-   AI-generated code is maintainable.
-   Security and validation are enforced.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
