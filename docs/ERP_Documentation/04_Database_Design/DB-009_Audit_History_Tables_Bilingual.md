# DB-009: Audit & History Tables

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   DB-009
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define standards for audit tables, history tracking, activity logs and
data retention.

ERP Database-এর Audit, History এবং Activity Logging-এর Standard নির্ধারণ
করা।

# 2. Scope

-   Audit Table Architecture
-   Change History
-   Login History
-   Approval History
-   Activity Logs
-   Soft Delete History
-   Data Retention
-   Audit Security

# 3. Audit Tables

  Table                  Purpose
  ---------------------- ---------------------------
  aud_login_history      User login/logout history
  aud_activity_log       User activity log
  aud_change_log         Data changes
  aud_approval_history   Approval records
  aud_error_log          System errors

# 4. Standard Audit Columns

-   audit_id
-   table_name
-   record_id
-   action_type
-   old_value
-   new_value
-   changed_by
-   changed_at
-   ip_address
-   device_info

# 5. Activity Tracking

-   Create
-   Update
-   Delete (Soft Delete)
-   Approve
-   Reject
-   Login
-   Logout
-   API Access

# 6. Data Retention Policy

-   Audit data retained per company policy.
-   Archived records remain read-only.
-   Purge requires management approval.

# 7. Validation Rules

-   Every critical transaction shall create an audit record.
-   Audit logs are immutable.
-   Timestamps use server time.
-   User identity is mandatory.

# 8. Best Practices

-   Encrypt sensitive audit data.
-   Separate audit storage where feasible.
-   Monitor audit growth.
-   Regularly review privileged activity.

# 9. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
