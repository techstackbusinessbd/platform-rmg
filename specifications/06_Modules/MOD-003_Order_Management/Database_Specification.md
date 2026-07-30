# Order Database Specification

Status: DRAFT

All tables follow [Database Standards](../../03_Database/Database_Standards.md).

```mermaid
erDiagram
    ORDER_HANDOFF_VERSIONS ||--o{ BUYER_POS : supports
    BUYER_POS ||--o{ BUYER_PO_VERSIONS : versions
    BUYER_POS ||--o{ SALES_ORDERS : creates
    SALES_ORDERS ||--o{ SALES_ORDER_VERSIONS : versions
    SALES_ORDER_VERSIONS ||--o{ ORDER_STYLES : contains
    ORDER_STYLES ||--o{ ORDER_SKUS : contains
    SALES_ORDER_VERSIONS ||--o{ DELIVERY_SCHEDULES : schedules
    SALES_ORDER_VERSIONS ||--o{ ORDER_AMENDMENTS : changes
    SALES_ORDER_VERSIONS ||--o{ ORDER_TNAS : plans
    ORDER_TNAS ||--o{ TNA_MILESTONES : contains
    TNA_MILESTONES ||--o{ TNA_TRANSITIONS : tracks
```

## Table catalogue

- `buyer_pos`, `buyer_po_versions`, `buyer_po_attachments` — `ORD-DB-001`
- `sales_orders`, `sales_order_versions` — `ORD-DB-002`
- `order_styles`, `order_skus`, `order_ratio_lines` — `ORD-DB-003`
- `delivery_schedules`, `delivery_schedule_lines` — `ORD-DB-004`
- `order_technical_references`, `order_commercial_references` — `ORD-DB-005`
- `order_verifications`, `order_exceptions`, `order_approvals` — `ORD-DB-006`
- `order_amendments`, `order_amendment_changes`, `order_impact_assessments` — `ORD-DB-007`
- `order_holds`, `order_cancellations`, `order_closures` — `ORD-DB-008`
- `tna_templates`, `tna_template_milestones`, `tna_template_dependencies` — `ORD-DB-009`
- `order_tnas`, `tna_milestones`, `tna_dependencies` — `ORD-DB-010`
- `tna_transitions`, `tna_evidence`, `tna_escalations` — `ORD-DB-011`
- `order_status_snapshots`, `order_domain_events`, `downstream_adjustment_tasks` — `ORD-DB-012`

## Integrity

- Version rows store prior version, effective state, approval, and immutable snapshot metadata.
- SKU and schedule totals are protected by transactional validation.
- External buyer references and attachments are retained with checksum/version.
- TNA dependencies cannot create cycles.
- Domain events have unique event ID, aggregate/version, correlation ID, payload version, publish status, retries, and error.
- Downstream status snapshots are read models; source modules remain authoritative.
