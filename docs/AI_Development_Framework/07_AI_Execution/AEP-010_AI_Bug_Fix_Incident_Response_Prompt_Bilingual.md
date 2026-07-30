# AEP-010: AI Bug Fix & Incident Response Prompt

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   AEP-010
  Version       1.0
  Folder        07_AI_Execution
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a reusable AI prompt for investigating bugs, handling production
incidents, performing root cause analysis (RCA), implementing fixes and
preventing regressions in compliance with the AI Development Framework
(ADF).

ADF অনুসরণ করে Bug Investigation, Production Incident Handling, Root
Cause Analysis (RCA), Fix Implementation এবং Regression Prevention
পরিচালনার জন্য একটি Reusable AI Prompt প্রদান করা।

# 2. Objectives

-   Standardize incident response
-   Resolve defects safely
-   Preserve architecture
-   Minimize production risk
-   Produce traceable fixes

# 3. Required Context

Load where applicable:

-   Incident report
-   Error logs
-   Stack traces
-   Monitoring data
-   BRS & SRS
-   API Specification
-   Relevant ADF documents
-   Recent code changes

# 4. Bug Analysis Prompt

Identify:

-   Expected behavior
-   Actual behavior
-   Steps to reproduce
-   Affected modules
-   Severity
-   Business impact

Do not propose fixes before reproducing or understanding the issue.

# 5. Root Cause Analysis (RCA)

Determine:

-   Immediate cause
-   Underlying cause
-   Triggering conditions
-   Contributing factors
-   Missing safeguards

Document evidence supporting the conclusion.

# 6. Fix Strategy Prompt

Generate:

-   Minimal safe fix
-   Required code changes
-   Database changes (if any)
-   API changes (if any)
-   Rollback strategy

Avoid unnecessary refactoring during emergency fixes.

# 7. Regression Prevention Prompt

Verify:

-   Unit tests updated
-   Feature/API tests added
-   Similar code paths reviewed
-   Documentation updated
-   Monitoring improved where appropriate

# 8. Security Incident Handling

For security-related incidents:

-   Assess exposure
-   Protect sensitive data
-   Validate authentication/authorization
-   Recommend remediation
-   Document security impact

# 9. Incident Report Format

Include:

-   Executive summary
-   Timeline
-   RCA
-   Fix implemented
-   Validation results
-   Risks
-   Lessons learned
-   Next actions

# 10. Acceptance Criteria

-   Root cause is identified.
-   Fix is validated.
-   Regression prevention measures are implemented.
-   Incident documentation is complete and reviewable.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
