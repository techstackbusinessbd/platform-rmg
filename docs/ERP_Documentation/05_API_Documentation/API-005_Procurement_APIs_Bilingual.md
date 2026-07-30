# API-005: Procurement APIs Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   API-005
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define REST APIs for procurement operations from purchase requisition to
goods receipt.

ERP-এর Procurement Process-এর জন্য REST API Specification নির্ধারণ করা।

# 2. Scope

-   Purchase Requisition (PR)
-   Request for Quotation (RFQ)
-   Supplier Quotation
-   Comparative Statement (CS)
-   Purchase Order (PO)
-   Goods Receipt Note (GRN)
-   Supplier Performance

# 3. Endpoints

  Method   Endpoint                             Purpose
  -------- ------------------------------------ ---------------------------
  POST     /api/v1/purchase-requisitions        Create PR
  GET      /api/v1/purchase-requisitions        List PR
  POST     /api/v1/rfqs                         Create RFQ
  POST     /api/v1/supplier-quotations          Submit Supplier Quotation
  POST     /api/v1/comparative-statements       Create CS
  POST     /api/v1/purchase-orders              Create PO
  POST     /api/v1/grns                         Create GRN
  GET      /api/v1/suppliers/{id}/performance   Supplier Performance

# 4. Example Request

``` json
{
  "supplier_id": 201,
  "item_id": 501,
  "quantity": 1000
}
```

# 5. Example Success Response

``` json
{
  "success": true,
  "message": "Purchase Order created successfully",
  "data": {
    "purchase_order_id": 7001
  }
}
```

# 6. Validation Rules

-   Approved PR is required before RFQ.
-   Approved supplier is required before PO.
-   Item master must exist.
-   Quantity must be greater than zero.
-   GRN quantity cannot exceed PO tolerance.

# 7. Error Codes

-   VALIDATION_ERROR
-   PR_NOT_APPROVED
-   SUPPLIER_NOT_FOUND
-   PO_NOT_FOUND
-   ACCESS_DENIED

# 8. Security

-   JWT Authentication
-   RBAC Authorization
-   Audit logging for create/update/approve operations

# 9. Acceptance Criteria

-   Procurement workflow is enforced.
-   APIs return standard responses.
-   Validation rules are applied.
-   Transactions are audit logged.

# 10. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
