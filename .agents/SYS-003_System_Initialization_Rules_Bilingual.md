# SYS-003: System Initialization Rules

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | SYS-003 |
| Version | 1.1 |
| Folder | 13_System_Initialization |
| Language | English + বাংলা |

# 1. Purpose / উদ্দেশ্য

Define system initialization rules for first-time ERP deployment, bootstrap admin access, setup wizard process and initial configuration.

নতুন ERP installation-এর পরে system কীভাবে initialize হবে তা define করা।

# 2. Bootstrap Account Rule

Every fresh installation starts locked and MUST NOT create a default/shared administrator or credential.

An authorized protected CLI operator may issue one named, single-use bootstrap invitation only when bootstrap is explicitly enabled and an approved operational ticket/reference, intended identity, tenant scope and reason are supplied.

The invitation expires after 30 minutes, requires approved MFA enrollment during activation and grants only the governed setup authority needed for the intended administrator. There is no application permission for bootstrap issue or re-enable.

# 3. Bootstrap Secret Rule

- No default, shared or hard-coded bootstrap password is permitted.
- The invitation token is randomly generated, single-use, stored only as an approved verifier and never logged or returned after issuance.
- Expired, revoked, already-used or wrong-recipient activation fails closed without account enumeration.

# 4. First Login Rule

Flow:

Named invitation activation
↓
Identity and 30-minute single-use validation
↓
Password plus mandatory MFA setup
↓
Company Setup
↓
Factory Setup
↓
User Setup
↓
Module Setup
↓
ERP Dashboard

# 5. Setup Wizard Rule

Required setup:

- Security Setup
- Company Setup
- Factory Setup
- Organization Setup
- User & Role Setup
- Module Setup
- Workflow Setup

# 6. Bootstrap Authority Rule

Bootstrap authority is not a permanent unrestricted application role. It is limited to the protected one-time setup lifecycle and intended tenant scope. Normal RBAC, scoped permissions and maker-checker controls apply after activation; no implicit full-system, DELETE, APPROVE or EXPORT authority is created.

# 7. Dashboard Access Rule

Before initialization:

Dashboard = BLOCKED

After completion:

Dashboard = ACTIVE

Condition:

setup_status = COMPLETED

# 8. Setup Completion Rule

Status:

INITIALIZING

↓

IN_PROGRESS

↓

COMPLETED

After completion:

- Setup wizard disabled
- Bootstrap process closed

# 9. Bootstrap Finalization Rule

Successful setup atomically retires the invitation and permanently seals routine bootstrap. Exceptional recovery or re-bootstrap requires a separately approved break-glass contract and cannot be inferred from ordinary RBAC.

# 10. Database Initialization Rule

Core tables:

- system_setup
- bootstrap_user
- company_master
- factory_master
- user_master
- role_master
- permission_master
- role_permission
- module_master
- menu_master
- workflow_status

# 11. Module Activation Rule

Default:

Core:
- Dashboard
- Master Data
- Administration

Business:
- Merchandising
- Order
- Planning
- Inventory
- Production
- Quality
- Shipment

Optional:
- Finance
- HR
- AI Analytics

# 12. Audit Rule

Record:

- Bootstrap login
- Password change
- Setup changes
- User creation
- Permission changes
- Configuration updates

# 13. Security Rule

Enforce:

- Password policy
- Session timeout
- Login monitoring
- Activity logging
- Permission validation

# 14. Development Rule

Developer MUST NOT:

- Hard-code admin password
- Skip setup wizard
- Bypass permission system

Developer MUST:

- Use migration scripts only inside a separately approved database tranche
- Never use seed data to create a default/shared administrator or credential
- Maintain version control

# 15. API Rule

Initialization APIs require:

- Authentication
- Validation
- Audit logging

# 16. Frontend Rule

First login UI must include:

- Setup progress indicator
- Step navigation
- Validation message
- Completion status

# 17. Acceptance Criteria

System is ready when:

✓ Named one-time invitation activates only for its intended identity within 30 minutes

✓ Password and mandatory MFA enrollment complete without exposing secrets

✓ Company created

✓ Factory created

✓ Roles created

✓ Permissions assigned

✓ Modules activated

✓ Setup completed

✓ ERP dashboard accessible

# 18. Revision History

| Version | Description |
|---|---|
|1.0|Initial Draft|
|1.1|Synchronized DEC-019/035 named one-time invitation, no-default credential and atomic bootstrap retirement rules|

**End of Document**
