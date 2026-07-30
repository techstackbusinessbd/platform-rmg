# DB-005: Data Dictionary

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DB-005
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define standard data definitions, column conventions, metadata and
validation standards for all ERP database tables.

ERP Database-এর সকল Table ও Column-এর জন্য Standard Data Dictionary এবং
Metadata Standard নির্ধারণ করা।

# 2. Standard Data Types

  Data Type       Usage
  --------------- --------------------
  BIGINT          Primary Keys
  INT             Numeric References
  VARCHAR(n)      Codes & Text
  TEXT            Long Description
  DATE            Business Date
  DATETIME        Audit Timestamp
  DECIMAL(18,4)   Quantity / Amount
  BOOLEAN         Yes/No Flag

# 3. Common Audit Fields

-   created_at
-   created_by
-   updated_at
-   updated_by
-   approved_at
-   approved_by
-   is_active
-   is_deleted

# 4. Standard Column Definitions

  Column        Description
  ------------- ----------------------
  code          Unique business code
  name          Business name
  description   Additional details
  status        Active/Inactive
  remarks       Free text notes

# 5. Required Metadata

-   Table Name
-   Column Name
-   Data Type
-   Length
-   Nullable
-   Default Value
-   Primary Key
-   Foreign Key
-   Unique Constraint
-   Business Rule

# 6. Sample Data Dictionary

  Table             Column        Type           Rule
  ----------------- ------------- -------------- -------------
  mst_buyer         buyer_code    VARCHAR(50)    Unique
  mst_item          item_name     VARCHAR(200)   Mandatory
  trx_sales_order   document_no   VARCHAR(50)    Unique
  trx_bundle        bundle_id     BIGINT         Primary Key

# 7. Validation Rules

-   Mandatory fields cannot be NULL.
-   Codes shall be unique where defined.
-   Foreign keys shall reference valid parent records.
-   Date fields shall contain valid business dates.

# 8. Naming Standards

-   Tables: mst\_, trx\_, aud\_, rpt\_
-   PK:
    ```{=html}
    <table>
    ```
    \_id
-   FK: `<parent>`{=html}\_id
-   Audit: created_at, updated_at

# 9. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
