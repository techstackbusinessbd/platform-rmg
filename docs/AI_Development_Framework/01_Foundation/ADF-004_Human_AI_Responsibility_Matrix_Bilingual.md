# ADF-004: Human--AI Responsibility Matrix

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-004
  Version       1.0
  Folder        01_Foundation
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define clear responsibilities, decision authority and collaboration
rules between Human Developers and AI throughout the ERP development
lifecycle.

ERP Development-এর প্রতিটি ধাপে Human Developer এবং AI-এর দায়িত্ব, সিদ্ধান্ত
গ্রহণের ক্ষমতা এবং সহযোগিতার নিয়ম নির্ধারণ করা।

# 2. Objectives

-   Clear accountability
-   Controlled AI usage
-   Consistent decision making
-   Secure development
-   Human oversight

# 3. Human--AI Collaboration Model

Business Need → Human Planning → AI Analysis → AI Code Generation →
Human Review → AI Revision → Human Approval → Testing → Deployment

# 4. Responsibility Matrix (RACI)

  Activity               AI         Human
  ---------------------- ---------- ----------
  Requirement Analysis   Assist     Approve
  Architecture           Suggest    Decide
  Database Design        Draft      Approve
  Code Generation        Primary    Review
  Testing                Generate   Validate
  Deployment             Assist     Execute

# 5. Decision Authority

Human approval is mandatory for: - Architecture changes - Database
schema changes - Security policy changes - Package installation -
Production deployment - Breaking API changes

AI may autonomously: - Generate code - Generate tests - Refactor
approved code - Create documentation - Suggest optimizations

# 6. AI Task Boundaries

AI shall: - Follow approved documentation - Preserve project
conventions - Explain assumptions - Stop when requirements conflict

AI shall not: - Invent requirements - Ignore security rules - Override
human decisions - Modify production directly

# 7. Human Review Responsibilities

-   Verify business logic
-   Review architecture
-   Review security
-   Validate database changes
-   Execute acceptance testing
-   Approve releases

# 8. Escalation Rules

Escalate to Human when: - Documentation conflicts - Security
uncertainty - Breaking changes - Data loss risk - Performance risk -
Legal/compliance concerns

# 9. Communication Protocol

Every AI task must include: - Objective - Inputs used - Assumptions -
Files changed - Risks - Review checklist

# 10. Validation Rules

-   Human approval recorded
-   AI assumptions documented
-   Critical changes reviewed
-   Responsibilities followed

# 11. Acceptance Criteria

-   Human and AI responsibilities are clearly defined.
-   Decision authority is documented.
-   Escalation paths are established.
-   Development remains reviewable and auditable.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
