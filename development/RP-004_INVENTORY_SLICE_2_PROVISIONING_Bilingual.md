# RP-004 Inventory Slice 2 — Provisioning and User Lifecycle

| Field | Value |
|---|---|
| Version | 1.0.0 |
| Status | FROZEN — SLICE 8 APPROVED; INCLUDED OPERATIONS GOVERNED BY RP-004 FINAL INVENTORY |
| Authority | RP004-DEC-001 Option B; RP004-DEC-002..010 approved representation baseline |
| OpenAPI authoring | Documentation source preparation authorized |
| Application implementation | NOT GRANTED |

All paths are candidate `/api/v1` paths. Stable IDs continue after Slice 1.

## Candidate operations

| Candidate ID | Method/path intent | Purpose | Atomic authority | Permission/scope | RP-003 boundary |
|---|---|---|---|---|---|
| CORE-API-124 | GET `/invitations` | List visible routine invitations | CORE-FR-140/143/144 | `core.user.view`; GRANTABLE | CORE-DB-119/120/147; verifier excluded |
| CORE-API-125 | GET `/invitations/{invitation_id}` | View safe invitation/delivery/admission status | CORE-FR-140..145 | `core.user.view`; GRANTABLE | CORE-DB-119/120/147; no raw token/destination PII leakage |
| CORE-API-126 | POST `/invitations` | Issue named routine invitation | CORE-FR-140/141 | `core.user.invitation.issue`; GRANTABLE | CORE-DB-118..120/147; risk-based idempotency |
| CORE-API-127 | POST `/invitations/{invitation_id}/reissue` | Reissue with reason, revoke predecessor and enforce rolling limit | CORE-FR-143/145 | `core.user.invitation.reissue`; GRANTABLE | CORE-DB-119/120/147; atomic predecessor revoke |
| CORE-API-128 | POST `/invitations/{invitation_id}/revoke` | Revoke pending invitation with reason | CORE-FR-144 | `core.user.invitation.revoke`; GRANTABLE | CORE-DB-119; terminal lifecycle |
| CORE-API-129 | POST `/invitations/{invitation_id}/activate` | Intended user consumes routine invitation and activates eligible membership | CORE-FR-146/147/158 | Invitation-bound intended identity/scope | CORE-DB-102/103/110/118/119/122; atomic activation/quarantine |
| CORE-API-130 | POST `/invitation-clearance-requests` | Submit escalation clearance evidence | CORE-FR-225 | `core.user.invitation.clearance.request`; GRANTABLE | CORE-DB-121; maker evidence |
| CORE-API-131 | GET `/invitation-clearance-requests` | List clearance queue in authorized scope | CORE-FR-225/226 | clearance request/approve permissions | CORE-DB-121; scoped queue |
| CORE-API-132 | GET `/invitation-clearance-requests/{request_id}` | View one clearance request/evidence summary | CORE-FR-225/226/227 | GRANTABLE; requester/checker boundary | CORE-DB-121; sensitive evidence projection |
| CORE-API-133 | POST `/invitation-clearance-requests/{request_id}/approve` | Independent checker approves current clearance | CORE-FR-226/227 | `core.user.invitation.clearance.approve`; no requester/target | CORE-DB-121; approval resets no rolling limit |
| CORE-API-134 | POST `/invitation-clearance-requests/{request_id}/reject` | Independent checker rejects with reason | CORE-FR-226 | same checker permission/boundary | CORE-DB-121; no invitation mutation |
| CORE-API-135 | GET `/identity-reconciliation-cases` | List quarantined identity cases | CORE-FR-147/148 | Security reviewer; GRANTABLE | CORE-DB-122/123; PII-minimized projection |
| CORE-API-136 | GET `/identity-reconciliation-cases/{case_id}` | View one case and immutable evidence | CORE-FR-147/148 | Security reviewer; GRANTABLE | CORE-DB-122/123; no blind-index/envelope exposure |
| CORE-API-137 | POST `/identity-reconciliation-cases/{case_id}/resolve` | Resolve case with reason/evidence without granting authorization | CORE-FR-148 | `core.user.identity.reconcile`; Tier-1 step-up | CORE-DB-102/122/123/149; identity only, no role/scope grant |
| CORE-API-138 | GET `/users` | List users within active authorized organization scope | CORE-FR-149 | `core.user.view`; GRANTABLE | CORE-DB-102/103/110; server-derived scope |
| CORE-API-139 | GET `/users/{user_id}` | View safe user profile in scope | CORE-FR-150 | `core.user.view`; GRANTABLE | CORE-DB-102/103/110/129; no credentials |
| CORE-API-140 | POST `/users/{user_id}/suspend` | Immediate access reduction with reason | CORE-FR-151/158 | `core.user.suspend`; GRANTABLE; MC-0 | CORE-DB-103/117; after-commit revoke |
| CORE-API-141 | POST `/users/{user_id}/lock` | Immediate security lock with reason | CORE-FR-152 | `core.user.lock`; GRANTABLE; MC-0 | CORE-DB-102/117; after-commit revoke |
| CORE-API-142 | POST `/users/{user_id}/unlock` | Unlock eligible identity after revalidation | CORE-FR-153 | `core.user.unlock`; GRANTABLE | CORE-DB-102/103; classified target controls |
| CORE-API-143 | POST `/users/{user_id}/deactivate` | Deactivate while preserving history | CORE-FR-154/158 | `core.user.deactivate`; GRANTABLE; MC-0 | CORE-DB-103/117/119/130; revoke after commit |
| CORE-API-144 | POST `/users/{user_id}/reinstate` | Reinstate eligible user through applicable approval class | CORE-FR-155 | `core.user.reinstate`; GRANTABLE | CORE-DB-103/130; approval/version bound |
| CORE-API-145 | RETIRED — no public path | Duplicate self-profile projection merged into CORE-API-103 `/auth/me` | CORE-FR-159 | SELF | TOMBSTONE — REC-006 B; ID MUST NOT BE REUSED |
| CORE-API-146 | POST `/users/{user_id}/organization-assignments` | Grant one organization assignment | CORE-FR-160 | `core.user.assignment.grant`; GRANTABLE | CORE-DB-110/130; effective-range exclusion |
| CORE-API-147 | PATCH `/users/{user_id}/organization-assignments/{assignment_id}` | Change non-sponsored assignment effective period with If-Match | CORE-FR-161 | `core.user.assignment.period.update`; GRANTABLE | CORE-DB-110/130; sponsored renewal prohibited |
| CORE-API-148 | POST `/users/{user_id}/organization-assignments/{assignment_id}/revoke` | Revoke assignment immediately with reason | CORE-FR-162/163 | `core.user.assignment.revoke`; GRANTABLE; MC-0 | CORE-DB-110/117; after-commit authorization revoke |
| CORE-API-149 | POST `/sponsored-access-successor-requests` | Sponsor requests immutable successor grant | CORE-FR-228 | `core.user.sponsored.successor.request`; sponsor/GRANTABLE | CORE-DB-124/130; risk-based idempotency |
| CORE-API-150 | GET `/sponsored-access-successor-requests/{request_id}` | View successor request/approval state | CORE-FR-228/229 | requester/checker scoped | CORE-DB-124/130; sensitive projection |
| CORE-API-151 | POST `/sponsored-access-successor-requests/{request_id}/approve` | Independent checker approves successor | CORE-FR-229/230 | `core.user.sponsored.successor.approve`; no maker/target | CORE-DB-124/130; future activation system-owned |
| CORE-API-152 | POST `/sponsored-access-successor-requests/{request_id}/reject` | Reject successor request with reason | CORE-FR-229 | same checker permission | CORE-DB-124/130; no grant mutation |

## Explicit non-API dispositions

| Disposition ID | Atomic authority | Decision |
|---|---|---|
| CORE-API-EXCL-008 | CORE-FR-141, CORE-FR-142 | Dispatch attempt/provider outcome/alert are trusted asynchronous system effects, not public mutation APIs |
| CORE-API-EXCL-009 | CORE-FR-145 | Invitation expiry is server-authoritative scheduled lifecycle behavior |
| CORE-API-EXCL-010 | CORE-FR-147 | Ambiguous identity quarantine is an ingestion/activation invariant, not an elevation endpoint |
| CORE-API-EXCL-011 | CORE-FR-156, CORE-FR-157 | Sponsor reminders and sponsored expiry are scheduled system behaviors |
| CORE-API-EXCL-012 | CORE-FR-158 | Authoritative offboarding fan-out is an integration/system invariant; no generic public offboarding API is inferred |
| CORE-API-EXCL-013 | CORE-FR-163 | Expired assignment non-authorization is an authorization invariant |
| CORE-API-EXCL-014 | CORE-FR-227 | Clearance never issues an invitation; later issue/reissue operation revalidates controls |
| CORE-API-EXCL-015 | CORE-FR-230, CORE-FR-231 | Successor activation or normal predecessor expiry/revocation is scheduled system behavior |

## Reconciliation notes

- CORE-API-145 overlaps CORE-API-103 `/auth/me`; Slice 8 must retain one canonical operation and merge CORE-FR-159 coverage.
- Organization-assignment operations move to Slice 3 during final classification but retain IDs/mappings.
- Routine activation and bootstrap activation may share schemas only; their authority and lifecycle remain separate.
- All approval/reissue/create candidates require DEC-005 risk-classified idempotency; PATCH uses DEC-006 If-Match.

## Validation

| Check | Result |
|---|---|
| Candidate IDs | CORE-API-124..152; 29 unique |
| Non-API dispositions | CORE-API-EXCL-008..015; 8 unique |
| Atomic sources | CORE-FR-140..163 and CORE-FR-225..231 explicitly covered |
| OpenAPI/application artifacts | None created by this slice |

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-28 | Applied REC-006 B; retired CORE-API-145 and retained CORE-FR-159 under CORE-API-103 | FROZEN INPUT |
| 0.1.0 | 2026-07-28 | Created Slice 2 candidate inventory for provisioning/user lifecycle and explicit system dispositions | DRAFT — REVIEW/FINAL RECONCILIATION PENDING |
