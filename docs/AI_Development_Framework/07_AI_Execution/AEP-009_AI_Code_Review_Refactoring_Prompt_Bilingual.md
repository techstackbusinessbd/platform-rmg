# AEP-009: AI Code Review & Refactoring Prompt

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   AEP-009
  Version       1.0
  Folder        07_AI_Execution
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a reusable AI prompt for performing enterprise code review,
refactoring analysis and quality improvement in accordance with the AI
Development Framework (ADF).

ADF অনুসরণ করে Enterprise Code Review, Refactoring Analysis এবং Quality
Improvement পরিচালনার জন্য একটি Reusable AI Prompt প্রদান করা।

# 2. Objectives

-   Standardize code review
-   Preserve architecture
-   Improve maintainability
-   Detect security and performance issues
-   Produce reviewable recommendations

# 3. Required Context

Load where applicable:

-   Relevant source code
-   BRS & SRS
-   Database Design
-   API Specification
-   Relevant ADF documents
-   Previous review findings

# 4. Architecture Review Prompt

Verify:

-   Layer separation
-   Module boundaries
-   Dependency Injection
-   Repository pattern
-   Naming conventions
-   ADF compliance

# 5. Backend, Frontend & Mobile Review Prompt

Backend: - Controllers - Services - Repositories - Policies -
Validation - API Resources

Frontend: - Components - State management - API integration -
Accessibility - Responsiveness

Mobile: - Widgets - Offline synchronization - Secure storage -
Navigation - Scanner integration

# 6. Security & Performance Review Prompt

Security: - Authentication - Authorization - Input validation - Secret
handling - OWASP risks

Performance: - Database queries - Caching - Rendering efficiency - API
performance - Resource utilization

# 7. Refactoring Prompt

Identify:

-   Duplicate code
-   Long methods
-   High complexity
-   Tight coupling
-   Dead code
-   Technical debt

Recommend safe refactoring without changing business behavior.

# 8. Review Report Format

Include:

-   Executive summary
-   Findings
-   Severity
-   Risks
-   Recommended fixes
-   Refactoring opportunities
-   Priority order

# 9. Standard Output Format

Include:

-   Scope
-   Files reviewed
-   Issues found
-   Recommendations
-   Test impact
-   Documentation impact
-   Next steps

# 10. Acceptance Criteria

-   Review follows ADF standards.
-   Findings are actionable.
-   Refactoring preserves functionality.
-   Recommendations are traceable and reviewable.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
