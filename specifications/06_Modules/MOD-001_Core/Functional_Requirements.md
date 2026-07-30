# Core Business and Atomic Functional Requirements

Status: REVIEW-READY CONTROLLED DRAFT — RP-002 v1.2 conformance-corrected; Product/Business/Security/Architecture conformance pending  
Specification version: 1.2.0  
Decision references: DEC-003, DEC-009, DEC-019, DEC-021..037

## Authority and decomposition rule

Every current `CORE-FR-101..231` row defines one independently testable system behavior. The earlier compound `CORE-FR-001..021` identifiers are superseded and are not reused with a different meaning. RP-005 must migrate grouped RTM/test references through the mapping below.

DEC-031 metadata is resolved by the atomic row plus the section profile below and the governed [Requirement Traceability Catalogue](Requirement_Traceability_Catalog.md). The catalogue owns source, rationale and stable acceptance topic; RP-005 replaces the empty executable-test mapping without changing the approved requirement. No requirement may carry blank/TBD source, rationale, priority, actor, scope or acceptance topic.

## Inline metadata profiles

| Requirement section | Priority | Primary actor | Authorization/data scope |
|---|---|---|---|
| Organization hierarchy | MUST | Authorized organization reader/administrator or system validator as stated | Active tenant and exact grantable company/factory/unit/floor/line/department hierarchy |
| Initialization, authentication and context | MUST | Protected operations operator, named user or authorized Security Administrator as stated | Canonical identity, current tenant membership and SELF/GRANTABLE boundary; bootstrap is non-application operator authority |
| Routine provisioning and user lifecycle | MUST | Provisioning maker, independent checker, sponsor, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| Roles, permissions and privileged access | MUST | Authorized maker/checker/system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| Controlled settings | MUST | Authorized scoped administrator/system actor as stated | Exact setting scope and effective period |
| Audit lifecycle | MUST | Authorized Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| Atomic non-functional requirements | MUST | System/engineering control owner; Security owner where security-related | All affected Core channels and scopes unless the row narrows it |

## Business requirements

| ID | Requirement | Priority | Primary actor | Scope |
|---|---|---|---|---|
| CORE-BR-001 | All ERP data access must be restricted to the user's authorized tenant and organization scope. | MUST | Product/Business owner | Foundation/Core |
| CORE-BR-002 | User capabilities must be controlled by atomic permissions grouped through roles. | MUST | Product/Business owner | Foundation/Core |
| CORE-BR-003 | Security- and business-significant changes must be traceable without overwriting history. | MUST | Product/Business owner | Foundation/Core |
| CORE-BR-004 | Organization and access master data must be reused consistently by every module. | MUST | Product/Business owner | Foundation/Core |
| CORE-BR-005 | Routine identities must follow DEC-025/028 governed provisioning without allowing an external source to grant ERP authorization. | MUST | Product/Business owner | Foundation/Core |
| CORE-BR-006 | Foundation/Core performance must be reproducible and accepted against DEC-027 rather than an unqualified average response time. | MUST | Product/Business owner | Foundation/Core |

## Superseded functional-ID map

| Superseded ID | Replacement atomic IDs | Disposition |
|---|---|---|
| CORE-FR-001..004 | CORE-FR-101..121 | Organization view, lifecycle and hierarchy validation |
| CORE-FR-005..009 | CORE-FR-140..163 | User provisioning, status, profile and organization assignments |
| CORE-FR-010..014 | CORE-FR-164..182 | Roles, permissions, access approval and emergency access |
| CORE-FR-015 | CORE-FR-183..187 | Controlled settings lifecycle |
| CORE-FR-016..018 | CORE-FR-188..196 | Audit capture/query/export/hold/purge lifecycle |
| CORE-FR-019..021 | CORE-FR-140..148,156..158 | DEC-025/028 invitation, reconciliation and offboarding lifecycle |

## Organization hierarchy

| ID | Atomic functional requirement | Priority | Primary actor | Scope |
|---|---|---|---|---|
| CORE-FR-101 | An authorized user can list organization nodes inside the active authorized scope. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-102 | An authorized user can view one organization node inside the active authorized scope. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-103 | An authorized administrator can create one company inside the tenant. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-104 | An authorized administrator can update editable fields of one company. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-105 | An authorized administrator can activate one eligible inactive company. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-106 | An authorized administrator can deactivate one eligible active company with reason. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-107 | An authorized administrator can create one factory under an active company. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-108 | An authorized administrator can update editable fields of one factory. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-109 | An authorized administrator can activate one eligible inactive factory. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-110 | An authorized administrator can deactivate one eligible active factory with reason. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-111 | An authorized administrator can create one unit under an active factory. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-112 | An authorized administrator can update editable fields of one unit. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-113 | An authorized administrator can activate one eligible inactive unit. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-114 | An authorized administrator can deactivate one eligible active unit with reason. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-115 | An authorized administrator can create one department under an active unit. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-116 | An authorized administrator can update editable fields of one department. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-117 | An authorized administrator can activate one eligible inactive department. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-118 | An authorized administrator can deactivate one eligible active department with reason. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-119 | The system rejects an organization relationship whose required parent does not exist. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-120 | The system rejects a circular organization relationship. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-121 | The system rejects a cross-tenant or cross-company relationship that violates the approved hierarchy. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-197 | An authorized administrator can create one floor under an active unit. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-198 | An authorized administrator can update editable fields of one floor. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-199 | An authorized administrator can activate one eligible inactive floor. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-200 | An authorized administrator can deactivate one eligible active floor with reason and active-child/assignment impact validation. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-201 | An authorized administrator can create one line under an active unit. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-202 | An authorized administrator can update editable fields of one line. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-203 | An authorized administrator can activate one eligible inactive line. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |
| CORE-FR-204 | An authorized administrator can deactivate one eligible active line with reason and active-assignment impact validation. | MUST | Authorized organization administrator or system validator | Exact active grantable organization hierarchy |

## Initialization, authentication and context

| ID | Atomic functional requirement | Priority | Primary actor | Scope |
|---|---|---|---|---|
| CORE-FR-122 | An authorized installation process can read the current initialization state without exposing a bootstrap secret. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-123 | An authorized protected CLI operator can issue the one-time named bootstrap invitation defined by DEC-019/035. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-124 | The intended bootstrap administrator can activate before the 30-minute bootstrap invitation expires. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-125 | Successful initial setup atomically retires bootstrap capability. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-126 | An eligible named web user can authenticate through the approved Sanctum stateful session channel. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-127 | The system rejects authentication for an invalid, held, locked, suspended, deactivated, expired or tenant-ineligible identity without account enumeration. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-128 | An authenticated user can log out and invalidate the current server session. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-129 | An eligible user can request a password-reset message without revealing whether an account exists. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-130 | An eligible user can complete a valid single-use password reset before expiry. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-131 | An authenticated user can change their password after satisfying current-secret and reauthentication controls. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-132 | A user can enroll an authenticator allowed for their DEC-022 tier. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-133 | A user can complete an approved MFA challenge for authentication or privileged step-up. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-134 | An authorized recovery workflow can replace a lost authenticator without bypassing DEC-022/024 separation controls. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-135 | An authenticated user can list their active sessions without viewing credential material. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-136 | An authenticated user can revoke one of their active sessions. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-137 | An authorized administrator can revoke a target user's active sessions with reason and audit. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-138 | An authenticated user can list only active organization contexts assigned to them. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-139 | An authenticated user can switch to one authorized organization context and create the required audit event. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-205 | The protected installation operator can issue bootstrap only through the explicitly enabled CLI boundary with approved ticket, intended identity, tenant scope and reason. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-206 | The system rejects CLI bootstrap issuance when bootstrap is disabled, already completed or already has an active invitation. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-207 | Successful initial setup permanently seals routine bootstrap and exposes no application permission or UI action that can re-enable it. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-208 | An eligible password-reset request creates at most one current 15-minute single-use reset verifier and supersedes any prior current verifier. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-209 | Password-reset request and completion return account-enumeration-safe public outcomes while recording stable internal result and audit evidence. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-210 | Successful password reset revokes existing web sessions and mobile tokens, does not remove enrolled MFA, and does not automatically authenticate the user. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-211 | A Tier-1 user must enroll at least two independent WebAuthn authenticators, including one hardware/roaming key, before unrestricted activation. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-212 | A Tier-2 user must enroll an approved WebAuthn or controlled transitional TOTP authenticator before tier-required access. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-213 | A Tier-3 user is challenged when an approved risk trigger or Security-forced challenge applies. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-214 | An authenticated user with five-minute reauthentication and existing-factor step-up can enroll an additional approved authenticator. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-215 | The system prevents factor removal that would leave a Tier-1 identity with fewer than two approved independent authenticators. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-216 | The system issues exactly 10 new single-use recovery codes of at least 128 random bits and revokes every prior unused code set. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-217 | A Tier-1 administrative MFA recovery requires a named maker, independent Security checker, verified identity, reason, ticket/reference and five-minute Tier-1 step-up. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-218 | Approved MFA reset revokes affected sessions/tokens and the previous factor and keeps the identity restricted until replacement enrollment completes. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-219 | An authenticated user can see each current session's safe device/client, issue/last-used time, context, expiry and lifecycle state. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-220 | The system ends a session at its class-specific idle timeout without relying on a client warning. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-221 | The system ends a session at its class-specific absolute timeout without allowing activity to extend it. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-222 | The system atomically enforces the class-specific concurrent-session maximum and visibly/auditably evicts the oldest eligible session. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-223 | The system rotates the session identifier at login, privilege/context elevation and at least every 60 minutes of active use. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |
| CORE-FR-224 | Password change/reset, suspension/deactivation, role/scope reduction and security-incident action revoke every affected session after successful commit. | MUST | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE tenant-membership boundary |

## Routine provisioning and user lifecycle

| ID | Atomic functional requirement | Priority | Primary actor | Scope |
|---|---|---|---|---|
| CORE-FR-140 | An authorized operator can issue a named routine invitation with source, requester, structured business reason, applicable sponsor/reference, intended organization scope/profile and effective period. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-141 | The system attempts approved-channel dispatch within 5 minutes of routine invitation issuance. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-142 | The system records delivered, failed or unknown provider outcome within 30 minutes and alerts operator/sponsor on failed or unknown outcome. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-143 | An authorized operator can reissue with reason; reissue atomically revokes the prior pending invitation and enforces three attempts per rolling 24 hours. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-144 | An authorized operator can revoke one pending routine invitation with reason. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-145 | The system expires an unconsumed routine invitation 24 hours after issuance. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-146 | The intended user can activate once through a valid routine invitation after identity, source, scope, role request and MFA-tier validation. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-147 | The system quarantines ambiguous/duplicate/stale/out-of-order identity data without linking or elevating an account. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-148 | An explicitly authorized reviewer can resolve one quarantined identity case with reason and immutable evidence. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-149 | An authorized user can list users only inside their active authorized organization scope. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-150 | An authorized user can view one user profile only inside their active authorized organization scope. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-151 | An authorized administrator can suspend one active user immediately with reason. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-152 | An authorized security action can lock one user immediately with reason. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-153 | An authorized administrator can unlock one eligible locked user after revalidation. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-154 | An authorized administrator can deactivate one user immediately with reason while retaining historical references. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-155 | An authorized workflow can reinstate one eligible user through the applicable DEC-024 class. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-156 | The system notifies a sponsored non-employee's sponsor 14 and 3 days before access expiry. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-157 | The system automatically deactivates sponsored non-employee access at the earlier contract end or 90-day grant limit. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-158 | Authoritative offboarding revokes sessions/tokens and pending invitations/access requests while retaining history. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-159 | An authenticated user can view their own profile, effective roles and authorized contexts. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-160 | An authorized administrator can grant one organization assignment inside their grantable scope with effective period and reason. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-161 | An authorized administrator can change the effective period of one non-sponsored organization assignment through the applicable approval class; sponsored renewal must use a successor grant. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-162 | An authorized administrator can revoke one organization assignment immediately with reason. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-163 | The system stops an expired organization assignment from authorizing access. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-225 | An authorized provisioning operator can submit one invitation-escalation clearance request with root cause, verified destination, corrective action, sponsor revalidation where applicable and reason. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-226 | An independent Security Administrator can approve or reject one current invitation-clearance request without being requester or target. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-227 | Approved clearance removes `ReviewRequired` but never overrides the rolling 24-hour attempt maximum and never automatically issues an invitation. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-228 | A sponsor can request one successor sponsored-access grant with revalidated identity/business need, reason, scope/profile, start/end and contract/reference. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-229 | An independent authorized checker can approve or reject one successor grant under its DEC-024 risk class. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-230 | The system activates an approved future-dated successor grant only at its effective time and preserves the predecessor as immutable history. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |
| CORE-FR-231 | The system applies normal expiry/revocation when no approved successor grant is effective at predecessor expiry. | MUST | Provisioning maker, sponsor, independent checker, named user or system actor as stated | Canonical identity plus exact grantable tenant/organization/effective-period boundary |

## Roles, permissions and privileged access

| ID | Atomic functional requirement | Priority | Primary actor | Scope |
|---|---|---|---|---|
| CORE-FR-164 | An authorized user can list roles and atomic permissions inside their visible scope. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-165 | An authorized security administrator can create one named role inside an allowed scope. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-166 | An authorized security administrator can update editable metadata of one role. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-167 | An authorized security administrator can activate one eligible role. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-168 | An authorized security administrator can deactivate one eligible role without deleting assignment history. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-169 | An authorized security administrator can attach one grantable atomic permission to one role. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-170 | An authorized security administrator can detach one atomic permission from one role. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-171 | An authorized maker can submit one role/permission/scope grant or elevation request with target, delta, effective period and reason. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-172 | The maker can cancel one pending access request that has not been applied. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-173 | An independent authorized non-target checker can approve one eligible MC-1/MC-2 request after required step-up. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-174 | An independent authorized non-target checker can reject one pending MC-1/MC-2 request with reason. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-175 | The system can atomically apply one approved, unchanged, unexpired access request once. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-176 | An authorized actor can immediately revoke/reduce/lock/suspend/deactivate through MC-0 with reason, notification and audit. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-177 | The system rejects self-grant, self-approval and checker-as-target requests. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-178 | The system rejects any grant or approval beyond the actor's grantable permission or organization scope. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-179 | An authorized Incident Commander can activate one DEC-024 restricted emergency-access grant with incident reference and Tier-1 step-up. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-180 | The system automatically revokes emergency access no later than 60 minutes after activation. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-181 | An independent Security reviewer can record the required emergency-access review within 4 hours. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |
| CORE-FR-182 | The system schedules and records MC-1 90-day and MC-2 180-day access recertification. | MUST | Authorized maker, checker or system actor as stated | Equal-or-narrower GRANTABLE/INCIDENT scope |

## Controlled settings

| ID | Atomic functional requirement | Priority | Primary actor | Scope |
|---|---|---|---|---|
| CORE-FR-183 | An authorized user can view non-secret setting metadata and effective value inside their scope. | MUST | Authorized scoped administrator or system actor | Exact authorized setting scope/effective period |
| CORE-FR-184 | An authorized administrator can create one typed setting draft with scope, validation and effective period. | MUST | Authorized scoped administrator or system actor | Exact authorized setting scope/effective period |
| CORE-FR-185 | An authorized administrator can update one unapplied setting draft using optimistic version control. | MUST | Authorized scoped administrator or system actor | Exact authorized setting scope/effective period |
| CORE-FR-186 | An authorized workflow can activate one validated setting version without overwriting prior history. | MUST | Authorized scoped administrator or system actor | Exact authorized setting scope/effective period |
| CORE-FR-187 | An authorized workflow can deactivate one setting version with reason and effective time. | MUST | Authorized scoped administrator or system actor | Exact authorized setting scope/effective period |

## Audit lifecycle

| ID | Atomic functional requirement | Priority | Primary actor | Scope |
|---|---|---|---|---|
| CORE-FR-188 | The system appends one redacted security/business-significant audit event with actor, action, scope, entity, time and correlation ID. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| CORE-FR-189 | An authorized auditor can search audit events using approved filters inside authorized scope. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| CORE-FR-190 | An authorized auditor can view one audit-event detail inside authorized scope. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| CORE-FR-191 | An authorized auditor can request one filtered asynchronous audit export inside authorized scope. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| CORE-FR-192 | An authorized auditor can download one completed unexpired export and create a download audit event. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| CORE-FR-193 | An authorized Legal/Compliance maker and independent Security checker can place one legal hold with defined scope and evidence. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| CORE-FR-194 | An authorized Legal/Compliance maker and independent Security checker can remove one legal hold with reason and evidence. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| CORE-FR-195 | An authorized maker can submit one eligible audit-purge request with dry-run manifest and lifecycle evidence. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |
| CORE-FR-196 | The system can execute one approved eligible purge atomically/boundedly and retain the immutable purge certificate. | MUST | Auditor, Legal/Compliance maker, independent checker or system actor as stated | Assigned audit/LEGAL_CASE scope |

## Superseded non-functional-ID map

| Superseded ID | Replacement atomic IDs |
|---|---|
| CORE-NFR-001 | CORE-NFR-101..103 |
| CORE-NFR-002 | CORE-NFR-104..115 |
| CORE-NFR-003 | CORE-NFR-116 |
| CORE-NFR-004 | CORE-NFR-117..118 |
| CORE-NFR-005 | CORE-NFR-119 |

## Atomic non-functional requirements

| ID | Atomic non-functional requirement | Priority | Primary actor | Scope |
|---|---|---|---|---|
| CORE-NFR-101 | Every protected request enforces server-side atomic permission. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-102 | Every tenant/organization-scoped request fails closed when valid context is absent. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-103 | Concurrent updates use an approved version/conflict mechanism and never silently overwrite newer state. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-104 | DEC-027 simple detail/reference reads meet P50/P95/P99 of 300/750/1500 ms. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-105 | DEC-027 normal paginated list/search meets P50/P95/P99 of 600/1500/3000 ms. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-106 | DEC-027 normal create/update/status commands meet P50/P95/P99 of 500/1500/3000 ms. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-107 | DEC-027 login/context switch meets P50/P95/P99 of 750/2000/3000 ms. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-108 | DEC-027 complex audit query meets P50/P95/P99 of 1500/3000/5000 ms. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-109 | DEC-027 Core UI interactive-ready meets P50/P95/P99 of 1500/3000/5000 ms. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-110 | Unexpected server errors remain below 0.5% under the approved workload. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-111 | Unexpected timeouts remain zero under the approved workload. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-112 | Authorization and data-scope exposure remain zero under every approved load level. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-113 | A 100,000-row authorized export starts within 30 seconds and completes within 5 minutes. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-114 | A two-hour steady soak has no resource leak and no more than 20% sustained latency degradation. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-115 | Steady-state P95 recovers within 5 minutes after approved peak load ends. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-116 | Audit events are append-only to application actors and cannot be updated through normal APIs. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-117 | User-facing labels and messages support `en-BD` and `bn-BD` while technical codes remain stable English. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-118 | Core UI controls meet the approved keyboard, focus, label, error-association and contrast accessibility baseline. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-119 | Authentication secrets, invitation tokens, MFA material and reset values never appear in API responses, logs or audit payloads. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-120 | Password input accepts 15 through at least 128 Unicode code points without silent truncation, permits spaces/paste/password managers and imposes no composition mixture. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-121 | Password validation rejects common, contextual and known-compromised values and prohibits hint/security-question recovery. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-122 | Password verification uses deployment-calibrated Argon2id with unique salt/versioned cost and blocks reuse of the previous five password values. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-123 | Passwords do not expire periodically; forced change occurs only for compromise evidence, account recovery or authorized security action. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-124 | Every failed login applies account plus IP/device-aware throttling with enumeration-safe response and audit telemetry. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-125 | Five consecutive login failures apply progressive server delay and a safe user-visible warning. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-126 | Ten failures within 15 minutes apply a 15-minute authentication hold; a repeated threshold after release applies a one-hour hold and Security alert. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-127 | Normal-user web sessions enforce 30-minute idle, 8-hour absolute and maximum five active sessions. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-128 | Privileged-administrator web sessions enforce 15-minute idle, 4-hour absolute and maximum two active sessions. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-129 | Separately approved support/break-glass sessions enforce 5-minute idle, 1-hour absolute and maximum one active session. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-130 | Initial Core provides no persistent remember-me session and uses host-only HttpOnly cookies, Secure under TLS and SameSite=Lax unless separately reviewed. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-131 | Privileged actions require authentication age no more than five minutes plus the approved MFA factor; failure creates no partial action. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-132 | Tier-1 authentication is phishing-resistant WebAuthn/FIDO2; TOTP alone, SMS/voice OTP, email OTP, security questions and unmatched push cannot satisfy it. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-133 | TOTP uses six decimal digits, a 30-second step, maximum plus/minus one-step window, replay rejection and encrypted-at-rest seed. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-134 | WebAuthn private keys and biometric templates never reach the ERP server; authenticator secrets/QR/OTP are never logged or audited. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-135 | Recovery-code verifiers are securely hashed, displayed once, immediately invalidated after use and throttled/audited without code value. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-136 | Password-reset tokens expire after 15 minutes, are cryptographically random/single-use, store no raw token and use trusted configured TLS URLs. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-137 | Reset request and completion are account plus IP/device rate-limited and have equivalent response/timing for existing and non-existing identities. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-138 | Normal, privileged and support session expiry/revocation/eviction is server-authoritative, user-visible where safe and auditable. | MUST | System, engineering, QA or Security control owner | All affected Core channels/scopes unless narrowed by the row |
| CORE-NFR-139 | Password input is accepted and verified in full, and documented Unicode handling round-trip tests prove that a valid secret is not silently normalized or changed. | MUST | Security/engineering control owner | Every local password set/change/reset/verify channel |
| CORE-NFR-140 | No administrator, support user, API, log or audit view can reveal or recover a password or password verifier; only the governed reset lifecycle is available. | MUST | Security/engineering control owner | Every credential administration and observability channel |
| CORE-NFR-141 | Successful authentication resets the account consecutive-failure counter while retaining suspicious-source security telemetry. | MUST | Authentication system actor | Canonical identity and evaluated source/device context |
| CORE-NFR-142 | A detected privileged-account authentication attack generates an immediate Security alert and risk-review event without revealing account existence publicly. | MUST | Authentication/security monitoring actor | Target canonical identity and security telemetry scope |
| CORE-NFR-143 | Authentication hold expires only at its approved time or through authorized recovery; ordinary throttling never becomes an ungoverned permanent manual lockout. | MUST | Authentication system actor or authorized recovery actor | Held canonical identity within governed recovery boundary |
| CORE-NFR-144 | The authenticator allowlist is hardware FIDO2/WebAuthn key, approved platform/synced WebAuthn passkey, Tier-2 transitional TOTP and recovery-only saved code; SMS/voice OTP, authentication email OTP, security questions and push without number matching are prohibited in their approved boundaries. | MUST | Security policy enforcement actor | Every MFA enrollment, authentication, step-up and recovery channel |
| CORE-NFR-145 | Authenticator enrollment, removal, reset and recovery-code regeneration record factor type/name/status/created/last-used public metadata and generate verified-channel user notification plus immutable audit without secret material. | MUST | Named user, authorized recovery actor and audit/notification system | Canonical identity and authorized recovery scope |
| CORE-NFR-146 | Tier-1 recovery applies 24-hour elevated monitoring and blocks role/secret/scope change during the approved cooling period unless a separately approved emergency override applies. | MUST | Security monitoring/enforcement actor | Recovered Tier-1 canonical identity and privileged scopes |
| CORE-NFR-147 | Argon2id cost is benchmarked in the approved deployment environment and increased only through a versioned controlled verifier-migration process. | MUST | Security/engineering control owner | Every local password verifier and deployment environment |
| CORE-NFR-148 | Tier-2 recovery requires an existing authenticator or password plus one single-use recovery code and verified identity/context; Tier-3 recovery follows governed password reset/identity verification and neither path can create privileged access. | MUST | Named user and authorized recovery actor | Canonical identity and existing authorized tier/scope only |

## RP-002 completion boundary

The RP-002 v1.2 requirements above are conformance-corrected for specialist review. Physical columns/types/constraints belong to RP-003, operation IDs and schemas to RP-004, and executable cases plus atomic RTM migration to RP-005. No row authorizes implementation before those gates and the required conformance approvals pass.
