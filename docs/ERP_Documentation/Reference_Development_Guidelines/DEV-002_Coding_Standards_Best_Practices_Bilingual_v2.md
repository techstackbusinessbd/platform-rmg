# DEV-002: Coding Standards & Best Practices

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DEV-002
  Version       2.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define coding standards and best practices for Laravel, React, Flutter
and PostgreSQL.

# 2. Backend (Laravel)

-   PSR-12 coding standard
-   SOLID principles
-   Service Layer
-   Repository Pattern where required
-   Form Request Validation
-   API Resources
-   Eloquent relationships
-   Queue, Events, Notifications

# 3. Frontend (React)

-   TypeScript
-   Functional Components
-   Hooks
-   Feature-based modules
-   Tailwind CSS
-   Approved Component Library
-   Reusable components

# 4. Mobile (Flutter)

-   Feature-first architecture
-   Repository pattern
-   Provider/BLoC as approved
-   Offline-first support
-   REST API integration

# 5. Database

-   PostgreSQL
-   Migrations
-   Seeders
-   Transactions
-   Index optimization

# 6. API

-   RESTful endpoints
-   Versioning (/api/v1)
-   JWT authentication
-   Standard JSON response
-   Swagger/OpenAPI

# 7. Required Packages

## Spatie

-   laravel-permission
-   laravel-activitylog
-   laravel-medialibrary
-   laravel-query-builder
-   laravel-backup
-   laravel-health

## Common Packages

-   Laravel Excel
-   DomPDF
-   Debugbar (non-production)
-   Pint
-   PHPUnit/Pest

# 8. Security

-   Input validation
-   Parameterized queries
-   XSS/CSRF protection
-   Secrets via .env
-   Never commit credentials

# 9. Code Review

-   Naming conventions
-   Tests pass
-   No duplicated code
-   Security reviewed
-   Performance reviewed
-   Documentation updated

# 10. Acceptance Criteria

-   Laravel, React, Flutter coding standards followed.
-   Static analysis passes.
-   Tests pass.
-   Code reviewed before merge.

# 11. Revision History

  Version   Description
  --------- ---------------------------------------------
  1.0       Initial Draft
  2.0       Updated for Laravel + React + Flutter stack

**End of Document**
