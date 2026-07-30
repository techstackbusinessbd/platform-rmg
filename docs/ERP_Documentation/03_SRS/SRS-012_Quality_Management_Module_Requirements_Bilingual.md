# SRS-012: Quality Management Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-012
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Quality Management Module
covering inline, end-line, final and AQL inspections, defect management
and CAPA.

ERP-এর Quality Management Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Inline Inspection
-   End-line Inspection
-   Final Inspection
-   AQL Inspection
-   Defect Classification
-   Defect Code Master
-   CAPA Management
-   Rework Verification
-   Quality Dashboard

# 3. User Roles

-   QA Manager
-   QA Supervisor
-   Quality Inspector
-   Production Supervisor
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Inline Inspection

Record defects during production by line, operation and bundle.

## FR-002 End-line Inspection

Inspect completed bundles before finishing.

## FR-003 Final Inspection

Verify finished garments before packing.

## FR-004 AQL Inspection

Support AQL sampling plans and inspection results.

## FR-005 Defect Management

Maintain defect codes, categories and severity.

## FR-006 CAPA Management

Create and track corrective and preventive actions.

## FR-007 Rework Verification

Verify repaired garments before release.

## FR-008 Quality Dashboard

Display quality KPIs, DHU, defect trends and pass rates.

# 5. Validation Rules

-   Defect codes must exist before recording defects.
-   AQL inspection follows approved sampling plan.
-   Failed lots require disposition before release.
-   CAPA requires owner and target completion date.

# 6. Workflow

Production → Inline Inspection → End-line Inspection → Finishing → Final
Inspection → AQL Inspection → CAPA (if required) → Packing Approval

# 7. Screens

-   Inline Inspection
-   End-line Inspection
-   Final Inspection
-   AQL Inspection
-   Defect Master
-   CAPA Register
-   Quality Dashboard

# 8. Reports

-   Inline Defect Report
-   DHU Report
-   Final Inspection Report
-   AQL Report
-   CAPA Status
-   Quality Trend Analysis

# 9. Notifications

-   Inspection pending
-   Quality failure alert
-   CAPA due reminder
-   AQL rejection alert
-   Rework verification pending

# 10. Acceptance Criteria

-   Quality inspections are fully traceable.
-   Defects are categorized consistently.
-   CAPA actions are tracked to closure.
-   Only approved garments proceed to packing.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
