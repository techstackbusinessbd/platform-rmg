# SRS-002: Merchandising Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-002
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Merchandising Module
covering buyer inquiry through order confirmation.

ERP-এর Merchandising Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Buyer Management
-   Inquiry Management
-   Costing
-   Quotation
-   Sample Tracking
-   Order Confirmation
-   TNA Overview

# 3. User Roles

-   Merchandiser
-   Senior Merchandiser
-   Commercial Manager
-   Management
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Buyer Management

Create, edit, search and deactivate buyer profiles.

## FR-002 Inquiry Management

Record buyer inquiries with style, quantity and delivery requirements.

## FR-003 Costing

Prepare FOB costing using BOM, CM, fabric and trim costs.

## FR-004 Quotation

Generate and submit quotations.

## FR-005 Sample Tracking

Track development, fit, size set and PP samples.

## FR-006 Order Confirmation

Convert approved quotation into confirmed sales order.

## FR-007 TNA Summary

Display milestone progress linked to confirmed orders.

# 5. Validation Rules

-   Buyer must exist before inquiry.
-   Style code must be unique.
-   Mandatory fields cannot be blank.
-   Order cannot be confirmed without approved costing.

# 6. Workflow

Buyer → Inquiry → Costing → Quotation → Sample → Order Confirmation →
TNA

# 7. Screens

-   Buyer Master
-   Inquiry Entry
-   Costing Sheet
-   Quotation
-   Sample Tracker
-   Sales Order
-   TNA Dashboard

# 8. Reports

-   Buyer List
-   Inquiry Status
-   Costing Summary
-   Pending Samples
-   Confirmed Orders
-   TNA Status

# 9. Notifications

-   New inquiry
-   Costing approval
-   Sample due
-   Order confirmation

# 10. Acceptance Criteria

-   End-to-end merchandising workflow functions correctly.
-   Costing approval is enforced.
-   Reports reflect approved transactions.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
