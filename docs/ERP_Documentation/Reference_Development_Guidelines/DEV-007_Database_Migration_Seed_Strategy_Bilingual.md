# DEV-007: Database Migration & Seed Strategy

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DEV-007
  Version       2.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise standards for Laravel database migrations, PostgreSQL
schema evolution, seeders, factories and database initialization.

# 2. Technology

-   Laravel 12 Migrations
-   PostgreSQL
-   Seeders
-   Factories
-   Artisan CLI
-   Docker

# 3. Migration Standards

-   One migration per logical change
-   Timestamp-based migration files
-   Idempotent schema changes
-   Foreign keys and indexes included
-   Avoid destructive changes without rollback plan

# 4. Naming Convention

-   create_users_table
-   add_status_to_orders_table
-   create_inventory_transactions_table

# 5. Seed Strategy

-   Core System Seed
-   Roles & Permissions (Spatie)
-   Master Data Seed
-   Demo Seed
-   Test Seed
-   Environment-specific Seed

# 6. Factories

-   Use Laravel Factories
-   Fake realistic data
-   Support automated testing
-   Maintain relationships

# 7. Rollback Strategy

-   Every migration must support rollback
-   Test rollback before release
-   Backup production before schema updates

# 8. Database Initialization

1.  Install dependencies
2.  Configure .env
3.  Run migrations
4.  Run seeders
5.  Verify data integrity

# 9. CI/CD Integration

-   Migration validation
-   Automated seed execution (non-production)
-   Database smoke tests
-   Rollback verification

# 10. Best Practices

-   Version-control migrations
-   Never edit executed migrations
-   Use transactions where supported
-   Review indexes after schema changes
-   Document breaking changes

# 11. Acceptance Criteria

-   Migrations execute successfully.
-   Rollbacks succeed.
-   Seed data loads correctly.
-   PostgreSQL integrity maintained.

# 12. Revision History

  Version   Description
  --------- -------------------------------
  1.0       Initial Draft
  2.0       Laravel + PostgreSQL Strategy

**End of Document**
