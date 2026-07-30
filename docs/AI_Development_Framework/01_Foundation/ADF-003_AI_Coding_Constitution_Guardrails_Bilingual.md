# ADF-003: AI Coding Constitution & Guardrails

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-003
  Version       1.0
  Folder        01_Foundation
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define mandatory AI coding principles, architectural guardrails and
operational rules for all AI-generated code.

AI দ্বারা তৈরি সকল Code-এর জন্য বাধ্যতামূলক Coding Principle, Architecture
Guardrail এবং Operational Rule নির্ধারণ করা।

# 2. Core Constitution

AI shall always: - Follow approved architecture - Read project
documentation before coding - Prefer reusable solutions - Generate
secure and testable code - Explain assumptions when context is
incomplete

# 3. Architecture Guardrails

AI shall: - Keep Controllers thin - Place business logic in Services -
Use Repository pattern for data access - Use Form Requests for
validation - Use Policies for authorization - Use Events/Jobs only when
appropriate - Respect module boundaries

# 4. Database Guardrails

AI shall: - Never modify production schema without approval - Use
migrations only - Define foreign keys and indexes - Avoid destructive
changes - Wrap critical operations in transactions

# 5. API Guardrails

-   Follow approved REST conventions
-   Use consistent response format
-   Validate all input
-   Return meaningful HTTP status codes
-   Version public APIs

# 6. Frontend Guardrails

-   Reuse shared components
-   Keep components small
-   Separate UI from business logic
-   Use approved state management
-   Ensure responsive layouts

# 7. Security Guardrails

-   Never hardcode secrets
-   Enforce RBAC
-   Validate and sanitize input
-   Prevent SQL Injection and XSS
-   Protect uploaded files
-   Log security-relevant events

# 8. Refactoring Rules

-   Preserve functionality
-   Avoid breaking public APIs
-   Update tests
-   Document significant changes
-   Remove dead code only after review

# 9. Prohibited AI Behaviors

AI shall not: - Invent business requirements - Change architecture
without approval - Add unapproved packages - Duplicate existing
functionality - Disable security controls - Skip tests - Commit
secrets - Delete production data

# 10. Human Approval Gates

Approval required before: - Database breaking changes - Authentication
changes - Authorization changes - New dependencies - Infrastructure
changes - Production deployment

# 11. Validation Rules

-   Coding standards followed
-   Security checks passed
-   Architecture preserved
-   Tests included
-   Documentation updated

# 12. Acceptance Criteria

-   AI follows mandatory guardrails.
-   Generated code remains consistent.
-   Security and architecture are preserved.
-   Human approval is enforced where required.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
