# Core Atomic Role, Permission and Data-Scope Contract

Status: REVIEW-READY CONTROLLED DRAFT — RP-002 v1.2 conformance-corrected; Product/Security/Business conformance pending  
Specification version: 1.2.0  
Decision references: DEC-009, DEC-022, DEC-024..037

## Authority model

Authorization is always:

```text
Authenticated eligible identity
∩ Atomic permission
∩ Active tenant/organization assignment
∩ Target state/effective period
∩ Required MFA and approval class
```

Role names are templates, not server authority. A `Yes` or template mapping below never expands grantable permission/scope. Buyer scope is excluded from Foundation/Core under DEC-026; Core only preserves a fail-closed module-scope extension point.

## Baseline role templates

| Role template | Purpose | MFA tier | Default scope boundary |
|---|---|---|---|
| System Administrator | Platform initialization and broad administration | Tier 1 | Explicit tenant/organization assignment; no implicit cross-tenant scope |
| Security Administrator | Identity, RBAC, recovery and security approval | Tier 1 | Explicit security/grantable scope |
| Organization Administrator | Organization and routine-user administration | Tier 2 | Assigned company/factory/unit subtree |
| Auditor | Read-only audit evidence | Tier 2 where sensitive | Assigned audit/data scope |
| Legal/Compliance Approver | Legal hold and statutory evidence decisions | Tier 2 | Assigned legal/compliance scope |
| Incident Commander | Restricted emergency-access activation | Tier 1 | Incident-approved scope only |
| Business/Data Owner | Sensitive MC-2 approval | Tier 2 | Assigned business/data-owner scope |
| Standard User | Self-service profile/session/context and business-module access | Tier 3/risk-based | Own active assignments |

## Data-scope types

| Scope type | Meaning and fail-closed rule |
|---|---|
| `SELF` | Only authenticated user's own profile/session/context data |
| `TENANT` | One explicitly assigned tenant/business group; never inferred from request input |
| `COMPANY` | One or more assigned companies inside tenant |
| `FACTORY` | One or more assigned factories inside company |
| `UNIT` | One or more assigned units inside factory |
| `FLOOR` | One or more assigned first-class floors inside an assigned unit |
| `LINE` | One or more assigned first-class lines inside an assigned unit; no Core Floor association is inferred |
| `DEPARTMENT` | One or more assigned departments inside valid parent scope |
| `GRANTABLE` | Equal to or narrower than actor's effective permission plus organization scope |
| `LEGAL_CASE` | Exact approved hold/purge case/object scope |
| `INCIDENT` | Exact incident-approved emergency scope and expiry |

Missing scope, inactive parent, expired assignment or mismatched tenant fails closed. List/search/export applies the same scope as detail/mutation. Client identifiers, UI state and IdP groups are never authorization evidence.

## Atomic permission catalogue

### Initialization, authentication and session administration

| Permission | Baseline role templates | Scope | Control/mapped requirement |
|---|---|---|---|
| `core.session.view.self` | All named users | SELF | Direct; CORE-FR-135 |
| `core.session.revoke.self` | All named users | SELF | Direct; CORE-FR-136 |
| `core.session.revoke.any` | Security Administrator | GRANTABLE | Reason; Tier-1 step-up where privileged; CORE-FR-137 |
| `core.mfa.recovery.request` | Named user/authorized recovery maker | SELF/GRANTABLE | Verified identity/evidence; CORE-FR-217..218 |
| `core.mfa.recovery.approve` | Independent Security Administrator | GRANTABLE | MC-1 for Tier 1; Tier-1 step-up; CORE-FR-217..218 |
| `core.context.switch` | All assigned users | SELF/assigned context | Direct, server-revalidated; CORE-FR-139 |

Bootstrap issue/re-enable has no application permission. DEC-035 authority is the protected CLI/operator environment plus approved operational ticket. The application may expose only safe bootstrap activation to the intended invitation recipient; exceptional re-bootstrap requires a separately approved break-glass contract.

### Organization administration

| Permission | System Admin | Security Admin | Organization Admin | Auditor | Scope | Control |
|---|:---:|:---:|:---:|:---:|---|---|
| `core.organization.view` | Yes | Yes | Yes | Yes | Assigned hierarchy | Direct; CORE-FR-101..102 |
| `core.company.create` | Yes | No | Scoped | No | TENANT/GRANTABLE | Direct, audited; CORE-FR-103 |
| `core.company.update` | Yes | No | Scoped | No | COMPANY/GRANTABLE | Direct, versioned; CORE-FR-104 |
| `core.company.activate` | Yes | No | Scoped | No | COMPANY/GRANTABLE | Reason, hierarchy validation; CORE-FR-105 |
| `core.company.deactivate` | Yes | No | Scoped | No | COMPANY/GRANTABLE | Reason, impact validation; CORE-FR-106 |
| `core.factory.create` | Yes | No | Scoped | No | COMPANY/GRANTABLE | Direct, audited; CORE-FR-107 |
| `core.factory.update` | Yes | No | Scoped | No | FACTORY/GRANTABLE | Direct, versioned; CORE-FR-108 |
| `core.factory.activate` | Yes | No | Scoped | No | FACTORY/GRANTABLE | Reason, parent active; CORE-FR-109 |
| `core.factory.deactivate` | Yes | No | Scoped | No | FACTORY/GRANTABLE | Reason, impact validation; CORE-FR-110 |
| `core.unit.create` | Yes | No | Scoped | No | FACTORY/GRANTABLE | Direct, audited; CORE-FR-111 |
| `core.unit.update` | Yes | No | Scoped | No | UNIT/GRANTABLE | Direct, versioned; CORE-FR-112 |
| `core.unit.activate` | Yes | No | Scoped | No | UNIT/GRANTABLE | Reason, parent active; CORE-FR-113 |
| `core.unit.deactivate` | Yes | No | Scoped | No | UNIT/GRANTABLE | Reason, impact validation; CORE-FR-114 |
| `core.floor.create` | Yes | No | Scoped | No | UNIT/GRANTABLE | Direct, audited; CORE-FR-197 |
| `core.floor.update` | Yes | No | Scoped | No | FLOOR/GRANTABLE | Direct, versioned; CORE-FR-198 |
| `core.floor.activate` | Yes | No | Scoped | No | FLOOR/GRANTABLE | Reason, parent active; CORE-FR-199 |
| `core.floor.deactivate` | Yes | No | Scoped | No | FLOOR/GRANTABLE | Reason, impact validation; CORE-FR-200 |
| `core.line.create` | Yes | No | Scoped | No | UNIT/GRANTABLE | Direct, audited; CORE-FR-201 |
| `core.line.update` | Yes | No | Scoped | No | LINE/GRANTABLE | Direct, versioned; CORE-FR-202 |
| `core.line.activate` | Yes | No | Scoped | No | LINE/GRANTABLE | Reason, parent active; CORE-FR-203 |
| `core.line.deactivate` | Yes | No | Scoped | No | LINE/GRANTABLE | Reason, impact validation; CORE-FR-204 |
| `core.department.create` | Yes | No | Scoped | No | DEPARTMENT/GRANTABLE | Direct, audited; CORE-FR-115 |
| `core.department.update` | Yes | No | Scoped | No | DEPARTMENT/GRANTABLE | Direct, versioned; CORE-FR-116 |
| `core.department.activate` | Yes | No | Scoped | No | DEPARTMENT/GRANTABLE | Reason, parent active; CORE-FR-117 |
| `core.department.deactivate` | Yes | No | Scoped | No | DEPARTMENT/GRANTABLE | Reason, impact validation; CORE-FR-118 |

### User provisioning and lifecycle

| Permission | System Admin | Security Admin | Organization Admin | Auditor | Scope | Control |
|---|:---:|:---:|:---:|:---:|---|---|
| `core.user.view` | Yes | Yes | Scoped | Scoped | GRANTABLE | Read only; CORE-FR-149..150 |
| `core.user.invitation.issue` | Yes | Yes | Scoped | No | GRANTABLE | DEC-028 limits; CORE-FR-140 |
| `core.user.invitation.reissue` | Yes | Yes | Scoped | No | GRANTABLE | Reason; revoke prior; limit/escalation; CORE-FR-143 |
| `core.user.invitation.revoke` | Yes | Yes | Scoped | No | GRANTABLE | MC-0 reduction; reason; CORE-FR-144 |
| `core.user.invitation.clearance.request` | Yes | Yes | Scoped | No | GRANTABLE | Maker evidence/reason; CORE-FR-225 |
| `core.user.invitation.clearance.approve` | No | Yes | No | No | GRANTABLE | Independent checker; CORE-FR-226..227 |
| `core.user.identity.reconcile` | No | Yes | No | No | GRANTABLE | Tier-1 step-up; reason/evidence; CORE-FR-148 |
| `core.user.suspend` | Yes | Yes | Scoped | No | GRANTABLE | MC-0; immediate; CORE-FR-151 |
| `core.user.lock` | No | Yes | No | No | GRANTABLE | MC-0 security action; CORE-FR-152 |
| `core.user.unlock` | No | Yes | Scoped | No | GRANTABLE | Revalidation; classified by target; CORE-FR-153 |
| `core.user.deactivate` | Yes | Yes | Scoped | No | GRANTABLE | MC-0; immediate; CORE-FR-154/158 |
| `core.user.reinstate` | Yes | Yes | Scoped | No | GRANTABLE | Applicable MC-1/MC-2; CORE-FR-155 |
| `core.user.assignment.grant` | Yes | Yes | Scoped | No | GRANTABLE | Classified grant; CORE-FR-160 |
| `core.user.assignment.period.update` | Yes | Yes | Scoped | No | GRANTABLE | Non-sponsored only; expansion classified; reduction MC-0; CORE-FR-161 |
| `core.user.assignment.revoke` | Yes | Yes | Scoped | No | GRANTABLE | MC-0; immediate; CORE-FR-162 |
| `core.user.sponsored.successor.request` | Yes | Yes | Scoped/sponsor | No | GRANTABLE | New immutable grant; CORE-FR-228 |
| `core.user.sponsored.successor.approve` | No | Yes | Scoped checker | No | GRANTABLE | Independent DEC-024 checker; CORE-FR-229..231 |

### Role, permission and access approval

| Permission | System Admin | Security Admin | Organization Admin | Business/Data Owner | Scope | Control |
|---|:---:|:---:|:---:|:---:|---|---|
| `core.role.view` | Yes | Yes | Scoped | Scoped | GRANTABLE | CORE-FR-164 |
| `core.role.create` | Yes | Yes | No | No | GRANTABLE | Privileged template may be MC-1; CORE-FR-165 |
| `core.role.update` | Yes | Yes | No | No | GRANTABLE | Delta classified; CORE-FR-166 |
| `core.role.activate` | Yes | Yes | No | No | GRANTABLE | Delta classified; CORE-FR-167 |
| `core.role.deactivate` | Yes | Yes | No | No | GRANTABLE | Immediate reduction where safe; CORE-FR-168 |
| `core.role.permission.attach` | Yes | Yes | No | No | GRANTABLE | MC-1/MC-2 by permission; CORE-FR-169 |
| `core.role.permission.detach` | Yes | Yes | No | No | GRANTABLE | MC-0 reduction; CORE-FR-170 |
| `core.access.request.create` | Yes | Yes | Scoped | Scoped | GRANTABLE | Maker; CORE-FR-171 |
| `core.access.request.cancel` | Maker | Maker | Maker | Maker | Own pending request | CORE-FR-172 |
| `core.access.approve.critical` | No | Yes | No | No | Equal/broader Security scope | MC-1; Tier-1 step-up; CORE-FR-173/174 |
| `core.access.approve.sensitive` | No | Yes | Scoped | Scoped | Equal/broader authorized scope | MC-2; approved step-up; CORE-FR-173/174 |
| `core.emergency.activate` | No | Authorized Incident Commander | No | No | INCIDENT | Tier-1; 60 minutes; CORE-FR-179 |
| `core.emergency.review` | No | Independent Security reviewer | No | No | INCIDENT | Due within 4 hours; CORE-FR-181 |
| `core.access.recertify` | No | Yes | Scoped | Scoped | GRANTABLE | 90/180-day review; CORE-FR-182 |

The server, not a user permission, performs one-time approved-request application and automatic expiry/revocation. There is no `core.access.apply` human permission.

### Settings and audit

| Permission | System Admin | Security Admin | Organization Admin | Auditor/Legal | Scope | Control |
|---|:---:|:---:|:---:|:---:|---|---|
| `core.setting.view` | Yes | Scoped | Scoped | Scoped read | Assigned setting scope | CORE-FR-183 |
| `core.setting.draft.create` | Yes | Scoped security | Scoped | No | GRANTABLE | CORE-FR-184 |
| `core.setting.draft.update` | Yes | Scoped security | Scoped | No | GRANTABLE | Versioned; CORE-FR-185 |
| `core.setting.activate` | Yes | Scoped security | Scoped | No | GRANTABLE | Sensitive delta classified; CORE-FR-186 |
| `core.setting.deactivate` | Yes | Scoped security | Scoped | No | GRANTABLE | Reason; CORE-FR-187 |
| `core.audit.view` | Yes | Yes | No | Yes | Assigned audit scope | CORE-FR-189..190 |
| `core.audit.export` | Yes | Scoped | No | Yes | Assigned audit scope | Sensitive export step-up; CORE-FR-191..192 |
| `core.audit.hold.place` | No | Checker only | No | Legal/Compliance maker | LEGAL_CASE | MC-1 two-person; CORE-FR-193 |
| `core.audit.hold.remove` | No | Checker only | No | Legal/Compliance maker | LEGAL_CASE | MC-1 two-person; CORE-FR-194 |
| `core.audit.purge.request` | No | Yes | No | Authorized statutory owner | LEGAL_CASE | Dry-run evidence; CORE-FR-195 |
| `core.audit.purge.approve` | No | Independent Security checker | No | No | LEGAL_CASE | MC-1; system executes; CORE-FR-196 |

## Separation-of-duties invariants

1. Maker, checker and target are different named users for MC-1/MC-2.
2. Checker permission does not expand their grantable permission or organization scope.
3. Last-admin protection is evaluated against effective, active, unexpired access after the proposed change.
4. MC-0 reduction never waits for a checker; reinstatement/elevation follows its classified path.
5. Invitation issuer cannot use invitation flow to bypass role/scope approval.
6. Identity reconciliation cannot grant authorization.
7. Legal-hold maker/checker separation is mandatory; purge cannot bypass an active hold.
8. Emergency access cannot approve itself, create permanent access or perform prohibited DEC-024 actions.
9. Invitation-clearance requester and target cannot approve clearance; approval neither resets attempt limits nor issues an invitation.
10. Sponsored successor-grant requester/sponsor cannot be the required checker; predecessor history cannot be edited.
11. Global canonical identity linkage cannot grant tenant membership, role, permission or scope.

## Permission evaluation and cache rules

- Evaluate eligibility, atomic permission, scope, assignment period, target state and approval/step-up at the command boundary.
- Revalidate at submit, approve and apply for classified access changes.
- Successful grant/revoke/status/context changes invalidate affected authorization/session cache only after commit.
- Background jobs carry actor/system provenance plus tenant/organization scope and revalidate current target eligibility where delayed execution changes risk.
- Reports/exports use the same permission and scope rules as transactional endpoints.

## RP-002 completion boundary

RP-002 v1.2 permission names, baseline role-template mappings, scope types and control classes are conformance-corrected for specialist review. RP-003 defines physical assignment/constraint storage, RP-004 defines operation security mappings and RP-005 proves every allowed/denied/scope/MC case. Specialist conformance remains required before implementation.
