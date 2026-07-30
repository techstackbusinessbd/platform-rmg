# API-004: Sales & Merchandising APIs Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   API-004
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define REST APIs for the Sales & Merchandising processes from buyer
inquiry to sales order and TNA tracking.

ERP-এর Sales ও Merchandising প্রসেসের জন্য REST API Specification নির্ধারণ
করা।

# 2. Scope

-   Buyer Inquiry API
-   Costing API
-   Quotation API
-   Sample API
-   Sales Order API
-   TNA API
-   Order Status API

# 3. Endpoints

  Method   Endpoint                     Purpose
  -------- ---------------------------- ----------------------
  POST     /api/v1/inquiries            Create Buyer Inquiry
  GET      /api/v1/inquiries            List Inquiries
  POST     /api/v1/costings             Create Costing
  POST     /api/v1/quotations           Create Quotation
  POST     /api/v1/samples              Create Sample
  POST     /api/v1/sales-orders         Create Sales Order
  GET      /api/v1/tna/{orderId}        View TNA
  GET      /api/v1/orders/{id}/status   Order Status

# 4. Example Request

``` json
{
  "buyer_id":101,
  "style_code":"STYLE-001",
  "order_qty":10000
}
```

# 5. Example Success Response

``` json
{
  "success":true,
  "message":"Sales order created successfully",
  "data":{"sales_order_id":5001}
}
```

# 6. Validation Rules

-   Buyer must exist.
-   Style must be approved.
-   Costing must be approved before quotation.
-   Quotation must be approved before sales order.
-   Order quantity must be greater than zero.

# 7. Error Codes

-   VALIDATION_ERROR
-   BUYER_NOT_FOUND
-   COSTING_NOT_APPROVED
-   DUPLICATE_ORDER
-   ACCESS_DENIED

# 8. Security

-   JWT Authentication
-   RBAC Authorization
-   Audit logging for all create/update actions

# 9. Acceptance Criteria

-   APIs follow REST standards.
-   Business workflow validation is enforced.
-   Standard response format is used.
-   All transactions are audit logged.

# 10. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
