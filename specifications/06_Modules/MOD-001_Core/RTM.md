# Core Requirement Traceability Matrix

Status: SUPERSEDED GROUPED DRAFT — RP-005 candidate atomic RTM constructed; specialist review pending  
Version: 0.5.0

## Legacy grouped-map disposition

The former grouped rows used compound `CORE-FR-001..021` ranges and could not calculate coverage. Those identifiers are superseded by the explicit map in [Atomic Functional Requirements](Functional_Requirements.md#superseded-functional-id-map). `CORE-NFR-001..005` are likewise superseded by the [atomic NFR map](Functional_Requirements.md#superseded-non-functional-id-map).

## RP-002 source authorities for RP-005

| Trace layer | Controlled source | Current state |
|---|---|---|
| Business/functional/NFR | `CORE-BR-001..006`, `CORE-FR-101..231`, `CORE-NFR-101..148` plus [metadata/acceptance-topic catalogue](Requirement_Traceability_Catalog.md) | RP-002 v1.2 corrected; specialist conformance pending |
| Rules/workflows/errors | `CORE-RULE-001..031`, `CORE-ERR-001..036` | RP-002 v1.2 corrected; specialist conformance pending |
| Permission/data scope | Atomic permission catalogue and scope/control mappings | RP-002 review-ready; specialist conformance pending |
| UI | `CORE-UI-001..016` field/action/state/error mappings | RP-002 v1.2 corrected; specialist conformance pending |
| Physical DB | `CORE-DB-*` atomic mappings | Pending RP-003 |
| OpenAPI operations | `CORE-API-*`/`operationId` mappings | Pending RP-004 |
| Executable cases/evidence | Atomic `CORE-AC-*`/`CORE-TC-*` rows | Pending RP-005 |

## RP-005 acceptance rule

RP-005 creates one row per atomic requirement and records all applicable rule/error, DB, API, UI, permission/scope and test references. Every critical requirement must have at least one positive and applicable negative/security case. Orphan requirements, dangling references, range-only mappings and global aggregate coverage are prohibited.

This file does not claim atomic coverage before RP-003..005 complete.

The documentation-only RP-005 candidate authority is [RP-005 Atomic RTM](../../../development/RP-005_ATOMIC_RTM_Bilingual.md). It contains 185 exact primary rows and planned case mappings; no runtime execution result is claimed.
