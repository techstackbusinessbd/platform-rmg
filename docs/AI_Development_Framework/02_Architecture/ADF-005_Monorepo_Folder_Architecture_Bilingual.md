# ADF-005: Monorepo & Folder Architecture

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-005
  Version       1.0
  Folder        02_Architecture
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the standard repository structure and folder organization for the
ERP solution.

ERP System-এর Repository Structure এবং Folder Organization-এর Enterprise
Standard নির্ধারণ করা।

# 2. Objectives

-   Consistent project structure
-   Easier maintenance
-   Modular development
-   AI-friendly organization
-   Clear separation of concerns

# 3. Monorepo Structure

``` text
rmg-erp/
├── backend/
├── frontend/
├── mobile/
├── infrastructure/
├── docs/
├── scripts/
├── tests/
└── .github/
```

# 4. Backend Folder Structure

``` text
backend/
├── app/
│   ├── Modules/
│   ├── Services/
│   ├── Repositories/
│   ├── DTO/
│   ├── Policies/
│   ├── Jobs/
│   ├── Events/
│   ├── Actions/
│   ├── Traits/
│   └── Helpers/
├── database/
├── routes/
├── config/
└── tests/
```

# 5. Frontend Folder Structure

``` text
frontend/src/
├── app/
├── features/
├── pages/
├── components/
├── layouts/
├── hooks/
├── services/
├── store/
├── utils/
├── types/
└── assets/
```

# 6. Mobile Folder Structure

``` text
mobile/lib/
├── core/
├── features/
├── shared/
├── services/
├── models/
├── widgets/
├── routes/
└── utils/
```

# 7. Infrastructure Folder Structure

-   docker/
-   nginx/
-   ci-cd/
-   monitoring/
-   backup/
-   deployment/

# 8. Documentation Structure

-   ERP_Documentation/
-   AI_Development_Framework/
-   ADR/
-   Release_Notes/
-   Changelog/

# 9. Folder Naming Rules

-   Use lowercase for top-level folders.
-   Use singular names where appropriate.
-   Avoid abbreviations unless standardized.
-   Keep module names business-oriented.
-   Follow existing project conventions.

# 10. Validation Rules

-   Folder structure remains consistent.
-   Modules are isolated.
-   Shared code is reusable.
-   Documentation is version controlled.
-   No duplicate folders.

# 11. Acceptance Criteria

-   Repository follows the approved structure.
-   Backend, frontend and mobile are clearly separated.
-   AI generates files in correct locations.
-   Folder naming rules are consistently applied.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
