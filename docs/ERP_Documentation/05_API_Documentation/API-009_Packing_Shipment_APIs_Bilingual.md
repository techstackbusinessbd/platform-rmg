# API-009: Packing & Shipment APIs Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   API-009
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define REST APIs for packing, carton management, shipment planning,
dispatch and delivery confirmation.

ERP-এর Packing ও Shipment Management-এর জন্য REST API Specification
নির্ধারণ করা।

# 2. Scope

-   Packing Order API
-   Carton Management API
-   Barcode / QR Packing API
-   Packing List API
-   Shipment Planning API
-   Dispatch API
-   Delivery Confirmation API
-   Shipment Tracking API

# 3. Endpoints

  Method   Endpoint                          Purpose
  -------- --------------------------------- ------------------------
  POST     /api/v1/packing/orders            Create Packing Order
  POST     /api/v1/packing/cartons           Create Carton
  POST     /api/v1/packing/scan              Scan Carton Barcode/QR
  GET      /api/v1/packing/lists/{id}        Packing List
  POST     /api/v1/shipments                 Create Shipment
  POST     /api/v1/shipments/{id}/dispatch   Dispatch Shipment
  POST     /api/v1/shipments/{id}/delivery   Confirm Delivery
  GET      /api/v1/shipments/{id}/tracking   Shipment Tracking

# 4. Example Request

``` json
{
  "packing_order_id": 3001,
  "carton_no": "CTN-0001",
  "shipment_id": 9001
}
```

# 5. Example Success Response

``` json
{
  "success": true,
  "message": "Shipment updated successfully",
  "data": {
    "shipment_id": 9001
  }
}
```

# 6. Validation Rules

-   Packing order must be approved.
-   Carton barcode/QR must be unique.
-   Shipment cannot be dispatched without verified packing.
-   Delivery confirmation requires dispatched shipment.
-   Tracking events shall be recorded chronologically.

# 7. Error Codes

-   VALIDATION_ERROR
-   PACKING_ORDER_NOT_FOUND
-   INVALID_CARTON
-   SHIPMENT_NOT_FOUND
-   DISPATCH_REQUIRED
-   ACCESS_DENIED

# 8. Security

-   JWT Authentication
-   RBAC Authorization
-   Audit logging for packing and shipment transactions

# 9. Acceptance Criteria

-   Packing and shipment APIs follow REST standards.
-   Carton traceability is maintained.
-   Shipment lifecycle is fully trackable.
-   All events are audit logged.

# 10. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
