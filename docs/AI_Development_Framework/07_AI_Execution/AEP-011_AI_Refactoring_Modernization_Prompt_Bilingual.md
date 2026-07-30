# AEP-011: AI Refactoring & Modernization Prompt

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   AEP-011
  Version       1.0
  Folder        07_AI_Execution
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a reusable AI prompt for safe refactoring, modernization and
technical debt reduction while preserving approved architecture and
business behavior.

ADF অনুসরণ করে নিরাপদ Refactoring, Modernization এবং Technical Debt
Reduction-এর জন্য একটি Reusable AI Prompt প্রদান করা।

# 2. Objectives

-   Improve maintainability
-   Reduce technical debt
-   Preserve functionality
-   Optimize performance
-   Standardize modernization

# 3. Required Context

Load where applicable:

-   Existing source code
-   BRS & SRS
-   Architecture documents
-   API Specification
-   Database Design
-   Relevant ADF documents
-   Previous review findings

# 4. Code Smell Detection Prompt

Identify:

-   Duplicate code
-   Long methods
-   Large classes
-   Tight coupling
-   Dead code
-   Magic values
-   Inconsistent naming

# 5. Technical Debt Analysis

Evaluate:

-   Maintainability
-   Complexity
-   Testability
-   Documentation gaps
-   Security risks
-   Upgrade blockers

Prioritize findings by business impact.

# 6. Architecture Preservation Rules

-   Preserve module boundaries
-   Keep public contracts stable
-   Follow ADF architecture
-   Avoid unnecessary breaking changes
-   Maintain backward compatibility where required

# 7. Safe Refactoring Strategy

Perform:

-   Small incremental changes
-   Automated tests before and after
-   Dependency review
-   Rollback planning
-   Documentation updates

# 8. Performance Optimization Prompt

Review:

-   Database queries
-   API efficiency
-   Caching opportunities
-   Rendering performance
-   Memory usage
-   Network utilization

Optimize without changing business behavior.

# 9. Regression Validation

Verify:

-   Existing tests pass
-   New regression tests added
-   Performance unchanged or improved
-   Security unaffected
-   Documentation synchronized

# 10. Refactoring Report Format

Include:

-   Executive summary
-   Technical debt findings
-   Refactoring actions
-   Performance improvements
-   Risks
-   Validation results
-   Recommended next steps

# 11. Acceptance Criteria

-   Functionality is preserved.
-   Technical debt is reduced.
-   Architecture remains compliant.
-   Refactoring is traceable and reviewable.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
