# ATP-007: Repository Layer Template

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ATP-007
  Version       1.0
  Folder        08_AI_Templates
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a standard template for implementing Repository Layer components
in compliance with the AI Development Framework (ADF).

ADF অনুসরণ করে Repository Layer বাস্তবায়নের জন্য একটি Standard Template
প্রদান করা।

# 2. Standard Folder Structure

app/ - Repositories/ - Contracts/ - Implementations/

tests/ - Unit/Repositories/

# 3. Standard Files

-   Repository Interface
-   Repository Implementation
-   Query Classes (if required)
-   Repository Tests

# 4. Repository Interface Template

Responsibilities: - Define data access contracts - Abstract database
operations - Maintain loose coupling - Support testing through mocking

# 5. Repository Implementation Template

Responsibilities: - Execute database queries - Handle filtering and
sorting - Support pagination - Optimize data retrieval - Manage eager
loading

# 6. Query Builder Template

Include:

-   Reusable query methods
-   Search filters
-   Sorting rules
-   Relationship loading
-   Performance considerations

# 7. Pagination, Filtering & Sorting Template

Support:

-   Page-based pagination
-   Cursor pagination (when required)
-   Dynamic filters
-   Search parameters
-   Sorting options

# 8. Transaction Support Guidelines

-   Transactions belong primarily in Service Layer
-   Repository should provide required persistence operations
-   Avoid hidden business logic
-   Maintain predictable data access behavior

# 9. Eloquent Optimization Guidelines

Review:

-   Avoid N+1 queries
-   Use eager loading appropriately
-   Select required columns
-   Add indexes where needed
-   Analyze complex queries

# 10. Testing Template

Generate:

-   Repository unit tests
-   Query tests
-   Filtering tests
-   Pagination tests
-   Relationship tests

# 11. Validation Checklist

-   Interface separated from implementation
-   Database logic isolated
-   Queries optimized
-   Tests included
-   Documentation updated

# 12. Acceptance Criteria

-   Repository layer follows ADF standards.
-   Data access is maintainable and testable.
-   Query performance considerations are applied.
-   Generated artifacts are production-ready.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
