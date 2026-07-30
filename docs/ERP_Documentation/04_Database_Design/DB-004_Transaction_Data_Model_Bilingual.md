# DB-004: Transaction Data Model

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DB-004
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the ERP transaction data model, transactional tables,
relationships and integrity rules.

ERP-এর Transaction Data Structure, Transaction Table, Relationship এবং
Data Integrity নির্ধারণ করা।

# 2. Transaction Domains

-   Sales
-   Procurement
-   Inventory
-   Production
-   Quality
-   Packing
-   Shipment
-   HR Transactions
-   Maintenance

# 3. Core Transaction Tables

  Table                  Primary Key
  ---------------------- ---------------------
  trx_sales_order        sales_order_id
  trx_purchase_order     purchase_order_id
  trx_grn                grn_id
  trx_inventory          inventory_txn_id
  trx_production_order   production_order_id
  trx_bundle             bundle_id
  trx_quality            quality_id
  trx_packing            packing_id
  trx_shipment           shipment_id

# 4. Header & Detail Pattern

-   Sales Order Header → Sales Order Detail
-   Purchase Order Header → Purchase Order Detail
-   GRN Header → GRN Detail
-   Production Header → Bundle Detail
-   Packing Header → Carton Detail
-   Shipment Header → Shipment Detail

# 5. Common Transaction Columns

-   transaction_id
-   document_no
-   document_date
-   company_id
-   factory_id
-   status
-   approved_by
-   approved_at
-   created_by
-   created_at
-   updated_by
-   updated_at

# 6. Relationships

Buyer → Sales Order Sales Order → Production Order Production Order →
Bundle Bundle → Quality Bundle → Packing Packing → Shipment Supplier →
Purchase Order → GRN → Inventory

# 7. Validation Rules

-   Master data must exist.
-   Document number must be unique.
-   Approved transactions become read-only.
-   Detail records require a valid header.
-   All foreign keys are mandatory where applicable.

# 8. Integrity Rules

-   ACID-compliant transactions
-   Referential integrity enforced
-   No orphan detail records
-   Audit logging for all changes
-   Soft delete for approved policy only

# 9. Naming Standards

Prefix: trx\_ Primary Key:
```{=html}
<table>
```
\_id Foreign Key: `<parent_table>`{=html}\_id

# 10. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
