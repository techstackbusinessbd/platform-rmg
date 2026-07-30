# Module Document Coverage Matrix / মডিউল ডকুমেন্ট কভারেজ

Status: AUDITED 2026-07-30 — IMPLEMENTATION PLANS ADDED; PRESENCE IS NOT SEMANTIC ACCEPTANCE

Legend: ✓ present; — absent. Core-only physical artifacts are additional and do not replace the common pack.

| Pack | FR | Rules/WF | DB | API | UI | Roles | Reports | Tests | RTM | Issues | Implementation plan |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| MOD-001 Core | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-002 Merchandising | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-003 Order Management | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-004 Planning & IE | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-005 Production | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-006 Inventory & Procurement | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-007 Quality | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-008 Commercial & Shipment | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-009 Finance | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| MOD-010 Analytics & AI | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| CAP-016 Maintenance & Engineering | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| CAP-017 HR & Workforce | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| CAP-018 EHS & Compliance | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |

## Actionable gap

- Review all report/KPI formula, grain, cutoff, freshness, scope and owner values during affected module UAT-profile approval.
- Create atomic RTM for MOD-006..010; MOD-005 DC-001 atomic RTM is now present.
- Expand grouped MOD-006..010 RTM rows into one executable row per requirement during OpenAPI/physical-schema authoring; physical DBA/detail and exact fixtures remain tranche gates.
- Expand CAP-016..018 grouped traceability rows to exact per-requirement executable rows during physical/OpenAPI authoring.
