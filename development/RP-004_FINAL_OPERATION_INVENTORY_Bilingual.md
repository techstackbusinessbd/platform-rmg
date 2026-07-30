# RP-004 Frozen Core Operation Inventory / চূড়ান্ত Core Operation Inventory

| Field | Value |
|---|---|
| Version | 1.0.0 |
| Date | 2026-07-28 |
| Status | FROZEN — 110 INCLUDED OPERATIONS |
| Authority | RP004-DEC-001..010 and Slice 8 REC-001..006 approvals |
| Application implementation | NOT GRANTED |

Retired tombstones: `CORE-API-117`, `CORE-API-145`; these IDs must not be reused. Base path is `/api/v1`.

| Operation ID | Method | Path | Atomic authority | Permission/scope | Error catalogue | Physical boundary |
|---|---|---|---|---|---|---|
| CORE-API-101 | POST | `/bootstrap/activate` | CORE-FR-124/125/207; CORE-RULE-027 | CORE-DB-102/103/110/111..115/119/144; bootstrap permanently seals | CORE-ERR-004 | CORE-DB-102/103/110/111..115/119/144 |
| CORE-API-102 | POST | `/auth/login` | CORE-FR-126/127/133/213/220/221/222/223; CORE-NFR-107/119/124..135/138/141..144 | CORE-DB-102/103/111..117/149; no secret/blind-index exposure | CORE-ERR-004 | CORE-DB-102/103/111..117/149 |
| CORE-API-103 | GET | `/auth/me` | CORE-FR-138/159; CORE-NFR-119 | CORE-DB-102/103/110/129; no credential material | CORE-ERR-001 | CORE-DB-102/103/110/129 |
| CORE-API-104 | POST | `/auth/logout` | CORE-FR-128; CORE-FR-224 | CORE-DB-117; redacted audit after commit | CORE-ERR-001 | CORE-DB-117 |
| CORE-API-105 | POST | `/auth/password-reset-requests` | CORE-FR-129/208/209; CORE-NFR-119/124/136/140 | CORE-DB-102/116; raw verifier never stored/exposed | CORE-ERR-004; CORE-ERR-029 | CORE-DB-102/116 |
| CORE-API-106 | POST | `/auth/password-resets` | CORE-FR-130/208/209/210/224; CORE-NFR-119..123/136/139/140/147 | CORE-DB-111/112/116/117; atomic credential change/session revoke | CORE-ERR-004 | CORE-DB-111/112/116/117 |
| CORE-API-107 | POST | `/auth/password-change` | CORE-FR-131/224; CORE-NFR-119..123/131/139/140/147 | CORE-DB-111/112/117; revoke affected sessions after commit | CORE-ERR-001 | CORE-DB-111/112/117 |
| CORE-API-108 | GET | `/auth/authenticators` | CORE-FR-132/211/212/213/214/215; CORE-NFR-119/134/145 | CORE-DB-113; never expose secret, OTP, QR or private key | CORE-ERR-001 | CORE-DB-113 |
| CORE-API-109 | POST | `/auth/authenticator-enrollments` | CORE-FR-132/211/212/214; CORE-NFR-131..135/144/145 | CORE-DB-113; pending envelope/metadata only | CORE-ERR-004 | CORE-DB-113 |
| CORE-API-110 | POST | `/auth/authenticator-enrollments/{enrollment_id}/complete` | CORE-FR-132/133/211/212/213/214; CORE-NFR-131..135/144/145 | CORE-DB-113; atomic activation; no secret audit | CORE-ERR-004 | CORE-DB-113 |
| CORE-API-111 | POST | `/auth/authenticators/{authenticator_id}/revoke` | CORE-FR-214/215; CORE-NFR-131/145 | CORE-DB-113; lifecycle revoke, not physical deletion | CORE-ERR-001 | CORE-DB-113 |
| CORE-API-112 | POST | `/auth/mfa-challenges/{challenge_id}/verify` | CORE-FR-133/213; CORE-NFR-131..135/144 | CORE-DB-113/115; replay-safe and no partial state | CORE-ERR-004 | CORE-DB-113/115 |
| CORE-API-113 | POST | `/auth/recovery-code-sets` | CORE-FR-216; CORE-NFR-131/133/145 | CORE-DB-114/115; codes shown once, hashes stored | CORE-ERR-001 | CORE-DB-114/115 |
| CORE-API-114 | POST | `/auth/mfa-recovery-requests` | CORE-FR-134/217/218; CORE-NFR-131/145/146/148 | CORE-DB-113/114/115/130; maker/checker evidence | CORE-ERR-002 | CORE-DB-113/114/115/130 |
| CORE-API-115 | POST | `/auth/mfa-recovery-requests/{request_id}/approve` | CORE-FR-134/217/218; CORE-NFR-131/145/146/148 | CORE-DB-113/130; approval binds immutable target/version | CORE-ERR-002 | CORE-DB-113/130 |
| CORE-API-116 | POST | `/auth/mfa-recovery-requests/{request_id}/reject` | CORE-FR-134/217; CORE-NFR-131/145 | CORE-DB-130; no factor/session mutation | CORE-ERR-002 | CORE-DB-130 |
| CORE-API-118 | GET | `/sessions` | CORE-FR-135/219; CORE-NFR-119/127..130/138 | CORE-DB-117; safe device/time/context only | CORE-ERR-001 | CORE-DB-117 |
| CORE-API-119 | POST | `/sessions/{session_id}/revoke` | CORE-FR-136/219/224 | CORE-DB-117; terminal lifecycle transition | CORE-ERR-001 | CORE-DB-117 |
| CORE-API-120 | POST | `/users/{user_id}/sessions/revoke` | CORE-FR-137/224; CORE-NFR-131/138 | CORE-DB-102/103/117; audit and after-commit invalidation | CORE-ERR-002 | CORE-DB-102/103/117 |
| CORE-API-121 | GET | `/contexts` | CORE-FR-138/159; CORE-NFR-107 | CORE-DB-103/110; server-derived scope | CORE-ERR-001 | CORE-DB-103/110 |
| CORE-API-122 | POST | `/context-switches` | CORE-FR-139/223; CORE-NFR-107/131 | CORE-DB-103/104..110/117; transaction/audit after commit | CORE-ERR-001 | CORE-DB-103/104..110/117 |
| CORE-API-123 | POST | `/auth/reauthentication` | CORE-FR-133/214/217/223; CORE-NFR-131 | CORE-DB-113/117; rotate session ID; no reusable secret response | CORE-ERR-001 | CORE-DB-113/117 |
| CORE-API-124 | GET | `/invitations` | CORE-FR-140/143/144 | core.user.view; GRANTABLE | Shared exact Core errors | CORE-DB-119/120/147 |
| CORE-API-125 | GET | `/invitations/{invitation_id}` | CORE-FR-140..145 | core.user.view; GRANTABLE | Shared exact Core errors | CORE-DB-119/120/147 |
| CORE-API-126 | POST | `/invitations` | CORE-FR-140/141 | core.user.invitation.issue; GRANTABLE | Shared exact Core errors | CORE-DB-118..120/147 |
| CORE-API-127 | POST | `/invitations/{invitation_id}/reissue` | CORE-FR-143/145 | core.user.invitation.reissue; GRANTABLE | Shared exact Core errors | CORE-DB-119/120/147 |
| CORE-API-128 | POST | `/invitations/{invitation_id}/revoke` | CORE-FR-144 | core.user.invitation.revoke; GRANTABLE | Shared exact Core errors | CORE-DB-119 |
| CORE-API-129 | POST | `/invitations/{invitation_id}/activate` | CORE-FR-146/147/158 | Invitation-bound intended identity/scope | Shared exact Core errors | CORE-DB-102/103/110/118/119/122 |
| CORE-API-130 | POST | `/invitation-clearance-requests` | CORE-FR-225 | core.user.invitation.clearance.request; GRANTABLE | Shared exact Core errors | CORE-DB-121 |
| CORE-API-131 | GET | `/invitation-clearance-requests` | CORE-FR-225/226 | clearance request/approve permissions | Shared exact Core errors | CORE-DB-121 |
| CORE-API-132 | GET | `/invitation-clearance-requests/{request_id}` | CORE-FR-225/226/227 | GRANTABLE; requester/checker boundary | Shared exact Core errors | CORE-DB-121 |
| CORE-API-133 | POST | `/invitation-clearance-requests/{request_id}/approve` | CORE-FR-226/227 | core.user.invitation.clearance.approve; no requester/target | Shared exact Core errors | CORE-DB-121 |
| CORE-API-134 | POST | `/invitation-clearance-requests/{request_id}/reject` | CORE-FR-226 | same checker permission/boundary | Shared exact Core errors | CORE-DB-121 |
| CORE-API-135 | GET | `/identity-reconciliation-cases` | CORE-FR-147/148 | Security reviewer; GRANTABLE | Shared exact Core errors | CORE-DB-122/123 |
| CORE-API-136 | GET | `/identity-reconciliation-cases/{case_id}` | CORE-FR-147/148 | Security reviewer; GRANTABLE | Shared exact Core errors | CORE-DB-122/123 |
| CORE-API-137 | POST | `/identity-reconciliation-cases/{case_id}/resolve` | CORE-FR-148 | core.user.identity.reconcile; Tier-1 step-up | Shared exact Core errors | CORE-DB-102/122/123/149 |
| CORE-API-138 | GET | `/users` | CORE-FR-149 | core.user.view; GRANTABLE | Shared exact Core errors | CORE-DB-102/103/110 |
| CORE-API-139 | GET | `/users/{user_id}` | CORE-FR-150 | core.user.view; GRANTABLE | Shared exact Core errors | CORE-DB-102/103/110/129 |
| CORE-API-140 | POST | `/users/{user_id}/suspend` | CORE-FR-151/158 | core.user.suspend; GRANTABLE; MC-0 | Shared exact Core errors | CORE-DB-103/117 |
| CORE-API-141 | POST | `/users/{user_id}/lock` | CORE-FR-152 | core.user.lock; GRANTABLE; MC-0 | Shared exact Core errors | CORE-DB-102/117 |
| CORE-API-142 | POST | `/users/{user_id}/unlock` | CORE-FR-153 | core.user.unlock; GRANTABLE | Shared exact Core errors | CORE-DB-102/103 |
| CORE-API-143 | POST | `/users/{user_id}/deactivate` | CORE-FR-154/158 | core.user.deactivate; GRANTABLE; MC-0 | Shared exact Core errors | CORE-DB-103/117/119/130 |
| CORE-API-144 | POST | `/users/{user_id}/reinstate` | CORE-FR-155 | core.user.reinstate; GRANTABLE | Shared exact Core errors | CORE-DB-103/130 |
| CORE-API-146 | POST | `/users/{user_id}/organization-assignments` | CORE-FR-160 | core.user.assignment.grant; GRANTABLE | Shared exact Core errors | CORE-DB-110/130 |
| CORE-API-147 | PATCH | `/users/{user_id}/organization-assignments/{assignment_id}` | CORE-FR-161 | core.user.assignment.period.update; GRANTABLE | Shared exact Core errors | CORE-DB-110/130 |
| CORE-API-148 | POST | `/users/{user_id}/organization-assignments/{assignment_id}/revoke` | CORE-FR-162/163 | core.user.assignment.revoke; GRANTABLE; MC-0 | Shared exact Core errors | CORE-DB-110/117 |
| CORE-API-149 | POST | `/sponsored-access-successor-requests` | CORE-FR-228 | core.user.sponsored.successor.request; sponsor/GRANTABLE | Shared exact Core errors | CORE-DB-124/130 |
| CORE-API-150 | GET | `/sponsored-access-successor-requests/{request_id}` | CORE-FR-228/229 | requester/checker scoped | Shared exact Core errors | CORE-DB-124/130 |
| CORE-API-151 | POST | `/sponsored-access-successor-requests/{request_id}/approve` | CORE-FR-229/230 | core.user.sponsored.successor.approve; no maker/target | Shared exact Core errors | CORE-DB-124/130 |
| CORE-API-152 | POST | `/sponsored-access-successor-requests/{request_id}/reject` | CORE-FR-229 | same checker permission | Shared exact Core errors | CORE-DB-124/130 |
| CORE-API-153 | GET | `/organizations` | CORE-FR-101 |  | Shared exact Core errors | CORE-DB-104..109 |
| CORE-API-154 | GET | `/organizations/{organization_type}/{organization_id}` | CORE-FR-102 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-155 | POST | `/companies` | CORE-FR-103 |  | Shared exact Core errors | CORE-DB-104 |
| CORE-API-156 | PATCH | `/companies/{company_id}` | CORE-FR-104 |  | Shared exact Core errors | CORE-DB-104 |
| CORE-API-157 | POST | `/companies/{company_id}/activate` | CORE-FR-105 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-158 | POST | `/companies/{company_id}/deactivate` | CORE-FR-106 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-159 | POST | `/factories` | CORE-FR-107 |  | Shared exact Core errors | CORE-DB-105 |
| CORE-API-160 | PATCH | `/factories/{factory_id}` | CORE-FR-108 |  | Shared exact Core errors | CORE-DB-105 |
| CORE-API-161 | POST | `/factories/{factory_id}/activate` | CORE-FR-109 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-162 | POST | `/factories/{factory_id}/deactivate` | CORE-FR-110 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-163 | POST | `/units` | CORE-FR-111 |  | Shared exact Core errors | CORE-DB-106 |
| CORE-API-164 | PATCH | `/units/{unit_id}` | CORE-FR-112 |  | Shared exact Core errors | CORE-DB-106 |
| CORE-API-165 | POST | `/units/{unit_id}/activate` | CORE-FR-113 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-166 | POST | `/units/{unit_id}/deactivate` | CORE-FR-114 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-167 | POST | `/departments` | CORE-FR-115 |  | Shared exact Core errors | CORE-DB-109 |
| CORE-API-168 | PATCH | `/departments/{department_id}` | CORE-FR-116 |  | Shared exact Core errors | CORE-DB-109 |
| CORE-API-169 | POST | `/departments/{department_id}/activate` | CORE-FR-117 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-170 | POST | `/departments/{department_id}/deactivate` | CORE-FR-118 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-171 | POST | `/floors` | CORE-FR-197 |  | Shared exact Core errors | CORE-DB-107 |
| CORE-API-172 | PATCH | `/floors/{floor_id}` | CORE-FR-198 |  | Shared exact Core errors | CORE-DB-107 |
| CORE-API-173 | POST | `/floors/{floor_id}/activate` | CORE-FR-199 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-174 | POST | `/floors/{floor_id}/deactivate` | CORE-FR-200 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-175 | POST | `/lines` | CORE-FR-201 |  | Shared exact Core errors | CORE-DB-108 |
| CORE-API-176 | PATCH | `/lines/{line_id}` | CORE-FR-202 |  | Shared exact Core errors | CORE-DB-108 |
| CORE-API-177 | POST | `/lines/{line_id}/activate` | CORE-FR-203 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-178 | POST | `/lines/{line_id}/deactivate` | CORE-FR-204 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-179 | GET | `/roles` | CORE-FR-164 |  | Shared exact Core errors | CORE-DB-126 |
| CORE-API-180 | GET | `/permissions` | CORE-FR-164 |  | Shared exact Core errors | CORE-DB-127 |
| CORE-API-181 | POST | `/roles` | CORE-FR-165 |  | Shared exact Core errors | CORE-DB-126/130 |
| CORE-API-182 | PATCH | `/roles/{role_id}` | CORE-FR-166 |  | Shared exact Core errors | CORE-DB-126 |
| CORE-API-183 | POST | `/roles/{role_id}/activate` | CORE-FR-167 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-184 | POST | `/roles/{role_id}/deactivate` | CORE-FR-168/176 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-185 | POST | `/roles/{role_id}/permissions` | CORE-FR-169 |  | Shared exact Core errors | CORE-DB-128/130 |
| CORE-API-186 | POST | `/roles/{role_id}/permissions/{permission_id}/detach` | CORE-FR-170/176 |  | Shared exact Core errors | CORE-DB-128 |
| CORE-API-187 | POST | `/access-requests` | CORE-FR-171; CORE-FR-177; CORE-FR-178 |  | Shared exact Core errors | CORE-DB-130 |
| CORE-API-188 | POST | `/access-requests/{request_id}/cancel` | CORE-FR-172 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-189 | POST | `/access-requests/{request_id}/approve` | CORE-FR-173/175/177/178 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-190 | POST | `/access-requests/{request_id}/reject` | CORE-FR-174/177/178 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-191 | POST | `/emergency-access-grants` | CORE-FR-179/180 |  | Shared exact Core errors | CORE-DB-131 |
| CORE-API-192 | GET | `/emergency-access-grants/{grant_id}` | CORE-FR-179..181 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-193 | POST | `/emergency-access-grants/{grant_id}/reviews` | CORE-FR-181 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-194 | GET | `/access-recertifications` | CORE-FR-182 |  | Shared exact Core errors | CORE-DB-132 |
| CORE-API-195 | GET | `/access-recertifications/{recertification_id}` | CORE-FR-182 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-196 | POST | `/access-recertifications/{recertification_id}/decisions` | CORE-FR-182 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-197 | GET | `/settings` | CORE-FR-183 |  | Shared exact Core errors | CORE-DB-133/134/145 |
| CORE-API-198 | GET | `/settings/{setting_key}` | CORE-FR-183 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-199 | POST | `/setting-versions` | CORE-FR-184 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-200 | PATCH | `/setting-versions/{version_id}` | CORE-FR-185 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-201 | POST | `/setting-versions/{version_id}/activate` | CORE-FR-186 |  | Shared exact Core errors | CORE-DB-130; CORE-DB-148 |
| CORE-API-202 | POST | `/setting-versions/{version_id}/deactivate` | CORE-FR-187 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-203 | GET | `/audit-events` | CORE-FR-189 |  | Shared exact Core errors | CORE-DB-135/146 |
| CORE-API-204 | GET | `/audit-events/{event_id}` | CORE-FR-190 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-205 | POST | `/audit-export-jobs` | CORE-FR-191 |  | Shared exact Core errors | CORE-DB-142 |
| CORE-API-206 | GET | `/audit-export-jobs/{job_id}` | CORE-FR-191/192 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-207 | GET | `/audit-export-jobs/{job_id}/download` | CORE-FR-192 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-208 | POST | `/legal-holds` | CORE-FR-193 |  | Shared exact Core errors | CORE-DB-136/137 |
| CORE-API-209 | POST | `/legal-holds/{hold_id}/remove` | CORE-FR-194 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-210 | POST | `/audit-purge-requests` | CORE-FR-195 |  | Shared exact Core errors | CORE-DB-139/140 |
| CORE-API-211 | GET | `/audit-purge-requests/{request_id}` | CORE-FR-195/196 |  | Shared exact Core errors | See RP-003 traceability |
| CORE-API-212 | POST | `/audit-purge-requests/{request_id}/approve` | CORE-FR-196 |  | Shared exact Core errors | See RP-003 traceability |

## Tombstones and trusted dispositions

| ID | Disposition | Approval |
|---|---|---|
| CORE-API-117 | No public operation; approved recovery approval invokes trusted one-time apply atomically | REC-003 Option B |
| CORE-API-145 | Duplicate `/me/profile` retired; `CORE-FR-159` remains mapped to CORE-API-103 `/auth/me` | REC-006 Option B |

## Non-API functional dispositions

| Functional authority | Governed disposition |
|---|---|
| CORE-FR-119/120/121 | Universal organization hierarchy invariants; enforced by every owning mutation, not separate endpoints |
| CORE-FR-122 | Protected initialization/bootstrap-state inspection; CLI/operator boundary only |
| CORE-FR-123/205/206 | One-time bootstrap invitation issuance and protected setup controls; CLI/operator boundary only |
| CORE-FR-156/157 | Sponsor reminder and sponsored-access expiry; trusted scheduled-system behavior |
| CORE-FR-188 | Mandatory audit append/after-commit invariant; not a client command |
| CORE-FR-231 | Approved successor activation or predecessor expiry/revocation; trusted scheduled-system behavior |

Together with the 110 included operations, these dispositions provide literal `CORE-FR-101..231` coverage of 131/131 without inventing public endpoints.
