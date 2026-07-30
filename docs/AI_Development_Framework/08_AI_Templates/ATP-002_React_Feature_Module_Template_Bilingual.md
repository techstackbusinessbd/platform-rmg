# ATP-002: React Feature Module Template

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ATP-002
  Version       1.0
  Folder        08_AI_Templates
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a standard template for implementing React feature modules that
comply with the AI Development Framework (ADF).

ADF অনুসরণ করে React Feature Module তৈরির জন্য একটি Standard Template
প্রদান করা।

# 2. Standard Folder Structure

src/ - features/ - module/ - pages/ - components/ - hooks/ - services/ -
types/ - schemas/ - routes/ - tests/

# 3. Standard Files

-   index.ts
-   types.ts
-   api.service.ts
-   useModule.ts
-   ModulePage.tsx
-   ModuleForm.tsx
-   ModuleTable.tsx
-   routes.tsx
-   validation.schema.ts
-   tests/

# 4. Page Template

Responsibilities: - Compose feature components - Load data - Handle
navigation - Manage page-level state

# 5. Component Template

Responsibilities: - Reusable UI - Stateless where possible - Accessible
by default - Responsive layout

# 6. Hook & API Service Template

Hooks: - Data fetching - Mutations - Derived state

Services: - API calls - Error mapping - Request/response typing

# 7. State Management Template

-   TanStack Query for server state
-   Approved global state solution
-   Local UI state where appropriate

# 8. Form & Table Template

Forms: - React Hook Form - Zod validation - Inline errors

Tables: - Pagination - Sorting - Filtering - Bulk actions (if
applicable)

# 9. Routing & Testing Template

Routing: - Protected routes - Lazy loading - Permission-aware navigation

Testing: - Component tests - Hook tests - Form validation tests - API
mocking

# 10. Validation Checklist

-   TypeScript strict mode
-   Shared components reused
-   Responsive UI
-   Accessibility verified
-   Tests included
-   Documentation updated

# 11. Acceptance Criteria

-   Feature follows ADF architecture.
-   Components are reusable.
-   UI is responsive and accessible.
-   Generated artifacts are production-ready.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
