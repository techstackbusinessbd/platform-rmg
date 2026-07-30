# RP-004 Core Operation Inventory / Core Operation তালিকা

| Field | Value |
|---|---|
| Document ID | RP004-D01 |
| Version | 1.0.0 |
| Date | 2026-07-28 |
| Status | FROZEN — SLICE 8 APPROVED; INCLUDED OPERATIONS GOVERNED BY RP-004 FINAL INVENTORY |
| Decision authority | RP004-DEC-001 Option B approved |
| OpenAPI authoring authority | NOT GRANTED |
| Implementation authority | NOT GRANTED |

## 1. Inventory rules

1. `CORE-API-*` values are stable candidate inventory IDs, not approved operations or `operationId` values.
2. Method/path values are contract intent candidates only; OpenAPI authoring requires later RP004 decisions and approval.
3. Each included candidate requires atomic requirement/workflow/permission/error and RP-003 boundary evidence.
4. System timers, after-commit effects and protected CLI commands are recorded as non-API dispositions, not fake endpoints.
5. Table CRUD inference is prohibited.
6. Interim slices are non-authoritative. Only final cross-slice reconciliation, review and freeze can produce RP004-D01 acceptance evidence.

## 2. Slice register

| Slice | Scope | Status | Candidate included operations | Explicit non-API dispositions |
|---:|---|---|---:|---:|
| 1 | Authentication, session and protected-bootstrap boundary | CANDIDATE COMPLETE — REVIEW REQUIRED | 23 | 7 |
| 2 | Invitation, provisioning, activation and reconciliation | PENDING | 0 | 0 |
| 3 | Tenant, membership and typed organization hierarchy/context | PENDING | 0 | 0 |
| 4 | Roles, permissions, assignments and access governance | PENDING | 0 | 0 |
| 5 | Emergency access and recertification | PENDING | 0 | 0 |
| 6 | Tenant/global settings and privileged approval | PENDING | 0 | 0 |
| 7 | Audit query/export and governed operational evidence | PENDING | 0 | 0 |
| 8 | Cross-slice shared commands/errors/context and exclusion reconciliation | PENDING | 0 | 0 |

## 3. Slice 1 candidate operations

All paths are under `/api/v1`. Exact request/response components, security-scheme representation, rate limits, idempotency and concurrency remain blocked by RP004-DEC-002..009.

| Candidate ID | Method/path intent | Purpose | Actor/auth boundary | Atomic authority | Permission/scope | Key error topics | RP-003 boundary | Status |
|---|---|---|---|---|---|---|---|---|
| CORE-API-101 | POST `/bootstrap/activate` | Intended administrator consumes valid one-time bootstrap invitation and completes sealed setup | Invitation recipient; public verifier flow plus mandatory MFA/setup transaction | CORE-FR-124/125/207; CORE-RULE-027 | No application permission; intended invitation identity/scope only | CORE-ERR-004/005/014/025/026/032 | CORE-DB-102/103/110/111..115/119/144; bootstrap permanently seals | DRAFT CANDIDATE |
| CORE-API-102 | POST `/auth/login` | Establish approved stateful web session after password/MFA/risk evaluation | Eligible named web user; Sanctum stateful session channel | CORE-FR-126/127/133/213/220/221/222/223; CORE-NFR-107/119/124..135/138/141..144 | Public authentication; eligibility/tenant context server-derived | CORE-ERR-004/010/021/027/028/031/032/036 | CORE-DB-102/103/111..117/149; no secret/blind-index exposure | DRAFT CANDIDATE |
| CORE-API-103 | GET `/auth/me` | Return safe authenticated identity, effective roles and authorized contexts | Authenticated named user | CORE-FR-138/159; CORE-NFR-119 | SELF; server-derived active memberships/assignments | CORE-ERR-001/003/034/035 | CORE-DB-102/103/110/129; no credential material | DRAFT CANDIDATE |
| CORE-API-104 | POST `/auth/logout` | Revoke current server session and clear client authentication state | Authenticated named user | CORE-FR-128; CORE-FR-224 | SELF/current session | CORE-ERR-001/034/035 | CORE-DB-117; redacted audit after commit | DRAFT CANDIDATE |
| CORE-API-105 | POST `/auth/password-reset-requests` | Request enumeration-safe reset delivery | Public named-user recovery flow | CORE-FR-129/208/209; CORE-NFR-119/124/136/140 | Public; account existence never disclosed | CORE-ERR-004/027; internal CORE-ERR-029/030 | CORE-DB-102/116; raw verifier never stored/exposed | DRAFT CANDIDATE |
| CORE-API-106 | POST `/auth/password-resets` | Consume valid reset verifier and set compliant password without auto-login | Public holder of valid single-use verifier | CORE-FR-130/208/209/210/224; CORE-NFR-119..123/136/139/140/147 | Verifier-bound canonical identity; no authenticated session implied | CORE-ERR-004/029/030 | CORE-DB-111/112/116/117; atomic credential change/session revoke | DRAFT CANDIDATE |
| CORE-API-107 | POST `/auth/password-change` | Authenticated self changes password after current-secret/reauth controls | Authenticated named user | CORE-FR-131/224; CORE-NFR-119..123/131/139/140/147 | SELF; recent authentication/current secret | CORE-ERR-001/004/010/034/035 | CORE-DB-111/112/117; revoke affected sessions after commit | DRAFT CANDIDATE |
| CORE-API-108 | GET `/auth/authenticators` | List safe current authenticator metadata | Authenticated named user | CORE-FR-132/211/212/213/214/215; CORE-NFR-119/134/145 | SELF | CORE-ERR-001/010/034/035 | CORE-DB-113; never expose secret, OTP, QR or private key | DRAFT CANDIDATE |
| CORE-API-109 | POST `/auth/authenticator-enrollments` | Begin enrollment of an allowed authenticator type | Authenticated user with recent reauth/existing-factor step-up where applicable | CORE-FR-132/211/212/214; CORE-NFR-131..135/144/145 | SELF; tier/type allowlist | CORE-ERR-004/010/031/032 | CORE-DB-113; pending envelope/metadata only | DRAFT CANDIDATE — decomposition review |
| CORE-API-110 | POST `/auth/authenticator-enrollments/{enrollment_id}/complete` | Verify challenge and activate enrolled authenticator | Same authenticated enrollment owner | CORE-FR-132/133/211/212/213/214; CORE-NFR-131..135/144/145 | SELF; enrollment-bound | CORE-ERR-004/010/031/032 | CORE-DB-113; atomic activation; no secret audit | DRAFT CANDIDATE — decomposition review |
| CORE-API-111 | POST `/auth/authenticators/{authenticator_id}/revoke` | Revoke one authenticator without violating tier minimum | Authenticated owner with recent reauth/step-up | CORE-FR-214/215; CORE-NFR-131/145 | SELF | CORE-ERR-001/003/005/010/032 | CORE-DB-113; lifecycle revoke, not physical deletion | FROZEN — REC-002 B |
| CORE-API-112 | POST `/auth/mfa-challenges/{challenge_id}/verify` | Verify authentication or privileged step-up challenge | Challenged named user | CORE-FR-133/213; CORE-NFR-131..135/144 | Challenge/identity/context-bound | CORE-ERR-004/010/031/033 | CORE-DB-113/115; replay-safe and no partial state | DRAFT CANDIDATE |
| CORE-API-113 | POST `/auth/recovery-code-sets` | Regenerate exactly one new recovery-code set and revoke unused predecessor set | Authenticated named user with required step-up | CORE-FR-216; CORE-NFR-131/133/145 | SELF | CORE-ERR-001/004/010/031/033 | CORE-DB-114/115; codes shown once, hashes stored | DRAFT CANDIDATE |
| CORE-API-114 | POST `/auth/mfa-recovery-requests` | Submit governed MFA recovery/reset request | Named user or authorized recovery maker | CORE-FR-134/217/218; CORE-NFR-131/145/146/148 | `core.mfa.recovery.request`; SELF/GRANTABLE | CORE-ERR-002/003/004/010/011/033 | CORE-DB-113/114/115/130; maker/checker evidence | DRAFT CANDIDATE |
| CORE-API-115 | POST `/auth/mfa-recovery-requests/{request_id}/approve` | Independent checker approves current recovery request | Security Administrator with Tier-1 step-up | CORE-FR-134/217/218; CORE-NFR-131/145/146/148 | `core.mfa.recovery.approve`; GRANTABLE; no maker/target self-approval | CORE-ERR-002/003/005/010/011/012/033 | CORE-DB-113/130; approval binds immutable target/version | DRAFT CANDIDATE |
| CORE-API-116 | POST `/auth/mfa-recovery-requests/{request_id}/reject` | Independent checker rejects recovery request with reason | Security Administrator with Tier-1 step-up | CORE-FR-134/217; CORE-NFR-131/145 | `core.mfa.recovery.approve`; GRANTABLE | CORE-ERR-002/003/005/010/012 | CORE-DB-130; no factor/session mutation | DRAFT CANDIDATE |
| CORE-API-117 | RETIRED — no public path | Successful approval invokes trusted one-time recovery apply within the governed transaction/system boundary | Trusted system only | CORE-FR-134/218/224; CORE-NFR-145/146/148 | Non-API disposition | CORE-ERR-003/005/011/012/033 | CORE-DB-113/117/130; atomic, no partial state | TOMBSTONE — REC-003 B; ID MUST NOT BE REUSED |
| CORE-API-118 | GET `/sessions` | List authenticated user's safe active session metadata | Authenticated named user | CORE-FR-135/219; CORE-NFR-119/127..130/138 | `core.session.view.self`; SELF | CORE-ERR-001/034/035 | CORE-DB-117; safe device/time/context only | DRAFT CANDIDATE |
| CORE-API-119 | POST `/sessions/{session_id}/revoke` | Revoke one owned active session | Authenticated named user | CORE-FR-136/219/224 | `core.session.revoke.self`; SELF | CORE-ERR-001/003/005/034/035 | CORE-DB-117; terminal lifecycle transition | DRAFT CANDIDATE |
| CORE-API-120 | POST `/users/{user_id}/sessions/revoke` | Revoke target user's active sessions with reason | Authorized Security Administrator | CORE-FR-137/224; CORE-NFR-131/138 | `core.session.revoke.any`; GRANTABLE; step-up where privileged | CORE-ERR-002/003/004/010 | CORE-DB-102/103/117; audit and after-commit invalidation | DRAFT CANDIDATE |
| CORE-API-121 | GET `/contexts` | List only active organization contexts assigned to current user | Authenticated named user | CORE-FR-138/159; CORE-NFR-107 | SELF/assigned contexts | CORE-ERR-001/003/034/035 | CORE-DB-103/110; server-derived scope | DRAFT CANDIDATE |
| CORE-API-122 | POST `/context-switches` | Switch to one assigned active organization context and rotate session identifier | Authenticated named user | CORE-FR-139/223; CORE-NFR-107/131 | `core.context.switch`; SELF/assigned context | CORE-ERR-001/003/004/007/008/010 | CORE-DB-103/104..110/117; transaction/audit after commit | DRAFT CANDIDATE |
| CORE-API-123 | POST `/auth/reauthentication` | Establish recent authentication/step-up evidence for privileged commands | Authenticated named user | CORE-FR-133/214/217/223; CORE-NFR-131 | SELF; factor/tier/context-bound | CORE-ERR-001/004/010/031/034/035 | CORE-DB-113/117; rotate session ID; no reusable secret response | DRAFT CANDIDATE — representation review |

## 4. Slice 1 explicit non-API dispositions

| Disposition ID | Source authority | Non-API decision | Rationale/status |
|---|---|---|---|
| CORE-API-EXCL-001 | CORE-FR-122 | Read initialization/bootstrap state | Protected installation/CLI operation; no public/admin API |
| CORE-API-EXCL-002 | CORE-FR-123/205/206 | Issue one-time bootstrap invitation | Protected CLI/operator command only; no application permission |
| CORE-API-EXCL-003 | CORE-FR-207 | Re-enable sealed bootstrap | Prohibited; exceptional recovery needs separately approved break-glass contract |
| CORE-API-EXCL-004 | CORE-FR-220/221 | Enforce idle/absolute expiry | Server/session middleware/system behavior, not client command endpoint |
| CORE-API-EXCL-005 | CORE-FR-222 | Enforce concurrent-session maximum/oldest eviction | Atomic authentication-system behavior within session creation |
| CORE-API-EXCL-006 | CORE-FR-223 | Periodic active-session identifier rotation | Server middleware/security behavior; login/context elevation mapped to owning operations |
| CORE-API-EXCL-007 | CORE-FR-224 | Cross-lifecycle session revocation after password/status/role/scope/security commit | After-commit invariant mapped to each governing command, not a generic public API |

## 5. Slice 1 open review questions

| Question ID | Topic | Blocks |
|---|---|---|
| RP004-S1-Q01 | Whether authenticator enrollment begin/complete remains two operations and exact enrollment identifier exposure | CORE-API-109/110; RP004-DEC-002/008 |
| RP004-S1-Q02 | Whether authenticator lifecycle revoke uses DELETE or explicit revoke command path | CORE-API-111; RP004-DEC-001 final reconciliation |
| RP004-S1-Q03 | Whether recovery approval and apply remain separate public/service operations | CORE-API-115..117; maker-checker and service boundary |
| RP004-S1-Q04 | Exact recent-reauthentication/step-up representation: dedicated operation versus challenge flow | CORE-API-123 and all privileged operations |
| RP004-S1-Q05 | Whether bootstrap activation shares routine invitation activation components without sharing authority/path | CORE-API-101 and Slice 2 activation |

No question may be silently resolved by framework convention. Options/impact/approval are required during slice review or the relevant later RP004 decision.

## 6. Slice 1 atomic coverage index

| Exact atomic authority | Candidate/disposition coverage |
|---|---|
| CORE-FR-122 | CORE-API-EXCL-001 |
| CORE-FR-123, CORE-FR-205, CORE-FR-206 | CORE-API-EXCL-002 |
| CORE-FR-124, CORE-FR-125, CORE-FR-207 | CORE-API-101; sealed re-enable additionally CORE-API-EXCL-003 |
| CORE-FR-126, CORE-FR-127, CORE-FR-133, CORE-FR-213, CORE-FR-220, CORE-FR-221, CORE-FR-222, CORE-FR-223 | CORE-API-102 plus system dispositions CORE-API-EXCL-004..006 |
| CORE-FR-128 | CORE-API-104 |
| CORE-FR-129, CORE-FR-208, CORE-FR-209 | CORE-API-105 |
| CORE-FR-130, CORE-FR-208, CORE-FR-209, CORE-FR-210, CORE-FR-224 | CORE-API-106; after-commit invariant CORE-API-EXCL-007 |
| CORE-FR-131 | CORE-API-107 |
| CORE-FR-132, CORE-FR-211, CORE-FR-212, CORE-FR-213, CORE-FR-214, CORE-FR-215 | CORE-API-108..111 |
| CORE-FR-133, CORE-FR-213 | CORE-API-112/123 |
| CORE-FR-216 | CORE-API-113 |
| CORE-FR-134, CORE-FR-217, CORE-FR-218 | CORE-API-114..117 |
| CORE-FR-135, CORE-FR-219 | CORE-API-118 |
| CORE-FR-136 | CORE-API-119 |
| CORE-FR-137 | CORE-API-120 |
| CORE-FR-138 | CORE-API-103/121 |
| CORE-FR-139, CORE-FR-223 | CORE-API-122 |
| CORE-FR-224 | CORE-API-104/106/107/117/119/120 and CORE-API-EXCL-007 |

## 7. Slice validation record

| Check | Result |
|---|---|
| Candidate included IDs | 23; `CORE-API-101..123`; unique |
| Explicit non-API dispositions | 7; `CORE-API-EXCL-001..007`; unique |
| Atomic functional source coverage | CORE-FR-122..139 and CORE-FR-205..224 mapped to candidate/disposition rows |
| Permission boundary | SELF/GRANTABLE session/MFA/context permissions mapped; bootstrap has no application permission |
| Protected bootstrap CLI boundary | Preserved |
| OpenAPI artifact created | No |
| Implementation artifact created | No |
| Slice authority | DRAFT — NON-AUTHORITATIVE; review required |

## 8. Next staged action

Review Slice 1 candidate inventory and resolve/approve its open questions. Slice 2 may be drafted in parallel only as a non-authoritative candidate; final inventory freeze requires all eight slices, cross-slice deduplication, full atomic coverage and named review.

## 9. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-28 | Applied approved Slice 8 reconciliation: explicit authenticator revoke command and CORE-API-117 tombstone | FROZEN INPUT |
| 0.1.0 | 2026-07-28 | Created shared staged registry and Slice 1 authentication/session/protected-bootstrap candidate inventory under approved RP004-DEC-001 Option B | DRAFT — NON-AUTHORITATIVE; SLICE 1 REVIEW REQUIRED |
