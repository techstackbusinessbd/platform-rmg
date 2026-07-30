# ADF-026: AI Code Review Checklist

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- --------------------
  Document ID   ADF-026
  Version       1.0
  Folder        06_Quality_Control
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define a standardized enterprise checklist for reviewing all
AI-generated code before approval and deployment.

AI দ্বারা তৈরি সকল Code Production-এ নেওয়ার আগে Review করার জন্য
Enterprise Checklist নির্ধারণ করা।

# 2. Objectives

-   Ensure code quality
-   Verify architecture compliance
-   Detect security issues
-   Improve maintainability
-   Standardize reviews

# 3. Architecture Review Checklist

-   Approved architecture followed
-   Module boundaries maintained
-   Separation of concerns respected
-   Dependency Injection used correctly
-   No unnecessary coupling

# 4. Backend Review Checklist

-   Thin Controllers
-   Business logic in Services
-   Repository pattern followed
-   Validation via Form Requests
-   Policies applied
-   API Resources used
-   Exception handling implemented

# 5. Frontend Review Checklist

-   Feature-based structure maintained
-   Shared components reused
-   TypeScript typing complete
-   Responsive UI verified
-   Accessibility considered
-   API calls through service layer

# 6. Mobile Review Checklist

-   Feature-first architecture
-   Secure storage used
-   Offline synchronization verified
-   Navigation follows standards
-   Reusable widgets used

# 7. Database Review Checklist

-   Migration naming correct
-   Foreign keys defined
-   Indexes appropriate
-   Transactions used where required
-   No destructive schema changes without approval

# 8. Security Review Checklist

-   Authentication enforced
-   RBAC verified
-   Input validation complete
-   Secrets protected
-   OWASP risks reviewed

# 9. Performance & Documentation Review

Performance: - Avoid N+1 queries - Pagination implemented - Caching
considered - Efficient rendering

Documentation: - API updated - Database docs updated - Changelog
updated - User/Admin manuals updated if required

# 10. AI-Specific Review Items

-   Assumptions documented
-   No invented requirements
-   Naming conventions followed
-   Tests generated
-   Output handover completed

# 11. Validation Rules

-   Checklist completed
-   Review findings documented
-   Critical issues resolved
-   Human approval recorded

# 12. Acceptance Criteria

-   All AI-generated code passes review.
-   Architecture and security remain compliant.
-   Documentation stays synchronized.
-   Code is approved before merge or deployment.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
