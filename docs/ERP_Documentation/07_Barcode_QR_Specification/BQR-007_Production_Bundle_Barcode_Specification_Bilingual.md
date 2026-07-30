# BQR-007: Production & Bundle Barcode Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   BQR-007
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define barcode standards and traceability rules for production orders,
bundles and work-in-progress (WIP).

ERP-এর Production, Bundle এবং WIP Tracking-এর জন্য Barcode Specification
নির্ধারণ করা।

# 2. Scope

-   Production Order
-   Cutting
-   Bundle Creation
-   Sewing
-   Finishing
-   WIP
-   Rework
-   Reject

# 3. Production Order Barcode

Format: PO-COMPANY-FACTORY-YEAR-SEQUENCE

Example: PO-RMG01-F01-2026-000125

# 4. Bundle Barcode

Format: BDL-COMPANY-FACTORY-YEAR-SEQUENCE

Each bundle must have: - Bundle ID - Production Order - Style - Color -
Size - Quantity - Cut Number

# 5. Cut Panel Barcode

Contains: - Bundle ID - Panel Type - Layer Number - Cut Number

# 6. Sewing Line Workflow

Cutting → Bundle Scan → Line Entry → Operation Scan → Output Scan → WIP
Update

# 7. WIP Tracking

Track: - Line - Operator - Operation - Start Time - End Time -
Quantity - Status

# 8. Rework & Reject

-   Separate barcode event
-   Rework reason
-   Reject reason
-   Approval record
-   Full audit trail

# 9. Validation Rules

-   Valid production order
-   Valid bundle
-   Duplicate scan prevention
-   Correct operation sequence
-   Quantity validation

# 10. Security

-   Server-generated IDs
-   Role-based scan permission
-   Immutable bundle ID
-   Audit logging

# 11. Acceptance Criteria

-   Every bundle has a unique barcode.
-   Production status updates after each scan.
-   WIP is traceable in real time.
-   Rework and reject activities are fully recorded.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
