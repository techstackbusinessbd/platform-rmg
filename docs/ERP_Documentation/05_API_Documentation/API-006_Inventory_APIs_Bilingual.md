# API-006: Inventory APIs Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   API-006
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define REST APIs for inventory management including goods receipt,
material issue, stock transfer and inventory control.

ERP-এর Inventory Management-এর জন্য REST API Specification নির্ধারণ করা।

# 2. Scope

-   Goods Receipt API
-   Material Issue API
-   Material Return API
-   Stock Transfer API
-   Stock Adjustment API
-   Warehouse Stock API
-   Barcode / QR Scan API
-   Inventory Inquiry API

# 3. Endpoints

  Method   Endpoint                         Purpose
  -------- -------------------------------- ------------------------
  POST     /api/v1/inventory/grn            Create Goods Receipt
  POST     /api/v1/inventory/issues         Issue Material
  POST     /api/v1/inventory/returns        Material Return
  POST     /api/v1/inventory/transfers      Stock Transfer
  POST     /api/v1/inventory/adjustments    Stock Adjustment
  GET      /api/v1/inventory/stock          Current Stock
  POST     /api/v1/inventory/barcode-scan   Barcode/QR Scan
  GET      /api/v1/inventory/movements      Stock Movement History

# 4. Example Request

``` json
{
  "warehouse_id": 1,
  "item_id": 501,
  "quantity": 250,
  "uom": "PCS"
}
```

# 5. Example Success Response

``` json
{
  "success": true,
  "message": "Inventory transaction completed",
  "data": {
    "transaction_id": 10001
  }
}
```

# 6. Validation Rules

-   Item master must exist.
-   Warehouse must exist.
-   Quantity must be greater than zero.
-   Negative stock is not allowed unless explicitly authorized.
-   Barcode/QR must be valid and unique where applicable.

# 7. Error Codes

-   VALIDATION_ERROR
-   ITEM_NOT_FOUND
-   WAREHOUSE_NOT_FOUND
-   INSUFFICIENT_STOCK
-   INVALID_BARCODE
-   ACCESS_DENIED

# 8. Security

-   JWT Authentication
-   RBAC Authorization
-   Audit logging for all inventory transactions

# 9. Acceptance Criteria

-   Inventory APIs follow REST standards.
-   Stock updates are accurate and real-time.
-   Validation rules are enforced.
-   Inventory movements are fully audit logged.

# 10. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
