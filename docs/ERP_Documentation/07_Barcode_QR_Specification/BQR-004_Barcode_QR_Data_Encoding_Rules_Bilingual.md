# BQR-004: Barcode & QR Data Encoding Rules

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   BQR-004
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise data encoding standards for Barcode and QR Code values
to ensure uniqueness, interoperability and traceability.

ERP-এর Barcode ও QR Code-এর জন্য Data Encoding Standard নির্ধারণ করা।

# 2. Encoding Principles

-   Globally unique business identifier
-   Human-readable format
-   Machine-readable format
-   Consistent naming across modules
-   Version controlled

# 3. Standard Identifier Format

PREFIX-COMPANY-FACTORY-YEAR-SEQUENCE

Examples:

RM-RMG01-F01-2026-000001

FAB-RMG01-F01-2026-000145

BDL-RMG01-F01-2026-001258

CTN-RMG01-F01-2026-000245

SHP-RMG01-F01-2026-000031

# 4. Prefix Standards

  Prefix   Business Object
  -------- -----------------
  RM       Raw Material
  ACC      Accessories
  FAB      Fabric Roll
  BDL      Bundle
  FG       Finished Goods
  CTN      Carton
  SHP      Shipment
  AST      Asset

# 5. Serialization Rules

-   Sequential numbering
-   Zero-padded numeric values
-   No identifier reuse
-   Immutable after creation

# 6. Batch & Lot Encoding

LOT-YYYYMMDD-####

Example:

LOT-20260725-0001

# 7. Date & Time Encoding

-   ISO 8601
-   UTC for integrations
-   Local time displayed in UI where required

Example:

2026-07-25T10:30:00Z

# 8. QR Payload Structure

TYPE=BUNDLE; ID=BDL-RMG01-F01-2026-001258; LOT=LOT-20260725-0001; VER=1

# 9. Validation Rules

-   Unique identifier required
-   Approved prefix required
-   Correct sequence length
-   Company and factory codes validated
-   Duplicate IDs rejected
-   Invalid payload rejected

# 10. Security

-   Generate IDs server-side
-   Prevent manual modification
-   Log all generation events
-   Validate before printing and scanning

# 11. Best Practices

-   Keep formats consistent
-   Avoid embedded business logic beyond identifiers
-   Reserve prefixes centrally
-   Document any future prefix additions

# 12. Acceptance Criteria

-   All barcode and QR values follow the approved encoding format.
-   Identifiers are unique and traceable.
-   Validation rules prevent invalid codes.
-   ERP successfully encodes and decodes all supported identifiers.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
