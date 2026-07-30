# Document ID: DR002-EV-001 — Core T006..T008 Accountable Readiness Evidence

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Evidence ID | DR002-EV-001 |
| Version | 2.1.0 |
| Date/timezone | 2026-07-30, Asia/Dhaka |
| Authority | DEC-061 / DR-001 |
| Scope | Documentation and semantic precheck for RP006-T006..T008 |
| Result | PASS-WITH-RISK — RUNTIME AUTHORING/EXECUTION CONDITIONAL |
| Reviewer class | AI technical precheck under System Owner authority; not independent specialist sign-off |

## 1. Outcome

Core physical implementation ambiguity is closed at documentation level. The controlled contract now separates base objects (`CORE-MIG-001..008`), integrity/indexes (`009..010`) and RLS/assertions (`011..012`), so an earlier task cannot accidentally introduce a later-gate migration file.

This evidence does not claim that migrations exist, PostgreSQL has executed them, or independent DBA/Security/Architecture approval has occurred.

## 2. Controlled inputs

- [DR-002 Physical Migration Contract](../DR-002_CORE_T006_T008_PHYSICAL_MIGRATION_CONTRACT_Bilingual.md)
- [Core Physical Data Dictionary](../../specifications/06_Modules/MOD-001_Core/Physical_Data_Dictionary.md)
- [Core Physical DB Control Catalogue](../../specifications/06_Modules/MOD-001_Core/Physical_DB_Control_Catalog.md)
- [Core Physical DB Traceability](../../specifications/06_Modules/MOD-001_Core/Physical_DB_Traceability.md)
- [Core OpenAPI package](../../specifications/06_Modules/MOD-001_Core/openapi/README.md)
- [RP-005 Validation Evidence](../RP-005_VALIDATION_EVIDENCE_Bilingual.md)
- [RP-006 Foundation Bootstrap Plan](../RP-006_FOUNDATION_BOOTSTRAP_EXECUTION_PLAN_Bilingual.md)

## 3. Semantic validation results

| Check | Expected | Observed | Result |
|---|---:|---:|---|
| Physical table IDs | `CORE-DB-101..149`, 49 unique | 49; first 101, last 149 | PASS |
| Workload/control index IDs | `CORE-IDX-001..039`, 39 unique | 39; first 001, last 039 | PASS |
| Migration IDs | `CORE-MIG-001..012`, 12 unique | 12; first 001, last 012 | PASS |
| T006 boundary | MIG-001..008 only | eight exact target filenames | PASS |
| T007 boundary | MIG-009..010 only | two exact target filenames | PASS |
| T008 boundary | MIG-011..012 only | two exact target filenames | PASS |
| Bundle operations | 110 | 110 | PASS |
| Bundle empty `x-error-catalog` | 0 | 0 | PASS |
| JSON syntax | all Core OpenAPI JSON | parsed successfully | PASS |
| Seed/default administrator authority | none | explicitly prohibited | PASS |

The modular `openapi.source.json` contains path-fragment references rather than inline operations. Therefore bundle operation count and the previously frozen fragment-to-bundle parity contract are the correct comparison; a raw source-path operation count is not used as a false failure.

## 4. Architecture, database, API, security and test impact

| Area | Evidence conclusion |
|---|---|
| Architecture | Dependency order is preserved; later integrity/RLS gates cannot be silently executed by T006 file presence. |
| Database | All 49 physical table IDs and all 39 index/control IDs resolve to the 12-file ownership map; silent feasibility changes are prohibited. |
| API | The 110-operation Core contract remains the service behavior authority; schema creation does not authorize endpoint implementation. |
| Security | No default account/credential/role assignment/permission seed; runtime roles are non-owner and RLS must fail closed. |
| Testing | Apply, isolated rollback/reapply, constraint, RLS, pool-reuse and deliberate-drift evidence are explicit runtime gates. |

## 4.1 Controlled input hash manifest

Algorithm: SHA-256. Hashes freeze the inputs reviewed by this evidence; any change requires a documented delta and rerun.

| Controlled input | SHA-256 |
|---|---|
| `development/DR-002_CORE_T006_T008_PHYSICAL_MIGRATION_CONTRACT_Bilingual.md` | `147fd521b4d0e279ba468619773bf448b4a288685b3e4562a0f0509a90d87f21` |
| `development/COL-APP-001_CORE_MIG002_EXACT_COLUMN_APPROVAL_Bilingual.md` | `d500ed7d16e60d22cda143e8806d8749ab124bf3828015e3d924b22172610377` |
| `development/COL-APP-002_CORE_MIG003_EXACT_COLUMN_APPROVAL_Bilingual.md` | `e6893156c4215a76d9a99921b5cc0b6ab222af9f2cddfa57126b408cf3a2340c` |
| `development/COL-APP-003_CORE_MIG004_EXACT_COLUMN_APPROVAL_Bilingual.md` | `381844b8ae9d97443b9d3869ca1be84edd3cf465841e3920277f19395951937e` |
| `development/COL-APP-004_CORE_MIG005_EXACT_COLUMN_APPROVAL_Bilingual.md` | `22daac3ddacfb7007b01b20fdd451f2655b4e3f89a4471920f3845c9814ee178` |
| `development/COL-APP-005_CORE_MIG006_008_BATCH_COLUMN_APPROVAL_Bilingual.md` | `e9ceef2d2992afd9f139986ab455ed1e98d8e2105de2b40871590c1245b1e8c3` |
| `development/RP-006_FOUNDATION_BOOTSTRAP_EXECUTION_PLAN_Bilingual.md` | `b8804c054b4781ee243c9359a6e89503d93340038795f61cf2b9a5533357d5d9` |
| `specifications/06_Modules/MOD-001_Core/Physical_Data_Dictionary.md` | `a86256168d55421174f8e77a99df8b598344bbfee7ecb65c1927859f1c19570c` |
| `specifications/06_Modules/MOD-001_Core/Physical_DB_Control_Catalog.md` | `acf78135a1faa267ed5768c92cbad61983071d473b56a30dd55af4a1d3cfb4c7` |
| `specifications/06_Modules/MOD-001_Core/Physical_DB_Traceability.md` | `c5f6e802907a0eeeae22400eb8935b043e06cbbc6db54bc86c48f839267260f9` |
| `specifications/06_Modules/MOD-001_Core/openapi/openapi.bundle.json` | `7c23f6a268e00889bafacc7c0ab978c1f654fcc5dfef4fc4f5370396dc86fd55` |
| `development/RP-005_VALIDATION_EVIDENCE_Bilingual.md` | `99d9abb88d82be8a4607201163fb86a2af7213c652c2c1c25c70a83e881b1508` |

## 5. Accountable treatment record

| Discipline | Precheck | Accountable status | Residual treatment |
|---|---|---|---|
| Architecture | PASS | System Owner authorizes documentation progression; independent Architecture review not recorded | Review migration dependency/ownership and production compatibility before T006 runtime |
| DBA | PASS-WITH-RISK | Independent DBA verdict not recorded | Validate PostgreSQL 18.4 DDL, locks, exclusions, partitions, concurrent indexes, rollback/recovery |
| Security | PASS-WITH-RISK | Independent Security verdict not recorded | Validate roles/grants, FORCE RLS, context helpers, pool reuse and secret/PII boundary |
| Backend | PASS-WITH-RISK | No migration code authored | Implement only the authorized task range after runtime gate |
| QA | PASS-WITH-RISK | Cases planned, not executed | Execute exact clean-apply/negative/drift suite and attach sanitized evidence |

System Owner approval is valid project authority but is not presented as independent specialist coverage. The residual risk is accepted only for continuing documentation; it is not runtime evidence.

## 6. Runtime entry conditions

- [x] Recoverable Git checkpoint `e4ba21bc8c6f37c45e1954967d5160b8cbb3f1c6` identifies the approved baseline; commit subject `chore: establish approved ERP readiness baseline`, 2026-07-30 Asia/Dhaka.
- [x] DEC-063..067 approve exact manifests for all 49 Core tables; every package records additional columns `NONE`.
- [ ] T006 branch contains only MIG-001..008; T007/T008 files do not exist early.
- [ ] Accountable DBA/Security/Architecture treatment is recorded against this exact contract or an approved delta.
- [ ] PostgreSQL 18.4/container digests and sanitized commands are captured.
- [ ] No production credential, production data or destructive production action is involved.

Until these conditions close, the permitted next action is documentation continuation (`DR-WP-003`) rather than Core runtime migration authoring/execution.

## 7. Verdict

`DR-WP-002 = COMPLETE / PASS-WITH-RISK` for documentation readiness. `RP006-T006 runtime = CONDITIONAL / NOT YET ACTIVATED`. Next controlled documentation work package: `DR-WP-003 MOD-002 Merchandising exact physical DB, OpenAPI and fixture readiness`.

## 8. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Validated Core physical/API/test contracts, recorded accountable boundaries and runtime conditions | PASS-WITH-RISK |
| 1.1.0 | 2026-07-30 | Applied DEC-062 owner approval gate and refreshed the controlled DR-002 hash | PASS-WITH-RISK |
| 1.2.0 | 2026-07-30 | Registered COL-APP-001 and refreshed the controlled DR-002 hash | PASS-WITH-RISK |
| 1.3.0 | 2026-07-30 | Recorded DEC-063 owner approval and froze the approved COL-APP-001/DR-002 hashes | PASS-WITH-RISK |
| 1.4.0 | 2026-07-30 | Registered pending COL-APP-002 and refreshed the controlled DR-002 hash | PASS-WITH-RISK |
| 1.5.0 | 2026-07-30 | Recorded DEC-064 owner approval and froze the approved COL-APP-002/DR-002 hashes | PASS-WITH-RISK |
| 1.6.0 | 2026-07-30 | Registered pending COL-APP-003 and refreshed the controlled DR-002 hash | PASS-WITH-RISK |
| 1.7.0 | 2026-07-30 | Recorded DEC-065 owner approval and froze the approved COL-APP-003/DR-002 hashes | PASS-WITH-RISK |
| 1.8.0 | 2026-07-30 | Registered pending COL-APP-004 and refreshed the controlled DR-002 hash | PASS-WITH-RISK |
| 1.9.0 | 2026-07-30 | Added compact 23-table COL-APP-005 batch gate and refreshed DR-002 hash | PASS-WITH-RISK |
| 2.0.0 | 2026-07-30 | Recorded DEC-066/067 batch approvals; validated 49/49 unique Core table IDs across approved packages | PASS-WITH-RISK |
| 2.1.0 | 2026-07-30 | Recorded recoverable initial Git checkpoint and isolated MIG-001 schema/ownership disposition | PASS-WITH-RISK |
