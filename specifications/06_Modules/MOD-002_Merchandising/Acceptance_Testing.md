# Merchandising Acceptance Criteria and Tests

Status: CONTROLLED DRAFT — DEC-026 buyer-scope acceptance baseline synchronized; executable-detail cases pending

| AC ID | Acceptance criterion | Test ID |
|---|---|---|
| MER-AC-001 | A user cannot view buyers/inquiries outside authorized organization scope. | MER-TC-001 |
| MER-AC-002 | Creating an inquiry assigns a unique immutable number and records owner/due date. | MER-TC-002 |
| MER-AC-003 | Costing cannot be submitted without required components, currency, and valid values. | MER-TC-003 |
| MER-AC-004 | Server-calculated totals and margin reproduce approved precision and formula. | MER-TC-004 |
| MER-AC-005 | Approved costing cannot be edited; revision creates a linked new draft version. | MER-TC-005 |
| MER-AC-006 | Quotation cannot be created from an unapproved costing. | MER-TC-006 |
| MER-AC-007 | Unauthorized roles cannot see sensitive cost/margin data in UI, API, or export. | MER-TC-007 |
| MER-AC-008 | Sample creation fails without required tech-pack and technical-version references. | MER-TC-008 |
| MER-AC-009 | Buyer comments and decisions remain linked to the exact submitted sample iteration. | MER-TC-009 |
| MER-AC-010 | Revision-required sample creates a new iteration without changing prior evidence. | MER-TC-010 |
| MER-AC-011 | Bulk-ready state is blocked until PP approval and required PP actions are complete. | MER-TC-011 |
| MER-AC-012 | Order handoff fails unless commercial and technical prerequisites are approved. | MER-TC-012 |
| MER-AC-013 | A handoff revision preserves the earlier handoff and notifies MOD-003. | MER-TC-013 |
| MER-AC-014 | Status/approval/override actions record actor, time, reason, before/after, and correlation ID. | MER-TC-014 |
| MER-AC-015 | Work queues and reports apply scope, status, and date filters consistently. | MER-TC-015 |
| MER-AC-016 | A user with organization permission but no active buyer assignment cannot discover or access buyer-linked records. | MER-TC-016 |
| MER-AC-017 | Direct identifiers, filters, exports, background jobs and cache reuse cannot bypass buyer assignment or reveal another buyer's data. | MER-TC-017 |
| MER-AC-018 | Buyer assignment cannot expand tenant/company scope, and grant/revoke/expiry records effective period, reason, actor and audit. | MER-TC-018 |
| MER-AC-019 | Inquiry through handoff retains one controlled buyer lineage; orphan or conflicting lineage blocks processing and enters reconciliation. | MER-TC-019 |
| MER-AC-020 | Explicit all-buyers oversight remains organization-bounded, while sensitive costing/margin still requires separate permission and masking. | MER-TC-020 |

Calculation tests include boundary precision, currency conversion, zero/negative values, exchange-rate date, rounding aggregation, and stale-version conflict cases.
