# UI-007: Production Screens

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   UI-007
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define UI/UX specifications for Production Management screens from
planning to finishing and WIP tracking.

ERP-এর Production Management Screen-এর UI/UX Specification নির্ধারণ করা।

# 2. Covered Screens

-   Production Order
-   Production Planning
-   Cutting
-   Bundle Management
-   Sewing
-   Finishing
-   WIP Tracking
-   Production Dashboard
-   Barcode / QR Scan

# 3. List Screens

Features: - Global Search - Advanced Filter - Sort - Pagination - Export
(Excel/PDF/CSV) - Status Badge - Quick Actions

# 4. Entry Forms

Common Fields: - Production Order * - Style * - Line * - Operation * -
Bundle * - Quantity * - Operator - Shift - Remarks

Buttons: - Save - Submit - Approve - Print - Cancel

# 5. Workflow

Production Plan → Cutting → Bundle → Sewing → Finishing → Quality →
Packing

# 6. Detail View

-   Header Information
-   Bundle Status
-   WIP Summary
-   Production Timeline
-   Approval History
-   Audit Information

# 7. Validation

-   Mandatory fields (\*)
-   Valid production order
-   Valid bundle barcode
-   Quantity \> 0
-   Production cannot exceed plan
-   Inline validation
-   Toast notifications

# 8. UX Guidelines

-   Touch-friendly barcode scan
-   Real-time WIP updates
-   Sticky action buttons
-   Keyboard shortcuts
-   Responsive tables

# 9. Responsive Behaviour

-   Desktop
-   Tablet
-   Mobile

# 10. Acceptance Criteria

-   Production flow is intuitive.
-   WIP updates in real time.
-   Validation feedback is immediate.
-   Responsive across supported devices.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
