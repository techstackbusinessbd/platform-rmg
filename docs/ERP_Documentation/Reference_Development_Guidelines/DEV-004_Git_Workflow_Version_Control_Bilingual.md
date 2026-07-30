# DEV-004: Git Workflow & Version Control

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DEV-004
  Version       2.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define Git workflow, version control standards and collaboration
practices for the Laravel, React, Flutter and DevOps teams.

ERP Development-এর জন্য Git Workflow, Version Control এবং Collaboration
Standard নির্ধারণ করা।

# 2. Supported Platforms

-   GitHub
-   GitLab

# 3. Branch Strategy

-   main
-   develop
-   feature/`<feature-name>`{=html}
-   release/`<version>`{=html}
-   hotfix/`<issue>`{=html}

# 4. Branch Rules

-   main: Production-ready code only
-   develop: Integration branch
-   feature: One feature per branch
-   release: Stabilization before production
-   hotfix: Emergency production fixes

# 5. Commit Message Standard

Follow Conventional Commits:

-   feat:
-   fix:
-   refactor:
-   docs:
-   test:
-   chore:
-   perf:
-   ci:

Example: feat(auth): add JWT refresh token support

# 6. Pull / Merge Request

Requirements: - Linked issue/task - Passing CI pipeline - Code review
approval - No merge conflicts - Updated tests and documentation

# 7. Code Review Checklist

-   Coding standards followed
-   Security reviewed
-   Performance considered
-   Tests added/updated
-   No hardcoded secrets
-   API and database changes documented

# 8. Versioning

Semantic Versioning: - MAJOR.MINOR.PATCH

Example: - v1.0.0 - v1.1.0 - v1.1.1

# 9. Git Hooks

-   Pre-commit: formatting & linting
-   Pre-push: unit tests
-   Commit-msg: conventional commit validation

# 10. CI/CD Integration

Pipeline stages: 1. Install Dependencies 2. Lint & Format Check 3.
Static Analysis 4. Unit Tests 5. Build 6. Docker Image 7. Deploy 8.
Health Check

# 11. Best Practices

-   Small focused commits
-   Rebase feature branches regularly
-   Protect main and develop branches
-   Tag releases
-   Never commit .env or secrets
-   Use Pull Requests for all changes

# 12. Acceptance Criteria

-   GitHub/GitLab workflow is enforced.
-   Conventional commits are used.
-   Protected branches are enabled.
-   CI/CD passes before merge.

# 13. Revision History

  Version   Description
  --------- ------------------------------------------------------
  1.0       Initial Draft
  2.0       Updated for Laravel, React, Flutter, Docker workflow

**End of Document**
