# Core Open-Issue Register

Status: TRIAGED CONTROLLED DRAFT — all listed Core policy issues resolved; artifact conformance remains  
Version: 1.9.0  
Triage date: 2026-07-27

No open issue may be silently resolved in code. `RESOLVED` means the decision subject is settled for specification alignment; the affected DB/API/UI/test artifact must still implement and pass conformance review.

| ID | Issue | Triage status | Decision/disposition | Remaining action |
|---|---|---|---|---|
| CORE-OPEN-001 | UUID versus BIGINT primary-key strategy | RESOLVED | RUN-DEC-005 / DEC-015: UUIDv7 for business/genealogy; justified BIGINT for internal high-volume technical rows; composite relationship keys | Apply in physical dictionary, OpenAPI and tests |
| CORE-OPEN-002 | Exact organization hierarchy | RESOLVED | DEC-009/030: Tenant/Business Group → Company → Factory → Unit → first-class sibling Floor/Line/Department | Define Core sibling constraints in RP-003; Line-to-Floor association is excluded from Core and belongs to the first affected Production/Planning contract; Branch requires a new scope decision |
| CORE-OPEN-003 | Authentication mechanism and credential lifetimes | RESOLVED | DEC-003/021/032/036; remaining password/throttling/session/reset controls and state contracts atomized through RP-002 v1.2 | Map to OpenAPI and executable cases; Security conformance pending |
| CORE-OPEN-004 | MFA-required roles and authenticators | RESOLVED | DEC-022/032/036 risk-tiered atomic enrollment/challenge/recovery/reset requirements and states synchronized | Map to API and executable cases; Security/UX conformance pending |
| CORE-OPEN-005 | Audit retention and archive period | RESOLVED | DEC-023 Option A tiered audit lifecycle, legal-hold override and verified purge policy | Apply in atomic requirements, physical dictionary, storage lifecycle and tests; Legal/Tax/Compliance + Security + DBA conformance pending |
| CORE-OPEN-006 | Maker-checker requirements for privileged access changes | RESOLVED | DEC-024 Option A risk-tiered MC-1/MC-2 dual control, MC-0 exception and restricted emergency access | Apply in atomic requirements, workflow, permission/UI/API/data contracts and tests; Security + Business/Product conformance pending |
| CORE-OPEN-007 | User provisioning source | RESOLVED | DEC-025 Option A governed hybrid: current Core named local invitation; future approved HR employee-lifecycle authority; SSO/IdP authentication-only unless approved SCIM/API; ERP retains authorization authority | Apply to RP-002 atomic lifecycle/API/UI/tests and RP-003 physical provenance/reconciliation model; Product + Security + HR/Integration + Architecture conformance pending |
| CORE-OPEN-008 | Buyer-scoped permissions in MVP | RESOLVED | DEC-026 Option A: excluded from Foundation/Core; mandatory from MOD-002 Merchandising and inherited by buyer-linked downstream records as permission ∩ organization scope ∩ buyer assignment | Preserve Core extension boundary; define MOD-002 atomic assignment/lineage/API/UI/test contracts; Product + Business + Security + Architecture conformance pending |
| CORE-OPEN-009 | Baseline workload and measurable performance target | RESOLVED | DEC-027 Option A staged balanced enterprise baseline fixes Core dataset, reference environment, 150/300 active users, 75/150 requests per second, operation-class P50/P95/P99 and export/error/timeout/soak/recovery gates | Apply executable workload/data scripts and collect three-run evidence; Product + Architecture + Operations + QA/Performance conformance pending |

## Current counts

| Status | Count |
|---|---:|
| Resolved | 9 |
| Partially resolved | 0 |
| Open — blocking | 0 |
| Open — slice-dependent | 0 |

## Closure requirements

Each issue closure records:

- selected decision and alternatives considered;
- approver names/roles and date;
- requirements, DB, API, UI, security, test and migration impact;
- superseded proposal/reference;
- effective specification version;
- deferral scope and trigger where applicable।

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-26 | Triaged stale and unresolved Core issues against RUN-DEC-001..012 | CONTROLLED DRAFT |
| 1.1.0 | 2026-07-26 | Closed CORE-OPEN-003 after DEC-021 authentication-value approval | CONTROLLED DRAFT |
| 1.2.0 | 2026-07-26 | Closed CORE-OPEN-004 after DEC-022 MFA policy approval | CONTROLLED DRAFT |
| 1.3.0 | 2026-07-26 | Closed CORE-OPEN-005 after DEC-023 audit-lifecycle policy approval | CONTROLLED DRAFT |
| 1.4.0 | 2026-07-26 | Closed CORE-OPEN-006 after DEC-024 maker-checker policy approval | CONTROLLED DRAFT |
| 1.5.0 | 2026-07-27 | Closed CORE-OPEN-007 after DEC-025 governed-hybrid provisioning approval | CONTROLLED DRAFT |
| 1.6.0 | 2026-07-27 | Closed CORE-OPEN-008 after DEC-026 first-affected-module buyer-scope approval | CONTROLLED DRAFT |
| 1.7.0 | 2026-07-27 | Closed CORE-OPEN-009 after DEC-027 staged balanced enterprise performance-baseline approval | CONTROLLED DRAFT |
| 1.8.0 | 2026-07-27 | Synchronized DEC-029..037 RP-002 v1.1 identity, hierarchy, security, provisioning, bootstrap and lifecycle remediation | CONTROLLED DRAFT |
| 1.9.0 | 2026-07-27 | Applied RP-002 v1.2 conformance correction and removed Line-to-Floor association from Core authority | CONTROLLED DRAFT |
