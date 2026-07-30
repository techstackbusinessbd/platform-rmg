# SRS-008: Cutting Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-008
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Cutting Module covering
fabric roll management, lay planning, marker execution, bundle
generation and cutting quality.

ERP-এর Cutting Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Fabric Roll Management
-   Lay Planning
-   Marker Management
-   Fabric Consumption
-   Bundle Generation
-   Bundle Barcode / QR
-   Cutting Execution
-   Cutting Quality Control
-   Remnant & Waste Tracking

# 3. User Roles

-   Cutting Manager
-   Cutting Supervisor
-   Cutting Operator
-   QA Inspector
-   Store Officer
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Fabric Roll Allocation

Allocate approved fabric rolls to production orders.

## FR-002 Lay Planning

Create lay plans based on marker, fabric width and order quantity.

## FR-003 Marker Management

Maintain approved marker versions and marker efficiency.

## FR-004 Fabric Consumption

Calculate planned and actual fabric consumption.

## FR-005 Bundle Generation

Generate cutting bundles with unique bundle numbers.

## FR-006 Barcode / QR Generation

Generate and print barcode/QR labels for every bundle.

## FR-007 Cutting Execution

Record cutting progress, output and operator details.

## FR-008 Cutting Quality Control

Record cutting inspection results and defects.

## FR-009 Remnant & Waste Management

Track fabric remnants, wastage and reusable balance.

# 5. Validation Rules

-   Fabric rolls must be approved before allocation.
-   Lay quantity shall not exceed available fabric.
-   Marker version must be approved.
-   Bundle ID must be unique.
-   Every bundle shall have a barcode/QR label.
-   Actual consumption shall be recorded before cutting closure.

# 6. Workflow

Fabric Roll → Lay Planning → Marker Selection → Fabric Allocation →
Cutting → Bundle Generation → Bundle Barcode → Cutting QC → Transfer to
Sewing

# 7. Screens

-   Fabric Roll Allocation
-   Lay Planning
-   Marker Management
-   Cutting Entry
-   Bundle Generation
-   Barcode Printing
-   Cutting QC
-   Remnant Register

# 8. Reports

-   Fabric Consumption Report
-   Bundle Register
-   Cutting Production Report
-   Cutting Defect Report
-   Fabric Balance Report
-   Waste Analysis Report

# 9. Notifications

-   Fabric shortage alert
-   Marker approval pending
-   Bundle generation completed
-   QC failure alert
-   Excess fabric consumption alert

# 10. Acceptance Criteria

-   Cutting process is fully traceable.
-   Bundle genealogy is maintained.
-   Fabric consumption matches approved tolerance.
-   Bundle barcode/QR supports downstream traceability.
-   Reports reflect approved cutting transactions.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
