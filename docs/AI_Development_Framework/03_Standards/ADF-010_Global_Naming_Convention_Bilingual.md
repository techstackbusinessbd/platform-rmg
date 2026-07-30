# ADF-010: Global Naming Convention

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-010
  Version       1.0
  Folder        03_Standards
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise-wide naming conventions for projects, modules,
databases, APIs, backend, frontend, mobile applications and Git
workflows.

ERP System-এর সকল Project, Module, Database, API, Backend, Frontend,
Mobile এবং Git Workflow-এর জন্য একীভূত Naming Convention নির্ধারণ করা।

# 2. Objectives

-   Maintain consistency
-   Improve readability
-   Reduce ambiguity
-   Support AI-generated code
-   Simplify maintenance

# 3. General Naming Principles

-   Use meaningful names
-   Avoid abbreviations unless standardized
-   Be consistent across all layers
-   Follow English business terminology
-   Prefer singular class names and plural resource collections

# 4. Module Naming Rules

Business modules use PascalCase.

Examples: - PurchaseOrder - Inventory - Production - QualityControl

# 5. Database Naming Convention

-   Tables: snake_case plural (`purchase_orders`)
-   Columns: snake_case (`created_at`)
-   Primary Key: `id`
-   Foreign Key: `<table>_id`
-   Pivot Tables: alphabetical (`product_supplier`)

# 6. API Naming Convention

-   Base: `/api/v1`
-   Resources: kebab-case plural
-   Example:
    -   `/api/v1/purchase-orders`
    -   `/api/v1/stock-transfers`

# 7. Laravel Naming Rules

-   Controller: `PurchaseOrderController`
-   Service: `PurchaseOrderService`
-   Repository: `PurchaseOrderRepository`
-   Request: `StorePurchaseOrderRequest`
-   Policy: `PurchaseOrderPolicy`
-   Resource: `PurchaseOrderResource`
-   Event: `PurchaseOrderCreated`
-   Job: `GenerateBarcodeJob`

# 8. React Naming Rules

-   Components: PascalCase (`PurchaseOrderTable.tsx`)
-   Hooks: `usePurchaseOrders`
-   Pages: `PurchaseOrderPage`
-   Context: `AuthContext`
-   Types: `PurchaseOrder.ts`

# 9. Flutter Naming Rules

-   Files: snake_case (`purchase_order_screen.dart`)
-   Classes: PascalCase
-   Widgets: PascalCase
-   Services: `PurchaseOrderService`
-   Models: `PurchaseOrderModel`

# 10. File, Folder & Git Naming

-   Folders: lowercase
-   Feature folders: kebab-case
-   Branches:
    -   feature/purchase-order
    -   fix/login
    -   hotfix/security
-   Commits:
    -   feat:
    -   fix:
    -   docs:
    -   refactor:
    -   test:
    -   chore:

# 11. Validation Rules

-   Naming conventions applied consistently
-   Duplicate names avoided
-   Business terminology preserved
-   Git naming follows standards

# 12. Acceptance Criteria

-   Backend, frontend and mobile follow one naming standard.
-   Database and API naming remain consistent.
-   AI generates correctly named artifacts.
-   Git workflow follows approved naming conventions.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
