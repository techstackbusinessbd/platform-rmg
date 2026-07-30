# API-008: Quality Management APIs Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   API-008
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define REST APIs for quality management covering inspections, defects,
AQL, CAPA and quality analytics.

ERP-এর Quality Management-এর জন্য REST API Specification নির্ধারণ করা।

# 2. Scope

-   Inline Inspection API
-   End-line Inspection API
-   Final Inspection API
-   AQL Inspection API
-   Defect Management API
-   CAPA API
-   Quality Dashboard API

# 3. Endpoints

  Method   Endpoint                    Purpose
  -------- --------------------------- ----------------------------
  POST     /api/v1/quality/inline      Record Inline Inspection
  POST     /api/v1/quality/endline     Record End-line Inspection
  POST     /api/v1/quality/final       Record Final Inspection
  POST     /api/v1/quality/aql         Record AQL Inspection
  POST     /api/v1/quality/defects     Record Defect
  POST     /api/v1/quality/capa        Create CAPA
  GET      /api/v1/quality/dashboard   Quality Dashboard

# 4. Example Request

``` json
{
  "bundle_id":5001,
  "inspection_type":"INLINE",
  "defect_code":"DF001",
  "quantity":5
}
```

# 5. Example Success Response

``` json
{
  "success":true,
  "message":"Inspection recorded successfully",
  "data":{"inspection_id":8001}
}
```

# 6. Validation Rules

-   Bundle must exist.
-   Inspection type must be valid.
-   Defect code must exist.
-   AQL sampling shall follow configured plans.
-   CAPA requires responsible owner and due date.

# 7. Error Codes

-   VALIDATION_ERROR
-   INVALID_BUNDLE
-   DEFECT_CODE_NOT_FOUND
-   AQL_PLAN_NOT_FOUND
-   ACCESS_DENIED

# 8. Security

-   JWT Authentication
-   RBAC Authorization
-   Audit logging for all quality transactions

# 9. Acceptance Criteria

-   Inspection records are traceable.
-   Defect and CAPA workflows are enforced.
-   Standard responses are returned.
-   Quality events are audit logged.

# 10. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
