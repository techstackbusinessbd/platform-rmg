# DB-003: Master Data Model

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DB-003
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the ERP master data model, master tables, relationships and
governance standards.

ERP-এর Master Data Structure, Master Table, Relationship এবং Data
Governance নির্ধারণ করা।

# 2. Master Data Domains

-   Company
-   Factory
-   Unit
-   Department
-   Section
-   Warehouse
-   Buyer
-   Supplier
-   Employee
-   User
-   Role
-   Item
-   Item Category
-   Style
-   Color
-   Size
-   UOM
-   Currency
-   Country

# 3. Core Master Tables

  Table            Primary Key
  ---------------- ---------------
  mst_company      company_id
  mst_factory      factory_id
  mst_unit         unit_id
  mst_department   department_id
  mst_warehouse    warehouse_id
  mst_buyer        buyer_id
  mst_supplier     supplier_id
  mst_employee     employee_id
  mst_item         item_id
  mst_style        style_id

# 4. Common Columns

-   id
-   code
-   name
-   status
-   company_id
-   created_at
-   updated_at
-   created_by
-   updated_by

# 5. Relationships

Company → Factory → Unit Company → Warehouse Buyer → Style Style → Item
Department → Employee Role → User

# 6. Governance Rules

-   Unique business codes
-   Soft delete where applicable
-   Version-controlled reference data
-   Audit logging for master changes

# 7. Validation Rules

-   Code must be unique.
-   Name is mandatory.
-   Inactive master cannot be used in new transactions.
-   Parent entity must exist.

# 8. Naming Standards

Prefix: mst\_ Primary Key:
```{=html}
<table>
```
\_id Foreign Key: `<parent>`{=html}\_id

# 9. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
