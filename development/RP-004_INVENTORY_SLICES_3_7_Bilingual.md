# RP-004 Inventory Slices 3–7 / RP-004 Inventory Slices ৩–৭

| Field | Value |
|---|---|
| Version | 0.1.0 |
| Status | DRAFT — NON-AUTHORITATIVE; CROSS-SLICE RECONCILIATION PENDING |
| Authority | RP004-DEC-001 Option B and approved RP004-DEC-002..010 representation baseline |
| Application implementation | NOT GRANTED |

All candidate paths use `/api/v1`; exact component schemas remain documentation-authoring work. `If-Match` applies to versioned changes; replay-sensitive create/approve/export commands use classified idempotency.

## Slice 3 — Tenant and typed organization hierarchy

| Candidate ID | Method/path intent | Atomic authority | Permission/scope | RP-003 boundary |
|---|---|---|---|---|
| CORE-API-153 | GET `/organizations` | CORE-FR-101 | `core.organization.view`; assigned hierarchy | CORE-DB-104..109; typed nodes only |
| CORE-API-154 | GET `/organizations/{organization_type}/{organization_id}` | CORE-FR-102 | `core.organization.view`; assigned hierarchy | Exact typed projection; no generalized polymorphic authority |
| CORE-API-155 | POST `/companies` | CORE-FR-103 | `core.company.create`; TENANT/GRANTABLE | CORE-DB-104 |
| CORE-API-156 | PATCH `/companies/{company_id}` | CORE-FR-104 | `core.company.update`; COMPANY/GRANTABLE | CORE-DB-104; If-Match |
| CORE-API-157 | POST `/companies/{company_id}/activate` | CORE-FR-105 | `core.company.activate`; COMPANY/GRANTABLE | Parent/impact validation |
| CORE-API-158 | POST `/companies/{company_id}/deactivate` | CORE-FR-106 | `core.company.deactivate`; COMPANY/GRANTABLE | Reason; active-child/assignment protection |
| CORE-API-159 | POST `/factories` | CORE-FR-107 | `core.factory.create`; COMPANY/GRANTABLE | CORE-DB-105; active company required |
| CORE-API-160 | PATCH `/factories/{factory_id}` | CORE-FR-108 | `core.factory.update`; FACTORY/GRANTABLE | CORE-DB-105; If-Match |
| CORE-API-161 | POST `/factories/{factory_id}/activate` | CORE-FR-109 | `core.factory.activate` | Exact company ancestry |
| CORE-API-162 | POST `/factories/{factory_id}/deactivate` | CORE-FR-110 | `core.factory.deactivate` | Reason/impact validation |
| CORE-API-163 | POST `/units` | CORE-FR-111 | `core.unit.create`; FACTORY/GRANTABLE | CORE-DB-106; active factory required |
| CORE-API-164 | PATCH `/units/{unit_id}` | CORE-FR-112 | `core.unit.update`; UNIT/GRANTABLE | CORE-DB-106; If-Match |
| CORE-API-165 | POST `/units/{unit_id}/activate` | CORE-FR-113 | `core.unit.activate` | Exact company/factory ancestry |
| CORE-API-166 | POST `/units/{unit_id}/deactivate` | CORE-FR-114 | `core.unit.deactivate` | Reason/impact validation |
| CORE-API-167 | POST `/departments` | CORE-FR-115 | `core.department.create`; UNIT/GRANTABLE | CORE-DB-109; sibling Unit child |
| CORE-API-168 | PATCH `/departments/{department_id}` | CORE-FR-116 | `core.department.update`; DEPARTMENT/GRANTABLE | CORE-DB-109; If-Match |
| CORE-API-169 | POST `/departments/{department_id}/activate` | CORE-FR-117 | `core.department.activate` | Exact Unit ancestry |
| CORE-API-170 | POST `/departments/{department_id}/deactivate` | CORE-FR-118 | `core.department.deactivate` | Reason/impact validation |
| CORE-API-171 | POST `/floors` | CORE-FR-197 | `core.floor.create`; UNIT/GRANTABLE | CORE-DB-107; sibling Unit child |
| CORE-API-172 | PATCH `/floors/{floor_id}` | CORE-FR-198 | `core.floor.update`; FLOOR/GRANTABLE | CORE-DB-107; If-Match |
| CORE-API-173 | POST `/floors/{floor_id}/activate` | CORE-FR-199 | `core.floor.activate` | Exact Unit ancestry |
| CORE-API-174 | POST `/floors/{floor_id}/deactivate` | CORE-FR-200 | `core.floor.deactivate` | Active assignment/child impact validation |
| CORE-API-175 | POST `/lines` | CORE-FR-201 | `core.line.create`; UNIT/GRANTABLE | CORE-DB-108; no Floor authority/FK |
| CORE-API-176 | PATCH `/lines/{line_id}` | CORE-FR-202 | `core.line.update`; LINE/GRANTABLE | CORE-DB-108; If-Match |
| CORE-API-177 | POST `/lines/{line_id}/activate` | CORE-FR-203 | `core.line.activate` | Exact Unit ancestry |
| CORE-API-178 | POST `/lines/{line_id}/deactivate` | CORE-FR-204 | `core.line.deactivate` | Active assignment impact validation |

Non-API invariants: CORE-FR-119, CORE-FR-120 and CORE-FR-121 apply to every hierarchy mutation; missing parent, circular, cross-tenant and cross-company relationships are rejected with CORE-ERR-007/008. They are not separate endpoints.

## Slice 4 — Roles, permissions and access governance

| Candidate ID | Method/path intent | Atomic authority | Permission/scope | RP-003 boundary |
|---|---|---|---|---|
| CORE-API-179 | GET `/roles` | CORE-FR-164 | `core.role.view`; GRANTABLE | CORE-DB-126; bounded list |
| CORE-API-180 | GET `/permissions` | CORE-FR-164 | `core.role.view`; visible/grantable only | CORE-DB-127; release-controlled metadata |
| CORE-API-181 | POST `/roles` | CORE-FR-165 | `core.role.create`; GRANTABLE | CORE-DB-126/130; classified delta |
| CORE-API-182 | PATCH `/roles/{role_id}` | CORE-FR-166 | `core.role.update`; GRANTABLE | CORE-DB-126; If-Match |
| CORE-API-183 | POST `/roles/{role_id}/activate` | CORE-FR-167 | `core.role.activate` | Lifecycle/approval class |
| CORE-API-184 | POST `/roles/{role_id}/deactivate` | CORE-FR-168/176 | `core.role.deactivate`; MC-0 where reduction | Preserve assignment history |
| CORE-API-185 | POST `/roles/{role_id}/permissions` | CORE-FR-169 | `core.role.permission.attach`; GRANTABLE | CORE-DB-128/130; risk classified |
| CORE-API-186 | POST `/roles/{role_id}/permissions/{permission_id}/detach` | CORE-FR-170/176 | `core.role.permission.detach`; MC-0 reduction | CORE-DB-128; no hard delete history |
| CORE-API-187 | POST `/access-requests` | CORE-FR-171, CORE-FR-177, CORE-FR-178 | `core.access.request.create`; GRANTABLE | CORE-DB-130; maker/target/delta/version |
| CORE-API-188 | POST `/access-requests/{request_id}/cancel` | CORE-FR-172 | maker/own pending request | Terminal cancellation |
| CORE-API-189 | POST `/access-requests/{request_id}/approve` | CORE-FR-173/175/177/178 | critical/sensitive approval permission; independent checker | Target/version/expiry-bound approval |
| CORE-API-190 | POST `/access-requests/{request_id}/reject` | CORE-FR-174/177/178 | independent checker | Reason; no access mutation |

Non-API dispositions: CORE-FR-175 approved-request application is a one-time trusted system action; CORE-FR-176 immediate reduction is executed through the owning role/user/assignment command; CORE-FR-177/178 are universal separation/grantable-scope invariants.

## Slice 5 — Emergency access and recertification

| Candidate ID | Method/path intent | Atomic authority | Permission/scope | RP-003 boundary |
|---|---|---|---|---|
| CORE-API-191 | POST `/emergency-access-grants` | CORE-FR-179/180 | `core.emergency.activate`; INCIDENT; Tier-1 | CORE-DB-131; max 60 minutes; prohibited actions remain blocked |
| CORE-API-192 | GET `/emergency-access-grants/{grant_id}` | CORE-FR-179..181 | incident/security review scope | Safe grant/review projection |
| CORE-API-193 | POST `/emergency-access-grants/{grant_id}/reviews` | CORE-FR-181 | `core.emergency.review`; independent reviewer | Review within four hours |
| CORE-API-194 | GET `/access-recertifications` | CORE-FR-182 | `core.access.recertify`; GRANTABLE | CORE-DB-132; due/risk filters |
| CORE-API-195 | GET `/access-recertifications/{recertification_id}` | CORE-FR-182 | assigned owner/reviewer scope | Typed target projection |
| CORE-API-196 | POST `/access-recertifications/{recertification_id}/decisions` | CORE-FR-182 | `core.access.recertify`; assigned reviewer | Decision/reason/evidence; no polymorphic authority |

Non-API dispositions: CORE-FR-180 automatic emergency expiry and CORE-FR-182 recertification scheduling are trusted scheduled-system behaviors.

## Slice 6 — Controlled settings and global approval

| Candidate ID | Method/path intent | Atomic authority | Permission/scope | RP-003 boundary |
|---|---|---|---|---|
| CORE-API-197 | GET `/settings` | CORE-FR-183 | `core.setting.view`; assigned scope | CORE-DB-133/134/145; secret references never resolved publicly |
| CORE-API-198 | GET `/settings/{setting_key}` | CORE-FR-183 | same scoped view | Effective tenant/global resolution projection |
| CORE-API-199 | POST `/setting-versions` | CORE-FR-184 | `core.setting.draft.create`; GRANTABLE | Typed exactly-one value; tenant/global boundary |
| CORE-API-200 | PATCH `/setting-versions/{version_id}` | CORE-FR-185 | `core.setting.draft.update`; GRANTABLE | If-Match; unapplied draft only |
| CORE-API-201 | POST `/setting-versions/{version_id}/activate` | CORE-FR-186 | `core.setting.activate`; classified approval | CORE-DB-130 or global CORE-DB-148 evidence required |
| CORE-API-202 | POST `/setting-versions/{version_id}/deactivate` | CORE-FR-187 | `core.setting.deactivate`; classified scope | Reason/effective time; preserve history |

Global approval is a separate restricted authority boundary; tenant access requests never approve global settings.

## Slice 7 — Audit, export, legal hold and purge evidence

| Candidate ID | Method/path intent | Atomic authority | Permission/scope | RP-003 boundary |
|---|---|---|---|---|
| CORE-API-203 | GET `/audit-events` | CORE-FR-189 | `core.audit.view`; assigned audit scope | CORE-DB-135/146; bounded typed filters/page pagination |
| CORE-API-204 | GET `/audit-events/{event_id}` | CORE-FR-190 | `core.audit.view`; assigned scope | Redacted detail; tenant/global boundary |
| CORE-API-205 | POST `/audit-export-jobs` | CORE-FR-191 | `core.audit.export`; step-up where sensitive | CORE-DB-142; idempotent request; max object lifetime |
| CORE-API-206 | GET `/audit-export-jobs/{job_id}` | CORE-FR-191/192 | requester/authorized audit scope | Safe job state/expiry metadata |
| CORE-API-207 | GET `/audit-export-jobs/{job_id}/download` | CORE-FR-192 | authorized auditor; current unexpired object | Download creates separate audit event; no object URL leakage |
| CORE-API-208 | POST `/legal-holds` | CORE-FR-193 | `core.audit.hold.place`; maker/checker MC-1 | CORE-DB-136/137; evidence/scope required |
| CORE-API-209 | POST `/legal-holds/{hold_id}/remove` | CORE-FR-194 | `core.audit.hold.remove`; maker/checker MC-1 | Reason/evidence; history retained |
| CORE-API-210 | POST `/audit-purge-requests` | CORE-FR-195 | `core.audit.purge.request`; LEGAL_CASE | CORE-DB-139/140; dry-run manifest/hold checks |
| CORE-API-211 | GET `/audit-purge-requests/{request_id}` | CORE-FR-195/196 | maker/checker/audit scope | Safe manifest/eligibility/certificate state |
| CORE-API-212 | POST `/audit-purge-requests/{request_id}/approve` | CORE-FR-196 | `core.audit.purge.approve`; independent checker | Approval does not bypass hold/retention; trusted executor only |

Non-API dispositions: CORE-FR-188 audit append is a mandatory after-commit/system invariant; CORE-FR-196 purge execution is a restricted maintenance action after approval, not ordinary runtime API execution.

## Cross-slice validation summary

| Slice | Candidate IDs | Count | Atomic authority |
|---:|---|---:|---|
| 3 | CORE-API-153..178 | 26 | CORE-FR-101..121, CORE-FR-197..204; 119..121 invariants |
| 4 | CORE-API-179..190 | 12 | CORE-FR-164..178; 175..178 shared/system invariants |
| 5 | CORE-API-191..196 | 6 | CORE-FR-179..182 |
| 6 | CORE-API-197..202 | 6 | CORE-FR-183..187 |
| 7 | CORE-API-203..212 | 10 | CORE-FR-188..196 |

Total candidate operations in this file: 60. Final Slice 8 must reconcile duplicate purposes, exact error/security/behavior metadata and every `CORE-FR-101..231` disposition before freeze.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 0.1.0 | 2026-07-28 | Created candidate inventories for typed organization, RBAC/access, emergency/recertification, settings and audit lifecycle | DRAFT — NON-AUTHORITATIVE; FINAL RECONCILIATION PENDING |
