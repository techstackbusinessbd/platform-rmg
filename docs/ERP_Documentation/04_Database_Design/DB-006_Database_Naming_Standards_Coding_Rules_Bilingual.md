# DB-006: Database Naming Standards & Coding Rules

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DB-006
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise database naming conventions and coding standards to
ensure consistency, readability and maintainability.

ERP Database-এর Naming Convention ও Coding Standard নির্ধারণ করা।

# 2. Table Naming Standards

  Prefix   Description
  -------- ------------------------
  mst\_    Master Tables
  trx\_    Transaction Tables
  aud\_    Audit Tables
  rpt\_    Reporting Views/Tables
  cfg\_    Configuration Tables

Rules: - Use lowercase. - Use underscore (\_) as separator. - Use
singular business names where practical.

# 3. Column Naming Standards

-   snake_case format
-   Meaningful business names
-   Avoid abbreviations unless standardized.

Examples: - company_id - buyer_code - item_name - created_at

# 4. Primary & Foreign Key Standards

-   PK:
    ```{=html}
    <table>
    ```
    \_id
-   FK: `<parent_table>`{=html}\_id

Examples: - company_id - factory_id - sales_order_id

# 5. Constraint Naming

-   PK\_
    ```{=html}
    <table>
    ```
-   FK\_`<child>`{=html}\_`<parent>`{=html}
-   UQ\_
    ```{=html}
    <table>
    ```
    \_`<column>`{=html}
-   CK\_
    ```{=html}
    <table>
    ```
    \_`<column>`{=html}
-   DF\_
    ```{=html}
    <table>
    ```
    \_`<column>`{=html}

# 6. Index Naming

-   IX\_
    ```{=html}
    <table>
    ```
    \_`<column>`{=html}
-   IX_trx_sales_order_document_no
-   IX_mst_item_item_code

# 7. Database Object Naming

-   View: vw\_`<name>`{=html}
-   Stored Procedure: sp\_`<name>`{=html}
-   Function: fn\_`<name>`{=html}
-   Trigger: trg\_
    ```{=html}
    <table>
    ```
    \_`<event>`{=html}
-   Sequence: seq\_`<name>`{=html}

# 8. Coding Rules

-   Use explicit column lists.
-   Avoid SELECT \* in production code.
-   Use transactions for multi-step updates.
-   Parameterize SQL queries.
-   Maintain consistent indentation and comments.

# 9. Validation Rules

-   Names shall be unique.
-   Reserved keywords shall not be used.
-   Object names shall follow approved prefixes.
-   Database changes require version control.

# 10. Best Practices

-   Maintain 3NF where applicable.
-   Document every schema change.
-   Preserve backward compatibility when possible.
-   Review naming during code reviews.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
