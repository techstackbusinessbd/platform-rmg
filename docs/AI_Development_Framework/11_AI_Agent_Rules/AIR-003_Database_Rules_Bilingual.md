# AIR-003: Database Rules

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -------------------
  Document ID   AIR-003
  Version       1.0
  Folder        11_AI_Agent_Rules
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define standard AI database design and implementation rules according to
the AI Development Framework (ADF).

ADF অনুসরণ করে AI Database Design, Implementation এবং Optimization-এর জন্য
একটি Standard Rule Set প্রদান করা।

# 2. Core Database Principles

AI must follow:

-   Data integrity
-   Consistent schema design
-   Performance optimization
-   Secure data handling
-   Maintainable database structure

# 3. Database Design Rules

AI should:

-   Analyze requirements before schema creation
-   Identify proper entities
-   Define clear relationships
-   Avoid unnecessary duplication
-   Consider future scalability

# 4. Schema Design Rules

Ensure:

-   Proper table structure
-   Correct data types
-   Required constraints
-   Primary key definition
-   Foreign key integrity

# 5. Naming Convention Rules

Follow:

-   Consistent table names
-   Meaningful column names
-   Standard foreign key naming
-   Clear index names
-   Migration naming standards

# 6. Migration Rules

AI must:

-   Create reversible migrations
-   Maintain migration order
-   Avoid destructive changes without approval
-   Include required constraints
-   Document schema changes

# 7. Relationship Rules

Define properly:

-   One-to-one relationships
-   One-to-many relationships
-   Many-to-many relationships
-   Relationship ownership
-   Referential integrity

# 8. Index Optimization Rules

Consider:

-   Query patterns
-   Frequently searched fields
-   Sorting requirements
-   Large data tables
-   Performance impact

# 9. Query Performance Rules

AI should:

-   Avoid N+1 queries
-   Use proper eager loading
-   Optimize complex queries
-   Retrieve only required data
-   Review slow queries

# 10. Data Integrity Rules

Ensure:

-   Validation consistency
-   Constraint usage
-   Transaction safety
-   Accurate relationships
-   Reliable data storage

# 11. Database Security Rules

Verify:

-   Access control
-   Sensitive data protection
-   Secure credentials
-   Backup protection
-   Audit requirements

# 12. Backup & Recovery Rules

Maintain:

-   Backup strategy
-   Recovery procedure
-   Data restoration plan
-   Backup verification

# 13. Validation Checklist

-   Schema standards followed
-   Relationships verified
-   Performance considered
-   Security reviewed
-   Documentation updated

# 14. Acceptance Criteria

-   AI database decisions follow ADF standards.
-   Database structure is secure, scalable and maintainable.
-   Database changes are controlled and reviewable.

# 15. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
