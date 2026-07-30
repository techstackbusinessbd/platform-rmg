# Document ID: CORE-RPT-001 — Core Reports and Notifications

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED CATALOGUE | Version: 1.0.0

| ID | Report/KPI | Grain and owner |
|---|---|---|
| CORE-RPT-001 | Tenant/organization hierarchy and active status | organization/version; Platform Admin |
| CORE-RPT-002 | User/membership/assignment status | identity/tenant/scope; Security |
| CORE-RPT-003 | Role/permission/scope effective access | user/permission/scope; Security |
| CORE-RPT-004 | Access request/maker-checker ageing | request/risk/status; Security/Product |
| CORE-RPT-005 | Privileged/emergency access usage | grant/session/action; Security |
| CORE-RPT-006 | Authentication/MFA/session risk events | identity/event/time; Security |
| CORE-RPT-007 | Invitation/provisioning/reconciliation status | request/invitation/person; Operations/HR |
| CORE-RPT-008 | Access recertification completion/exception | campaign/reviewer/grant; Security/Owner |
| CORE-RPT-009 | Settings/version/override history | setting/scope/version; Platform Admin |
| CORE-RPT-010 | Audit event/search/export/hold/purge evidence | event/lifecycle class; Compliance |

Every report fixes formula/grain/filter/freshness/scope/lineage/owner and uses server-side permission plus tenant scope. Sensitive export records request, approver where required, filters, count, artifact hash, expiry and audit.

Notifications: invitation delivery/expiry/escalation, suspicious authentication/hold, MFA/recovery change, session/security revocation, access request/approval/expiry, emergency access review, recertification due/escalated, setting change and audit lifecycle exception. Durable outbox, dedupe, retry, localization and redaction apply.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Added missing Core report and notification catalogue | CONTROLLED DRAFT |
