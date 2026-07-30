# MOD-001 Core Module Specification

Cross-cutting master/reference ownership and import authority: [FPA-007 Governance Baseline](../../00_Governance/MASTER_REFERENCE_DATA_GOVERNANCE_BASELINE_Bilingual.md).

Machine-readable RP-004 review package: [OpenAPI package](openapi/README.md). It is documentation-only and does not grant application implementation authority.

Status: OPTION A DOCUMENTATION PACKAGE REVIEW-READY — RP-004/RP-005 REMEDIATED, RP-006/RP-007 PRESENT; FORMAL REVIEW AND IMPLEMENTATION GO PENDING  
Specification version: 1.4.0

## Purpose

Provide the controlled foundation used by every ERP module: organization hierarchy, users, roles, permissions, tenant context, reference configuration, and audit trail.

## Included

- Group/company/factory/unit/floor/line/department hierarchy
- User lifecycle and organization assignments
- Roles and atomic permissions
- Company/factory-scoped access
- System/reference configuration
- Audit-event query and export

## Excluded

- Employee HR lifecycle and payroll
- Business transaction approval engine beyond shared interfaces
- External SSO until separately approved
- HR/SCIM provisioning-adapter implementation until its integration contract is separately approved; DEC-025 preserves the future boundary
- Buyer master/assignment and buyer-scoped authorization; DEC-026 keeps these outside Core and makes them mandatory from MOD-002 Merchandising
- Full document management

## Specification files

- [Business and functional requirements](Functional_Requirements.md)
- [Requirement traceability catalogue](Requirement_Traceability_Catalog.md)
- [Business rules and workflows](Business_Rules_Workflows.md)
- [Role and permission matrix](Role_Permission_Matrix.md)
- [Database specification](Database_Specification.md)
- [Physical data dictionary](Physical_Data_Dictionary.md)
- [Physical DB control catalogue](Physical_DB_Control_Catalog.md)
- [Physical DB traceability](Physical_DB_Traceability.md)
- [API specification](API_Specification.md)
- [UI specification](UI_Specification.md)
- [Acceptance criteria and tests](Acceptance_Testing.md)
- [Requirement traceability matrix](RTM.md)
- [Open issues](Open_Issues.md)

## BRG-RP-002 result

- Atomic requirements use `CORE-FR-101..231` and `CORE-NFR-101..148`; legacy compound IDs are superseded through an explicit mapping; every current BR/FR/NFR row carries inline priority, actor and scope.
- Workflows define state, transition, precondition, permission/scope, MFA/MC control, stable error, rollback, audit and notification behavior.
- DEC-031 traceability catalogue gives every exact BR/FR/NFR a governed metadata profile and deterministic acceptance topic.
- Permission contract defines atomic permission names, baseline role templates, tenant/company/factory/unit/floor/line/department scopes and separation of duties; bootstrap issue is explicitly non-application authority.
- UI contract defines fields, actions, states, permission mappings and safe error behavior for sixteen Core boundaries.
- Product, Business, Security, Architecture, DBA, QA and Frontend/UX conformance is still pending. RP-003 physical data, RP-004 OpenAPI targeted change, RP-005 exact-case remediation and RP-006 plan are review-ready; RP-007 retains implementation NO-GO.

## BRG-RP-003 result

- DEC-038..047 synchronize the ten approved physical-design decisions; DEC-048..056 synchronize the nine approved technical-remediation decisions.
- `CORE-DB-101..147` define 47 unique atomic physical tables; legacy logical `CORE-DB-001..011` have explicit disposition and are not migration IDs.
- Exact profile-expanded columns, PostgreSQL types, nullability/default ownership, typed hierarchy/scope, security lifecycles, provisioning/RBAC/settings/audit boundaries are documented.
- Named PK/FK/unique/check/exclusion/index/RLS, sensitivity, retention, partition and proposed migration-order catalogues are review-ready.
- Physical DB traceability maps every table and cross-cutting NFR disposition; RP-005 supplies exact written cases, while executable DB evidence remains separately authorized runtime work.
- DBA, Security and Architecture conformance is pending. No SQL/DDL, migration, seed, model or implementation was created or authorized.
- DEC-048..056 remediate typed references, exact exclusions/indexes/RLS roles, PII/TOTP encryption, invitation admission, split setting/audit boundaries and immutable migration identifiers.
- `CORE-DB-101..147` now define 47 physical tables; the v1.1 desk-conformance rerun passes documented technical-blocker coverage, while named DBA/Security/Architecture approval remains pending.

## Source mapping

- `docs/ERP_Documentation/03_SRS/SRS-019_Administration_System_Configuration_Module_Requirements_Bilingual.md`
- `docs/ERP_Documentation/09_Security/SEC-002_Identity_Access_Management_Bilingual.md`
- `docs/ERP_Documentation/09_Security/SEC-003_Authentication_Authorization_Policies_Bilingual.md`
- `docs/ERP_Documentation/16_ERP_Module_Specification/MOD-001_Core_Module_Bilingual.md`
- `docs/ERP_Documentation/17_Data_Dictionary/DD-001_Master_Data_Dictionary_Bilingual.md`
- `docs/ERP_Documentation/01_SOP/SOP-020_Administration_Security_User_Roles_Audit_Trail_Bilingual.md`
