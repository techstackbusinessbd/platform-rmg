# API-007: Production APIs Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   API-007
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define REST APIs for production planning, execution, tracking and
manufacturing traceability.

ERP-এর Production Management-এর জন্য REST API Specification নির্ধারণ করা।

# 2. Scope

-   Production Order API
-   Production Planning API
-   Cutting API
-   Bundle API
-   Sewing API
-   Finishing API
-   Production Progress API
-   WIP Tracking API
-   Barcode / QR Production Scan API

# 3. Endpoints

  Method   Endpoint                       Purpose
  -------- ------------------------------ -------------------------
  POST     /api/v1/production/orders      Create Production Order
  POST     /api/v1/production/plans       Create Production Plan
  POST     /api/v1/production/cutting     Record Cutting
  POST     /api/v1/production/bundles     Generate Bundle
  POST     /api/v1/production/sewing      Record Sewing
  POST     /api/v1/production/finishing   Record Finishing
  GET      /api/v1/production/progress    Production Progress
  GET      /api/v1/production/wip         WIP Status
  POST     /api/v1/production/scan        Barcode / QR Scan

# 4. Example Request

``` json
{
  "production_order_id": 1001,
  "bundle_id": 5001,
  "operation": "SEWING",
  "quantity": 120
}
```

# 5. Example Success Response

``` json
{
  "success": true,
  "message": "Production transaction recorded successfully",
  "data": {
    "transaction_id": 9001
  }
}
```

# 6. Validation Rules

-   Production Order must exist and be approved.
-   Bundle must be valid.
-   Quantity must be greater than zero.
-   Production quantity cannot exceed planned quantity.
-   Barcode/QR must identify a valid bundle.

# 7. Error Codes

-   VALIDATION_ERROR
-   PRODUCTION_ORDER_NOT_FOUND
-   INVALID_BUNDLE
-   PLAN_EXCEEDED
-   INVALID_BARCODE
-   ACCESS_DENIED

# 8. Security

-   JWT Authentication
-   RBAC Authorization
-   Audit logging for production transactions

# 9. Acceptance Criteria

-   Production APIs follow REST standards.
-   Manufacturing traceability is maintained.
-   WIP updates occur in real time.
-   All production events are audit logged.

# 10. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
