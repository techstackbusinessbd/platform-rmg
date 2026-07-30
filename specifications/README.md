# RMG Woven Garments ERP — Controlled Specifications

Status: Controlled Working Baseline — Foundation/Core documentation review-ready; implementation NO-GO  
Version: 0.2.0  
Last updated: 2026-07-29

This directory converts the source documents under `docs/` into implementation-ready, traceable specifications. Source documents remain unchanged.

## Authority order

When documents conflict, apply this order:

1. Approved decision records in `00_Governance/Decision_Register.md`
2. Approved scope in `00_Governance/Scope_Matrix.md`
3. Specifications in this directory
4. Source BRS/SRS and business overview under `docs/ERP_Documentation`
5. Development and AI guidelines under `docs/`

Items marked `OPEN` or `PROPOSED` are not approved implementation decisions.

## Reading order

1. [Specification index](00_Governance/SPEC-INDEX.md)
2. [Scope matrix](00_Governance/Scope_Matrix.md)
3. [Decision register](00_Governance/Decision_Register.md)
4. [Technology baseline](00_Governance/Technology_Baseline.md)
5. [System architecture](02_Architecture/System_Architecture.md)
6. [Core module specification](06_Modules/MOD-001_Core/README.md)
7. [Merchandising module specification](06_Modules/MOD-002_Merchandising/README.md)
8. [Order Management module specification](06_Modules/MOD-003_Order_Management/README.md)
9. [Planning and IE module specification](06_Modules/MOD-004_Planning_IE/README.md)
10. [Foundation Bootstrap Plan](../development/RP-006_FOUNDATION_BOOTSTRAP_EXECUTION_PLAN_Bilingual.md)
11. [Foundation Gate Evidence and GO/NO-GO](../development/RP-007_FOUNDATION_GATE_EVIDENCE_AND_GO_NO_GO_Bilingual.md)

## Requirement identifiers

`<MODULE>-<TYPE>-<NNN>` is mandatory.

- `BR`: business requirement
- `FR`: functional requirement
- `NFR`: non-functional requirement
- `RULE`: business rule
- `DB`: database object or rule
- `API`: API contract
- `UI`: screen or interaction
- `RPT`: report
- `EVT`: event/notification
- `AC`: acceptance criterion
- `TC`: test case

Example: `CORE-FR-001 -> CORE-DB-001 -> CORE-API-001 -> CORE-UI-001 -> CORE-AC-001 -> CORE-TC-001`.

## Status lifecycle

`DRAFT -> IN_REVIEW -> APPROVED -> SUPERSEDED`

Only `APPROVED` specifications may be treated as contractual. This initial package is `DRAFT` unless a file explicitly states otherwise.
