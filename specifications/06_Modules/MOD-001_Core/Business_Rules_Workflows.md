# Core Atomic Business Rules and Workflows

Status: REVIEW-READY CONTROLLED DRAFT — RP-002 v1.2 conformance-corrected; Business/Security/Architecture conformance pending  
Specification version: 1.2.0  
Decision references: DEC-009, DEC-019, DEC-021..037

## Atomic rules

| ID | Rule |
|---|---|
| CORE-RULE-001 | Company code is unique within tenant scope. |
| CORE-RULE-002 | Factory code is unique within tenant/company scope. |
| CORE-RULE-003 | Unit/floor/line/department code is unique within its approved parent scope. |
| CORE-RULE-004 | One normalized verified email/login maps to one platform-global canonical identity; tenant membership, role and scope remain separately authorized. |
| CORE-RULE-005 | The last active System Administrator cannot lose their final effective administrative access. |
| CORE-RULE-006 | A grantor's permission and organization scope must contain the requested grant. |
| CORE-RULE-007 | Permission resolution uses explicit allow; implicit allow and MVP explicit-deny semantics are prohibited. |
| CORE-RULE-008 | Deactivation blocks new activity and retains historical references. |
| CORE-RULE-009 | Role, permission, user status, scope and security-setting changes require a reason. |
| CORE-RULE-010 | Controlled records use deactivate, revoke, cancel, void or supersede; ordinary hard delete is prohibited. |
| CORE-RULE-011 | DEC-024 MC-1/MC-2 access changes require an independent non-target checker; self-grant/self-approval are prohibited. |
| CORE-RULE-012 | MC-0 revoke/reduce/lock/suspend/deactivate executes without checker delay with authorization, reason, notification and audit. |
| CORE-RULE-013 | DEC-025 uses named local invitation for Core; future HR supplies employment facts and SSO/IdP alone cannot provision entitlement. |
| CORE-RULE-014 | ERP remains authoritative for identity linkage, status, role, permission and organization scope; ambiguity fails closed. |
| CORE-RULE-015 | Authoritative offboarding immediately disables credentials/access and retains history. |
| CORE-RULE-016 | Routine invitation expires 24 hours after issuance and cannot be restored after expiry, revocation or consumption. |
| CORE-RULE-017 | Routine reissue revokes the prior pending invitation and permits at most three attempts per identity/request in a rolling 24 hours. |
| CORE-RULE-018 | Two routine-invitation expiries or three delivery failures block further issue pending sponsor/operator review. |
| CORE-RULE-019 | Sponsored non-employee access expires at the earlier contract end or 90 days after grant and never renews automatically. |
| CORE-RULE-020 | Child activation requires an active eligible parent; parent deactivation is blocked until active-child handling is explicitly resolved. |
| CORE-RULE-021 | User/org/role assignment effective intervals use UTC and cannot authorize before start or after end. |
| CORE-RULE-022 | Approval expires after 24 hours; target, privilege, scope or effective-period change invalidates approval. |
| CORE-RULE-023 | Approved access request applies at most once and creates no partial privilege on failure. |
| CORE-RULE-024 | Client-supplied tenant/scope identifiers are filter/input only and never authorization evidence. |
| CORE-RULE-025 | Every state-changing command checks current state and version before commit and returns a stable conflict without overwrite. |
| CORE-RULE-026 | Floor, Line and Department are first-class sibling children of Unit; Core defines no Line-to-Floor association, which requires the future affected Production/Planning module contract and grants no Core authorization. |
| CORE-RULE-027 | Bootstrap issuance is protected CLI/operator authority, never application RBAC, and successful setup permanently seals routine bootstrap. |
| CORE-RULE-028 | Invitation escalation clearance requires a provisioning maker and independent Security checker; it resets no rolling limit and issues nothing automatically. |
| CORE-RULE-029 | Sponsored renewal creates a separately approved successor grant; the predecessor and its approval/effective period remain immutable. |
| CORE-RULE-030 | Every initial routine invitation has a structured business reason; future authoritative source evidence may satisfy but never remove rationale. |
| CORE-RULE-031 | Password-reset, MFA and session state transitions are server-authoritative and create no partial credential, session or authorization state on failure. |

## Shared command contract

Every Core state-changing action specifies and validates:

| Contract element | Requirement |
|---|---|
| Actor | Authenticated named actor or approved system actor with provenance |
| Permission | One atomic permission; role name alone is not authority |
| Scope | Active tenant plus applicable company/factory/unit/floor/line/department constraint |
| Target | UUIDv7 target and current version/state |
| Intent | One atomic action; bulk behavior requires a separate approved contract |
| Reason | Mandatory for status, access, security, approval, override and corrective actions |
| Effective time | UTC start/end where the action is time-bounded |
| Control class | MC-0, MC-1 or MC-2 and DEC-022 MFA tier/step-up age |
| Concurrency | Expected version/request hash and idempotency key where retry is possible |
| Commit | One transaction; no audit/notification claims success before commit |
| After commit | Audit event, entitlement/cache/session invalidation and notification as applicable |
| Failure | Stable error code, no partial state, correlation ID and redacted telemetry |

## Stable RP-002 error catalogue

RP-004 maps these codes to HTTP operations without changing their meaning.

| ID | Stable code | Trigger/required behavior |
|---|---|---|
| CORE-ERR-001 | `AUTH_REQUIRED` | No valid authenticated identity; expose no protected data |
| CORE-ERR-002 | `PERMISSION_DENIED` | Missing atomic permission; fail closed |
| CORE-ERR-003 | `SCOPE_DENIED` | Target/filter/context is outside active scope; do not confirm unauthorized existence |
| CORE-ERR-004 | `VALIDATION_FAILED` | Field validation failed; return field-safe errors |
| CORE-ERR-005 | `STATE_CONFLICT` | Action is invalid from current lifecycle state |
| CORE-ERR-006 | `VERSION_CONFLICT` | Expected version/hash is stale; no overwrite |
| CORE-ERR-007 | `PARENT_INACTIVE` | Required organization parent is inactive/ineligible |
| CORE-ERR-008 | `HIERARCHY_INVALID` | Orphan, circular or cross-scope relationship rejected |
| CORE-ERR-009 | `LAST_ADMIN_PROTECTED` | Action would remove the last effective System Administrator |
| CORE-ERR-010 | `MFA_STEP_UP_REQUIRED` | Required factor missing or older than five minutes |
| CORE-ERR-011 | `APPROVAL_REQUIRED` | MC-1/MC-2 command has no valid independent approval |
| CORE-ERR-012 | `APPROVAL_INVALID` | Approval expired, changed, already applied or no longer authorized |
| CORE-ERR-013 | `INVITATION_EXPIRED` | Invitation is beyond approved validity |
| CORE-ERR-014 | `INVITATION_INVALID` | Invitation revoked, consumed, wrong target/environment or verifier mismatch |
| CORE-ERR-015 | `INVITATION_RATE_LIMITED` | Three attempts in rolling 24 hours reached |
| CORE-ERR-016 | `INVITATION_REVIEW_REQUIRED` | Expiry/delivery-failure escalation is uncleared |
| CORE-ERR-017 | `IDENTITY_RECONCILIATION_REQUIRED` | Ambiguous/duplicate/stale/out-of-order identity source data |
| CORE-ERR-018 | `EFFECTIVE_PERIOD_INVALID` | End is not after start or exceeds approved sponsored limit |
| CORE-ERR-019 | `LEGAL_HOLD_BLOCKED` | Purge/expiry conflicts with active hold/dispute/investigation |
| CORE-ERR-020 | `RETENTION_NOT_MET` | Record is not eligible for approved purge lifecycle |
| CORE-ERR-021 | `IDENTITY_ALREADY_REGISTERED` | Normalized verified login/email already maps to a canonical identity; public flows do not disclose membership |
| CORE-ERR-022 | `CLEARANCE_SEPARATION_REQUIRED` | Invitation-clearance requester/target cannot be checker |
| CORE-ERR-023 | `CLEARANCE_INVALID` | Clearance is stale, changed, rejected, already applied or lacks required evidence/sponsor revalidation |
| CORE-ERR-024 | `SUCCESSOR_GRANT_INVALID` | Successor grant violates sponsor, contract, scope, approval or effective-period rule |
| CORE-ERR-025 | `BOOTSTRAP_NOT_ENABLED` | Protected operator environment/state does not allow bootstrap issuance |
| CORE-ERR-026 | `BOOTSTRAP_SEALED` | Initial setup completed; routine bootstrap cannot be re-enabled |
| CORE-ERR-027 | `LOGIN_THROTTLED` | Progressive delay/rate control applies; response remains enumeration-safe |
| CORE-ERR-028 | `AUTHENTICATION_HELD` | Approved 15-minute or repeated-threshold one-hour hold applies |
| CORE-ERR-029 | `RESET_TOKEN_INVALID` | Reset verifier is wrong, superseded or consumed; public response remains safe |
| CORE-ERR-030 | `RESET_TOKEN_EXPIRED` | Fifteen-minute reset validity elapsed |
| CORE-ERR-031 | `MFA_CHALLENGE_INVALID` | Factor/challenge is invalid, replayed, origin/RP-bound incorrectly or outside accepted window |
| CORE-ERR-032 | `MFA_ENROLLMENT_INCOMPLETE` | Required tier authenticator count/type has not been satisfied |
| CORE-ERR-033 | `MFA_RECOVERY_RESTRICTED` | Recovery lacks required factor/evidence/two-person approval or remains in restricted enrollment state |
| CORE-ERR-034 | `SESSION_EXPIRED` | Idle or absolute server timeout elapsed |
| CORE-ERR-035 | `SESSION_REVOKED` | Session ended by user, administrator, credential/status/scope change or security action |
| CORE-ERR-036 | `SESSION_LIMIT_REACHED` | Class-specific concurrent limit enforced and approved oldest-session outcome applied |

## Organization lifecycle workflow

```mermaid
stateDiagram-v2
    [*] --> Draft
    Draft --> Active: create and activate or later activate
    Draft --> Inactive: cancel/deactivate draft
    Active --> Inactive: authorized deactivate
    Inactive --> Active: authorized reactivate
```

| Transition | Preconditions | Control | Result/exception |
|---|---|---|---|
| Create | Active parent where required; unique code; valid tenant scope | Atomic create permission | Draft/Active node plus audit; invalid hierarchy uses CORE-ERR-007/008 |
| Update | Editable state; expected version | Atomic update permission | Version increments; stale request uses CORE-ERR-006 |
| Activate | Required parent active; required fields valid | Atomic status permission | Active plus audit |
| Deactivate | Reason; no unresolved active-child impact | Atomic status permission; sensitive scope change classified as applicable | Inactive; active-child conflict uses CORE-ERR-005 |

## Bootstrap lifecycle

```text
UNINITIALIZED → INVITATION_ISSUED → ACTIVATED → SETUP_COMPLETED → BOOTSTRAP_RETIRED
```

The 30-minute bootstrap invitation, intended identity, MFA enrollment, activation transaction and automatic retirement follow DEC-019/021/022/035. Issuance exists only in an explicitly enabled protected CLI/operator environment and requires approved ticket/reference, intended identity, tenant scope and reason. There is no `core.bootstrap.issue` application permission. Active invitation, disabled state or completed setup returns CORE-ERR-005/025/026. Expired/revoked bootstrap state returns to locked recovery, never a default credential. Successful setup permanently seals routine bootstrap; any exceptional recovery/re-bootstrap requires a new separately approved break-glass contract and cannot be inferred from ordinary RBAC.

## Routine invitation lifecycle — DEC-025/028

```mermaid
stateDiagram-v2
    [*] --> PendingDispatch
    PendingDispatch --> Delivered: provider delivered
    PendingDispatch --> DeliveryFailed: failed or unknown at 30 minutes
    Delivered --> Consumed: verified activation
    Delivered --> Expired: 24 hours
    PendingDispatch --> Expired: 24 hours
    Delivered --> Revoked: operator revoke or reissue
    PendingDispatch --> Revoked: operator revoke or reissue
    DeliveryFailed --> Revoked: reissue
    DeliveryFailed --> ReviewRequired: third failure
    Expired --> ReviewRequired: second expiry
    ReviewRequired --> Cleared: independent checker approves
    ReviewRequired --> Revoked: checker rejects/closes
    Cleared --> PendingDispatch: separate authorized issue after rolling limit permits
```

1. Issue validates named identity, source/sponsor, tenant/scope, effective period, collision state, current invitation count and escalation state.
2. Commit stores only the approved verifier and queues approved-channel dispatch; dispatch attempt is due within 5 minutes.
3. Provider outcome is due within 30 minutes. Failed/unknown outcome alerts operator and sponsor without secret/token content.
4. Reissue requires actor/reason, atomically revokes the prior pending invitation and creates a new 24-hour invitation if attempt/escalation controls pass.
5. Activation atomically revalidates invitation state/expiry/intended identity/source/scope/role/MFA, consumes invitation, activates user/assignment and records audit. Partial activation rolls back.
6. Expiry/revocation/consumption is terminal. Successful activation is recipient acknowledgement; no separate acknowledgement state exists.
7. Every initial issue records a structured reason category and justification, requester, intended person, intended scope/profile and applicable sponsor/reference; reissue/revoke reasons are separate immutable actions.
8. Escalation clearance begins with an operator's root cause, verified destination, corrective action and sponsor revalidation where applicable. An independent Security Administrator approves/rejects; requester and target cannot check.
9. Clearance removes `ReviewRequired` only. It cannot reset/override the three-attempt rolling window and cannot dispatch or create an invitation; a later separate issue command revalidates all controls.

## Identity reconciliation workflow

`Detected → Quarantined → Under Review → Linked / Rejected`.

The reviewer cannot use email similarity alone. Evidence includes source system/subject/event, normalized identifiers, sponsor, conflicting identity, event version/time, decision reason and actor. Linking cannot grant role/scope; any access follows its own classified request.

## User status and offboarding workflow

```mermaid
stateDiagram-v2
    [*] --> Invited
    Invited --> Active: activation
    Invited --> Expired: invitation expiry
    Active --> Locked: security action
    Locked --> Active: authorized unlock
    Active --> Suspended: immediate suspension
    Suspended --> Active: classified reinstatement
    Active --> Deactivated: offboarding/deactivation
    Locked --> Deactivated: offboarding/deactivation
    Suspended --> Deactivated: offboarding/deactivation
    Deactivated --> Active: classified reinstatement
```

- Lock/suspend/deactivate and assignment revoke are MC-0 when reducing access; they immediately invalidate affected sessions/tokens and authorization cache after commit.
- Reinstatement/elevation follows applicable MC-1/MC-2, revalidates tenant/sponsor/employment state and cannot restore expired assignments automatically.
- Sponsored access sends 14/3-day notices and automatically deactivates at the earlier contract end or 90-day limit.
- Renewal uses `Requested → PendingApproval → Approved/Rejected/Expired → Scheduled → Active/Cancelled`; it never edits the predecessor grant.
- A successor request records revalidated intended person/business need, sponsor, reason, exact scope/profile, contract/reference and start/end. The earlier contract end or 90-day maximum applies anew.
- An independent checker applies the DEC-024 class. A pre-approved future grant activates only at its effective time; without one, predecessor expiry performs normal session/token/pending-request revocation.
- Authoritative offboarding cancels pending invitations/access requests and preserves user/transaction/audit references.

## Password-reset lifecycle — DEC-021/032/036

```text
REQUESTED → ISSUED → CONSUMED
                 ↘ EXPIRED
                 ↘ SUPERSEDED
                 ↘ REVOKED
```

Request always returns equivalent public response/timing, applies account plus IP/device rate limits and stores only a secure verifier. New issue supersedes the current verifier. The configured trusted TLS URL—not request headers—forms delivery. Completion requires the valid unexpired 15-minute single-use verifier, password confirmation and every password rule. Commit changes the verifier/password atomically, revokes web sessions/mobile tokens, preserves MFA and never auto-logs in. Invalid/expired/replayed outcomes use CORE-ERR-029/030 internally without account disclosure; request, issue, failure, expiry and completion are audited without secret value.

## MFA lifecycle — DEC-022/032/036

```text
NOT_ENROLLED → ENROLLMENT_PENDING → ACTIVE
ACTIVE → RECOVERY_REQUIRED → RESET_PENDING → RESET_APPROVED → ENROLLMENT_PENDING
ACTIVE → FACTOR_CHANGE_PENDING → ACTIVE
```

- Tier 1 cannot become unrestricted until two independent WebAuthn authenticators, including one hardware/roaming key, are active; TOTP alone is rejected.
- Tier 2 requires WebAuthn or controlled TOTP; Tier 3 challenges on approved risk triggers. TOTP accepts six digits at 30 seconds within plus/minus one step and never accepts replay.
- Existing-factor change requires authentication age at most five minutes and current-factor step-up. Removing a factor cannot violate the Tier-1 minimum.
- Recovery issues 10 single-use at-least-128-bit codes as hashes; a new set revokes all unused predecessors.
- Tier-1 administrative reset requires named maker, independent Security checker, verified identity, reason, ticket/reference and five-minute Tier-1 step-up. Reset revokes prior factor and affected sessions/tokens and leaves access restricted until compliant enrollment.
- Invalid/replayed challenge/recovery is throttled, audited and alerted as applicable using CORE-ERR-031/033; no partial factor state is committed.

## Web-session lifecycle — DEC-021/036

```text
ACTIVE → IDLE_EXPIRED / ABSOLUTE_EXPIRED / USER_REVOKED / ADMIN_REVOKED / LIMIT_EVICTED / SECURITY_TERMINATED
```

Normal sessions enforce 30-minute idle/8-hour absolute/five active; privileged sessions 15-minute/4-hour/two; separately approved support sessions 5-minute/1-hour/one. Limits are atomic and evict the oldest eligible session with safe user-visible/audited outcome. Session ID rotates at login, privilege/context elevation and at least every 60 active minutes. Initial Core has no persistent remember-me session. Logout/expiry clears server and client state; password change/reset, suspension/deactivation, role/scope reduction and incident response revoke affected sessions only after the governing commit succeeds. Terminal sessions cannot return to Active.

## Role/scope assignment workflow

1. Maker selects target, one exact role/permission delta, organization scope, effective period and reason.
2. Server denies self-grant, validates grantable values and classifies MC-0/MC-1/MC-2.
3. MC-1/MC-2 enters `Pending Approval`; independent authorized non-target checker revalidates scope, version and five-minute MFA step-up.
4. Approval expires after 24 hours; material change invalidates approval.
5. Approved request applies once in one transaction; failure creates no partial assignment.
6. Successful commit invalidates authorization/session entitlement as applicable and records immutable events/notifications.
7. MC-0 revoke/reduce applies immediately; privileged reinstatement returns to its applicable approval path.

```mermaid
stateDiagram-v2
    [*] --> Draft
    Draft --> PendingApproval: submit MC-1/MC-2
    Draft --> Applied: authorized MC-0
    PendingApproval --> Approved: independent checker approves
    PendingApproval --> Rejected: checker rejects
    PendingApproval --> Expired: 24 hours
    PendingApproval --> Cancelled: maker cancels
    PendingApproval --> Draft: material change
    Approved --> Applied: atomic one-time apply
    Approved --> Failed: validation/apply failure
    Applied --> RolledBack: approved corrective workflow
```

## Restricted emergency-access workflow

1. Authorized Incident Commander supplies incident reference, exact scope, reason and Tier-1 WebAuthn step-up.
2. Server blocks permanent grant, self-recovery, audit disable, hold removal, encryption-key deletion and retention bypass.
3. Access activates for at most 60 minutes with real-time Security alert and immutable audit.
4. Access auto-revokes; independent Security review is due within 4 hours.
5. MC-1 access is recertified every 90 days and MC-2 every 180 days; termination/transfer triggers immediate review.

## Tenant-context workflow

1. Load active organization assignments after authentication.
2. If none exist, deny tenant context.
3. If one eligible context exists, server may select it under the approved UI contract.
4. If multiple exist, user selects from server-returned authorized contexts.
5. Server revalidates selection on every request and applies tenant/query/RLS defense in depth.
6. Context switch rotates privileged session context as required and records audit.

## Controlled-setting workflow

`Draft → Validated → Scheduled/Active → Superseded/Inactive`.

Draft create/update uses typed validation and expected version. Activation creates/elects a new effective version without overwriting history. Secret values are references to the approved secret boundary, never ordinary setting payloads. Security-impacting setting changes follow DEC-024 classification.

## Audit export workflow

`Requested → Authorized → Queued → Processing → Completed / Failed → Expired`.

Authorization and filters are captured at request and revalidated before generation/download. Export contains only authorized scope, has manifest/checksum, download access expires after 7 days, temporary object is removed within 30 days and all request/download/expiry events are audited.

## Legal-hold and purge workflow

- Hold placement/removal requires Legal/Compliance maker plus independent Security checker and remains effective until approved removal.
- Purge request requires expired retention, no hold/dispute/investigation, verified archive where required and dry-run candidate manifest.
- AUD-PRIV/AUD-STAT purge uses MC-1, bounded batches, before/after counts and immutable seven-year purge certificate.
- Any eligibility change before apply invalidates approval and fails without partial purge.

## RP-002 completion boundary

The RP-002 v1.2 workflows, transitions, common command contract and stable errors are conformance-corrected for specialist review. RP-003 defines physical state/constraint storage, RP-004 defines operation/HTTP schemas and RP-005 defines executable cases and atomic RTM. No workflow authorizes implementation before those gates and conformance approvals pass.
