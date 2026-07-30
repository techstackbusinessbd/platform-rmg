# Core Atomic UI Field, Action and State Contract

Status: REVIEW-READY CONTROLLED DRAFT — RP-002 v1.2 conformance-corrected; Product/Frontend/UX/Security conformance pending  
Specification version: 1.2.0  
Decision references: DEC-009, DEC-012, DEC-019, DEC-021..037

All screens follow [UI Standards](../../05_UI_UX/UI_Standards.md). UI visibility is never authorization; every action and returned record remains server-enforced.

## Screen catalogue

| ID | Route/boundary | Screen | Primary role templates |
|---|---|---|---|
| CORE-UI-001 | `/admin/organizations` | Scoped organization tree/list | System/Organization Admin; Auditor read |
| CORE-UI-002 | `/admin/organizations/:id` | Organization detail and lifecycle | System/Organization Admin |
| CORE-UI-003 | `/admin/users` | Scoped user list and named invitation | System/Security/Organization Admin |
| CORE-UI-004 | `/admin/users/:id` | User profile, status, assignments, roles, sessions, history | System/Security/Organization Admin |
| CORE-UI-005 | `/admin/roles` | Role list and atomic permission matrix | System/Security Admin |
| CORE-UI-006 | `/admin/settings` | Scoped setting drafts/versions | Authorized Admin |
| CORE-UI-007 | `/admin/audit` | Audit search, detail and export | Auditor/Security Admin |
| CORE-UI-008 | `/profile` | Own profile, sessions and authorized contexts | All users |
| CORE-UI-009 | `/admin/access-approvals` | MC request/approval queue, recertification and emergency review | Security/Designated Approver |
| CORE-UI-010 | First-run protected route | Bootstrap activation/setup | Intended Bootstrap Administrator |
| CORE-UI-011 | Public auth shell | Login, reset and MFA challenge/recovery | Named user |
| CORE-UI-012 | Signed single-use route | Routine invitation activation | Intended invited user |
| CORE-UI-013 | `/admin/identity-reconciliation` | Quarantined identity review | Security Admin |
| CORE-UI-014 | `/admin/audit-governance` | Legal hold and purge request/decision | Legal/Compliance + Security |
| CORE-UI-015 | `/admin/invitation-clearances` | Invitation escalation maker/checker queue | Provisioning Operator + Security Admin |
| CORE-UI-016 | `/admin/sponsored-access` | Successor sponsored-grant request/decision | Sponsor/Provisioning + Designated Checker |

## Shared field and interaction rules

| Concern | Contract |
|---|---|
| Technical identifiers | UUIDs/codes are stable English and not editable unless explicitly identified as business code before first use |
| Locale | Labels/messages switch between `en-BD` and `bn-BD`; permission/error/state codes remain English |
| Date/time | Server UTC value; display configured business timezone plus timezone indicator for security/approval events |
| Required field | Visible label, programmatic required state and field-level message; color alone is prohibited |
| Normalization | Display normalized email/login preview before submit; never silently alter passwords/secrets |
| Scope selector | Options come only from server-returned grantable scope; hidden/manual identifiers are rejected server-side |
| Version | Edit forms carry expected version; stale save shows CORE-ERR-006 and preserves unsaved user input for comparison |
| Reason | Mandatory textarea for status/access/security/approval/corrective actions; whitespace-only value rejected |
| Confirmation | Shows target, action, before/after delta, scope, effective time and irreversible/security impact |
| MFA step-up | Modal identifies required factor and five-minute freshness; failed/cancelled step-up performs no action |
| Sensitive values | Password, reset/invitation token, MFA secret/recovery code and secret setting value are never redisplayed |
| Correlation | Failure detail shows safe correlation ID and stable error code, never stack trace or unauthorized target detail |

## Shared screen states

Every applicable screen implements:

| State | Required presentation/action |
|---|---|
| Loading | Skeleton/progress with accessible label; destructive actions disabled |
| Empty | Scope-safe explanation and permitted create/invite action; do not imply unauthorized records do not exist |
| Forbidden | Stable denied state; no protected field/value or target existence disclosure |
| Validation error | Field summary plus associated inline errors; focus moves to summary/first invalid field |
| Version conflict | Current server version/delta, refresh/reapply choice; never overwrite automatically |
| State conflict | Current lifecycle state and allowed next actions |
| Partial data | Explicit unavailable section and retry; no false complete status |
| Success | Stable outcome, effective time and audit/correlation reference where safe |
| Failure | Stable error code, safe message, correlation ID and retry guidance where idempotent |

## CORE-UI-001/002 — Organization contract

### List/tree fields

`type`, `code`, `name_en`, `name_bn`, `parent`, `status`, `company/factory/unit/floor/line/department path`, `effective state`, `updated_at` and authorized action menu. Search/filter applies active scope and cannot discover outside-scope nodes.

### Detail/create/edit fields

| Field | Applies to | Required/validation | Edit/state rule |
|---|---|---|---|
| `type` | Create | Required approved hierarchy type | Immutable after create |
| `parent_id` | Factory/unit/floor/line/department | Required eligible active parent from grantable scope; Floor/Line/Department parent is Unit | Change requires hierarchy validation and expected version |
| `code` | All | Required normalized business code; scope-unique | Locked after first controlled use unless a future approved correction workflow exists |
| `name_en` | All | Required | Editable in eligible state |
| `name_bn` | All | Optional unless business policy makes required | Editable in eligible state |
| `legal_name` | Company | Required where legal company | Versioned edit |
| `timezone` | Company/factory | Approved IANA value | Inheritance/override visible |
| `base_currency` | Company | Approved currency code | Change impact warning; not ordinary edit after transactions |
| `status` | All | Server state | Changed only by atomic activate/deactivate action |
| `reason` | Status action | Required | Not persisted as ordinary master field |

### Actions

| Action | Permission | Requirement/control |
|---|---|---|
| View/list | `core.organization.view` | CORE-FR-101..102 |
| Create company/factory/unit/floor/line/department | Exact `core.*.create` | CORE-FR-103/107/111/197/201/115; parent/scope validation |
| Update | Exact `core.*.update` | Expected version; CORE-FR-104/108/112/198/202/116 |
| Activate | Exact `core.*.activate` | Active parent and required fields; CORE-FR-105/109/113/199/203/117 |
| Deactivate | Exact `core.*.deactivate` | Reason plus active-child/assignment impact preview; CORE-FR-106/110/114/200/204/118 |

## CORE-UI-003 — User list and invitation

### List fields/filters

Display name, normalized login/email, source type, sponsor, status, organization path, invitation state, effective/contract end and last login. Filters: status, source, sponsor, organization scope and expiry window. Search results are scope-safe.

### Invitation form

| Field | Required control |
|---|---|
| Intended display name | Required named individual; shared/generic identity rejected |
| Email/login | Required and normalization previewed; collision check does not auto-link |
| Source type | `LOCAL_INVITATION` in current Core |
| Sponsor | Required for sponsored non-employee; server-authorized selector |
| User population/type | Employee or approved sponsored non-employee classification |
| Organization assignments | At least one grantable scope where access is intended |
| Requested baseline role/profile | Server-filtered; classified access request remains separate where required |
| Effective start/end | End required for sponsored non-employee; maximum 90 days and earlier contract end wins |
| Delivery channel | Approved configured channel; raw token never shown after issue |
| Reason category | Required approved category; `Other` requires additional explanation |
| Business justification | Required non-placeholder text; sensitive data prohibited |
| Request/ticket reference | Required where applicable policy/source demands it |

### Invitation actions/states

Issue shows 24-hour expiry, immutable initial rationale and dispatch SLA before confirmation. Pending row shows dispatch due/outcome, expiry countdown and attempt count without token. Reissue shows that the old invitation is revoked, requires a new action reason and blocks at three attempts/24 hours or uncleared escalation. Revoke requires its own reason. Delivered/failed/unknown/expired/revoked/consumed/review-required/cleared are distinct badges with accessible text. `ReviewRequired` offers only a permitted clearance-request link; `Cleared` never implies invitation issue or rolling-limit reset.

## CORE-UI-004 — User detail contract

Tabs: Profile, Organization Access, Roles, Sessions, Invitation/Source, Audit History.

| Area | Fields/state | Actions |
|---|---|---|
| Profile | Display name, normalized login/email, source, sponsor, status, effective/contract end, last login | View; eligible metadata correction only through approved action |
| Organization Access | Organization path, primary flag, effective start/end, status, grant/revoke actor/reason | Grant/update period/revoke using exact atomic permissions |
| Roles | Role, atomic-permission summary, scope, MC class, start/end, state | Submit classified grant; immediate revoke/reduce |
| Sessions | Device/client, issued/last-used, context, expiry/state | Authorized target session revoke with reason |
| Invitation/Source | Invitation states, attempts, provider outcome, source subject/version, reconciliation state | Reissue/revoke or navigate to reconciliation if permitted |
| Sponsored Access | Predecessor/successor grant IDs, sponsor, scope/profile, contract/reference, start/end, approval and expiry state | Request a new successor; never edit predecessor period as renewal |
| Audit History | Scoped lifecycle/access/status events | View only; link to authorized audit detail |

Status action modal shows target, current/new status, reason, session/token/pending-request impact and whether action is immediate MC-0 or classified reinstatement. Deactivate/offboard cannot offer hard delete. Last-admin protection displays CORE-ERR-009 without suggesting an unsafe bypass.

## CORE-UI-005 — Role and permission contract

Role fields: stable code, bilingual display name/description, scope type, privileged/sensitive classification, status, version and atomic permissions. Permission catalogue is grouped for navigation only; selection remains atomic.

Actions map to `core.role.view/create/update/activate/deactivate` and `core.role.permission.attach/detach`. Attach preview shows exact added permissions, implied MC class and affected assignments; detach shows immediate reduction impact. UI prevents selecting outside grantable set but server remains authoritative.

## CORE-UI-006 — Settings contract

| Field | Contract |
|---|---|
| Key | Stable technical key; immutable after create |
| Type | Approved scalar/structured type; immutable after activation |
| Scope type/target | Server-provided authorized scope |
| Value | Type-specific editor; secret values use reference workflow and are never redisplayed |
| Validation metadata | Readable constraints/options; server authoritative |
| Effective start/end | UTC-backed and timezone displayed |
| Sensitivity/class | Determines visibility, masking and DEC-024 control |
| Version/status | Draft/validated/scheduled/active/superseded/inactive |

Draft create/update uses expected version. Activate shows before/after, affected scope/time and required step-up/approval. Prior active version remains visible and immutable.

## CORE-UI-007 — Audit query/export contract

Filters: date/time range, actor, action/code, entity type/ID, organization scope, lifecycle class, result and correlation ID. Default range is bounded; user must explicitly expand within authorized limits. Results show timestamp, actor, action, entity, scope, result and correlation ID; redacted before/after detail is permission/scope checked.

Export action captures filters, estimated/authorized range and reason where sensitive. Job state is requested/queued/processing/completed/failed/expired. Completed state shows manifest/count/checksum metadata and expiry, with download action separately authorized/audited. No “export all” bypass exists.

## CORE-UI-008 — Own profile/session/context

Own profile displays identity, active roles/scopes, locale and MFA tier without administrative edit controls. Sessions list supports `core.session.revoke.self`. Context selector shows only active assigned contexts; switch confirmation shows target path and privileged audit notice where applicable. Empty assignments lead to a safe no-context state.

## CORE-UI-009 — Access request/approval/recertification

### Request fields

Target user, exact role/permission delta, organization scope, effective start/end, reason, ticket/reference, MC class, maker, request hash/version and expiry.

### Checker view

- Request fields are read-only.
- Before/after privilege and scope delta is explicit.
- Maker/target cannot approve; invalid separation disables action and server rejects.
- Required checker permission/scope and MFA freshness are displayed.
- Approve/reject requires reason where policy requires and never implies successful application.
- Expired/materially changed/already-applied requests show terminal conflict state.

Recertification view shows assignment, class, owner, last review, due date and retain/reduce/revoke decision. Emergency review shows incident, exact scope, activation/auto-revoke times, prohibited-action telemetry and four-hour review due state.

## CORE-UI-010 — Bootstrap activation/setup

Displays intended identity and expiry without revealing secret metadata. Requires password establishment under DEC-021, Tier-1 MFA enrollment with required authenticators, identity confirmation and setup completion. Expired/invalid invitation fails safely. Successful activation/setup shows permanent bootstrap retirement. Bootstrap issue/recovery has no application screen or application permission; protected CLI operator authorization is outside UI.

## CORE-UI-011 — Login/reset/MFA

### Login states

Login fields are login and password with paste/password-manager support. Responses do not reveal account existence. `Submitting`, `MFARequired`, `Authenticated`, `Delayed`, `Held` and safe `Failed` are distinct states. Progressive delay/hold guidance never confirms identity existence or reveals attacker-useful counters. Successful privilege/context elevation rotates session context and failed step-up performs no protected action.

### Password-reset states

Reset request always returns the same safe outcome. Completion accepts a signed-route token plus new password/confirmation; token is never echoed. UI distinguishes only safe `Ready`, `Submitting`, `Completed` and `InvalidOrExpired` presentations while internal CORE-ERR-029/030 remain auditable. Completion states that existing sessions/tokens were revoked, MFA remains and login is required; it never auto-logs in.

### MFA enrollment/challenge/recovery states

MFA shows only tier-approved factors. Tier-1 enrollment displays progress toward two independent WebAuthn authenticators and identifies the hardware/roaming-key requirement; completion is disabled until compliant. TOTP setup displays seed/QR once, requires a valid confirmation code and never redisplays secret. Recovery-code generation shows 10 codes once with download/print acknowledgement and warns that regeneration revokes unused predecessors.

Challenge supports `Ready`, `Verifying`, `Failed/Throttled`, `Satisfied` and `RecoveryRequired`. Tier-1 recovery shows request evidence, maker/checker status, restricted access and replacement-enrollment requirement; no helpdesk-only reset action exists. Factor removal previews session/token/security impact and blocks a Tier-1 minimum violation.

### Session states

Own/admin session lists show safe device/client, issued/last-used time, context, idle/absolute expiry and `Active`, `Expired`, `Revoked`, `LimitEvicted` or `SecurityTerminated`. Revoke confirmation names the session and effect. Concurrent-limit eviction is visible and auditable; client countdown cannot extend server timeout. Terminal state offers login/new-session action only, never restoration.

## CORE-UI-012 — Routine activation

Displays intended non-secret identity/sponsor/organization summary, 24-hour expiry and required MFA tier. Activation fields include identity confirmation, password setup where local credential applies, MFA enrollment/challenge and terms/acknowledgement required by approved policy. Activation atomically consumes invitation; partial failure returns safe retry only while invitation remains valid. Successful activation is delivery acknowledgement.

## CORE-UI-013 — Identity reconciliation

Shows quarantined source system/subject/event/version/time, normalized candidate identifiers, sponsor, potential conflicting identities and evidence—never secrets. Reviewer can link or reject with mandatory reason. Email similarity alone cannot enable Link. Link action states explicitly that no role/scope is granted and requires recent Tier-1 step-up.

## CORE-UI-014 — Legal hold and purge governance

Hold form: case/reference, tenant/object scope, reason, authority, start/review date and evidence. Place/remove actions show maker/checker separation and MC-1 step-up. Purge request shows lifecycle class, retention expiry, hold/dispute/investigation checks, archive verification, dry-run candidate manifest, counts and certificate plan. Apply is a system action after valid approval; UI cannot directly delete audit rows.

## CORE-UI-015 — Invitation escalation clearance

Maker form shows intended identity/request, non-secret failure/expiry history, current rolling-attempt status, root cause, verified destination, corrective action, sponsor revalidation where applicable and mandatory reason. Checker view is immutable, shows maker/target separation and offers approve/reject with decision reason. Approved state explicitly says that the rolling limit remains and no invitation was issued; a separate issue action appears only when all controls pass. Stale/changed/already-decided requests use CORE-ERR-023 without partial action.

## CORE-UI-016 — Sponsored successor grant

Request form shows immutable predecessor, intended person, sponsor revalidation, continued business need, reason, exact scope/profile, contract/reference and start/end. It validates maximum 90 days and earlier contract end. Checker sees predecessor-versus-successor delta, risk class, maker/sponsor/target separation and step-up. Approved future state is `Scheduled`; it activates at effective time. Rejected/expired/cancelled states preserve evidence. The UI never labels an end-date edit as renewal and never promises continuity without an approved effective successor.

## Error-to-UI behavior

| Error group | UI response |
|---|---|
| CORE-ERR-001..003 | Authentication/forbidden/scope-safe not-found boundary; no protected detail |
| CORE-ERR-004 | Field summary and inline associated validation errors |
| CORE-ERR-005..006 | Current state/version, refresh and safe re-entry; no automatic overwrite |
| CORE-ERR-007..009 | Blocking hierarchy/last-admin explanation and permitted corrective navigation |
| CORE-ERR-010..012 | Step-up/approval status and restart/review path; no partial success |
| CORE-ERR-013..016 | Invitation terminal/rate/review state with authorized reissue/escalation action |
| CORE-ERR-017 | Quarantine/reconciliation route only for authorized reviewer |
| CORE-ERR-018 | Effective-period field error and approved maximum |
| CORE-ERR-019..020 | Hold/retention eligibility blocker and evidence reference |
| CORE-ERR-021 | Generic identity-collision handling; authorized reconciliation route only, no tenant-membership disclosure |
| CORE-ERR-022..023 | Clearance separation/evidence/state blocker with safe correction or refresh; never bypass attempt limit |
| CORE-ERR-024 | Successor-grant field/approval/effective-period blocker; predecessor remains unchanged |
| CORE-ERR-025..026 | Protected bootstrap unavailable/sealed; no UI re-enable action |
| CORE-ERR-027..028 | Enumeration-safe delay/hold guidance and permitted recovery path |
| CORE-ERR-029..030 | One safe invalid-or-expired reset presentation; request a new reset without token detail |
| CORE-ERR-031..033 | MFA retry/throttle/enrollment/recovery state; no factor or identity secret disclosure |
| CORE-ERR-034..036 | Session terminal/limit outcome and safe new-login/session-management path |

## RP-002 completion boundary

RP-002 v1.2 screens, fields, actions, states, permissions and errors are conformance-corrected for specialist review. Core exposes no Line-to-Floor association field/action; a future affected Production/Planning module must define it separately. RP-003 defines physical persistence, RP-004 defines request/response schemas and RP-005 supplies component/e2e/accessibility/security cases. No client behavior is authorization or implementation authority before those gates and conformance approvals pass.
