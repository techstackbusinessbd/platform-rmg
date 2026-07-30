# ADF-016: Database Migration & Seeder Standards

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-016
  Version       1.0
  Folder        04_Contracts
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise standards for Laravel migrations, seeders and
factories to ensure consistent database evolution and reliable test
data.

ERP Database-এর Migration, Seeder এবং Factory-এর জন্য Enterprise Standard
নির্ধারণ করা।

# 2. Objectives

-   Consistent schema evolution
-   Safe database changes
-   Reliable seed data
-   Repeatable deployments
-   AI-generated migration consistency

# 3. Migration Design Principles

-   One logical change per migration
-   Version-controlled migrations
-   Reversible changes
-   No manual schema edits
-   Review before production

# 4. Migration Naming Convention

Examples: - create_purchase_orders_table -
add_status_to_purchase_orders_table - create_quality_inspections_table

Migration class names must match Laravel conventions.

# 5. Table & Column Standards

-   snake_case table names (plural)
-   snake_case columns
-   id as primary key
-   created_at / updated_at
-   deleted_at for soft deletes where applicable
-   Foreign keys explicitly defined

# 6. Foreign Key & Index Rules

-   Enforce referential integrity
-   Index foreign keys
-   Add unique indexes where required
-   Use composite indexes only when justified
-   Review query performance

# 7. Seeder Standards

-   Separate reference and sample data
-   Idempotent where practical
-   Seed only approved defaults
-   Never seed production test data

# 8. Factory Standards

-   One factory per model
-   Realistic test data
-   Support test scenarios
-   Reusable states

# 9. Rollback & Production Rules

-   Every migration supports rollback
-   Test rollback before release
-   Backup before production migration
-   Breaking changes require approval
-   Validate schema after deployment

# 10. Data Integrity Checks

-   Verify constraints
-   Validate relationships
-   Check required defaults
-   Review orphan records
-   Confirm migration success

# 11. Validation Rules

-   Naming standards followed
-   Rollback supported
-   Foreign keys enforced
-   Seeders documented
-   Factories maintained

# 12. Acceptance Criteria

-   Database migrations follow enterprise standards.
-   Seeders and factories remain reusable.
-   Schema evolution is controlled.
-   AI-generated database artifacts are consistent.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
