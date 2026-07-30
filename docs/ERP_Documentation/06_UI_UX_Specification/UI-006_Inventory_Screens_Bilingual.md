# UI-006: Inventory Screens

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   UI-006
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define UI/UX specifications for Inventory Management screens covering
stock movement, warehouse operations and barcode scanning.

ERP-এর Inventory Management Screen-এর UI/UX Specification নির্ধারণ করা।

# 2. Covered Screens

-   Goods Receipt (GRN)
-   Material Issue
-   Material Return
-   Stock Transfer
-   Stock Adjustment
-   Warehouse Stock
-   Barcode / QR Scan
-   Inventory Movement History

# 3. List Screens

Features: - Global Search - Advanced Filter - Sort - Pagination - Export
(Excel/PDF/CSV) - Status Badge - Quick Actions

# 4. Entry Forms

Common Fields: - Warehouse * - Item * - Batch/Lot - Quantity \* - UOM -
Reference No. - Transaction Date - Remarks

Buttons: - Save - Submit - Approve - Print - Cancel

# 5. Workflow Actions

GRN → Warehouse Stock → Material Issue → Production → Material Return →
Stock Adjustment → Stock Transfer

# 6. Detail View

-   Transaction Header
-   Item Details
-   Stock Balance
-   Barcode / QR Information
-   Approval History
-   Audit Information

# 7. Validation

-   Mandatory fields (\*)
-   Warehouse must exist
-   Item must exist
-   Quantity \> 0
-   Insufficient stock warning
-   Duplicate barcode validation
-   Inline error messages
-   Success/Error toast notifications

# 8. UX Guidelines

-   Fast barcode scanning
-   Minimal data entry
-   Keyboard shortcuts
-   Responsive tables
-   Confirmation before stock adjustment

# 9. Responsive Behaviour

-   Desktop
-   Tablet
-   Mobile

# 10. Acceptance Criteria

-   Inventory workflow is intuitive.
-   Stock balances update correctly.
-   Validation is immediate.
-   Responsive across supported devices.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
