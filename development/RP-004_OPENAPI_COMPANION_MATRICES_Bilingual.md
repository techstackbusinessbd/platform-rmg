# RP-004 Core OpenAPI Companion Matrices / সহায়ক ম্যাট্রিক্স

| Field | Value |
|---|---|
| Version | 1.1.0 |
| Status | SPECIALIST TECHNICAL REVIEW COMPLETE — PASS-WITH-RISK; FORMAL HUMAN APPROVAL PENDING |
| Included operations | 110 |
| Implementation authority | NOT GRANTED |

## Contract-wide behavior matrix

| Concern | Frozen contract |
|---|---|
| Authentication | Web secure Sanctum cookie plus CSRF; mobile scoped expiring device-bound bearer; public exceptions explicit |
| Authorization | Atomic permission and server-derived tenant/organization scope; request context is never authority |
| Concurrency | PATCH/versioned mutations require strong `If-Match`; mismatch returns conflict without overwrite |
| Idempotency | Every operation declares REQUIRED/NOT_REQUIRED; required operations use tenant+actor+operation+key scope and 86400-second documented TTL |
| Pagination | `page` and `per_page`; 1..100, default 25; typed filters and sort allowlists only |
| Envelope | Controlled success/error envelopes; stable English codes, localized safe messages, correlation ID |
| Audit | Actor/system identity, tenant/context, action, target, before/after or classified delta, time, outcome and correlation provenance; secrets redacted |
| PII/secrets | No credential, OTP, recovery code, raw verifier, blind index, secret value or reusable reauth evidence in response/audit |

## Operation traceability matrix

| Operation | Security boundary | Behavior controls | Error authority | Audit/physical traceability |
|---|---|---|---|---|
| CORE-API-101 | Explicit public/verifier boundary | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-004 | CORE-DB-102/103/110/111..115/119/144; correlated redacted audit |
| CORE-API-102 | Explicit public/verifier boundary | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-004 | CORE-DB-102/103/111..117/149; correlated redacted audit |
| CORE-API-103 | Authenticated; CORE-DB-102/103/110/129; no credential material | server-derived scope | CORE-ERR-001 | CORE-DB-102/103/110/129; correlated redacted audit |
| CORE-API-104 | Authenticated; CORE-DB-117; redacted audit after commit | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-001 | CORE-DB-117; correlated redacted audit |
| CORE-API-105 | Explicit public/verifier boundary | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-004; CORE-ERR-029 | CORE-DB-102/116; correlated redacted audit |
| CORE-API-106 | Explicit public/verifier boundary | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-004 | CORE-DB-111/112/116/117; correlated redacted audit |
| CORE-API-107 | Authenticated; CORE-DB-111/112/117; revoke affected sessions after commit | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-001 | CORE-DB-111/112/117; correlated redacted audit |
| CORE-API-108 | Authenticated; CORE-DB-113; never expose secret, OTP, QR or private key | server-derived scope | CORE-ERR-001 | CORE-DB-113; correlated redacted audit |
| CORE-API-109 | Authenticated; CORE-DB-113; pending envelope/metadata only | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-004 | CORE-DB-113; correlated redacted audit |
| CORE-API-110 | Authenticated; CORE-DB-113; atomic activation; no secret audit | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-004 | CORE-DB-113; correlated redacted audit |
| CORE-API-111 | Authenticated; CORE-DB-113; lifecycle revoke, not physical deletion | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-001 | CORE-DB-113; correlated redacted audit |
| CORE-API-112 | Authenticated; CORE-DB-113/115; replay-safe and no partial state | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-004 | CORE-DB-113/115; correlated redacted audit |
| CORE-API-113 | Authenticated; CORE-DB-114/115; codes shown once, hashes stored | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-001 | CORE-DB-114/115; correlated redacted audit |
| CORE-API-114 | Authenticated; CORE-DB-113/114/115/130; maker/checker evidence | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-002 | CORE-DB-113/114/115/130; correlated redacted audit |
| CORE-API-115 | Authenticated; CORE-DB-113/130; approval binds immutable target/version | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-002 | CORE-DB-113/130; correlated redacted audit |
| CORE-API-116 | Authenticated; CORE-DB-130; no factor/session mutation | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-002 | CORE-DB-130; correlated redacted audit |
| CORE-API-118 | Authenticated; CORE-DB-117; safe device/time/context only | server-derived scope | CORE-ERR-001 | CORE-DB-117; correlated redacted audit |
| CORE-API-119 | Authenticated; CORE-DB-117; terminal lifecycle transition | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-001 | CORE-DB-117; correlated redacted audit |
| CORE-API-120 | Authenticated; CORE-DB-102/103/117; audit and after-commit invalidation | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-002 | CORE-DB-102/103/117; correlated redacted audit |
| CORE-API-121 | Authenticated; CORE-DB-103/110; server-derived scope | server-derived scope | CORE-ERR-001 | CORE-DB-103/110; correlated redacted audit |
| CORE-API-122 | Authenticated; CORE-DB-103/104..110/117; transaction/audit after commit | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-001 | CORE-DB-103/104..110/117; correlated redacted audit |
| CORE-API-123 | Authenticated; CORE-DB-113/117; rotate session ID; no reusable secret response | risk classification/idempotency evaluated; server-derived scope | CORE-ERR-001 | CORE-DB-113/117; correlated redacted audit |
| CORE-API-124 | Authenticated; core.user.view; GRANTABLE | server-derived scope | shared catalogue | CORE-DB-119/120/147; correlated redacted audit |
| CORE-API-125 | Authenticated; core.user.view; GRANTABLE | server-derived scope | shared catalogue | CORE-DB-119/120/147; correlated redacted audit |
| CORE-API-126 | Authenticated; core.user.invitation.issue; GRANTABLE | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-118..120/147; correlated redacted audit |
| CORE-API-127 | Authenticated; core.user.invitation.reissue; GRANTABLE | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-119/120/147; correlated redacted audit |
| CORE-API-128 | Authenticated; core.user.invitation.revoke; GRANTABLE | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-119; correlated redacted audit |
| CORE-API-129 | Explicit public/verifier boundary | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-102/103/110/118/119/122; correlated redacted audit |
| CORE-API-130 | Authenticated; core.user.invitation.clearance.request; GRANTABLE | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-121; correlated redacted audit |
| CORE-API-131 | Authenticated; clearance request/approve permissions | server-derived scope | shared catalogue | CORE-DB-121; correlated redacted audit |
| CORE-API-132 | Authenticated; GRANTABLE; requester/checker boundary | server-derived scope | shared catalogue | CORE-DB-121; correlated redacted audit |
| CORE-API-133 | Authenticated; core.user.invitation.clearance.approve; no requester/target | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-121; correlated redacted audit |
| CORE-API-134 | Authenticated; same checker permission/boundary | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-121; correlated redacted audit |
| CORE-API-135 | Authenticated; Security reviewer; GRANTABLE | server-derived scope | shared catalogue | CORE-DB-122/123; correlated redacted audit |
| CORE-API-136 | Authenticated; Security reviewer; GRANTABLE | server-derived scope | shared catalogue | CORE-DB-122/123; correlated redacted audit |
| CORE-API-137 | Authenticated; core.user.identity.reconcile; Tier-1 step-up | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-102/122/123/149; correlated redacted audit |
| CORE-API-138 | Authenticated; core.user.view; GRANTABLE | server-derived scope | shared catalogue | CORE-DB-102/103/110; correlated redacted audit |
| CORE-API-139 | Authenticated; core.user.view; GRANTABLE | server-derived scope | shared catalogue | CORE-DB-102/103/110/129; correlated redacted audit |
| CORE-API-140 | Authenticated; core.user.suspend; GRANTABLE; MC-0 | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-103/117; correlated redacted audit |
| CORE-API-141 | Authenticated; core.user.lock; GRANTABLE; MC-0 | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-102/117; correlated redacted audit |
| CORE-API-142 | Authenticated; core.user.unlock; GRANTABLE | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-102/103; correlated redacted audit |
| CORE-API-143 | Authenticated; core.user.deactivate; GRANTABLE; MC-0 | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-103/117/119/130; correlated redacted audit |
| CORE-API-144 | Authenticated; core.user.reinstate; GRANTABLE | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-103/130; correlated redacted audit |
| CORE-API-146 | Authenticated; core.user.assignment.grant; GRANTABLE | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-110/130; correlated redacted audit |
| CORE-API-147 | Authenticated; core.user.assignment.period.update; GRANTABLE | If-Match; server-derived scope | shared catalogue | CORE-DB-110/130; correlated redacted audit |
| CORE-API-148 | Authenticated; core.user.assignment.revoke; GRANTABLE; MC-0 | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-110/117; correlated redacted audit |
| CORE-API-149 | Authenticated; core.user.sponsored.successor.request; sponsor/GRANTABLE | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-124/130; correlated redacted audit |
| CORE-API-150 | Authenticated; requester/checker scoped | server-derived scope | shared catalogue | CORE-DB-124/130; correlated redacted audit |
| CORE-API-151 | Authenticated; core.user.sponsored.successor.approve; no maker/target | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-124/130; correlated redacted audit |
| CORE-API-152 | Authenticated; same checker permission | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-124/130; correlated redacted audit |
| CORE-API-153 | Authenticated;  | server-derived scope | shared catalogue | CORE-DB-104..109; correlated redacted audit |
| CORE-API-154 | Authenticated;  | server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-155 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-104; correlated redacted audit |
| CORE-API-156 | Authenticated;  | If-Match; server-derived scope | shared catalogue | CORE-DB-104; correlated redacted audit |
| CORE-API-157 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-158 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-159 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-105; correlated redacted audit |
| CORE-API-160 | Authenticated;  | If-Match; server-derived scope | shared catalogue | CORE-DB-105; correlated redacted audit |
| CORE-API-161 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-162 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-163 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-106; correlated redacted audit |
| CORE-API-164 | Authenticated;  | If-Match; server-derived scope | shared catalogue | CORE-DB-106; correlated redacted audit |
| CORE-API-165 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-166 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-167 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-109; correlated redacted audit |
| CORE-API-168 | Authenticated;  | If-Match; server-derived scope | shared catalogue | CORE-DB-109; correlated redacted audit |
| CORE-API-169 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-170 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-171 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-107; correlated redacted audit |
| CORE-API-172 | Authenticated;  | If-Match; server-derived scope | shared catalogue | CORE-DB-107; correlated redacted audit |
| CORE-API-173 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-174 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-175 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-108; correlated redacted audit |
| CORE-API-176 | Authenticated;  | If-Match; server-derived scope | shared catalogue | CORE-DB-108; correlated redacted audit |
| CORE-API-177 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-178 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-179 | Authenticated;  | server-derived scope | shared catalogue | CORE-DB-126; correlated redacted audit |
| CORE-API-180 | Authenticated;  | server-derived scope | shared catalogue | CORE-DB-127; correlated redacted audit |
| CORE-API-181 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-126/130; correlated redacted audit |
| CORE-API-182 | Authenticated;  | If-Match; server-derived scope | shared catalogue | CORE-DB-126; correlated redacted audit |
| CORE-API-183 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-184 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-185 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-128/130; correlated redacted audit |
| CORE-API-186 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-128; correlated redacted audit |
| CORE-API-187 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-130; correlated redacted audit |
| CORE-API-188 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-189 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-190 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-191 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-131; correlated redacted audit |
| CORE-API-192 | Authenticated;  | server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-193 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-194 | Authenticated;  | server-derived scope | shared catalogue | CORE-DB-132; correlated redacted audit |
| CORE-API-195 | Authenticated;  | server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-196 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-197 | Authenticated;  | server-derived scope | shared catalogue | CORE-DB-133/134/145; correlated redacted audit |
| CORE-API-198 | Authenticated;  | server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-199 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-200 | Authenticated;  | If-Match; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-201 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-130; CORE-DB-148; correlated redacted audit |
| CORE-API-202 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-203 | Authenticated;  | server-derived scope | shared catalogue | CORE-DB-135/146; correlated redacted audit |
| CORE-API-204 | Authenticated;  | server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-205 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-142; correlated redacted audit |
| CORE-API-206 | Authenticated;  | server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-207 | Authenticated;  | server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-208 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-136/137; correlated redacted audit |
| CORE-API-209 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-210 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | CORE-DB-139/140; correlated redacted audit |
| CORE-API-211 | Authenticated;  | server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |
| CORE-API-212 | Authenticated;  | risk classification/idempotency evaluated; server-derived scope | shared catalogue | RP-003 traceability; correlated redacted audit |

## Remaining downstream gates

- Formal accountable human review/approval of the technical recommendation remains pending.
- RP-005 executable acceptance mapping and atomic RTM remain pending.
- RP-006/RP-007 implementation-readiness gates remain outside this review.
