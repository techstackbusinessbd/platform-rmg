# SRS-010: Sewing Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-010
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Sewing Module covering
line setup, bundle tracking, production monitoring and efficiency
management.

ERP-এর Sewing Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Line Setup
-   Operator Allocation
-   Bundle Input & Output
-   Work-In-Progress (WIP)
-   Hourly Production
-   Efficiency Calculation
-   SMV Integration
-   Rework & Alteration
-   Barcode / QR Tracking
-   Line Balancing

# 3. User Roles

-   Sewing Manager
-   Line Supervisor
-   Production Executive
-   IE Executive
-   QA Inspector
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Line Setup

Create and configure production lines.

## FR-002 Operator Allocation

Assign operators to operations and lines.

## FR-003 Bundle Input

Receive cutting bundles by barcode/QR scan.

## FR-004 Production Recording

Capture hourly input, output, rejection and WIP.

## FR-005 Efficiency Calculation

Calculate line efficiency using SMV and production output.

## FR-006 WIP Tracking

Track bundle status between operations.

## FR-007 Rework Management

Record rework, alteration and repair activities.

## FR-008 Line Balancing

Monitor bottlenecks and balance operations.

## FR-009 Bundle Output

Transfer completed bundles to finishing with traceability.

# 5. Validation Rules

-   Only approved cutting bundles may enter sewing.
-   Bundle barcode/QR is mandatory.
-   Operator allocation must be active.
-   Production quantity cannot exceed received quantity.
-   Bundle cannot be closed with pending WIP.

# 6. Workflow

Cutting Bundle → Bundle Scan → Line Input → Operation Processing →
Hourly Production → WIP Tracking → Rework (if required) → Bundle Output
→ Transfer to Finishing

# 7. Screens

-   Line Master
-   Operator Allocation
-   Bundle Input
-   Production Entry
-   WIP Monitor
-   Line Balancing
-   Rework Entry
-   Bundle Output

# 8. Reports

-   Hourly Production
-   Line Efficiency
-   WIP Status
-   Bundle Tracking
-   Operator Performance
-   Rework Summary
-   Line Balance Report

# 9. Notifications

-   Line target missed
-   WIP exceeded
-   Bundle pending
-   Low efficiency alert
-   Rework pending

# 10. Acceptance Criteria

-   Bundle traceability maintained throughout sewing.
-   WIP is updated in real time.
-   Efficiency calculations are accurate.
-   Reports reflect approved production data.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
