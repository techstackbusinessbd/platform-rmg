# DB-007: Primary Key & Foreign Key Standards

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DB-007
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise standards for Primary Keys (PK), Foreign Keys (FK),
referential integrity and relationship management.

ERP Database-এর Primary Key, Foreign Key এবং Referential Integrity
Standards নির্ধারণ করা।

# 2. Primary Key Standards

-   Every table shall have one Primary Key.
-   Primary Keys shall be immutable.
-   BIGINT Identity is the default strategy.
-   Primary Keys shall never be reused.

Examples: - company_id - buyer_id - item_id - sales_order_id

# 3. Foreign Key Standards

-   Every child table shall reference its parent.
-   FK data type must match the referenced PK.
-   Foreign keys shall be indexed where appropriate.

Examples: - company_id - warehouse_id - production_order_id

# 4. Composite Keys

Composite keys may be used for bridge/junction tables.

Example: - role_id + permission_id - style_id + color_id + size_id

# 5. Surrogate vs Natural Keys

-   Surrogate keys are recommended for PKs.
-   Natural business codes remain unique through constraints.

# 6. Referential Integrity Rules

-   Parent must exist before child insertion.
-   Prevent orphan records.
-   Updates follow business rules.
-   Historical data shall be preserved.

# 7. Cascade Rules

-   ON DELETE RESTRICT (default for transactions)
-   ON UPDATE CASCADE (only where appropriate)
-   Soft delete preferred over physical delete.

# 8. Key Generation Strategy

-   BIGINT IDENTITY / AUTO_INCREMENT
-   UUID optional for distributed integrations.
-   Document numbers generated separately from PKs.

# 9. Validation Rules

-   PK values are unique and NOT NULL.
-   FK values must reference valid parents.
-   Duplicate business codes are prohibited.
-   Constraint violations shall reject transactions.

# 10. Best Practices

-   Index frequently used FK columns.
-   Avoid changing PK values.
-   Keep relationships normalized.
-   Document all relationship changes.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
