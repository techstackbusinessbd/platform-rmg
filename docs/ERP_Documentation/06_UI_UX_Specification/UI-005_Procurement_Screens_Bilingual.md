# UI-005: Procurement Screens

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   UI-005
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define UI/UX specifications for Procurement screens covering PR, RFQ,
Supplier Quotation, Comparative Statement, Purchase Order and GRN.

ERP-এর Procurement Screen-এর UI/UX Specification নির্ধারণ করা।

# 2. Covered Screens

-   Purchase Requisition (PR)
-   Request for Quotation (RFQ)
-   Supplier Quotation
-   Comparative Statement (CS)
-   Purchase Order (PO)
-   Goods Receipt Note (GRN)
-   Supplier Performance

# 3. List Screens

Features: - Global Search - Advanced Filter - Sort - Pagination - Export
(Excel/PDF/CSV) - Status Badge - Quick Actions

# 4. Entry Forms

Common Fields: - Supplier - Item - Warehouse - Quantity - Unit Price -
Delivery Date - Status - Remarks

Buttons: - Save - Submit - Approve - Reject - Print - Cancel

# 5. Workflow Actions

PR → RFQ → Supplier Quotation → Comparative Statement → Purchase Order →
Goods Receipt → Inventory Update

# 6. Detail View

-   Header Information
-   Item Details
-   Approval History
-   Attachments
-   Audit Information
-   Related Documents

# 7. Validation

-   Mandatory fields (\*)
-   Approved PR required
-   Approved supplier required
-   Quantity validation
-   Date validation
-   Inline error messages
-   Success/Error toast notifications

# 8. UX Guidelines

-   Wizard-based procurement flow
-   Sticky action bar
-   Keyboard shortcuts
-   Responsive forms
-   Confirmation before approval

# 9. Responsive Behaviour

-   Desktop
-   Tablet
-   Mobile

# 10. Acceptance Criteria

-   Procurement workflow is intuitive.
-   Approval status is clearly visible.
-   Validation feedback is immediate.
-   Responsive across supported devices.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
