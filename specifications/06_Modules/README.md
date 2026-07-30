# ERP Module Specification Catalogue

Status: CONTROLLED CATALOGUE — TEN MODULE PACKS PLUS THREE WORKFORCE/ASSET/COMPLIANCE CAPABILITY PACKS

Controlled cross-module references:

- [Module Implementation Pack Standard](MODULE_IMPLEMENTATION_PACK_STANDARD_Bilingual.md)
- [Module Document Coverage Matrix](MODULE_DOCUMENT_COVERAGE_MATRIX_Bilingual.md)
- [Full Project AI Development Readiness Matrix](../00_Governance/FULL_PROJECT_AI_DEVELOPMENT_READINESS_MATRIX_Bilingual.md)

| Module | Prefix | Status | Depends on |
|---|---|---|---|
| [MOD-001 Core](MOD-001_Core/README.md) | CORE | Detailed draft | None |
| [MOD-002 Merchandising](MOD-002_Merchandising/README.md) | MER | Detailed draft | Core |
| [MOD-003 Order Management](MOD-003_Order_Management/README.md) | ORD | Detailed draft | Core, Merchandising |
| [MOD-004 Planning and IE](MOD-004_Planning_IE/README.md) | PLN | Detailed draft | Orders, Master Data |
| [MOD-005 Production](MOD-005_Production/README.md) | PRD | DC-001 owner-decision-complete draft; accountable review pending | Planning, Inventory, Quality |
| [MOD-006 Inventory and Procurement](MOD-006_Inventory_Procurement/README.md) | INV | Atomic contract baseline complete; physical/OpenAPI delta gated | Core, Orders |
| [MOD-007 Quality](MOD-007_Quality/README.md) | QMS | Atomic contract baseline complete; physical/OpenAPI delta gated | Inventory, Production |
| [MOD-008 Commercial and Shipment](MOD-008_Commercial_Shipment/README.md) | COM | Atomic contract baseline complete; statutory/physical/OpenAPI delta gated | Orders, Packing |
| [MOD-009 Finance](MOD-009_Finance/README.md) | FIN | Atomic contract baseline complete; Finance/Tax/Legal and physical/OpenAPI delta gated | Commercial and source events |
| [MOD-010 Analytics and AI](MOD-010_Analytics_AI/README.md) | INTEL | Atomic contract baseline complete; use-case data/metric/OpenAPI delta gated | Validated operational data |
| [CAP-016 Maintenance and Engineering](CAP-016_Maintenance_Engineering/README.md) | MNT | Capability contract baseline complete | Core, Inventory, Planning, EHS |
| [CAP-017 HR and Workforce](CAP-017_HR_Workforce/README.md) | HRW | Capability contract baseline complete; payroll excluded | Core, Privacy/Security |
| [CAP-018 EHS and Compliance](CAP-018_EHS_Compliance/README.md) | EHS | Capability contract baseline complete; legal/site profiles gated | Core, HR, Maintenance, Production |

CAP-016..018 are user-facing capability packs inside the approved `WorkforceAssetsCompliance` bounded context; they do not create three new backend contexts. Every pack must satisfy the controlled Module Implementation Pack Standard. Presence does not replace physical/OpenAPI/executable evidence gates.
