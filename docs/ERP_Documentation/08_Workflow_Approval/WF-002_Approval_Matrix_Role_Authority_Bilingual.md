# WF-002: Approval Matrix & Role Authority

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   WF-002
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise approval authority, role hierarchy and maker-checker
controls across ERP modules.

ERP-এর সকল Module-এর জন্য Approval Authority, Role Hierarchy এবং
Maker-Checker Control নির্ধারণ করা।

# 2. Approval Principles

-   Role-based approval
-   Least privilege
-   Maker-Checker separation
-   Segregation of Duties (SoD)
-   Complete audit trail

# 3. Standard Roles

-   Requestor
-   Supervisor
-   Department Manager
-   General Manager
-   Director
-   System Administrator
-   Internal Auditor

# 4. Module-wise Approval

-   Sales Order
-   Purchase Requisition
-   Purchase Order
-   Goods Receipt
-   Stock Adjustment
-   Production Order
-   Quality Approval
-   Shipment Approval
-   User & Role Changes

# 5. Financial Approval Levels

  Level   Typical Authority
  ------- ----------------------
  L1      Supervisor
  L2      Manager
  L3      General Manager
  L4      Director / Executive

Financial limits shall be configurable by company policy.

# 6. Maker--Checker Principle

-   Creator cannot approve own transaction
-   Independent reviewer required
-   Dual approval for critical transactions
-   Override requires authorized justification

# 7. Delegation Rules

-   Temporary delegation
-   Effective date & expiry date
-   Auto-revoke after expiry
-   Full audit logging

# 8. Separation of Duties (SoD)

Examples: - Procurement requester ≠ approver - Stock adjustment creator
≠ approver - User creator ≠ security approver - Payment initiator ≠
payment approver

# 9. Exceptions

-   Emergency approval workflow
-   Escalation after SLA breach
-   Manual override with approval
-   Exception reason mandatory

# 10. Validation Rules

-   Authorized role required
-   Active user required
-   Delegation validity checked
-   Workflow sequence enforced
-   Comments mandatory where configured

# 11. Acceptance Criteria

-   Approval matrix is configurable.
-   SoD rules are enforced.
-   Maker-checker principle is supported.
-   Delegation and audit history are maintained.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
