# BQR-002: Barcode Standards Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   BQR-002
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise barcode standards, encoding rules and print quality
requirements.

ERP-এর জন্য Barcode Standard, Encoding Rule এবং Print Quality Requirement
নির্ধারণ করা।

# 2. Supported Barcode Standards

-   Code 128 (Primary Standard)
-   GS1-128 (Logistics & Shipment)
-   EAN-13 (Retail, where applicable)
-   Code 39 (Legacy integration only)

# 3. Barcode Usage

  Business Object   Barcode Type
  ----------------- --------------
  Raw Material      Code 128
  Fabric Roll       Code 128
  Bundle            Code 128
  Finished Goods    Code 128
  Carton            GS1-128
  Shipment          GS1-128

# 4. Encoding Rules

-   Unique identifier for every barcode
-   Uppercase alphanumeric values
-   No spaces
-   Fixed business prefixes where applicable
-   Human-readable text below barcode

Example: RM-2026-000001 BDL-2026-001245 CTN-2026-000087

# 5. Barcode Dimensions

-   Minimum height: 25 mm
-   Quiet zone required
-   High contrast (black on white)
-   Maintain aspect ratio during printing

# 6. Print Quality

-   Minimum 300 DPI
-   Thermal transfer recommended
-   Smudge-resistant labels
-   Print verification before use

# 7. Scanner Compatibility

-   USB barcode scanners
-   Bluetooth scanners
-   Industrial PDA scanners
-   Flutter mobile scanner
-   Camera-based scanning

# 8. Validation Rules

-   Barcode must be unique
-   Barcode must exist in ERP
-   Duplicate scans prevented where required
-   Invalid format rejected
-   Scan event logged

# 9. Best Practices

-   Print labels after successful transaction
-   Replace damaged labels immediately
-   Avoid duplicate printing
-   Test new label templates before production

# 10. Acceptance Criteria

-   Standard barcode formats are used.
-   Labels scan successfully.
-   Barcode values remain unique.
-   Print quality meets operational requirements.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
