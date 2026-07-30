# SRS-004: Commercial Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-004
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Commercial Module covering
PI, LC, Import, Export and shipping documentation.

ERP-এর Commercial Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Proforma Invoice (PI)
-   Letter of Credit (LC)
-   Import Document Management
-   Export Documentation
-   Shipping Documentation
-   Bank Information
-   Commercial Compliance

# 3. User Roles

-   Commercial Executive
-   Commercial Manager
-   Merchandiser
-   Finance Representative
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Proforma Invoice

Create, revise and approve PI linked with buyer orders.

## FR-002 LC Management

Maintain LC details including amendments and expiry.

## FR-003 Import Documents

Record Invoice, Packing List, BL/AWB and customs documents.

## FR-004 Export Documents

Generate export invoice, packing list and shipping documents.

## FR-005 Shipment Coordination

Track booking, container, vessel and dispatch information.

## FR-006 Bank Information

Maintain bank references related to LC and export proceeds.

## FR-007 Commercial Status

Provide real-time status of import/export documentation.

# 5. Validation Rules

-   PI must reference an approved buyer order.
-   LC number must be unique.
-   Shipment cannot be finalized without mandatory export documents.
-   Mandatory commercial fields cannot be blank.

# 6. Workflow

Buyer Order → PI → LC → Import Documents → Production → Export Documents
→ Shipment → Bank Submission

# 7. Screens

-   PI Entry
-   LC Register
-   Import Document Register
-   Export Document Register
-   Shipment Coordination
-   Commercial Dashboard

# 8. Reports

-   PI Status Report
-   LC Register
-   LC Expiry Report
-   Import Document Status
-   Export Documentation Status
-   Shipment Summary

# 9. Notifications

-   PI approval pending
-   LC expiry reminder
-   Missing commercial documents
-   Shipment readiness alert

# 10. Acceptance Criteria

-   Commercial workflow supports end-to-end processing.
-   LC and PI are traceable.
-   Export documents are complete before shipment.
-   Reports display approved commercial transactions.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
