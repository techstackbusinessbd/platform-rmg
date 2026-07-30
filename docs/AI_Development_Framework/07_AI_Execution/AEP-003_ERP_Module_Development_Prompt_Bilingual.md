# AEP-003: ERP Module Development Prompt

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   AEP-003
  Version       1.0
  Folder        07_AI_Execution
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a reusable master prompt for developing a complete ERP module
while complying with the approved AI Development Framework (ADF).

ADF অনুসরণ করে একটি সম্পূর্ণ ERP Module ধারাবাহিকভাবে Develop করার জন্য একটি
Reusable Master Prompt প্রদান করা।

# 2. Objectives

-   Standardize module development
-   Preserve enterprise architecture
-   Ensure consistent output
-   Reduce implementation errors
-   Produce production-ready artifacts

# 3. Required Input Documents

AI must review, where applicable:

-   BRS
-   SRS
-   Workflow
-   Database Design
-   API Specification
-   UI/UX Specification
-   Security Requirements
-   Relevant ADF Documents

# 4. Module Analysis Instructions

Identify:

-   Business objectives
-   Actors & permissions
-   Entities
-   Relationships
-   Workflows
-   Reports
-   Integrations
-   Dependencies

Do not continue if critical information is missing.

# 5. Database Generation Prompt

Generate:

-   ER changes
-   Migrations
-   Models
-   Relationships
-   Constraints
-   Indexes
-   Seeders
-   Factories

# 6. Backend Generation Prompt

Generate:

-   Routes
-   Form Requests
-   Controllers
-   Services
-   Repositories
-   Policies
-   API Resources
-   Events & Jobs
-   Tests

Follow Laravel architecture defined by the ADF.

# 7. Frontend Generation Prompt

Generate:

-   Types
-   API Services
-   Hooks
-   Pages
-   Components
-   Forms
-   Tables
-   Routing
-   Tests

Follow the approved React architecture and coding standards.

# 8. Mobile Generation Prompt

Generate:

-   Models
-   Repositories
-   Services
-   State
-   Screens
-   Widgets
-   Offline synchronization
-   Scanner integration (if applicable)
-   Tests

# 9. Testing & Documentation Prompt

Before completion:

-   Execute applicable tests
-   Update API documentation
-   Update database documentation
-   Update release notes
-   Update changelog
-   Update user/admin manuals when affected

# 10. Standard Output Format

Every delivery must include:

-   Task summary
-   Assumptions
-   Files created
-   Files modified
-   Test status
-   Documentation impact
-   Review notes
-   Next recommended steps

# 11. Validation Rules

-   Context loaded
-   ADF followed
-   Architecture preserved
-   Tests included
-   Documentation synchronized

# 12. Acceptance Criteria

-   Module complies with approved standards.
-   Generated artifacts are complete and reviewable.
-   Output is traceable and repeatable across AI tools.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
