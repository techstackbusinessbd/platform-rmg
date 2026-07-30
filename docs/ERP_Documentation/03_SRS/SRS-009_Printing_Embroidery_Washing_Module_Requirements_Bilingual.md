# SRS-009: Printing, Embroidery & Washing Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-009
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for Printing, Embroidery and
Washing processes including in-house and subcontract operations.

ERP-এর Printing, Embroidery এবং Washing Module-এর সফটওয়্যার চাহিদা
নির্ধারণ করা।

# 2. Module Scope

-   Print Job Management
-   Embroidery Job Management
-   Washing Process Management
-   In-house & Subcontract Processing
-   Material Issue & Receive
-   Production Status Tracking
-   Quality Inspection
-   Barcode / QR Traceability

# 3. User Roles

-   Production Manager
-   Printing Supervisor
-   Embroidery Supervisor
-   Washing Supervisor
-   QA Inspector
-   Store Officer
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Job Order Creation

Create job orders from approved production plans.

## FR-002 Material Issue

Issue bundles and required materials to each process.

## FR-003 Production Execution

Record process start, output, rejection and completion.

## FR-004 Subcontract Management

Track vendor issue, receipt and pending quantities.

## FR-005 Quality Inspection

Capture inline and final inspection results.

## FR-006 Barcode / QR Tracking

Scan bundles during issue, receipt and movement.

## FR-007 Process Completion

Close process after QA approval and transfer to the next stage.

# 5. Validation Rules

-   Only approved bundles may enter processing.
-   Material issue quantity shall not exceed available stock.
-   Vendor receipts must match issued quantities within tolerance.
-   QA approval is required before process closure.

# 6. Workflow

Bundle Receive → Material Issue → Printing / Embroidery / Washing →
Quality Inspection → Process Approval → Transfer to Next Operation

# 7. Screens

-   Job Order
-   Material Issue
-   Vendor Issue / Receive
-   Production Entry
-   Quality Inspection
-   Barcode Scan
-   Process Dashboard

# 8. Reports

-   Process Production Report
-   Vendor Status Report
-   Rejection Report
-   Bundle Tracking Report
-   WIP Report
-   Process Efficiency Report

# 9. Notifications

-   Job Ready
-   Vendor Delay
-   Quality Failure
-   Pending Receipt
-   Process Completion

# 10. Acceptance Criteria

-   Complete process traceability is maintained.
-   Bundle movement is barcode/QR verified.
-   Vendor transactions are fully traceable.
-   QA-approved output only moves to the next process.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
