# AEP-005: Laravel Backend Generation Prompt

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   AEP-005
  Version       1.0
  Folder        07_AI_Execution
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a reusable AI prompt for generating a complete Laravel backend
module in compliance with the AI Development Framework (ADF).

ADF অনুসরণ করে একটি সম্পূর্ণ Laravel Backend Module Generate করার জন্য একটি
Reusable AI Prompt প্রদান করা।

# 2. Objectives

-   Standardize backend generation
-   Preserve enterprise architecture
-   Produce secure, maintainable code
-   Ensure consistency
-   Generate reviewable artifacts

# 3. Required Context

Load where applicable: - BRS - SRS - Workflow - Database Design - API
Specification - Security Requirements - Relevant ADF documents

# 4. Laravel Architecture Instructions

Follow: - Route → Form Request → Controller → Service → Repository →
Model → Resource - Thin controllers - Business logic only in Services -
Repository pattern - Dependency Injection - PSR-12

# 5. Route & Controller Prompt

Generate: - API routes - Route groups - Middleware - Controllers -
Resourceful endpoints

# 6. Service, Repository & Validation Prompt

Generate: - Services - Repositories - Form Requests - DTOs (where
applicable) - Transactions - Exception handling

# 7. Authorization & API Prompt

Generate: - Policies - Gates (if needed) - API Resources - Standard
responses - Pagination support

# 8. Events, Jobs & Queue Prompt

Generate: - Domain events - Queue jobs - Notifications (if applicable) -
Retry strategy - Failure handling

# 9. Testing Prompt

Generate: - Unit tests - Feature tests - API tests - Authorization
tests - Validation tests

# 10. Standard Output Format

Include: - Scope - Files created - Files modified - Test status -
Documentation impact - Review notes - Next steps

# 11. Acceptance Criteria

-   Backend follows ADF architecture.
-   Security and validation are enforced.
-   Tests are included.
-   Artifacts are production-ready and reviewable.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
