# SRS-011: Finishing Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-011
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Finishing Module covering
finishing operations, measurement verification, repair, final
preparation and handover to packing.

ERP-এর Finishing Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Thread Trimming
-   Ironing & Pressing
-   Measurement Verification
-   Repair & Rework
-   Finishing Status
-   Bundle / Garment Tracking
-   Barcode / QR Support
-   Handover to Packing

# 3. User Roles

-   Finishing Manager
-   Finishing Supervisor
-   Finishing Operator
-   QA Inspector
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Bundle Receipt

Receive sewing output using barcode/QR scan.

## FR-002 Finishing Operations

Record thread trimming, ironing, pressing and finishing activities.

## FR-003 Measurement Verification

Capture garment measurements against approved specifications.

## FR-004 Repair & Rework

Record defects, repairs and rework history.

## FR-005 Finishing Status

Track garment status from receipt to completion.

## FR-006 Barcode / QR Tracking

Maintain traceability during all finishing movements.

## FR-007 Handover to Packing

Transfer only approved garments to packing.

# 5. Validation Rules

-   Only completed sewing bundles can enter finishing.
-   QA approval is mandatory before handover.
-   Measurement records are required where applicable.
-   Reworked garments must retain original genealogy.

# 6. Workflow

Sewing Output → Bundle Receipt → Finishing Process → Measurement Check →
Repair (if required) → QA Approval → Transfer to Packing

# 7. Screens

-   Bundle Receipt
-   Finishing Entry
-   Measurement Verification
-   Repair Entry
-   QA Approval
-   Bundle Transfer

# 8. Reports

-   Finishing Production Report
-   Measurement Report
-   Rework Summary
-   Finishing Efficiency
-   Bundle Traceability
-   Pending Handover Report

# 9. Notifications

-   Bundle received
-   Measurement failed
-   Rework pending
-   QA approval pending
-   Ready for packing

# 10. Acceptance Criteria

-   Finishing process is completely traceable.
-   QA-approved garments only move to packing.
-   Measurement and repair history are retained.
-   Reports reflect approved finishing transactions.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
