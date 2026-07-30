# MOD-005 Production

Status: DC-001 OWNER-DECISION-COMPLETE CONTROLLED DRAFT — ACCOUNTABLE REVIEW PENDING; IMPLEMENTATION NO-GO  
Specification version: 1.1.0  
Documentation authority: DC-001; no code/API execution/migration/DDL/seed/transaction/production authority

## Purpose and boundary

Controls cutting through packing preparation while preserving genealogy and quantity/state history. MOD-006 owns inventory truth, MOD-007 owns quality policy/inspection authority, and MOD-008 owns shipment/commercial issuance.

## Controlled files

- [Functional requirements](Functional_Requirements.md)
- [Business rules and workflows](Business_Rules_Workflows.md)
- [Role and permission matrix](Role_Permission_Matrix.md)
- [Database specification](Database_Specification.md)
- [API specification](API_Specification.md)
- [UI specification](UI_Specification.md)
- [Reports and notifications](Reports_Notifications.md)
- [Acceptance testing](Acceptance_Testing.md)
- [Atomic RTM](RTM.md)
- [Open issues](Open_Issues.md)
- [Production performance and retention baseline](PRODUCTION_PERFORMANCE_RETENTION_BASELINE_Bilingual.md)

## Approved cross-cutting baselines

- [Production genealogy](../../07_Workflows/PRODUCTION_GENEALOGY_TRACEABILITY_STANDARD_Bilingual.md)
- [Mobile/scanner scope](../../05_UI_UX/MOBILE_SCANNER_OFFLINE_SCOPE_BASELINE_Bilingual.md)
- [KPI governance](../../08_Reports/REPORT_KPI_CATALOG_STANDARD_Bilingual.md)
- [Master/reference governance](../../00_Governance/MASTER_REFERENCE_DATA_GOVERNANCE_BASELINE_Bilingual.md)

## Entry gate

PROD-ISSUE-001..012 policy decisions are owner-approved. Implementation remains NO-GO until profile-specific values are supplied where needed, all contracts/RTM pass accountable Product/Production/Quality/Architecture/Security/DBA/QA review, dependency contracts are stable, and separate execution authority names exact tasks/mutation targets/tests/rollback.
