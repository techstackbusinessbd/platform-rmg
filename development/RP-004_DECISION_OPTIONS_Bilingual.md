# RP-004 Atomic Decision Options / RP-004 পারমাণবিক সিদ্ধান্তের বিকল্প

| Field | Value |
|---|---|
| Document ID | RP004-DEC-OPTIONS-001 |
| Version | 1.1.0 |
| Date | 2026-07-28 |
| Status | RP004-DEC-001 OPTION B APPROVED — staged inventory execution authorized; OpenAPI authoring not granted |
| Authority | RP-004 plan v1.1.0 approved; options preparation only |
| OpenAPI authoring authority | NOT GRANTED |
| Implementation authority | NOT GRANTED |

## 1. Decision protocol

এই document approved RP-004 plan-এর atomic decision queue অনুসরণ করে। একটি option explicitভাবে approve না হওয়া পর্যন্ত কোনো operation authoritative নয় এবং কোনো OpenAPI YAML/JSON লেখা যাবে না। Selected option শুধু documentation inventory execution authorize করবে; endpoint/code implementation নয়।

## 2. RP004-DEC-001 — Core operation-inventory construction strategy

### Decision required

Foundation/Core-এর exact operation inventory কোন governed construction strategy-তে তৈরি হবে, যাতে atomic requirement, permission, workflow, error, RP-003 physical boundary এবং future RP-005 test topic ছাড়া কোনো endpoint infer না হয়?

### Fixed boundaries applying to every option

- Final inventory-তে প্রতিটি included operation-এর stable `CORE-API-*`, method/path intent, actor, permission, tenant/scope, lifecycle purpose, atomic authority এবং test topic লাগবে।
- Protected bootstrap CLI application API হবে না।
- Buyer scope MOD-002 পর্যন্ত excluded।
- Line-to-Floor production association Core API নয়।
- HR/SCIM adapter, unapproved OAuth2 integration এবং business-module operations excluded।
- Database tables থেকে automatic CRUD inference prohibited।
- Current three-operation Markdown draft authority নয়।
- Inventory approval OpenAPI authoring বা implementation authority নয়।

## 3. Options

### Option A — One-pass complete Core inventory

সব in-scope Core requirement/workflow একবারে analyse করে একটি complete inventory draft তৈরি, তারপর একবারে cross-discipline review/freeze।

Advantages:

- একক holistic dependency view।
- Duplicate/overlapping operation detection সহজ।
- Final freeze cycle কম হতে পারে।

Disadvantages:

- Review batch বড় এবং cognitively heavy।
- Early misunderstanding বহু operation-এ ছড়িয়ে পড়তে পারে।
- Feedback ও correction দেরিতে আসে।

Risk: Medium — large-batch omission/rework risk.

### Option B — Staged domain-slice inventory with one final freeze (Recommended)

Shared conventions/authority index আগে; এরপর ordered slices-এ inventory draft ও review। সব slice complete হলে cross-slice deduplication, traceability reconciliation এবং এক final inventory freeze।

Proposed slice order:

1. Authentication, session and protected bootstrap boundary.
2. Invitation, provisioning, activation and reconciliation.
3. Tenant, membership and typed organization hierarchy/context.
4. Roles, permissions, assignments and access governance.
5. Emergency access and recertification.
6. Tenant/global settings and privileged approval.
7. Audit query/export and governed operational evidence.
8. Cross-slice shared commands, errors, context and exclusions reconciliation.

Advantages:

- Smaller reviewable batches and earlier defect discovery।
- Security/permission/scope reviewers relevant slice-এ focus করতে পারেন।
- RP-002/RP-003 traceability gaps দ্রুত দৃশ্যমান হয়।
- Final one-time freeze preserves a coherent authoritative inventory।

Disadvantages:

- Strict shared naming/deduplication discipline প্রয়োজন।
- Interim slice drafts authoritative নয়—এটি consistently communicate করতে হবে।
- Cross-slice reconciliation একটি mandatory extra step।

Risk: Low/Medium — controlled by shared registry and final freeze.

### Option C — Minimum bootstrap/auth inventory first; defer remaining Core operations

শুধু login/session/bootstrap/invitation-এর minimum inventory freeze; organization/RBAC/settings/audit পরে পৃথক expansion।

Advantages:

- ছোট initial scope।
- Authentication flow দ্রুত review করা যায়।

Disadvantages:

- RP-004 complete Core gate পূরণ করে না।
- `/auth/me`, authorization, setting and audit contracts incomplete authority-তে আটকে যায়।
- Later expansion-এ shared schema/security/versioning redesign risk বেশি।
- Implementation pressure incomplete contract-কে production authority বানাতে পারে।

Risk: High — partial-contract drift and premature implementation risk.

## 4. Comparison

| Criterion | Option A | Option B | Option C |
|---|---|---|---|
| Full Core coverage before final freeze | Yes | Yes | No |
| Review batch size | Large | Small/controlled | Small initially |
| Early defect discovery | Medium | High | High only for auth slice |
| Cross-domain consistency | High after one pass | High after mandatory reconciliation | Low until later expansion |
| Rework risk | Medium/High | Low/Medium | High |
| Premature implementation pressure | Medium | Low | High |
| Recommended | No | **Yes** | No |

## 5. Recommendation

**Option B recommended:** staged domain-slice inventory with a shared ID/authority registry, per-slice review and one mandatory final cross-slice reconciliation/freeze। এটি complete Core coverage বজায় রেখে reviewability, early error detection এবং security/scope governance উন্নত করে।

## 6. Approval effect

Option B approved হলে authority সীমিত থাকবে:

- Documentation-only operation inventory তৈরি করা যাবে।
- Stable ID candidates, inclusion/exclusion rationale ও atomic traceability draft করা যাবে।
- Interim slice inventory `DRAFT — NON-AUTHORITATIVE` থাকবে।
- Final inventory freeze-এর আগে cross-slice reconciliation ও review লাগবে।
- OpenAPI YAML/JSON, endpoint implementation, code, test, SQL, migration, seed বা infrastructure তৈরি করা যাবে না।
- `RP004-DEC-002` options only RP004-DEC-001 inventory execution/freeze evidence-এর পরে প্রস্তুত হবে।

## 7. Required decision statement

```text
RP004-DEC-001 Option A / Option B / Option C approved.

Approved scope:
Documentation-only Core operation-inventory construction strategy.

OpenAPI authoring authority:
NOT GRANTED.

Implementation authority:
NOT GRANTED.
```

## 8. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-28 | Created A/B/C construction-strategy options for RP004-DEC-001 after RP-004 plan approval | OPTION SELECTION REQUIRED |
| 1.1.0 | 2026-07-28 | Recorded Project Owner approval of Option B staged domain-slice inventory with mandatory final reconciliation/freeze | DOCUMENTATION INVENTORY AUTHORIZED; OPENAPI AUTHORING/IMPLEMENTATION NOT GRANTED |
