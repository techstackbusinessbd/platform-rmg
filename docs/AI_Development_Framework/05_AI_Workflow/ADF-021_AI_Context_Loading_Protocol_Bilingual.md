# ADF-021: AI Context Loading Protocol

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-021
  Version       1.0
  Folder        05_AI_Workflow
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define a standard protocol for loading documentation and context before
any AI-assisted development task.

AI Development Task শুরু করার আগে কোন Documentation কীভাবে ও কোন অগ্রাধিকার
অনুযায়ী ব্যবহার করতে হবে তার Standard Protocol নির্ধারণ করা।

# 2. Objectives

-   Ensure complete context
-   Prevent inconsistent code
-   Reduce assumptions
-   Improve traceability
-   Standardize AI behavior

# 3. Context Loading Principles

-   Read before generating
-   Prefer official documentation
-   Never assume missing requirements
-   Preserve existing architecture
-   Report conflicts before coding

# 4. Mandatory Documents by Task Type

Backend: - SRS - Database Design - API Documentation - Security - ADF
Standards

Frontend: - UI/UX Specification - API Documentation - ADF Standards

Mobile: - UI/UX Specification - API Documentation - Barcode/QR
Specification - ADF Standards

# 5. Global Context

Always load: - SOP - BRS - SRS - Development Guidelines - AI Development
Framework

# 6. Module Context

Additionally load: - Relevant Database Design - Relevant API
Specification - Relevant Workflow - Relevant Security Rules - Relevant
User/Admin Manual sections

# 7. Incremental Context Loading

1.  Global context
2.  Module context
3.  Current task context
4.  Existing implementation
5.  Previous review feedback

# 8. Context Priority Rules

Priority: 1. Approved Architecture 2. SRS 3. Database Design 4. API
Specification 5. UI/UX Specification 6. Workflow Rules 7. Coding
Standards 8. Existing Code

# 9. Conflict Resolution

If conflicts exist: - Stop code generation - List conflicting
documents - Explain impact - Request human clarification - Resume only
after approval

# 10. Token Optimization Guidelines

-   Load only relevant module documents
-   Reuse previously loaded context
-   Summarize unchanged references
-   Avoid duplicate context
-   Preserve authoritative sources

# 11. Validation Rules

-   Required documents loaded
-   Context conflicts resolved
-   Assumptions documented
-   Standards referenced
-   Traceability maintained

# 12. Acceptance Criteria

-   AI loads the correct context before development.
-   Context priority is consistently applied.
-   Conflicts are escalated instead of guessed.
-   Generated code aligns with approved documentation.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
