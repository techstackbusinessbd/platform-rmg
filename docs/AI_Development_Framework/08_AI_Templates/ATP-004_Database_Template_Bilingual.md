# ATP-004: Database Template

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ATP-004
  Version       1.0
  Folder        08_AI_Templates
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a standard template for implementing database artifacts that
comply with the AI Development Framework (ADF).

ADF অনুসরণ করে Database Artifact (Migration, Model, Seeder, Factory)
তৈরির জন্য একটি Standard Template প্রদান করা।

# 2. Standard Folder Structure

database/ - migrations/ - seeders/ - factories/

app/ - Models/

# 3. Standard Files

-   Migration
-   Model
-   Seeder
-   Factory
-   Relationship Definitions
-   Database Tests (if applicable)

# 4. Migration Template

Include: - Table creation - Primary key - Foreign keys - Indexes -
Unique constraints - Soft deletes (where required) - Rollback support

# 5. Model Template

Include: - Fillable attributes - Casts - Relationships - Scopes -
Accessors/Mutators (where required)

# 6. Relationship Template

Define: - One-to-One - One-to-Many - Many-to-Many - Polymorphic (if
required) - Referential integrity

# 7. Index & Constraint Template

Include: - Primary indexes - Foreign indexes - Composite indexes (when
justified) - Unique constraints - Check constraints (if supported)

# 8. Seeder & Factory Template

Seeders: - Reference data - Demo data (non-production)

Factories: - Realistic test data - Reusable states

# 9. Naming Convention Template

Follow: - Snake_case table names - Singular model names - Consistent
foreign key naming - Timestamp conventions

# 10. Validation Checklist

-   Naming standards followed
-   Relationships verified
-   Rollback tested
-   Indexes reviewed
-   Seeders validated
-   Documentation updated

# 11. Acceptance Criteria

-   Database artifacts follow ADF standards.
-   Schema is maintainable and performant.
-   Generated artifacts are production-ready.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
