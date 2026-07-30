# BQR-003: QR Code Standards & Data Structure

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   BQR-003
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise QR Code standards, payload structure, encoding rules
and scanning requirements.

ERP-এর জন্য QR Code Standard, Data Structure, Encoding Rule এবং Scanning
Requirement নির্ধারণ করা।

# 2. QR Code Standard

-   ISO/IEC 18004 compliant
-   Dynamic QR (preferred)
-   Static QR (limited use)
-   UTF-8 encoding
-   High error tolerance where required

# 3. QR Code Usage

  Business Object   QR Usage
  ----------------- -------------------------
  Raw Material      Material Identification
  Fabric Roll       Roll Tracking
  Bundle            Production Tracking
  Finished Goods    Product Traceability
  Carton            Packing Verification
  Shipment          Shipment Tracking
  Asset             Asset Identification

# 4. Payload Structure

Recommended fields:

-   Object Type
-   Unique ID
-   Company Code
-   Factory Code
-   Timestamp
-   Version

Example:

TYPE=BUNDLE; ID=BDL-2026-000125; COMP=RMG01; FAC=F01; VER=1

# 5. Static vs Dynamic QR

Static: - Permanent data - No server lookup required

Dynamic: - References ERP record - Supports real-time updates -
Preferred for business transactions

# 6. Error Correction

-   L (7%)
-   M (15%)
-   Q (25%)
-   H (30%)

Recommended: - Q or H for factory operations.

# 7. QR Design Guidelines

-   Minimum size: 25 x 25 mm
-   High contrast
-   White quiet zone
-   No distortion
-   Human-readable ID below QR

# 8. Mobile Scanning

Supported devices:

-   Flutter Mobile App
-   Android PDA
-   Camera Scanner
-   Industrial Scanner

Workflow:

Scan → REST API → Laravel → PostgreSQL → Response

# 9. Validation Rules

-   QR must be unique
-   Payload format must be valid
-   Unknown QR rejected
-   Duplicate scan handled by business rules
-   Scan history recorded

# 10. Security

-   Secure API communication
-   Role-based scan permissions
-   Signed payload where required
-   Audit logging
-   Tamper detection for critical labels

# 11. Acceptance Criteria

-   QR codes comply with ISO standard.
-   Payload follows approved structure.
-   Mobile and scanner devices read successfully.
-   ERP validates and records every scan.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
