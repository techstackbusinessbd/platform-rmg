# SRS-013: Packing Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-013
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Packing Module covering
garment packing, cartonization, verification and packing list
generation.

ERP-এর Packing Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Packing Order Management
-   Polybag Management
-   Carton Management
-   Assortment & Ratio Packing
-   Carton Barcode / QR
-   Carton Weight & Dimension
-   Packing List Generation
-   Packing Verification

# 3. User Roles

-   Packing Manager
-   Packing Supervisor
-   Packing Operator
-   QA Inspector
-   Warehouse Officer
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Packing Order

Create packing orders from QA-approved finished garments.

## FR-002 Polybag Packing

Record polybag details, size, color and quantity.

## FR-003 Carton Management

Create cartons, assign garments and maintain carton contents.

## FR-004 Ratio Packing

Support assortment and ratio packing according to buyer requirements.

## FR-005 Carton Barcode / QR

Generate unique barcode/QR labels for each carton.

## FR-006 Packing Verification

Verify carton contents before sealing.

## FR-007 Packing List

Generate packing list automatically from approved cartons.

## FR-008 Carton Closure

Close cartons and transfer to shipment staging.

# 5. Validation Rules

-   Only QA-approved garments can be packed.
-   Every carton must have a unique carton ID.
-   Carton quantity must match packing standard.
-   Packing list is generated only after carton verification.
-   Closed cartons cannot be modified without authorization.

# 6. Workflow

Finished Garments → Packing Order → Polybag → Carton Assignment →
Verification → Carton Barcode → Packing List → Shipment Staging

# 7. Screens

-   Packing Order
-   Polybag Entry
-   Carton Management
-   Carton Verification
-   Barcode Printing
-   Packing List
-   Carton Dispatch

# 8. Reports

-   Packing Status Report
-   Carton Register
-   Packing List
-   Carton Traceability
-   Packing Efficiency
-   Carton Weight Summary

# 9. Notifications

-   Packing order ready
-   Carton verification pending
-   Packing list generated
-   Carton closed
-   Ready for shipment

# 10. Acceptance Criteria

-   Packing is fully traceable.
-   Carton barcode/QR uniquely identifies each carton.
-   Packing lists match carton contents.
-   Only verified cartons move to shipment.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
