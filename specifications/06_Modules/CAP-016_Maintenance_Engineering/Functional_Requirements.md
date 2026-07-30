# Document ID: MNT-FR-001 — Maintenance Functional Requirements

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED DRAFT | Version: 1.0.0

| ID | Requirement |
|---|---|
| MNT-FR-001 | Maintain versioned asset/machine/location/category/criticality identity. |
| MNT-FR-002 | Maintain meter, maintenance strategy, checklist and spare mapping. |
| MNT-FR-003 | Generate preventive work orders from calendar/meter/risk triggers. |
| MNT-FR-004 | Record breakdown/service request and triage priority. |
| MNT-FR-005 | Plan/assign/approve work order, labor, tools, spares and downtime window. |
| MNT-FR-006 | Execute work checklist, findings, measurements and evidence. |
| MNT-FR-007 | Reserve/issue/return governed spare parts through Inventory. |
| MNT-FR-008 | Record downtime start/end/reason and notify Planning/Production. |
| MNT-FR-009 | Control calibration schedule, result, certificate and out-of-tolerance action. |
| MNT-FR-010 | Manage external service/vendor visit and acceptance. |
| MNT-FR-011 | Close/reopen work order after verification; retain immutable history. |
| MNT-FR-012 | Provide availability, MTBF/MTTR, backlog, cost-event and compliance reporting. |

NFR: `MNT-NFR-001` tenant/location isolation; `002` immutable closed work; `003` idempotent meter/event input; `004` private evidence; `005` shop-floor response/load profile; `006` complete actor/time/location/state audit.
