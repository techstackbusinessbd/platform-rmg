# ADF-020: AI Module Development SOP

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-020
  Version       1.0
  Folder        05_AI_Workflow
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the standard operating procedure (SOP) for AI-assisted
development of every ERP module.

ERP-এর প্রতিটি Module AI-এর সহায়তায় একই ধাপে Develop করার জন্য Standard
Operating Procedure (SOP) নির্ধারণ করা।

# 2. Objectives

-   Standardize AI workflow
-   Reduce development errors
-   Maintain architecture consistency
-   Improve traceability
-   Simplify reviews

# 3. AI Module Development Lifecycle

Requirements → Planning → Database → Backend → API → Frontend → Mobile →
Testing → Review → Documentation → Deployment

# 4. Context Loading Procedure

Before writing code, AI must review:

1.  SOP
2.  BRS
3.  SRS
4.  Database Design
5.  API Documentation
6.  UI/UX Specification
7.  Security Documents
8.  Relevant ADF Standards

If information conflicts, AI must stop and request clarification.

# 5. Module Analysis Workflow

-   Understand business objectives
-   Identify entities
-   Review workflows
-   Review permissions
-   Review reports
-   Identify dependencies

# 6. Database Generation Sequence

-   Migration
-   Model
-   Relationships
-   Indexes
-   Seeders
-   Factories

# 7. Backend Generation Sequence

-   Routes
-   Form Requests
-   Controller
-   Service
-   Repository
-   Policy
-   Resource
-   Events / Jobs
-   Tests

# 8. Frontend & Mobile Generation

Frontend: - Feature structure - Pages - Components - Forms - API
integration - Tests

Mobile: - Screens - Widgets - Services - Offline sync - Scanner
integration - Tests

# 9. Testing & Review Workflow

-   Static analysis
-   Unit tests
-   Feature tests
-   API tests
-   UI review
-   Security review
-   Human approval

# 10. Documentation Update Rules

After implementation update: - API documentation - Database
documentation - Release notes - Changelog - User/Admin manuals if
affected

# 11. Validation Rules

-   Context loaded
-   Standards followed
-   Tests included
-   Documentation updated
-   Human review completed

# 12. Acceptance Criteria

-   Every module follows the same workflow.
-   AI generates artifacts in the approved order.
-   Documentation stays synchronized.
-   Development is reviewable and repeatable.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
