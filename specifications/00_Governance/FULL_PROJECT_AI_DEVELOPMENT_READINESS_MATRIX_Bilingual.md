# Full Project AI Development Readiness Matrix / পূর্ণ প্রকল্প AI উন্নয়ন প্রস্তুতি ম্যাট্রিক্স

Status: OWNER-AUTHORIZED DOCUMENTATION READINESS EXECUTION — STAGED IMPLEMENTATION GATES APPLY  
Version: 1.14.0  
Audit date: 2026-07-30

## Result

FPA-001/002 এবং DEC-061 অনুযায়ী ২৩টি user-facing capability ১০টি approved backend bounded context-এ mapped এবং full target scope owner-approved। Controlled module folders ১০টি; MOD-001..005-এ RTM আছে, MOD-002..005-এ Reports/Notifications আছে, MOD-006..010-এ RTM/Reports এবং সব module-এ task-level implementation plan completion এখন DR-001 work package। Scope approval staged readiness, evidence ও production gates বাতিল করে না।

| # | User-facing module | Backend context | Controlled pack | Current readiness | Principal gap / approval |
|---:|---|---|---|---|---|
| 1 | Dashboard | PlatformCore | MOD-001 / MOD-010 | Foundation only | KPI authority FPA-013 |
| 2 | Master Data | PlatformCore | MOD-001 | Most detailed controlled pack | Specialist sign-off; T006+ authority |
| 3 | Merchandising | CustomerProduct | MOD-002 | Detailed draft | Business/atomic approval; buyer scope conformance |
| 4 | Product Development | CustomerProduct | MOD-002 | Partial capability coverage | Sampling/product rules approval |
| 5 | Order Management | CustomerProduct | MOD-003 | Detailed draft | Business/atomic approval |
| 6 | Planning & IE | PlanningIE | MOD-004 | Detailed draft | Business/atomic approval |
| 7 | Procurement | SupplyChain | MOD-006 | Atomic contract baseline complete | physical schema/OpenAPI/exact fixture/accountable tranche evidence |
| 8 | Inventory & Warehouse | SupplyChain | MOD-006 | Atomic contract baseline complete | physical schema/OpenAPI/exact fixture/accountable tranche evidence |
| 9 | Cutting | Manufacturing | MOD-005 | DC-001 owner-decision-complete draft | Profile values and accountable module approval |
| 10 | Production | Manufacturing | MOD-005 | DC-001 owner-decision-complete draft | Profile values and accountable module approval |
| 11 | Subprocess Management | Manufacturing | MOD-005 | DC-001 owner-decision-complete draft | Contract-specific values and accountable module approval |
| 12 | Quality Management | Quality | MOD-007 | Atomic contract baseline complete | AQL profiles plus physical/OpenAPI/exact fixture evidence |
| 13 | Finishing & Packing | Manufacturing | MOD-005 | DC-001 owner-decision-complete draft | Buyer/style profile values and accountable module approval |
| 14 | Commercial & Export | FulfilmentCommercial | MOD-008 | Atomic contract baseline complete | statutory/provider profiles plus physical/OpenAPI/exact fixture evidence |
| 15 | Shipment & Logistics | FulfilmentCommercial | MOD-008 | Atomic contract baseline complete | carrier adapters plus physical/OpenAPI/exact fixture evidence |
| 16 | Maintenance & Engineering | WorkforceAssetsCompliance | CAP-016 | Capability contract baseline complete | site profiles plus physical/OpenAPI/exact fixture evidence |
| 17 | HR & Workforce | WorkforceAssetsCompliance | CAP-017 | Capability contract baseline complete; payroll excluded | HR/privacy/legal profiles plus physical/OpenAPI/exact fixture evidence |
| 18 | EHS & Compliance | WorkforceAssetsCompliance | CAP-018 | Capability contract baseline complete | legal/site profiles plus physical/OpenAPI/exact fixture evidence |
| 19 | Finance & Accounting | Finance | MOD-009 | Atomic contract baseline complete | Finance/Tax/Legal profiles plus physical/OpenAPI/exact fixture evidence |
| 20 | Reports & Analytics | Intelligence | MOD-010 | Atomic contract baseline complete | KPI values plus physical/OpenAPI/exact fixture evidence |
| 21 | AI Intelligence | Intelligence | MOD-010 | Atomic contract baseline complete; activation gated | use-case datasets/metrics and separate model/data/deployment approval |
| 22 | Administration | PlatformCore | MOD-001 | Foundation coverage | Specialist sign-off; later admin scope |
| 23 | System Settings | PlatformCore | MOD-001 | Foundation coverage | Setting ownership/value approvals |

## Readiness gates

- **Documentation structure ready:** standards, mapping and decision queue can guide further authoring.
- **Governance decisions:** FPA-001/002/003/016 approved; FPA-017 policy approved and local Git identity configured, while GitHub protected-main/PR-check evidence remains pending.
- **Operations baseline:** FPA-004 approved; executable restore/DR evidence and FPA-005/FPA-015 remain production gates.
- **Observability baseline:** FPA-005 approved; named roster, configured rules/channels and executable evidence remain production gates.
- **Integration landscape:** FPA-006 approved three phased documentation candidates; executable contracts and module gates remain NO-GO.
- **Master/reference data:** FPA-007 governance approved; actual values, production imports/seeds and data mutation remain NO-GO.
- **Finance:** FPA-008 phased documentation baseline approved; statutory values, complete pack and all financial execution remain NO-GO.
- **HR/workforce:** FPA-009 boundary approved; dedicated module pack, detailed values and all employee/biometric/payroll execution remain NO-GO.
- **Commercial/export:** FPA-010 boundary approved; statutory packs, complete module evidence and all issuance/external execution remain NO-GO.
- **Mobile/scanner:** FPA-011 online-first baseline approved; M3 offline contract and all application/device execution remain NO-GO.
- **Genealogy:** FPA-012 granularity/identification policy approved; all identifiers, labels, scans and transactions remain NO-GO.
- **Reports/KPIs:** FPA-013 governance approved; formula values, publication, extraction and execution remain NO-GO.
- **AI:** FPA-014 governance/use cases approved; all training, provider/data access, deployment and automated action remain NO-GO.
- **Production topology:** FPA-015 documentation baseline approved; secondary-region review, executable evidence and all cloud/production actions remain NO-GO.
- **Owner execution direction:** DEC-061/DR-001 authorizes full documentation remediation and dependency-ordered development preparation without repeated per-file approval.
- **Foundation bootstrap:** RP-008 T001..T005 is complete and evidenced.
- **Core business implementation:** T006+ activates only after DR-WP-002 deterministic contract, current review hashes and accountable DBA/Security/Architecture evidence are recorded.
- **Other modules:** implementation activates by DR-WP-003..012 after each module Definition of Ready, atomic RTM and accountable evidence are complete.
- **Production:** NO-GO until operational policies, environment evidence and explicit production authority exist.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.14.0 | 2026-07-30 | Corrected MOD-005 coverage drift and recorded DEC-061/DR-001 owner-authorized staged documentation readiness | EXECUTION IN PROGRESS |
