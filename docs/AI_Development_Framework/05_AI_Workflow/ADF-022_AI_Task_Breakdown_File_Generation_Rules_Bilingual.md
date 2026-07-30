# ADF-022: AI Task Breakdown & File Generation Rules

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-022
  Version       1.0
  Folder        05_AI_Workflow
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define how AI must decompose large ERP development work into small,
traceable tasks and generate files in a consistent sequence.

ERP Module-কে ছোট, যাচাইযোগ্য Task-এ ভাগ করে নির্ধারিত ক্রমে File Generate
করার নিয়ম নির্ধারণ করা।

# 2. Objectives

-   Modular development
-   Predictable output
-   Easier review
-   Better traceability
-   Reduced development risk

# 3. Task Decomposition Principles

-   One business capability at a time
-   One feature per task
-   Small reviewable changes
-   Explicit dependencies
-   No unrelated changes in the same task

# 4. Standard Task Planning

1.  Analyze requirements
2.  Identify entities
3.  List dependencies
4.  Estimate files
5.  Generate implementation plan
6.  Execute sequentially

# 5. Backend File Generation Order

1.  Migration
2.  Seeder/Factory (if needed)
3.  Model
4.  Repository
5.  Service
6.  Form Request
7.  Policy
8.  Controller
9.  API Resource
10. Routes
11. Events/Jobs
12. Tests

# 6. Frontend File Generation Order

1.  Types
2.  API Service
3.  Hooks
4.  Pages
5.  Components
6.  Forms
7.  Routing
8.  Tests

# 7. Mobile File Generation Order

1.  Models
2.  Repository
3.  Service
4.  State
5.  Screens
6.  Widgets
7.  Routes
8.  Offline Sync
9.  Tests

# 8. Documentation Generation Rules

Update whenever applicable: - API Documentation - Database Design -
Release Notes - Changelog - User/Admin Manuals

# 9. Dependency Management

-   Resolve prerequisites first
-   Avoid circular dependencies
-   Reuse shared modules
-   Preserve backward compatibility

# 10. Validation Rules

-   File order followed
-   Dependencies resolved
-   No duplicate artifacts
-   Tests included
-   Documentation updated

# 11. Acceptance Criteria

-   AI generates files in the approved sequence.
-   Tasks remain small and reviewable.
-   Dependencies are managed correctly.
-   Generated artifacts are traceable.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
