# DEV-003: Project Structure & Folder Organization

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DEV-003
  Version       2.0
  Language      English + বাংলা
  Status        Revised

# 1. Purpose / উদ্দেশ্য

Define the approved enterprise project structure and folder organization
for Laravel, React, Flutter, PostgreSQL, Docker and CI/CD assets.

Laravel, React, Flutter, PostgreSQL, Docker এবং CI/CD ভিত্তিক ERP
Project-এর Folder Structure ও Organization নির্ধারণ করা।

# 2. Root Project Structure

``` text
rmg-erp/
├── backend/
├── frontend/
├── mobile/
├── infrastructure/
├── docs/
├── scripts/
├── .github/ or .gitlab/
├── docker-compose.yml
├── .env.example
└── README.md
```

# 3. Laravel Backend Structure

``` text
backend/
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   ├── Policies/
│   ├── Services/
│   ├── Repositories/
│   ├── Events/
│   ├── Listeners/
│   ├── Jobs/
│   ├── Notifications/
│   ├── Rules/
│   ├── Enums/
│   └── Support/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
├── routes/
│   ├── api.php
│   ├── web.php
│   └── console.php
├── storage/
├── tests/
│   ├── Feature/
│   └── Unit/
├── composer.json
└── artisan
```

# 4. Laravel Module Organization

Recommended business modules:

``` text
app/Modules/
├── Merchandising/
├── Procurement/
├── Inventory/
├── Production/
├── Quality/
├── Packing/
├── Shipment/
├── HR/
├── Maintenance/
├── EHS/
├── Compliance/
└── Administration/
```

Each module may contain:

-   Controllers
-   Requests
-   Resources
-   Services
-   Repositories
-   Models
-   Policies
-   Events
-   Jobs
-   Tests

# 5. React Frontend Structure

``` text
frontend/
├── public/
├── src/
│   ├── app/
│   ├── assets/
│   ├── components/
│   ├── features/
│   ├── hooks/
│   ├── layouts/
│   ├── pages/
│   ├── routes/
│   ├── services/
│   ├── store/
│   ├── types/
│   ├── utils/
│   ├── validation/
│   └── tests/
├── package.json
├── tsconfig.json
├── tailwind.config.js
└── vite.config.ts
```

# 6. React Feature Structure

``` text
src/features/inventory/
├── api/
├── components/
├── hooks/
├── pages/
├── schemas/
├── store/
├── types/
└── tests/
```

# 7. Flutter Mobile Structure

``` text
mobile/
├── lib/
│   ├── core/
│   │   ├── config/
│   │   ├── constants/
│   │   ├── network/
│   │   ├── storage/
│   │   ├── theme/
│   │   └── utils/
│   ├── features/
│   │   ├── authentication/
│   │   ├── inventory/
│   │   ├── production/
│   │   ├── quality/
│   │   ├── packing/
│   │   └── shipment/
│   ├── shared/
│   │   ├── widgets/
│   │   └── models/
│   ├── routes/
│   └── main.dart
├── test/
├── integration_test/
└── pubspec.yaml
```

# 8. Infrastructure Structure

``` text
infrastructure/
├── docker/
│   ├── backend/
│   ├── frontend/
│   ├── nginx/
│   ├── postgres/
│   └── redis/
├── ci/
├── deployment/
│   ├── development/
│   ├── uat/
│   └── production/
├── monitoring/
└── backup/
```

# 9. Documentation Structure

``` text
docs/
├── 01_SOP/
├── 02_BRS/
├── 03_SRS/
├── 04_Database_Design/
├── 05_API_Design/
├── 06_UI_UX_Design/
├── 07_Development_Guidelines/
├── 08_Project_Management/
└── diagrams/
```

# 10. Configuration Management

-   Use separate `.env` files per environment.
-   Commit only `.env.example`.
-   Never commit passwords, tokens or production secrets.
-   Use centralized secret management where available.
-   Keep Laravel, React and Flutter configuration environment-specific.

# 11. Naming Standards

-   Laravel classes: `PascalCase`
-   PHP methods and variables: `camelCase`
-   React components: `PascalCase`
-   React hooks: `useCamelCase`
-   Flutter classes: `PascalCase`
-   Database objects: `snake_case`
-   Folder names: lowercase or kebab-case
-   API endpoints: lowercase kebab-case

# 12. Shared Libraries & Reusable Components

-   Shared React component library
-   Shared API client
-   Shared TypeScript types where appropriate
-   Laravel common services and traits
-   Flutter shared widgets and network utilities
-   Centralized validation and error handling

# 13. Best Practices

-   Organize by business feature, not only by technical type.
-   Keep controllers thin.
-   Place business logic in services.
-   Reuse components and utilities.
-   Separate infrastructure from application code.
-   Maintain tests beside or close to related features.
-   Document major architectural decisions.

# 14. Acceptance Criteria

-   Backend, frontend, mobile and infrastructure are clearly separated.
-   Laravel modules follow a consistent structure.
-   React and Flutter use feature-based organization.
-   Docker and CI/CD files are version controlled.
-   Naming and configuration standards are followed.
-   Secrets are excluded from source control.

# 15. Revision History

  -----------------------------------------------------------------------
  Version                             Description
  ----------------------------------- -----------------------------------
  1.0                                 Initial Draft

  2.0                                 Revised for Laravel, React,
                                      Tailwind CSS, PostgreSQL, Flutter,
                                      Docker and CI/CD
  -----------------------------------------------------------------------

**End of Document**
