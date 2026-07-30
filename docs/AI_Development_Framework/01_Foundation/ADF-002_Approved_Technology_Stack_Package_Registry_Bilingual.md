# ADF-002: Approved Technology Stack & Package Registry

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-002
  Version       1.0
  Folder        01_Foundation
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the officially approved technology stack, frameworks, libraries
and third-party packages for ERP development.

ERP Development-এর জন্য অনুমোদিত Technology Stack, Framework, Library এবং
Third-party Package নির্ধারণ করা।

# 2. Objectives / উদ্দেশ্য

-   Standardize development
-   Prevent unnecessary dependencies
-   Improve maintainability
-   Ensure security and compatibility
-   Keep AI-generated code consistent

# 3. Core Technology Stack

  Layer        Approved Technology
  ------------ ----------------------------
  Backend      Laravel (Latest LTS)
  Frontend     React + TypeScript
  Styling      Tailwind CSS
  Mobile       Flutter
  Database     PostgreSQL
  Cache        Redis
  Queue        Redis Queue
  Web Server   Nginx
  Container    Docker
  CI/CD        GitHub Actions / GitLab CI

# 4. Backend Packages

Approved examples: - spatie/laravel-permission -
spatie/laravel-activitylog - laravel/sanctum - laravel/horizon (if queue
is used) - barryvdh/laravel-ide-helper (development only)

AI must not introduce additional backend packages without approval.

# 5. Frontend Libraries

Approved examples: - React Router - Axios - TanStack Query - React Hook
Form - Zod - Tailwind CSS - Heroicons/Lucide Icons

# 6. Flutter Packages

Approved examples: - dio - flutter_secure_storage - mobile_scanner -
go_router - freezed (optional) - json_serializable

# 7. Database Standards

-   PostgreSQL only
-   UTF-8 encoding
-   UUID support where required
-   Foreign keys enforced
-   Index strategy documented

# 8. Infrastructure Standards

-   Docker Compose
-   Nginx
-   PHP-FPM
-   Redis
-   Scheduled backups
-   TLS-enabled deployment

# 9. Package Approval Rules

AI shall: - Prefer built-in framework features. - Reuse approved
packages. - Avoid duplicate functionality. - Request approval before
adding any new dependency.

# 10. Version Management

-   Pin major versions
-   Review dependency updates
-   Test before upgrading
-   Record version changes

# 11. Validation Rules

-   Only approved technologies are used.
-   Unsupported libraries are rejected.
-   Security review required for new packages.
-   Dependency list remains documented.

# 12. Acceptance Criteria

-   Technology stack is standardized.
-   Approved packages are documented.
-   Dependency additions require approval.
-   AI follows the approved stack consistently.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
