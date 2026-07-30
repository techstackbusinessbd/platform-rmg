# Full Project Approval Decision Register / পূর্ণ প্রকল্প অনুমোদন সিদ্ধান্ত তালিকা

Status: OWNER-APPROVED GOVERNANCE BASELINES — DEC-061/DR-001 DOCUMENTATION READINESS EXECUTION ACTIVE  
Version: 1.14.0  
Date: 2026-07-30 current-gate synchronization

এই register-এ AI agent কাজ চালানোর জন্য প্রয়োজনীয় human decisions আলাদা করা হয়েছে। “Recommended” একটি প্রস্তাব; Selected/Approved কলাম owner বা accountable reviewer পূরণ করবেন।

| ID | Decision topic | Recommended option | Alternatives / trade-off | Blocks | Required approval | Selected / approval evidence |
|---|---|---|---|---|---|---|
| FPA-001 | Full 23-module product scope | Phased scope; each phase separately approved | Big-bang gives broad coverage but high ambiguity/risk | All non-Core module execution | Owner + Product/Business | **APPROVED** — recommended option; Project Owner/User; 2026-07-29; each phase still requires separate execution approval |
| FPA-002 | 23 menus to 10 bounded-context mapping | Approve current architecture mapping and treat menus as capabilities | 23 backend modules increase isolation but coupling/ops overhead | Module ownership and packs | Owner + Architecture | **APPROVED** — recommended option; Project Owner/User; 2026-07-29; mapping is architecture/document authority, not module execution authority |
| FPA-003 | Delivery order, dates and owners | Dependency-led sequence; estimates only after team capacity | Fixed sprint promises now are faster to announce but unreliable | Project baseline | Owner + Delivery leads | **APPROVED** — recommended option; Project Owner/User; 2026-07-29; sequence is non-binding and named owners/dates remain to be assigned |
| FPA-004 | RTO/RPO/availability/backup/recovery | Workload-tiered targets and tested restore plan | Single global target is simpler but may over/under-engineer | Production topology (`OPEN-POL-008`) | Owner + Operations + Security | **APPROVED** — Option A Tiered Balanced Enterprise; Project Owner/User; 2026-07-29; values controlled in Recovery/Availability/Backup Baseline; no infrastructure, deployment, production or data-operation authority |
| FPA-005 | Monitoring, alert routing and on-call | Central observability with severity/on-call ownership | Team-local tools reduce setup but fragment accountability | Production operations (`OPEN-POL-009`) | Owner + Operations | **APPROVED** — Option A Open-Standard Central Observability; Project Owner/User; 2026-07-29; platform/severity/response/escalation baseline approved, named roster evidence pending; no installation, notification, infrastructure or production authority |
| FPA-006 | External integration landscape | Approve system-of-record, owner, direction and SLA per integration | Generic integration assumptions create reconciliation risk | Integration implementation | Business + Architecture + Security | **APPROVED** — Option A phased Buyer PLM, Sewing Machine IoT and Biometric documentation landscape; Project Owner/User; 2026-07-29; executable contracts/module gates separate; no vendor, credential, network, installation or execution authority |
| FPA-007 | Master/reference data ownership and initial-data policy | Named steward per domain; controlled import, no hidden production seed | Developer-owned seed is quick but unauditable | Master data and dependent modules | Business/Data Owner | **APPROVED** — Option A Domain Steward + Controlled Import; Project Owner/User; 2026-07-29; Finance/HR remain subject to FPA-008/009; no production import, seed, mutation or business-value authority |
| FPA-008 | Finance, fiscal and localization policy | Jurisdiction-specific pack with Finance approval | Generic ledger cannot safely represent statutory rules | Finance execution | Finance + Legal/Tax | **APPROVED** — Option A Bangladesh-Ready Controlled Finance Foundation; Project Owner/User; 2026-07-29; statutory values/providers require Finance/Tax/Legal approval; no posting, opening balance, migration, seed, bank integration or production authority |
| FPA-009 | HR/payroll/privacy boundary | HR context first; payroll only as separately approved restricted scope | Full payroll adds sensitive/legal complexity | HR/payroll features | HR + Privacy/Legal + Security | **APPROVED** — Option A HR Context First/Payroll Separately Governed; Project Owner/User; 2026-07-29; detailed payroll/privacy/legal values gated; no employee import, biometric execution, payroll/payment, migration, seed or production authority |
| FPA-010 | Commercial/export statutory rules | Country/buyer/bank-specific rule catalogue | Generic export workflow risks non-compliance | Commercial/export execution | Commercial + Legal/Compliance | **APPROVED** — Option A Bangladesh RMG Export Control Framework; Project Owner/User; 2026-07-29; statutory values require specialist approval; no issuance, external integration/credential, finance, migration, seed or production authority |
| FPA-011 | Mobile/offline/device scope | Online scanner-first; offline conflict model as separate phase | Offline-first improves resilience but raises consistency risk | Mobile/shop-floor work | Operations + Architecture + Security | **APPROVED** — Option A Flutter Online Scanner First/Controlled Offline Later; Project Owner/User; 2026-07-29; M3 conflict model separate; no app/device/token/scan/offline/integration/production authority |
| FPA-012 | Piece-level traceability and identification | Bundle mandatory; piece-level configurable by process/risk; barcode first | Universal piece/RFID increases detail and cost | Genealogy granularity | Production + Quality + Architecture | **APPROVED** — Option A mandatory lot/roll/lay/bundle/carton/shipment, configurable piece level, Barcode/QR First/RFID Pilot Later; Project Owner/User; 2026-07-29; no identifier/label/scan/hardware/transaction/data/production authority |
| FPA-013 | Reports/KPI authority | Named KPI owner, formula, grain, freshness and reconciliation per KPI | Unowned dashboard metrics create disputes | Reports/analytics | Business/Data owners | **APPROVED** — Option A Governed KPI Catalogue; Project Owner/User; 2026-07-29; each KPI formula/cutoff/tolerance/version separately owner-approved; no calculation, publication, extraction, automated action or production authority |
| FPA-014 | AI use cases and model governance | Start with decision-support, human-in-loop, measurable baseline | Autonomous actions are faster but higher risk | AI implementation | Owner + Business + Data + Security | **APPROVED** — Option A Decision Support First/Human-in-the-Loop; Project Owner/User; 2026-07-29; A4, production training, external provider, cross-tenant/high-impact actions separately gated; no training/data/API/deploy/automation/production authority |
| FPA-015 | Production hosting/region/topology | Select only after FPA-004 and workload evidence | Early vendor/topology lock may cause rework | Production deployment | Owner + Architecture + Operations + Security | **APPROVED** — Option A AWS Singapore `ap-southeast-1` Multi-AZ managed foundation; Project Owner/User; 2026-07-29; secondary region/data-residency and executable evidence gated; no account/procurement/credential/provision/deploy/data-transfer/production authority |
| FPA-016 | Accountable review model for T006+ | Named role-separated reviewers; exceptions time/scope bounded | Same-person review is faster but not independent assurance | T006+ implementation gate | Owner + required specialists | **APPROVED** — recommended option; Project Owner/User; 2026-07-29; reviewer names and role evidence are required before the affected gate |
| FPA-017 | Git identity, protected branches and push authority | Named organization identity + protected `main` + PR checks | Direct main push is simpler but weakens control | Auditable repository checkpoint | Repository Owner | **APPROVED — PARTIALLY CONFIGURED** — Project Owner/User; 2026-07-29; repository-local author `Abdul Khaled <techstackbusinessbd@gmail.com>` configured; GitHub roles, protected-main and required PR checks still require remote verification/configuration |

## Approval recording rule

Valid approval must state decision ID, selected option/value, version/effective date, approver identity/role, conditions, expiry/review date where applicable, and explicit execution scope. Silence or document creation is not approval.

## Approval boundary recorded on 2026-07-29

FPA-001, FPA-002, FPA-003, FPA-016 and FPA-017 were explicitly approved by the Project Owner/User using their recommended options. The owner expressly excluded business rules, migrations, DDL, seed, module implementation and production execution. This approval therefore enables controlled documentation planning/governance only; it does not enlarge RP-008 implementation authority. FPA-017 author identity was supplied by the owner and configured repository-locally on 2026-07-29; GitHub-side controls remain unverified.

## System Owner direction recorded on 2026-07-30

The System Owner/Project Owner authorized full project documentation readiness and development preparation. DEC-061 and DR-001 govern this continuation: full target scope and documentation remediation are approved, development proceeds in dependency-ordered tranches after deterministic contracts/evidence, unknown operational/statutory values remain governed configuration, independent review is not fabricated, and production/external/destructive actions retain separate gates.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-29 | Prepared FPA-001..017 decision options | OWNER INPUT REQUIRED |
| 1.1.0 | 2026-07-29 | Recorded owner approval of FPA-001/002/003/016/017 with explicit non-implementation boundary | PARTIALLY OWNER-APPROVED |
| 1.2.0 | 2026-07-29 | Recorded FPA-004 Option A service tiers, RTO/RPO, availability, backup retention and exercise cadence | PARTIALLY OWNER-APPROVED |
| 1.3.0 | 2026-07-29 | Recorded FPA-005 Option A observability stack, severity, response and on-call routing baseline | PARTIALLY OWNER-APPROVED |
| 1.4.0 | 2026-07-29 | Recorded FPA-006 Option A phased integration landscape, authority, freshness and reconciliation boundaries | PARTIALLY OWNER-APPROVED |
| 1.5.0 | 2026-07-29 | Recorded FPA-007 Option A master/reference ownership and controlled-import governance | PARTIALLY OWNER-APPROVED |
| 1.6.0 | 2026-07-29 | Recorded FPA-008 Option A phased Finance foundation, immutable posting and localization governance | PARTIALLY OWNER-APPROVED |
| 1.7.0 | 2026-07-29 | Recorded FPA-009 Option A HR/workforce authority, privacy and separately governed payroll boundary | PARTIALLY OWNER-APPROVED |
| 1.8.0 | 2026-07-29 | Recorded FPA-010 Option A phased Commercial/export authority and controlled-document baseline | PARTIALLY OWNER-APPROVED |
| 1.9.0 | 2026-07-29 | Recorded FPA-011 Option A online-scanner-first, device security and separately governed offline boundary | PARTIALLY OWNER-APPROVED |
| 1.10.0 | 2026-07-29 | Recorded FPA-012 Option A configurable piece-level and barcode-first genealogy policy | PARTIALLY OWNER-APPROVED |
| 1.11.0 | 2026-07-29 | Recorded FPA-013 Option A governed KPI ownership, lifecycle, freshness and reconciliation policy | PARTIALLY OWNER-APPROVED |
| 1.12.0 | 2026-07-29 | Recorded FPA-014 Option A AI use-case, human-control and model-governance baseline | PARTIALLY OWNER-APPROVED |
| 1.13.0 | 2026-07-29 | Recorded FPA-015 Option A production hosting/region/topology baseline; FPA-001..017 decision queue completed | OWNER-APPROVED GOVERNANCE BASELINES |
| 1.14.0 | 2026-07-30 | Recorded DEC-061/DR-001 System Owner authority for full documentation readiness and staged development preparation | EXECUTION GOVERNANCE ACTIVE |
