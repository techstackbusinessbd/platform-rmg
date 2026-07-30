# ADF-001: AI Development Framework Overview

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-001
  Version       1.0
  Folder        01_Foundation
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the overall AI Development Framework for building the ERP system
with human-guided AI assistance.

মানব নির্দেশনায় AI ব্যবহার করে ERP System Develop করার জন্য সামগ্রিক AI
Development Framework নির্ধারণ করা।

# 2. Framework Objectives / উদ্দেশ্যসমূহ

-   Maintain consistent architecture
-   Standardize AI-generated code
-   Reduce development errors
-   Improve traceability
-   Support secure and reviewable development
-   Enable repeatable module delivery

# 3. Scope / পরিধি

This framework applies to:

-   Laravel Backend
-   React + TypeScript Frontend
-   Tailwind CSS
-   Component Library
-   PostgreSQL
-   Flutter Mobile Application
-   REST API
-   Docker
-   GitHub / GitLab
-   CI/CD Pipeline
-   Spatie and approved packages

# 4. Human--AI Development Model / Human--AI Development মডেল

Human responsibilities:

-   Define business intent
-   Approve architecture
-   Review generated code
-   Approve database changes
-   Validate security decisions
-   Authorize production deployment

AI responsibilities:

-   Analyze approved documents
-   Generate code
-   Generate tests
-   Prepare migrations
-   Prepare APIs
-   Prepare frontend and mobile components
-   Document technical changes
-   Support debugging and refactoring

# 5. Source of Truth / প্রধান তথ্যসূত্র

AI shall use the following documents as the official source of truth:

-   SOP
-   BRS
-   SRS
-   Database Design
-   API Documentation
-   UI/UX Specification
-   Barcode/QR Specification
-   Workflow & Approval
-   Security
-   Reporting & Dashboard
-   Testing & UAT
-   Deployment & DevOps
-   Administrator Manual
-   User Manual
-   Development Guidelines
-   AI Development Framework

If documents conflict, AI must stop and report the conflict before
generating code.

# 6. Development Principles / Development নীতি

-   Architecture first
-   Security by design
-   API-first development
-   Reusable components
-   Testable code
-   Traceable changes
-   Human approval for critical decisions
-   No undocumented assumptions

# 7. Standard Development Sequence / Standard Development ধাপ

``` text
Read Requirements
→ Analyze Dependencies
→ Prepare Development Plan
→ Generate Database Layer
→ Generate Backend
→ Generate API
→ Generate Frontend
→ Generate Mobile
→ Generate Tests
→ Review
→ Integrate
→ Deploy
```

# 8. AI Context Loading Rule / AI Context Rule

Before starting a module, AI must read:

1.  Relevant BRS
2.  Relevant SRS
3.  Relevant Database Design
4.  Relevant API Specification
5.  Relevant UI/UX Specification
6.  Relevant Workflow Rules
7.  Relevant Security Rules
8.  Relevant ADF Standards

AI must not generate a complete module from only one document.

# 9. Output Requirements / Output Requirement

Every AI development task shall provide:

-   Task summary
-   Assumptions
-   Files created
-   Files modified
-   Database impact
-   API impact
-   Security impact
-   Tests added
-   Commands to run
-   Known limitations
-   Review checklist

# 10. Approval Gates / Approval Gate

Human approval is mandatory before:

-   Architecture changes
-   New package installation
-   Database schema breaking changes
-   Authentication changes
-   Permission changes
-   Production migration
-   Production deployment
-   Data deletion
-   Security control changes

# 11. Quality Controls / Quality Control

Every AI-generated change must pass:

-   Code review
-   Static analysis
-   Unit tests
-   Feature/API tests
-   Frontend tests
-   Flutter tests where applicable
-   Security validation
-   Documentation review

# 12. Prohibited AI Actions / AI-এর নিষিদ্ধ কাজ

AI shall not:

-   Change architecture without approval
-   Add packages without approval
-   Store secrets in code
-   Skip validation
-   Skip authorization
-   Write unreviewed production migrations
-   Delete production data
-   Bypass tests
-   Create duplicate components
-   Ignore existing conventions

# 13. Definition of Success / সফলতার সংজ্ঞা

The framework is successful when:

-   AI-generated code is consistent
-   Modules follow the same architecture
-   Changes are reviewable
-   Security standards are enforced
-   Tests are included
-   Documentation remains synchronized
-   Human reviewers retain final control

# 14. Acceptance Criteria / গ্রহণযোগ্যতার মানদণ্ড

-   AI development follows approved documents.
-   Human approval gates are defined.
-   Output format is standardized.
-   Security and quality controls are mandatory.
-   Architecture remains consistent across modules.
-   All development actions are traceable.

# 15. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
