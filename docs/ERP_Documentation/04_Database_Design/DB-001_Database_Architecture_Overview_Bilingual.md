# DB-001: Database Architecture Overview

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DB-001
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the overall database architecture for the ERP system including
logical layers, database standards and high-level design principles.

ERP সিস্টেমের সামগ্রিক Database Architecture, Layer, Design Principle এবং
Standards নির্ধারণ করা।

# 2. Architecture Overview

The ERP database shall support:

-   Multi Company
-   Multi Factory
-   Multi Unit
-   Multi Warehouse
-   Multi User
-   End-to-End Production Traceability

# 3. Database Layers

## Master Data Layer

-   Company
-   Factory
-   Unit
-   Buyer
-   Supplier
-   Employee
-   Item
-   Style
-   Warehouse

## Transaction Layer

-   Sales Order
-   Purchase Order
-   Inventory
-   Production
-   Quality
-   Packing
-   Shipment

## Audit Layer

-   Audit Log
-   Login History
-   Approval History
-   Change Log

## Reporting Layer

-   KPI Views
-   MIS Views
-   Dashboard Views

# 4. High-Level Architecture

Users │ Application Layer │ Business Logic │ REST API │ Database ├──
Master Data ├── Transactions ├── Audit └── Reporting

# 5. Database Design Principles

-   Normalized design (up to 3NF where applicable)
-   Referential Integrity
-   Primary / Foreign Keys
-   Auditability
-   Scalability
-   Performance Optimization

# 6. Naming Standards

-   Table Prefix: mst\_, trx\_, rpt\_, aud\_
-   Primary Key:
    ```{=html}
    <table>
    ```
    \_id
-   Foreign Key: `<referenced_table>`{=html}\_id
-   Timestamp: created_at, updated_at

# 7. Data Integrity Rules

-   Mandatory Primary Keys
-   Enforced Foreign Keys
-   Unique Business Codes
-   Transaction Audit Trail
-   Soft Delete where applicable

# 8. Security Principles

-   Role-Based Access
-   Encryption Ready
-   Backup Strategy
-   Audit Logging

# 9. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
