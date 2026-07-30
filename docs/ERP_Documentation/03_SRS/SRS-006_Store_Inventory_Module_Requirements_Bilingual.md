# SRS-006: Store & Inventory Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-006
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Store & Inventory Module
covering receiving, storage, issue, transfer and inventory control.

ERP-এর Store & Inventory Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Goods Receipt Note (GRN)
-   Material Issue
-   Material Return
-   Stock Transfer
-   Warehouse Management
-   Batch / Lot Management
-   Barcode & QR Support
-   Stock Adjustment
-   Stock Inquiry

# 3. User Roles

-   Store Officer
-   Warehouse Supervisor
-   Inventory Controller
-   Department Head
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Goods Receipt Note (GRN)

Receive materials against approved Purchase Orders and generate GRN.

## FR-002 Material Issue

Issue materials against approved requisitions.

## FR-003 Material Return

Record unused or rejected materials returned to store.

## FR-004 Stock Transfer

Transfer stock between warehouses, factories or units.

## FR-005 Warehouse Management

Maintain warehouse, rack, bin and location information.

## FR-006 Batch / Lot Management

Track inventory by batch or lot where applicable.

## FR-007 Barcode / QR Management

Support barcode/QR scanning for receiving, issue and transfer.

## FR-008 Stock Adjustment

Record approved stock adjustments with reasons.

## FR-009 Inventory Inquiry

Provide real-time stock balance and movement history.

# 5. Validation Rules

-   GRN requires an approved PO.
-   Material issue requires approved requisition.
-   Negative stock is not allowed unless authorized.
-   Every stock movement shall update inventory immediately.
-   Batch/Lot information is mandatory where configured.

# 6. Workflow

Purchase Order → GRN → Warehouse Storage → Material Issue → Production →
Material Return → Stock Transfer → Stock Adjustment

# 7. Screens

-   GRN Entry
-   Material Issue
-   Material Return
-   Stock Transfer
-   Warehouse Master
-   Stock Adjustment
-   Inventory Inquiry

# 8. Reports

-   Stock Ledger
-   Stock Balance
-   GRN Register
-   Material Issue Register
-   Stock Transfer Report
-   Slow/Non-moving Stock
-   Inventory Valuation

# 9. Notifications

-   Low Stock Alert
-   Overstock Alert
-   Pending GRN
-   Pending Material Issue
-   Stock Adjustment Approval

# 10. Acceptance Criteria

-   Inventory updates correctly after every transaction.
-   Barcode/QR transactions are traceable.
-   Reports match approved inventory transactions.
-   Warehouse transfers maintain stock integrity.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
