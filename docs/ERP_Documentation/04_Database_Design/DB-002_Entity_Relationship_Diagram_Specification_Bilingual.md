# DB-002: Entity Relationship Diagram (ERD) Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DB-002
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the high-level Entity Relationship Model (ERM) and major
relationships between master and transaction entities.

ERP-এর Master ও Transaction Table-এর মধ্যে সম্পর্ক (Relationship) নির্ধারণ
করা।

# 2. Core Master Entities

-   Company
-   Factory
-   Unit
-   Department
-   Warehouse
-   Buyer
-   Supplier
-   Customer
-   Employee
-   User
-   Role
-   Item
-   Style
-   Color
-   Size
-   UOM

# 3. Core Transaction Entities

-   Sales Order
-   Purchase Requisition
-   Purchase Order
-   Goods Receipt
-   Inventory Transaction
-   Production Order
-   Bundle
-   Quality Inspection
-   Packing
-   Shipment

# 4. High-Level Relationships

Company (1) ────\< Factory (N) Factory (1) ────\< Unit (N) Buyer (1)
────\< Sales Order (N) Sales Order (1) ────\< Production Order (N)
Production Order (1) ────\< Bundle (N) Bundle (1) ────\< Quality
Inspection (N) Bundle (1) ────\< Packing (N) Packing (N) ────\< Shipment
(1)

Supplier (1) ────\< Purchase Order (N) Purchase Order (1) ────\< Goods
Receipt (N) Warehouse (1) ────\< Inventory Transaction (N)

# 5. Traceability Chain

Buyer → Sales Order → Production Order → Fabric Roll → Bundle → Sewing →
Finishing → Quality → Packing → Shipment

# 6. Relationship Rules

-   Every child record references one valid parent.
-   Foreign keys enforce referential integrity.
-   Cascading delete is restricted for transactional tables.
-   Historical records remain preserved.

# 7. Primary Keys

-   company_id
-   factory_id
-   buyer_id
-   supplier_id
-   employee_id
-   item_id
-   sales_order_id
-   production_order_id
-   bundle_id
-   shipment_id

# 8. Foreign Keys

-   company_id
-   factory_id
-   buyer_id
-   supplier_id
-   warehouse_id
-   item_id
-   production_order_id
-   bundle_id

# 9. Design Principles

-   Third Normal Form (3NF)
-   No duplicate business entities
-   Audit-ready relationships
-   Scalable for Multi-Company

# 10. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
