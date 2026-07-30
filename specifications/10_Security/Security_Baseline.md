# Security Baseline

Status: CONTROLLED DRAFT — DEC-021/022 controls atomized through RP-002 v1.2; remaining policy and Security conformance gates open  
Baseline version: 1.9.0  
Decision references: RUN-DEC-003, RUN-DEC-004, RUN-DEC-011, DEC-003, DEC-009, DEC-019, DEC-021..037  
Effective date: 2026-07-27

## 1. Identity and access

- Unique named human accounts; default/shared accounts prohibited.
- Platform-global canonical identity plus separately granted tenant membership and RBAC tenant/company/factory/unit/floor/line/department data scope.
- Server-side authorization on every protected operation.
- An administrator cannot grant permission or scope they do not possess.
- High-impact actions follow the DEC-024 risk-tiered maker-checker policy.
- Privileged access is logged, monitored and periodically reviewed.

## 2. Approved authentication architecture

- Web: Laravel Sanctum stateful `HttpOnly`/`Secure` cookie-session with CSRF protection and session rotation.
- Mobile: scoped, expiring, device-associated and remotely revocable Sanctum token using OS secure credential storage.
- External integrations: Laravel Passport only where an approved OAuth2 client/user flow requires it.
- Custom JWT is prohibited.
- Public self-registration is prohibited; approved invitation, administrator or HR/SSO provisioning path is required.
- Authentication never replaces operation-level permission and tenant-scope authorization.

## 3. Approved password policy — DEC-021

| Control | Approved value |
|---|---|
| Minimum length | 15 Unicode code points |
| Maximum accepted length | At least 128 Unicode code points |
| Composition rule | No mandatory uppercase/lowercase/number/symbol mixture |
| Spaces/passphrases | Allowed |
| Paste/password manager | Allowed |
| Blocklist | Common, contextual and known-compromised passwords rejected |
| Periodic expiration | Not required |
| Forced change | Compromise evidence, account recovery or authorized security action |
| Password verifier | Calibrated Argon2id with unique salt and versioned cost parameters |
| Password history | Previous 5 password values cannot be reused |
| Hint/security questions | Prohibited |

Additional rules:

- Password is accepted and verified in full; silent truncation is prohibited.
- Password content, hash, reset token and comparison result never enter logs/audit payloads.
- Unicode normalization behavior must be documented and round-trip tested without silently changing a valid secret.
- Hash cost is benchmarked in the approved deployment environment and raised over time through controlled migration.
- No administrator or support user can view/recover a password; only reset is possible.

## 4. Approved login throttling and authentication hold

| Trigger | Approved control |
|---|---|
| Every failed attempt | Account + IP/device-aware rate limit, safe response and audit telemetry |
| 5 consecutive failures | Progressive server-side delay and user-visible warning |
| 10 failures within 15 minutes | 15-minute authentication hold for that authenticator/account |
| Repeated threshold after release | 1-hour hold and Security alert |
| Privileged-account attack | Elevated immediate alert/risk review |
| Successful authentication | Account consecutive-failure counter resets; suspicious-source telemetry remains |

- Controls combine account, IP/network and device signals to resist distributed guessing without relying on one identifier.
- Response and timing must not reveal whether an account exists.
- Hold expiry or authorized recovery restores access; permanent manual lockout is not the normal control.
- Recovery/alternate authenticator cannot bypass monitoring, tenant status, suspension or authorization rules.
- Rate-limit/hold counters and administrative unlock actions are auditable without storing secrets.

## 5. Approved web-session policy

| Session class | Idle timeout | Absolute timeout | Maximum active sessions |
|---|---:|---:|---:|
| Normal named user | 30 minutes | 8 hours | 5 |
| Privileged administrator | 15 minutes | 4 hours | 2 |
| Approved support/break-glass session, when separately defined | 5 minutes | 1 hour | 1 |

Session controls:

1. Idle and absolute timeout are enforced server-side.
2. Session ID rotates on login, privilege/context elevation and at least every 60 minutes during an active session.
3. Initial Core has no persistent `Remember me` session.
4. Cookie is host-only, `HttpOnly`, `Secure` in TLS environments and `SameSite=Lax`; cross-site cookie need requires separate Security review.
5. Logout/expiry invalidates the server session and clears/invalidates client cookie state.
6. Password reset/change, suspension/deactivation, role/scope reduction and security incident revoke affected sessions.
7. Users can list and revoke their active sessions; privileged administrators can revoke authorized target sessions with reason/audit.
8. Client warning may improve usability but cannot extend or become authority for server timeout.
9. Concurrent-session limits are enforced atomically; evicted/oldest-session behavior is user-visible and audited.

## 6. Approved privileged re-authentication policy

For a role/action designated privileged under DEC-022 and DEC-024, authentication age must be no more than **5 minutes** and an approved MFA verification must be present before:

- role, permission or organization-scope grant/elevation;
- administrator activation, suspension, unlock or recovery;
- MFA reset/rebinding or recovery-code regeneration;
- secret, OAuth/integration credential or security configuration change;
- sensitive bulk export;
- audit retention/legal-hold/purge configuration change;
- bootstrap/re-bootstrap operation;
- break-glass/support elevation।

Privilege elevation rotates the session identifier. Failed step-up does not execute or partially persist the protected action. Approved roles/factors follow DEC-022 and maker-checker routing follows DEC-024.

### 6.1 Approved risk-tiered MFA policy — DEC-022

#### Tier 1 — phishing-resistant MFA mandatory

Tier 1 applies to:

- Bootstrap Administrator;
- System Administrator;
- Security Administrator;
- MFA reset/recovery administrator;
- role, permission or tenant-scope grant authority;
- secret/integration credential administrator;
- break-glass/support elevation;
- infrastructure/deployment administrator where ERP access is affected।

Controls:

- WebAuthn/FIDO2 passkey or security key is mandatory; TOTP alone cannot satisfy Tier 1.
- Each Tier-1 user registers at least two independent authenticators: one hardware/roaming security key and one separate WebAuthn passkey/security key.
- Bootstrap activation cannot complete until the required authenticators are enrolled.
- Loss of one authenticator must not force single-person administrative bypass.

#### Tier 2 — MFA mandatory

Tier 2 applies to:

- Organization Administrator;
- Auditor with sensitive export permission;
- high-impact workflow approver;
- Costing/Finance administrator;
- Commercial/export sensitive-data user;
- Compliance administrator;
- HR/payroll sensitive-data administrator;
- user authorized for inventory adjustment, quality disposition or shipment confirmation;
- other organization-designated sensitive roles।

WebAuthn is preferred. Approved TOTP is allowed as a controlled transitional authenticator, but a protected action may require WebAuthn step-up based on risk/action policy.

#### Tier 3 — conditional/risk-based MFA

Routine standard office, read-only operational, shop-floor scanning/operator and self-service users may use organization-configurable or risk-triggered MFA during the Foundation baseline.

MFA challenge is required on new/unrecognized device, suspicious network/location, account recovery, compromise signal, privilege elevation, sensitive operation or Security-forced challenge. Shared workstation does not permit a shared human account.

#### Authenticator allowlist

| Priority | Authenticator | Approved use |
|---:|---|---|
| 1 | Hardware FIDO2/WebAuthn security key | Tier-1 required independent/recovery-capable factor |
| 2 | Platform or synced WebAuthn passkey | Tier 1/2 subject to device and risk policy |
| 3 | TOTP authenticator application | Tier-2 transitional fallback |
| 4 | Saved recovery code | Recovery only; not routine authentication |
| — | SMS/voice OTP | Prohibited as privileged MFA |
| — | Email OTP | Prohibited as authentication factor; limited to verified recovery communication |
| — | Security questions | Prohibited |
| — | Push approval without number matching | Prohibited |

Biometric verification remains local to the authenticator/device. The ERP server never stores raw fingerprint, face or other biometric templates.

#### TOTP controls

- 6 decimal digits and 30-second time step;
- maximum ±1 time-step acceptance window;
- accepted-code replay prohibited;
- bounded drift handling with security telemetry;
- seed encrypted at rest and shown as QR/secret only once during enrollment;
- seed, QR and OTP excluded from logs/audit;
- factor reset irrevocably revokes the old seed।

#### Enrollment and factor changes

- Authentication age no more than 5 minutes.
- Existing MFA step-up required when a factor already exists.
- First enrollment occurs inside the approved activation flow.
- New enrollment/removal/reset generates user notification and audit.
- Credential type, user-controlled name, created/last-used time, status and relevant public metadata are tracked.
- WebAuthn private key never reaches the ERP server.
- Factor removal cannot reduce a Tier-1 account below two approved independent authenticators.
- Administrator/support user cannot view another user's authenticator secret.

#### Saved recovery codes

- Issue 10 single-use codes at approved enrollment/recovery.
- Each code contains at least 128 bits from a cryptographically secure random generator.
- Only secure hashes are stored.
- Codes are displayed once; secure download/print acknowledgement is required.
- Used code is immediately invalidated.
- Generating a new set revokes every prior unused code.
- Attempts are throttled and audited without code value.

#### Recovery policy

Tier 1:

1. Use an available second WebAuthn authenticator; otherwise require verified identity and approved recovery reference.
2. Two-person Security approval is mandatory for administrative recovery.
3. Review/revoke existing sessions, tokens and lost/suspect factors.
4. Enroll a new phishing-resistant authenticator before unrestricted Tier-1 access.
5. Notify the user and Security through verified channels.
6. Apply 24-hour elevated monitoring; role/secret/scope change follows cooling-period or separately approved emergency override.
7. One recovery code or one helpdesk operator alone cannot restore Tier-1 access.

Tier 2:

- use an existing authenticator; or password plus single-use recovery code and verified identity/context;
- revoke existing sessions, enroll a replacement factor, notify and audit।

Tier 3 recovery follows the approved password-reset/identity-verification flow and cannot create privileged access.

#### MFA reset governance

- Helpdesk alone cannot reset privileged MFA.
- Tier-1 reset requires two-person approval, reason, ticket/reference and correlation ID.
- Reset revokes affected sessions/tokens and the previous factor.
- Account remains restricted until approved new enrollment completes.
- User notifications go to verified channels.
- Failed/replayed recovery attempts trigger rate limit, audit and security alert.

## 7. Approved password-reset policy

| Control | Approved value |
|---|---|
| Reset-token lifetime | 15 minutes |
| Use | Single-use |
| Generation | Cryptographically secure random value |
| Storage | Raw token prohibited; approved secure verifier/hash only |
| Request response | Equivalent response/timing for existing and non-existing account |
| Rate limiting | Account + IP/device aware |
| Delivery | Approved out-of-band channel |
| Successful reset | Revoke existing web sessions and mobile tokens |
| Automatic login | Prohibited |
| Notification | Request and successful completion notifications |
| MFA impact | Password reset does not remove/reset an enrolled MFA factor |

- Reset host/URL comes from trusted configuration, uses TLS and is not built from untrusted request headers.
- Reset completion requires confirmation of the new password and applies DEC-021 password policy.
- Token use, expiry, failure and completion are audited without token value.

## 8. Approved mobile Sanctum-token baseline

Mobile delivery is Phase 2, but its maximum initial credential boundary is approved now:

| Control | Approved value |
|---|---|
| Token lifetime | Maximum 8 hours / one work shift |
| Refresh token | None in initial baseline; expiry requires re-authentication |
| Abilities | Explicit least-privilege abilities; wildcard `*` prohibited in production |
| Device metadata | Device ID/name, platform, issued/expiry/last-used time and revocation metadata |
| Client storage | OS secure credential storage |
| Revocation | User/admin remote revocation with audit |
| Password/security change | Affected tokens revoked |
| Lost/retired device | Immediate token revocation and Security alert where risk warrants |
| Offline extension | Not approved by this decision |

Sanctum's non-expiring default token behavior is prohibited for project mobile tokens. Phase 2 mobile/offline threat modelling may propose a stricter value or a different approved reauthentication design; it may not silently extend this ceiling.

## 9. Approved bootstrap-administrator lifecycle

- No default, seeded, shared or permanent bootstrap administrator credential.
- Authorized operator creates a one-time invitation through an audited protected CLI command.
- Invitation belongs to a named identity, is single use and expires no later than 30 minutes after issuance.
- Raw activation secret is not stored or logged.
- Password/passkey setup and MFA enrollment complete before activation.
- Successful activation atomically consumes the invitation and locks bootstrap capability.
- Re-bootstrap requires documented exceptional approval, two-person control, time-bound unlock and complete audit.
- Bootstrap is not an emergency break-glass account.

## 10. Approved tenant-isolation controls

- Tenant context derives from authenticated identity and approved active assignment, not trusted client input.
- Application query/repository scope, composite tenant constraints and PostgreSQL RLS provide defense in depth.
- Missing/invalid tenant context, permission or assignment fails closed.
- Runtime DB role cannot be superuser, table owner or `BYPASSRLS`.
- Cache, queue, lock, object key, export and background job context are tenant namespaced.

## 11. Data protection

- TLS protects data in transit.
- Secrets are never committed to source control or printed to CI/application logs.
- Sensitive fields are classified and encrypted/masked as required.
- Logs exclude passwords, tokens, full secrets and unnecessary personal data.
- Backup access follows least privilege and restore operations are audited.
- Managed business objects in test/staging/production use private Amazon S3, short-lived authorized access, quarantine/validation/malware scanning, encryption and versioning.
- Object Lock is not enabled globally; DEC-023 requires Versioning + Governance Mode only for governed WORM archive buckets, with segregated two-person bypass control.

## 12. Mandatory audit events

Login, logout, failed login, authentication hold/release, password reset, session/token issue/revoke/expiry, account lock, MFA change, role/permission change, tenant-scope change, approval, rejection, cancel/void, export, integration credential change and sensitive configuration change are mandatory audit events.

## 13. Approved audit lifecycle — DEC-023

Every event is assigned exactly one lifecycle class. Retention is measured from event occurrence unless an approved domain schedule defines a later record-closure trigger.

| Class | Boundary | Hot/searchable | Archive/total retention |
|---|---|---:|---:|
| `AUD-SEC` | Login, failed login, session, token and MFA authentication telemetry | 12 months | Archive next 12 months; 2 years total |
| `AUD-PRIV` | Role/permission/scope, bootstrap/recovery, secret/configuration, export, legal-hold and purge actions | 24 months | Archive to 7 years total |
| `AUD-CORE` | User, organization, master-data and configuration lifecycle | 12 months | Archive to 7 years total |
| `AUD-TXN` | Approved transaction, inventory, production genealogy, quality and shipment audit | 24 months | Archive to 7 years total |
| `AUD-STAT` | Finance, tax, payroll, customs, bond, commercial and compliance evidence | 24 months | 12 years total or the longer applicable statutory, contract, dispute or hold requirement |
| `AUD-OPS` | Non-audit debug, performance and application logs | 30 days | Maximum 90 days unless promoted to governed incident evidence |

An approved Legal/Tax/Compliance jurisdiction schedule is mandatory before an affected statutory module may purge records. It may lengthen the `AUD-STAT` period; shortening the enterprise baseline requires a separately approved change decision.

### Archive and integrity controls

- Hot audit storage is append-only and time-partitioned; the application has no audit-update or hard-delete interface.
- Archive packages are encrypted in private object storage and contain tenant/scope, schema version, first/last event, record count, checksum and signed manifest.
- Archive retrieval target is no more than 24 hours.
- Archive encryption keys remain available for at least the records' full retention period; key deletion is privileged and dual-controlled.
- Required WORM archive buckets use S3 Versioning and Object Lock Governance Mode. `BypassGovernanceRetention` is segregated, two-person controlled and audited.
- Irreversible Object Lock Compliance Mode requires a separate Legal and Security approval before enablement.

### Legal hold controls

- A hold records case/reference, tenant/object scope, reason, authority, approvers, start date, review date and status.
- An active hold has no automatic expiry and overrides normal archive expiry and purge.
- Legal/Compliance plus Security two-person approval is required to place or remove a hold.
- Hold placement/removal and attempted bypass are immutable `AUD-PRIV` events.

### Purge controls

Purge is permitted only when retention has expired, no legal hold/open dispute/investigation exists, and any required archive has passed manifest/checksum verification. Each run uses a dry-run candidate manifest, bounded batches, before/after counts and an immutable purge certificate retained for 7 years. `AUD-PRIV` and `AUD-STAT` purge follows DEC-024 MC-1 approval. Backup copies expire through the approved backup lifecycle rather than unsupported record-level mutation. Audit-export download access expires after 7 days and its temporary object is removed within 30 days; the export event and manifest follow the source audit class.

## 14. Approved privileged-access maker-checker policy — DEC-024

### Risk classification

| Class | Covered change | Approved control |
|---|---|---|
| `MC-1` critical | System/Security/MFA-Recovery/break-glass authority; privileged role/permission template; tenant-wide/cross-company/factory elevation; audit/hold/purge/retention-bypass, key/secret/security-config authority; re-bootstrap; exceptional Tier-1 recovery; privileged support access | One named maker plus one independent named Security checker; five-minute Tier-1 MFA step-up for both |
| `MC-2` sensitive | Organization Admin; Finance, Costing, Commercial, Compliance, HR/Payroll, sensitive Auditor/Approver; sensitive scope expansion and production-support access | One named maker plus independent authorized Business/Data Owner or Security checker; five-minute approved MFA step-up |
| `MC-0` immediate/low risk | Revoke/reduce scope, lock/suspend/deactivate, automatic expiry and pre-approved Tier-3 job-profile assignment inside existing authorized scope | No checker delay; authorization, reason, notification and immutable audit remain mandatory |

Maker and checker must be different named users; the checker cannot be the target. Self-grant and self-approval are prohibited. A checker needs explicit `core.access.approve.critical` or `core.access.approve.sensitive` authority at an equal or broader authorized scope and cannot approve a permission they are not allowed to grant.

### Approval workflow

`Draft → Pending Approval → Approved / Rejected / Expired / Cancelled → Atomically Applied → Applied / Failed / Rolled Back`

- Pending requests expire after 24 hours and may be applied only once.
- Target, role, permission, scope or effective-period change invalidates prior approval.
- Server authorization, grantable scope, target state, request version and recent MFA are revalidated at submit, approval and apply.
- Failed validation or application creates no partial privilege; cache/session entitlement changes occur only after successful commit.
- Request, approval, rejection, expiry, cancellation, failure, application and revocation are `AUD-PRIV` events and notify the target, maker, checker and Security as applicable.
- Immediate MC-0 revocation, reduction, lock, suspension or deactivation never waits for approval; privileged reinstatement follows its applicable MC-1/MC-2 path.

### Restricted emergency access

Normal maker-checker remains the default. An authorized Incident Commander may activate scoped emergency access for no more than 60 minutes with Tier-1 WebAuthn step-up, incident reference, reason and real-time Security alert. Access auto-revokes and requires independent Security review within 4 hours. Emergency authority cannot create permanent privilege, perform self-recovery, disable audit, remove a legal hold, delete an encryption key or bypass retention.

### Recertification

- MC-1 access is reviewed every 90 days; MC-2 access every 180 days.
- Termination or organizational transfer triggers immediate review.
- Unreviewed time-bound access expires; unreviewed permanent access raises a Security escalation and may not be silently renewed.

## 15. Approved governed-hybrid routine provisioning — DEC-025

### Source authority

| Identity population | Approved lifecycle source | Boundary |
|---|---|---|
| Foundation/Core routine user | Audited named local invitation | Current approved slice; sponsor/operator, intended identity, organization scope and effective period are recorded |
| Employee after approved HR integration | HR employment record/events | HR supplies joiner/mover/status/leaver facts; ERP independently authorizes roles, permissions and organization scope |
| Corporate SSO user | IdP for authentication only | No account or entitlement creation without separately approved SCIM/API provisioning; JIT privilege/scope grant is prohibited |
| Contractor/auditor/buyer representative/other non-employee | Governed local invitation with accountable sponsor | Time-bounded access and sponsor review/expiry are mandatory |

### Lifecycle controls

1. Provisioning starts from an authorized source/sponsor request and performs normalized identity matching, source-subject matching and duplicate/collision checks before activation.
2. Email/login similarity alone cannot link identities. Ambiguous, duplicate, stale or out-of-order source data fails closed into a reconciliation queue.
3. Local invitation is named, cryptographically random, single use and expires 24 hours after issuance under DEC-028; reissue atomically revokes the previous pending invitation.
4. Activation verifies intended identity, invitation/source state, tenant and organization assignment, approved role/scope request and DEC-022 MFA tier before atomically activating access.
5. A pre-approved Tier-3 job profile inside existing authorized scope may follow DEC-024 MC-0. MC-1/MC-2 role or scope grants require their approved independent checker and recent MFA.
6. Mover processing immediately removes obsolete or excessive access; replacement elevation is a separate classified request. A source assertion never bypasses ERP grantability or tenant-scope checks.
7. Termination, contract end or authoritative offboarding immediately suspends/deactivates the account, revokes sessions/tokens, cancels pending invitations/access requests and preserves historical references.
8. Source outage/manual exception is named, reasoned, time-bounded, audited and reconciled when the authoritative source recovers; it cannot grant permanent privileged access.
9. ERP stores source provenance and reconciliation state but never accepts HR/IdP group or attribute data as direct authorization evidence.

### Approved routine invitation and sponsored-access values — DEC-028

| Control | Approved value |
|---|---|
| Routine invitation validity | 24 hours from issuance; activation must begin and atomically revalidate before expiry |
| Dispatch SLA | Approved-channel dispatch attempt within 5 minutes of issuance |
| Delivery evidence SLA | Provider delivered/failed/unknown outcome recorded within 30 minutes; failed/unknown alerts operator and sponsor |
| Recipient acknowledgement | Successful activation is acknowledgement; no separate acknowledgement click is required |
| Reissue behavior | New invitation atomically revokes the earlier pending invitation; actor and reason required |
| Reissue limit | Maximum 3 issuance attempts for the same identity/request in a rolling 24 hours |
| Escalation | Two expiries or three delivery failures route sponsor/operator review and block further issue until cleared |
| Sponsored non-employee grant | Maximum 90 days; earlier contract/end date wins |
| Expiry reminders | Sponsor notified 14 and 3 days before expiry |
| Expiry action | Automatic deactivation plus session/token and pending-request revocation |
| Renewal | Never automatic; sponsor revalidation, reason and applicable DEC-024 approval required |

Invitation secret/token/URL never enters audit or notification logs. Only an approved one-way verifier is stored. Expired, revoked or consumed invitation cannot be restored. Identity collision, invalid sponsor, suspended/deactivated target or an uncleared escalation fails closed. All timestamps are stored in UTC and displayed in the configured business timezone.

## 16. Approved first-affected-module buyer scope — DEC-026

1. Buyer scope remains outside the Foundation/Core implementation slice and becomes mandatory at MOD-002 Merchandising, the first module that owns buyer-linked records.
2. Authorization for a buyer-linked operation is the intersection of atomic permission, active tenant/company/factory/unit/floor/line/department scope where applicable and active buyer assignment. Any missing required dimension fails closed.
3. Buyer assignment narrows organization authority and cannot create cross-tenant/company access. Client filters, request `buyer_id`, IdP groups and UI state are never authorization evidence.
4. Buyer-scoped roles without an active assignment receive no buyer-linked record access. Explicit “all authorized buyers” oversight requires separately grantable authority inside existing organization scope.
5. Buyer lineage propagates to inquiry, style, costing, quotation, sample, order handoff and downstream order/TNA/material/production/quality/shipment records; orphan or conflicting lineage blocks protected processing and enters reconciliation.
6. Server queries, commands, exports, reports, background jobs, caches and events apply the same buyer scope. Sensitive costing/margin additionally requires its own permission and masking policy.
7. Buyer-portfolio assignments carry effective period, grant/revoke actor and reason, are audited, and follow applicable DEC-024 MC-0/MC-1/MC-2 classification.

## 17. Remaining security-policy gates

- OPEN-POL-008: RTO/RPO/availability and recovery values

Until these are resolved or explicitly excluded from an approved slice, affected acceptance and production gates remain blocked.

## 18. Required security-policy verification

- Password boundary, Unicode, blocklist, history and Argon2id benchmark tests.
- Account enumeration, rate-limit, progressive delay and hold-window tests.
- Normal/privileged idle, absolute, renewal and concurrent-session tests.
- Cookie, CSRF, logout, expiry and revocation tests.
- Step-up authentication age and failure-atomicity tests.
- Reset expiry, single-use, replay, host-header and session/token revocation tests.
- Sanctum mobile ability, 8-hour expiry and remote-revocation tests.
- Tier classification and role-to-MFA enforcement tests.
- WebAuthn enrollment/login/step-up, origin/RP binding and credential-revocation tests.
- Tier-1 two-authenticator minimum and TOTP-only rejection tests.
- TOTP window, drift, replay, encrypted-seed and reset tests.
- Recovery-code randomness, hashing, single-use and regeneration tests.
- Tier-1 two-person recovery, restricted-state, notification and monitoring tests.
- Audit completeness and sensitive-value redaction tests.
- Lifecycle-class assignment, hot/archive boundary and archive-retrieval tests.
- Archive manifest/checksum, encryption-key lifetime and tamper-detection tests.
- Legal-hold place/remove authorization, no-expiry and purge-block tests.
- Purge eligibility, dry-run, maker-checker, batch verification and certificate tests.
- Export-link/object expiry and source-class manifest-retention tests.
- MC-1/MC-2 classification, distinct-person, non-target checker and self-grant denial tests.
- Grantable-scope, checker permission, five-minute step-up and 24-hour expiry tests.
- Material-change approval invalidation, one-time atomic apply and partial-failure tests.
- Immediate MC-0 revoke/reduce/lock and privileged-reinstatement routing tests.
- Named invitation issue/reissue/expiry/consume, identity-collision and source-provenance tests.
- DEC-028 24-hour boundary, 5/30-minute delivery evidence, three-attempt rolling window, two-expiry/three-failure escalation and 90-day sponsored-access expiry/reminder tests.
- HR/SCIM stale, duplicate and out-of-order event reconciliation tests when an approved integration is introduced.
- SSO-without-provisioning denial and IdP-group-to-ERP-privilege bypass tests.
- Mover least-privilege reduction and leaver session/token/pending-request revocation tests.
- Buyer permission/organization/buyer-assignment intersection and no-assignment fail-closed tests.
- Cross-buyer list/detail/mutation/search/report/export/background-job/cache isolation tests.
- Buyer-lineage inheritance, orphan/conflict rejection and sensitive-costing masking tests.
- Explicit all-buyers authority and buyer-portfolio grant/revoke/expiry audit tests.
- Emergency scope, 60-minute auto-revoke, prohibited-action and four-hour review tests.
- 90/180-day recertification, transfer/termination and escalation tests.

## 19. References

- [NIST SP 800-63B Password Authenticators](https://pages.nist.gov/800-63-4/sp800-63b/authenticators/)
- [NIST SP 800-63B](https://pages.nist.gov/800-63-4/sp800-63b.html)
- [OWASP Session Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html)
- [OWASP Forgot Password Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html)
- [Laravel 13 Sanctum](https://laravel.com/docs/13.x/sanctum)
- [W3C Web Authentication Level 2 Recommendation](https://www.w3.org/TR/webauthn-2/)
- [Amazon S3 Object Lock](https://docs.aws.amazon.com/AmazonS3/latest/userguide/object-lock.html)
- [Bangladesh National Board of Revenue — Income Tax Acts](https://nbr.gov.bd/regulations/acts/income-tax-acts/eng/eng)
- [NIST SP 800-53 Rev. 5 — Separation of Duties and Dual Authorization](https://csrc.nist.gov/pubs/sp/800/53/r5/upd1/final)
- [OWASP Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html)

## 20. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-26 | Synchronized approved auth, tenant, bootstrap and storage architecture | CONTROLLED DRAFT |
| 1.1.0 | 2026-07-26 | Added DEC-021 Option A authentication security values and verification gates | OWNER-APPROVED; SECURITY CONFORMANCE PENDING |
| 1.2.0 | 2026-07-26 | Added DEC-022 Option A risk-tiered MFA, authenticator and recovery policy | OWNER-APPROVED; SECURITY CONFORMANCE PENDING |
| 1.3.0 | 2026-07-26 | Added DEC-023 Option A tiered audit retention, archive, legal-hold and verified-purge policy | OWNER-APPROVED; SPECIALIST CONFORMANCE PENDING |
| 1.4.0 | 2026-07-26 | Added DEC-024 Option A risk-tiered privileged-access maker-checker policy | OWNER-APPROVED; SPECIALIST CONFORMANCE PENDING |
| 1.5.0 | 2026-07-27 | Recorded DEC-025 governed-hybrid routine provisioning source and lifecycle controls | OWNER-APPROVED; SPECIALIST CONFORMANCE PENDING |
| 1.6.0 | 2026-07-27 | Recorded DEC-026 first-affected-module mandatory buyer-scope policy | OWNER-APPROVED; SPECIALIST CONFORMANCE PENDING |
| 1.7.0 | 2026-07-27 | Recorded DEC-028 routine invitation delivery/reissue and 90-day sponsored-access values | OWNER-APPROVED; SPECIALIST CONFORMANCE PENDING |
| 1.8.0 | 2026-07-27 | Synchronized DEC-029..037 global identity, Floor/Line scope, atomic security, governed clearance/successor grant, protected bootstrap, auth state and mandatory-reason contracts | OWNER-APPROVED; SPECIALIST CONFORMANCE PENDING |
| 1.9.0 | 2026-07-27 | Recorded RP-002 v1.2 remaining DEC-021/022 atomic control coverage without changing approved security values | OWNER-APPROVED; SPECIALIST CONFORMANCE PENDING |
