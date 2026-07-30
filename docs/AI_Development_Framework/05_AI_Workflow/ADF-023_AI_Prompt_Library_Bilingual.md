# ADF-023: AI Prompt Library

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-023
  Version       1.0
  Folder        05_AI_Workflow
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide standardized prompt templates for AI-assisted ERP development to
ensure consistent, repeatable and reviewable outputs.

ERP Development-এর জন্য Standard AI Prompt Template প্রদান করা, যাতে
প্রতিবার একই মানের Output তৈরি হয়।

# 2. Objectives

-   Standardize prompts
-   Reduce ambiguity
-   Improve output quality
-   Preserve architecture
-   Accelerate development

# 3. Prompt Engineering Principles

-   Provide sufficient context
-   Reference approved documents
-   Define expected output
-   State constraints explicitly
-   Avoid ambiguous instructions

# 4. Universal System Prompt

Before any task, instruct AI to: - Read relevant documentation - Follow
ADF standards - Preserve architecture - Explain assumptions - Generate
reviewable code

# 5. Backend Prompt Template

Inputs: - BRS - SRS - Database Design - API Documentation - Relevant ADF
Standards

Expected Output: - Migration - Model - Repository - Service -
Controller - Form Request - Policy - Resource - Tests

# 6. Frontend Prompt Template

Generate: - Types - API Service - Hooks - Pages - Components - Forms -
Routing - Tests

# 7. Flutter Prompt Template

Generate: - Models - Repository - Services - State - Screens - Widgets -
Offline Sync - Tests

# 8. Database & API Prompt Templates

Database: - Migration - Seeder - Factory - Relationships - Indexes

API: - Endpoints - Validation - Resources - Error handling -
Documentation

# 9. Testing, Review & Bug Fix Prompts

Testing: - Unit - Feature - API - UI

Review: - Architecture - Security - Performance - Naming - Documentation

Bug Fix: - Root cause - Fix - Regression test - Changelog

# 10. Documentation Update Prompt

After implementation update: - API Documentation - Database Design -
Release Notes - Changelog - User/Admin Manuals

# 11. Validation Rules

-   Prompt references approved documents
-   Expected output defined
-   Constraints specified
-   Assumptions documented

# 12. Acceptance Criteria

-   Prompts are reusable.
-   AI output remains consistent.
-   Architecture is preserved.
-   Development becomes repeatable.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
