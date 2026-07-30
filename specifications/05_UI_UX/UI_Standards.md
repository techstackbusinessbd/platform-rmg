# UI/UX Standards

Status: CONTROLLED DRAFT — RUN-DEC-008 and RUN-DEC-012 synchronized; field-level module specifications pending  
Baseline version: 1.0.0

## Global shell

- Company/factory context is visible and switchable only when authorized.
- Navigation is permission driven.
- Breadcrumb, page title, status, and primary action are consistent.
- Every list supports accessible loading, empty, error, and permission-denied states.
- Destructive/cancel/void actions require confirmation and reason when applicable.
- Supported selectable locales are `en-BD` and `bn-BD`; normal screens display the selected locale, not fixed duplicate labels.
- Machine codes, business references, permission keys and API status/error codes are never translated.

## Approved web-state ownership

- TanStack Query v5 owns API/server state and is the cache authority.
- Search, filter, sort, page and shareable tab state use URL search parameters.
- Modal/drawer/local tab state uses component-local React state.
- Complex single-screen client workflows may use local `useReducer`.
- Lightweight cross-tree UI preference may use React Context.
- Remote query results are not copied into Context/global stores.
- A global store requires a documented exception and Frontend Architecture approval.
- Tenant switch, logout and permission/scope reduction remove/invalidate affected query cache before new-scope rendering.
- Costing, payroll, finance, commercial and compliance responses are not persistently cached in browser storage.

## Forms

- Required fields are marked visually and programmatically.
- Server validation is the authority; client validation mirrors it for usability.
- Unsaved-change warning is required for material forms.
- Approval actions are separated from edit actions.
- Disabled controls include a reason when the user might otherwise expect access.

## Lists and reports

- Server-side pagination, allowlisted sorting, and typed filters
- Export respects current filters and authorization scope
- Status values use both text and color; color alone is insufficient
- Dates, quantities, currencies, and units follow controlled formatting
- Critical dates avoid ambiguous numeric-only display; reports record locale/timezone/template version

## Shop-floor and scanning

- Minimum touch target: 44 by 44 CSS pixels
- Scan feedback includes success/failure text and sound/haptic where supported
- Duplicate scan and wrong-process scan must be distinguishable
- Network/offline state must be visible
- Manual override requires permission and audit reason

## Accessibility

- Target WCAG 2.2 AA
- Keyboard access for web workflows
- Programmatic labels and error association
- Visible focus state
- Sufficient color contrast
- Screen-reader-friendly status and toast announcements

## Screen-specification template

Every screen records ID, purpose, roles, route, tenant scope, entry conditions, fields, actions, states, validation, API dependencies, audit effects, responsive behavior, accessibility, and acceptance criteria.

Translation keys are namespaced/module-owned and user-facing text is not hard-coded. Bangla/English responsive, accessibility and report/PDF rendering require separate QA evidence.
