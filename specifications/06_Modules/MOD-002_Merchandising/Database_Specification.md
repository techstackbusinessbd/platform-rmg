# Merchandising Database Specification

Status: CONTROLLED DRAFT — DEC-026 logical buyer-scope boundary synchronized; physical dictionary approval pending

All tables follow [Database Standards](../../03_Database/Database_Standards.md).

## Core relationship model

```mermaid
erDiagram
    BUYERS ||--o{ INQUIRIES : submits
    BUYERS ||--o{ USER_BUYER_ASSIGNMENTS : scopes
    INQUIRIES ||--o{ COSTINGS : has_versions
    COSTINGS ||--o{ COSTING_COMPONENTS : contains
    COSTINGS ||--o{ QUOTATIONS : supports
    INQUIRIES ||--o{ TECH_PACKS : defines
    TECH_PACKS ||--o{ BOM_VERSIONS : owns
    TECH_PACKS ||--o{ MEASUREMENT_VERSIONS : owns
    TECH_PACKS ||--o{ SAMPLE_REQUESTS : supports
    SAMPLE_REQUESTS ||--o{ SAMPLE_ITERATIONS : iterates
    SAMPLE_ITERATIONS ||--o{ SAMPLE_SUBMISSIONS : submits
    SAMPLE_SUBMISSIONS ||--o{ BUYER_COMMENTS : receives
    INQUIRIES ||--o{ ORDER_HANDOFFS : produces
```

## Table catalogue

- `buyers`, `buyer_contacts`, `buyer_requirements` — `MER-DB-001`
- `inquiries`, `inquiry_attachments`, `inquiry_reviews` — `MER-DB-002`
- `costings`, `costing_components`, `costing_approvals` — `MER-DB-003`
- `quotations`, `quotation_lines`, `quotation_decisions` — `MER-DB-004`
- `tech_packs`, `tech_pack_versions`, `tech_pack_requirements` — `MER-DB-005`
- `bom_versions`, `bom_items` — `MER-DB-006`
- `measurement_versions`, `measurement_points`, `grade_rules` — `MER-DB-007`
- `pattern_versions` — `MER-DB-008`
- `sample_types`, `sample_requests`, `sample_iterations` — `MER-DB-009`
- `sample_reviews`, `sample_submissions`, `buyer_comments`, `sample_decisions` — `MER-DB-010`
- `pp_meetings`, `pp_actions`, `pilot_runs` — `MER-DB-011`
- `order_handoffs`, `order_handoff_versions` — `MER-DB-012`
- `user_buyer_assignments` — `MER-DB-013`; logical user/buyer/organization scope, effective period, status, grant/revoke actor, reason and audit metadata. Exact key, overlap, revocation and RLS/index design belongs to the physical dictionary.

## Mandatory design rules

- All version tables store `version_no`, source/prior version, status, effective timestamps, and approval metadata.
- Costing components store component type, basis, quantity/consumption, unit rate, currency, exchange rate, amount, and calculation metadata.
- Money uses fixed precision; original and base-currency values are retained.
- Sample iteration freezes referenced tech-pack/BOM/measurement/pattern version IDs.
- Attachments store metadata, checksum, classification, storage reference, uploader, and scan status.
- Handoff versions contain immutable snapshots/references of accepted quotation and approved technical baselines.
- Buyer-linked records carry tenant/company and controlled `buyer_id` lineage through tenant-safe relationships. Buyer assignment cannot cross organization scope; missing/conflicting lineage fails closed rather than relying on a nullable filter.
- Applicable buyer-linked tables and assignments require query enforcement plus PostgreSQL RLS/defense-in-depth design in the approved physical dictionary.

Exact field types, precision, and retention remain approval items in `Open_Issues.md`.
