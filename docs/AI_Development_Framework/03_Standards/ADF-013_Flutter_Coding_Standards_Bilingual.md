# ADF-013: Flutter Coding Standards

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-013
  Version       1.0
  Folder        03_Standards
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define mandatory Flutter and Dart coding standards for all AI-generated
mobile application code.

ERP Mobile Application-এর সকল AI-generated Flutter/Dart Code-এর জন্য
বাধ্যতামূলক Coding Standard নির্ধারণ করা।

# 2. Objectives

-   Maintain consistent mobile architecture
-   Improve readability and maintainability
-   Promote reusable widgets
-   Ensure secure and performant applications
-   Standardize AI-generated code

# 3. Flutter Coding Standards

-   Use Feature-first architecture
-   Prefer StatelessWidget where possible
-   Keep widgets focused on a single responsibility
-   Separate UI from business logic
-   Use dependency injection

# 4. Dart Best Practices

-   Enable sound null safety
-   Use strong typing
-   Avoid dynamic unless necessary
-   Keep methods short
-   Prefer immutable models

# 5. Widget Design Rules

-   Reuse shared widgets
-   Keep widgets small and composable
-   Avoid deeply nested widget trees
-   Separate layout from business logic
-   Follow Material Design where applicable

# 6. State Management Standards

-   Use the approved state management solution
-   Keep business state outside widgets
-   Separate UI state from domain state
-   Dispose resources properly

# 7. Navigation & Routing

-   Use go_router
-   Protected routes for authenticated users
-   Centralize route definitions
-   Support deep links where required

# 8. API, Repository & Offline Storage

-   Access APIs through Services/Repositories
-   Use Dio for HTTP
-   Store credentials securely
-   Support offline cache and synchronization
-   Handle network failures gracefully

# 9. Performance & Security

-   Optimize rebuilds
-   Lazy load data
-   Minimize unnecessary API calls
-   Protect sensitive data
-   Validate all external input

# 10. Testing Standards

-   Unit tests for business logic
-   Widget tests for reusable widgets
-   Integration tests for critical workflows
-   Mock external services
-   Maintain meaningful coverage

# 11. Validation Rules

-   Null safety enabled
-   Shared widgets reused
-   Secure storage implemented
-   Offline synchronization verified
-   Code reviewed before merge

# 12. Acceptance Criteria

-   Mobile code follows approved standards.
-   Widgets are reusable and maintainable.
-   Performance and security guidelines are followed.
-   AI-generated Flutter code remains consistent.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
