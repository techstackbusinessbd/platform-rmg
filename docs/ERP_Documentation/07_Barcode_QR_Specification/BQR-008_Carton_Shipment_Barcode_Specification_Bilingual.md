# BQR-008: Carton & Shipment Barcode Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   BQR-008
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise barcode standards for carton, pallet and shipment
identification to ensure end-to-end logistics traceability.

ERP-এর Carton, Pallet এবং Shipment-এর জন্য Barcode Specification নির্ধারণ
করা।

# 2. Scope

-   Carton
-   Master Carton
-   Pallet
-   Shipment
-   Container (Optional)
-   Delivery Verification

# 3. Carton Barcode Structure

Format:

CTN-COMPANY-FACTORY-YEAR-SEQUENCE

Example:

CTN-RMG01-F01-2026-000245

Each carton shall include: - Carton ID - PO Number - Style - Color -
Size - Quantity - Destination

# 4. Shipment Barcode Structure

Format:

SHP-COMPANY-FACTORY-YEAR-SEQUENCE

Example:

SHP-RMG01-F01-2026-000031

Fields: - Shipment ID - Buyer - Destination - Container No. - Dispatch
Date - Carrier

# 5. Pallet Barcode

Format:

PLT-COMPANY-FACTORY-YEAR-SEQUENCE

Used to group multiple cartons for warehouse movement and shipment.

# 6. Label Specification

-   Company Logo
-   Barcode / QR Code
-   Human-readable ID
-   Buyer
-   Destination
-   Carton/Pallet Count
-   Gross & Net Weight
-   Dispatch Date

# 7. Packing & Shipment Workflow

Packing Complete → Carton Label Print → Carton Scan → Pallet Assignment
→ Shipment Assignment → Dispatch Scan → Delivery Confirmation

# 8. Traceability Rules

-   Carton linked to bundle(s)
-   Pallet linked to cartons
-   Shipment linked to pallets/cartons
-   Full traceability from raw material to customer delivery

# 9. Validation Rules

-   Unique carton ID
-   Valid shipment ID
-   Prevent duplicate loading
-   Verify destination before dispatch
-   Record every scan event

# 10. Security

-   Server-generated identifiers
-   Role-based shipment authorization
-   Audit log for loading/unloading
-   HTTPS-secured API communication

# 11. Acceptance Criteria

-   Every carton and shipment has a unique identifier.
-   Loading workflow is fully traceable.
-   Duplicate shipment scans are prevented.
-   End-to-end logistics traceability is maintained.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
