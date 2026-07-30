# AIC-003: Database Checklist

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- ------------------
  Document ID   AIC-003
  Version       1.0
  Folder        09_AI_Checklists
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a standard checklist for verifying database implementation
according to the AI Development Framework (ADF).

ADF অনুসরণ করে Database Design এবং Implementation যাচাই করার জন্য একটি
Standard Checklist প্রদান করা।

# 2. Database Design Checklist

Verify:

-   Database requirements reviewed
-   Entities identified
-   Business relationships understood
-   Data flow analyzed
-   Schema approved

# 3. Entity Checklist

Verify:

-   Entity names follow standards
-   Attributes are defined
-   Required fields identified
-   Business rules mapped
-   Audit requirements considered

# 4. Migration Checklist

Verify:

-   Migration files created
-   Naming conventions followed
-   Primary keys defined
-   Foreign keys configured
-   Rollback supported
-   Migration order verified

# 5. Model Checklist

Verify:

-   Models created
-   Fillable fields defined
-   Casts configured
-   Relationships implemented
-   Scopes added where required

# 6. Relationship Checklist

Verify:

-   One-to-one relationships
-   One-to-many relationships
-   Many-to-many relationships
-   Foreign key integrity
-   Relationship loading strategy

# 7. Index & Constraint Checklist

Verify:

-   Required indexes created
-   Unique constraints applied
-   Query performance considered
-   Data integrity protected

# 8. Seeder & Factory Checklist

Verify:

-   Reference data prepared
-   Factories created
-   Test data available
-   Seed execution verified

# 9. Query Optimization Checklist

Review:

-   N+1 queries avoided
-   Eager loading used properly
-   Complex queries optimized
-   Pagination considered

# 10. Database Security Checklist

Verify:

-   Access permissions controlled
-   Sensitive data protected
-   Backup strategy defined
-   Audit requirements considered

# 11. Testing Checklist

Verify:

-   Migration tests completed
-   Relationship tests completed
-   Data validation tested
-   Query behavior verified

# 12. Validation Checklist

-   Schema reviewed
-   Integrity maintained
-   Performance considered
-   Documentation updated

# 13. Acceptance Criteria

-   Database implementation follows ADF standards.
-   Data structure is consistent and maintainable.
-   Database artifacts are verified and reviewable.

# 14. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
