# RP-007: Foundation Implementation Approval Package / Foundation বাস্তবায়ন অনুমোদন প্যাকেজ

| Field | Value |
|---|---|
| Document ID | RP007-D02 |
| Version | 1.2.0 |
| Date | 2026-07-29 |
| Status | RP-008 OWNER APPROVAL RECORDED |
| Current gate | GO — RP006-T001..T005 ONLY |

## 1. Purpose / উদ্দেশ্য

এই প্যাকেজটি Foundation implementation শুরুর আগে প্রয়োজনীয় accountable সিদ্ধান্ত ও exact execution boundary এক জায়গায় রেকর্ড করার জন্য। এটি নিজে কোনো approval, code change, migration, executable DDL, seed, infrastructure execution বা production change অনুমোদন করে না।

## 2. Current position / বর্তমান অবস্থা

- RP-004, RP-005, RP-006 এবং RP-007 documentation package review-ready।
- Technical precheck formal accountable review-এর বিকল্প নয়।
- DEC-010, DEC-011, controlled baseline বনাম .agents নির্দেশনার conflict এবং exact implementation tranche এখনো অনুমোদিত নয়।
- নিচের mandatory decisions RP-008-এর মাধ্যমে T001..T005-এর জন্য পূর্ণ হয়েছে; T006+ এখনো NO-GO।

## 3. DEC-010 — Delete lifecycle policy

### Option A — Governed lifecycle by record class (Recommended)

- Approved transaction/history physical delete হবে না; deactivate, revoke, cancel, void বা supersede ব্যবহার হবে।
- Physical delete শুধু ephemeral/uncommitted setup-test data অথবা approved retention, legal-hold ও purge workflow-তে অনুমোদিত হবে।
- Foreign key default হবে RESTRICT/NO ACTION; CASCADE কেবল explicitly named aggregate-এর জন্য।
- Governed resource-এর জন্য generic DELETE endpoint থাকবে না।

সুবিধা: auditability ও transaction-history protection সর্বোচ্চ।  
অসুবিধা: lifecycle state এবং purge governance implementation প্রয়োজন।

### Option B — Soft delete by default

সুবিধা: implementation তুলনামূলক সহজ।  
অসুবিধা: uniqueness, reporting, restoration এবং retention semantics অস্পষ্ট হতে পারে।

### Option C — Defer

ফলাফল: database/API implementation blocked থাকবে।

**DEC-010 selection:** A — APPROVED by Project Owner/User on 2026-07-29  
**Conditions or exception:** Per-entity conformance and implementation verification remain required.

## 4. DEC-011 — API versioning contract

### Option A — URL major versioning (Recommended)

- Public API base path হবে /api/v1।
- Backward-compatible additive change v1-এ থাকতে পারবে।
- Breaking change v2 এবং governed migration/deprecation window ছাড়া হবে না।
- Sunset notice, compatibility test এবং consumer migration evidence লাগবে।

### Option B — Header-based versioning

সুবিধা: URL স্থিতিশীল।  
অসুবিধা: gateway, cache, observability ও client debugging জটিল।

### Option C — No formal versioning

ফলাফল: enterprise API contract গ্রহণযোগ্য নয়; implementation blocked থাকবে।

**DEC-011 selection:** A — APPROVED by Project Owner/User on 2026-07-29  
**Conditions:** Architecture conformance and implementation verification remain required.

## 5. Controlled baseline versus .agents conflict

### Option A — Synchronize .agents to controlled baseline (Recommended)

- .agents/AGENTS.md-এর Laravel 12 reference পরিবর্তন করে approved Laravel 13 / PHP 8.5 baseline করা হবে।
- .agents/SYS-003-এর default admin বা default SUPER_ADMIN bootstrap নির্দেশনা supersede করা হবে।
- Replacement হবে protected, named, one-time, 30-minute expiring invitation; intended identity/scope, MFA, atomic seal এবং no default password বাধ্যতামূলক।
- Exceptional re-bootstrap আলাদা governed approval ছাড়া চালানো যাবে না।

### Option B — Let .agents override controlled specifications

ফলাফল: approved baseline এবং identity-security contract পুনরায় review করতে হবে; recommended নয়।

### Option C — Leave conflict unresolved

ফলাফল: implementation NO-GO।

**Conflict selection:** A — APPROVED and synchronized on 2026-07-29  
**Conditions:** Controlled specifications remain authoritative.

## 6. Accountable review record

Technical precheck-কে reviewer approval হিসেবে গণ্য করা যাবে না। একই ব্যক্তি একাধিক role নিলে সেটি independent review নয়; সেই limitation আলাদাভাবে গ্রহণ করতে হবে।

| Package | Required accountable roles | Decision | Reviewer identity and date |
|---|---|---|---|
| RP-004 | Backend, Security, Architecture, Product | PASS-WITH-RISK | Abdul Khaled / 255776; 2026-07-29, Asia/Dhaka; RP-008 limited internal review |
| RP-005 | QA, Product, Security, Architecture, Backend | PASS-WITH-RISK | Abdul Khaled / 255776; 2026-07-29, Asia/Dhaka; RP-008 limited internal review |
| RP-006 | Engineering, DevOps, Security, DBA, Product | PASS-WITH-RISK | Abdul Khaled / 255776; 2026-07-29, Asia/Dhaka; T001..T005 only |

**Non-independent same-person coverage accepted:** YES — superseded prior NO through exact RP-008 approval; T001..T005 only  
**Accepted by and date:** Abdul Khaled / Employee ID 255776; 2026-07-29 11:26:40 +06:00, Asia/Dhaka

## 7. Exact implementation tranche

### Option A — RP006-T001 through RP006-T005 only (Recommended)

Scope: inventory, baseline scaffold, dependency pinning, local environment template, CI/static-quality baseline।

Allowed future targets:

- /backend
- /web
- /infrastructure/compose.local.yml
- scoped Dockerfiles and configuration templates
- /.github/workflows
- exact root configuration/documentation required by T001-T005
- /development/evidence

Explicitly excluded:

- T006 and later tasks
- migrations, executable DDL, database roles, RLS and seed
- authentication/business features and ERP modules
- production deployment or production data
- real credentials or secrets
- unlisted dependency or architecture changes

### Option B — RP006-T001 through RP006-T010

Includes early database/authentication work; risk and review surface materially increases।

### Option C — RP006-T001 through RP006-T021

Full Core tranche; current evidence and unresolved controls অনুযায়ী recommended নয়।

**Implementation tranche selection:** A — AUTHORIZED through RP-008; T001..T005 only  
**Exact task IDs:** RP006-T001, RP006-T002, RP006-T003, RP006-T004, RP006-T005

## 8. Mandatory controls for recommended Option A

1. Existing-file inventory এবং target manifest আগে capture করতে হবে।
2. Runtime/dependency versions ও image digests resolve, verify এবং pin করতে হবে।
3. Network download বা dependency installation প্রয়োজন হলে আলাদা operational approval নিতে হবে।
4. Environment example-এ secret থাকবে না; generated secret commit করা যাবে না।
5. CI token/permission least-privilege হবে এবং untrusted code privileged context-এ চলবে না।
6. Local Compose project, ports, volumes ও data isolation documented হবে।
7. প্রতিটি changed file RP006-T001..T005 task এবং evidence item-এর সাথে traceable হবে।
8. Rollback কেবল newly created/approved targets-এ সীমাবদ্ধ থাকবে; user-owned unrelated change preserve করতে হবে।
9. T006 শুরুর আগে নতুন accountable gate review বাধ্যতামূলক।

## 9. Evidence required before tranche closure

- version, digest ও compatibility evidence
- pre-change inventory এবং exact changed-target manifest
- lockfiles এবং dependency resolution evidence
- backend/frontend build, lint ও test outputs যেখানে প্রযোজ্য
- Compose configuration validation ও isolated local smoke evidence
- secret/dependency/container scan evidence
- specification-alignment এবং residual-risk record
- rollback record
- explicit proof that no DB schema, seed, feature, business module or production change was included

## 10. Exact approval statement

নিচের statement সম্পূর্ণ না হলে কোনো implementation authority তৈরি হবে না:

> I approve DEC-010 option ___ and DEC-011 option ___. I approve .agents conflict option ___. I record the RP-004, RP-005 and RP-006 review decisions shown in Section 6, including the stated non-independent review limitation [YES/NO/NA]. I authorize implementation tranche option ___, limited exactly to tasks __________________. I accept the controls, evidence requirements, exclusions and rollback boundary in this package. No authority is granted beyond the selected task IDs.

| Approval field | Required value |
|---|---|
| Accountable approver name | Abdul Khaled |
| Role/authority | Project Owner/Internal Reviewer — Abdul Khaled, Employee ID 255776 |
| Approval date and timezone | 2026-07-29 11:26:40 +06:00, Asia/Dhaka |
| Selected task IDs | RP006-T001..T005 only |
| Conditions/exceptions | RP-008 Sections 6-7; no additional condition |
| Rollback authority/owner | Project Owner authorizes scoped executor rollback inside approved isolated targets |

If Option A is selected, authority is limited to RP006-T001..T005 and expressly excludes T006+, migrations, DDL, RLS, seed, authentication/business features, ERP modules and production execution.

### Recorded Project Owner/User direction

On 2026-07-29 the Project Owner/User first selected the recommended options and later explicitly approved RP-008. RP-008 supersedes the earlier non-independent NO for this tranche only, records conditional internal PASS-WITH-RISK reviews and authorizes RP006-T001..T005. Independent acceptance remains mandatory before T006 and release/production.

## 11. Gate validation checklist

- [x] DEC-010 selected and conditions recorded
- [x] DEC-011 selected and conditions recorded
- [x] .agents conflict treatment selected and synchronized
- [x] RP-004 conditional internal decision recorded through RP-008
- [x] RP-005 conditional internal decision recorded through RP-008
- [x] RP-006 conditional internal decision recorded for T001..T005
- [x] non-independent limitation explicitly rejected
- [x] exact tranche and task IDs recorded
- [x] approver identity, authority, date and rollback owner recorded
- [x] no contradictory condition remains inside T001..T005
- [x] approval copied into the governed decision/evidence register before execution

## 12. Revision history

Fast-track owner decision is consolidated in [RP-008 Consolidated Document Review and Owner Approval](RP-008_CONSOLIDATED_DOCUMENT_REVIEW_AND_OWNER_APPROVAL_Bilingual.md). RP-008 does not authorize execution until its exact owner statement is supplied and recorded.

| Version | Date | Change | Gate effect |
|---|---|---|---|
| 1.0.0 | 2026-07-29 | Created bounded decision and implementation-approval package | No approval inferred; implementation remains NO-GO |
| 1.1.0 | 2026-07-29 | Recorded recommended Option A selections, synchronized agent guidance and bounded T001..T005 intent | Accountable package reviews remain missing; implementation NO-GO |
| 1.2.0 | 2026-07-29 | Recorded RP-008 owner approval and conditional internal review exception | GO — T001..T005 ONLY |
