# ADF-012: React, TypeScript & Tailwind Coding Standards

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-012
  Version       1.0
  Folder        03_Standards
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define mandatory coding standards for React, TypeScript and Tailwind CSS
to ensure consistent, maintainable and AI-generated frontend code.

ERP Frontend-এর সকল AI-generated React, TypeScript এবং Tailwind CSS
Code-এর জন্য বাধ্যতামূলক Coding Standard নির্ধারণ করা।

# 2. Objectives

-   Maintain consistent frontend architecture
-   Improve code readability
-   Encourage reusable components
-   Enhance performance
-   Ensure accessibility
-   Simplify maintenance

# 3. React Coding Standards

-   Use Functional Components only
-   Keep components focused on a single responsibility
-   Extract reusable UI into shared components
-   Avoid deeply nested component trees
-   Prefer composition over inheritance
-   Use lazy loading where appropriate

# 4. TypeScript Standards

-   Enable strict mode
-   Define explicit interfaces and types
-   Avoid using `any`
-   Use enums or union types where appropriate
-   Type all component props and API responses
-   Keep types in dedicated files

# 5. Tailwind CSS Standards

-   Use utility classes consistently
-   Reuse design tokens
-   Avoid inline styles
-   Keep responsive classes mobile-first
-   Prefer reusable utility patterns
-   Follow approved design system

# 6. Component Design Rules

-   Shared components in `shared/components`
-   Feature-specific components remain inside the feature
-   Separate UI from business logic
-   Limit component complexity
-   Document reusable components

# 7. Hooks & State Management

-   Custom hooks start with `use`
-   Keep hooks reusable
-   Use approved state management
-   Use TanStack Query for server state
-   Avoid unnecessary global state

# 8. Forms & Validation

-   Use React Hook Form
-   Validate with Zod
-   Display consistent validation messages
-   Disable submit during processing
-   Show loading and success states

# 9. Accessibility & Performance

-   Semantic HTML
-   Keyboard navigation
-   Proper ARIA attributes where needed
-   Optimize images
-   Memoize expensive computations
-   Split bundles when appropriate

# 10. Testing Standards

-   Test reusable components
-   Test feature pages
-   Test custom hooks
-   Mock API responses
-   Maintain meaningful test coverage

# 11. Validation Rules

-   TypeScript strict typing followed
-   Shared components reused
-   Accessibility verified
-   Responsive design maintained
-   Code reviewed before merge

# 12. Acceptance Criteria

-   Frontend follows approved standards.
-   Components are reusable and maintainable.
-   Type safety is enforced.
-   AI-generated code remains consistent.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
