# Report and KPI Catalogue Standard / রিপোর্ট ও KPI ক্যাটালগ মান

Status: OWNER-APPROVED DOCUMENTATION BASELINE — KPI VALUES/EXECUTION NOT AUTHORIZED  
Version: 1.1.0  
Decision: FPA-013 Option A  
Approval date: 2026-07-29

Every report/KPI entry must include: stable ID/name, business question, accountable domain/formula owner, approved formula, numerator/denominator, unit/rounding, grain, dimensions/filters, timezone/cut-off, inclusion/exclusion, data sources and lineage, authorization/data scope, freshness class, reconciliation/tolerance, drill-down/export rules, performance class, empty/late/error states, UAT cases and version/effective date.

Lifecycle: `Draft → Business Reviewed → Data Validated → Approved → Effective → Superseded/Retired`.

| Freshness class | Target meaning |
|---|---|
| F0 | Streaming/near-real-time, target at most 1 minute |
| F1 | Operational, target at most 5 minutes |
| F2 | Hourly, target at most 60 minutes |
| F3 | Daily at an approved business cutoff |
| F4 | Period-close/finalized |

Merchandising/Order, Supply Chain, Planning/IE, Production, Quality, Finishing/Commercial, Finance and HR heads own their domain formulas. Cross-domain executive KPIs require a named business owner plus Data Governance Owner. AI-derived metrics additionally require the FPA-014 model owner/governance boundary.

Dashboards must not redefine transactional truth. Cached/read-model results must expose freshness and use the same tenant/organization/buyer authorization boundary. FPA-013 approval is required for business formulas and KPI authority.

Formula code, UI labels and exports use the same effective KPI version. Financial, stock and genealogy totals reconcile to their source ledgers; unexplained financial/quantity variance is not accepted. Sensitive export requires permission, reason and audit. This baseline does not authorize formula finalization, KPI calculation implementation, report publication, data extraction, automated action or production execution.
