# SRS-005: Procurement Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-005
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Procurement Module
covering requisition, supplier selection, purchasing and order
management.

ERP-এর Procurement Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Purchase Requisition (PR)
-   Request for Quotation (RFQ)
-   Supplier Quotation
-   Comparative Statement (CS)
-   Supplier Approval
-   Purchase Order (PO)
-   Purchase Tracking

# 3. User Roles

-   Store Officer
-   Procurement Executive
-   Procurement Manager
-   Department Head
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Purchase Requisition

Create, edit, submit and approve purchase requisitions.

## FR-002 RFQ Management

Issue RFQs to approved suppliers and record responses.

## FR-003 Supplier Quotation

Capture supplier quotations with price, lead time and terms.

## FR-004 Comparative Statement

Generate comparative statements for quotation evaluation.

## FR-005 Supplier Selection

Approve supplier based on evaluation and business rules.

## FR-006 Purchase Order

Generate and approve purchase orders linked to approved PR/CS.

## FR-007 Purchase Tracking

Track PO status from issuance to receipt and closure.

# 5. Validation Rules

-   PR approval is required before RFQ.
-   Supplier must be approved before PO creation.
-   PO number must be unique.
-   Mandatory fields cannot be blank.
-   Closed PO cannot be modified without authorization.

# 6. Workflow

Purchase Requisition → Approval → RFQ → Supplier Quotation → Comparative
Statement → Supplier Approval → Purchase Order → Goods Receipt → PO
Closure

# 7. Screens

-   Purchase Requisition
-   RFQ Entry
-   Supplier Quotation
-   Comparative Statement
-   Purchase Order
-   Purchase Tracking Dashboard

# 8. Reports

-   Pending PR
-   RFQ Status
-   Quotation Comparison
-   Purchase Order Register
-   Supplier Performance
-   Open Purchase Orders

# 9. Notifications

-   PR approval pending
-   RFQ response due
-   PO approval pending
-   Late delivery alert
-   PO closure reminder

# 10. Acceptance Criteria

-   Procurement workflow is completed end-to-end.
-   Approved suppliers only can receive POs.
-   Purchase reports reflect approved transactions.
-   PO lifecycle is fully traceable.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
