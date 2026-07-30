# AEP-004: Database Generation Prompt

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   AEP-004
  Version       1.0
  Folder        07_AI_Execution
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a reusable AI prompt for generating a complete database layer
that complies with the approved AI Development Framework (ADF).

ADF অনুসরণ করে সম্পূর্ণ Database Layer Generate করার জন্য একটি Reusable AI
Prompt প্রদান করা।

# 2. Objectives

-   Standardize database generation
-   Preserve data integrity
-   Produce maintainable schemas
-   Ensure performance
-   Generate reviewable artifacts

# 3. Required Context

Load where applicable: - BRS - SRS - Workflow - Database Design -
Relevant ADF documents

# 4. Entity Analysis Prompt

Identify: - Business entities - Master & transaction tables -
Relationships - Cardinality - Required attributes - Audit requirements

Do not invent entities not supported by project documentation.

# 5. ER Diagram Generation Prompt

Generate: - Entity list - Relationships - Primary keys - Foreign keys -
Cardinality - Constraints

# 6. Migration Generation Prompt

Generate: - Laravel migrations - Primary keys - Foreign keys - Indexes -
Unique constraints - Soft deletes where required

# 7. Model Generation Prompt

Generate: - Eloquent models - Relationships - Casts - Fillable
attributes - Scopes where required

# 8. Relationship, Index & Constraint Rules

-   Enforce referential integrity
-   Index searchable columns
-   Add composite indexes only when justified
-   Prevent duplicate business records
-   Optimize for common queries

# 9. Seeder & Factory Prompt

Generate: - Reference seeders - Demo data (non-production) - Model
factories - Reusable factory states

# 10. Database Validation Checklist

Verify: - Naming conventions - Relationships - Constraints - Rollback
support - Query performance - Migration order

# 11. Standard Output Format

Include: - Entity summary - Files created - Schema impact - Validation
notes - Next steps

# 12. Acceptance Criteria

-   Database layer follows ADF standards.
-   Artifacts are complete and reviewable.
-   Schema is consistent, performant and traceable.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
