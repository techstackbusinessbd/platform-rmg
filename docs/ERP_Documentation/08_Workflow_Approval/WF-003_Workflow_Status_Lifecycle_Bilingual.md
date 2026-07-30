# WF-003: Workflow Status Lifecycle

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   WF-003
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the standard workflow status lifecycle, transition rules and
status governance for all ERP transactions.

ERP-এর সকল Transaction-এর জন্য Standard Workflow Status Lifecycle এবং
Status Transition Rule নির্ধারণ করা।

# 2. Standard Status Lifecycle

Draft → Submitted → Under Review → Approved → In Progress → Completed →
Closed

Alternative states: - Returned - Rejected - Cancelled - On Hold -
Expired (optional)

# 3. State Transition Rules

-   Draft → Submitted
-   Submitted → Under Review
-   Under Review → Approved / Returned / Rejected
-   Approved → In Progress
-   In Progress → Completed
-   Completed → Closed
-   Cancelled and Closed are terminal states unless an authorized
    reopening process exists.

# 4. Approval & Rejection Flow

-   Submit for approval
-   Review by approver
-   Approve
-   Reject with mandatory reason
-   Return for correction with comments

# 5. Return for Correction

-   Status changes to Returned
-   Comments are mandatory
-   Requestor updates transaction
-   Transaction resubmitted for approval

# 6. Cancellation Rules

-   Only authorized roles may cancel
-   Cancellation reason required
-   Audit record created
-   Related downstream actions validated before cancellation

# 7. Escalation Workflow

-   Pending approval monitored
-   SLA timeout triggers escalation
-   Escalation notifications sent
-   Escalation history retained

# 8. Notifications

Generate notifications for: - Submission - Approval - Rejection -
Return - Completion - Cancellation - Escalation

# 9. Audit Trail

Capture: - Previous status - New status - User - Role - Timestamp -
Comments - Device/IP where available

# 10. Validation Rules

-   Valid state transitions only
-   Authorized user required
-   Mandatory comments where configured
-   Closed transactions cannot be edited without approved reopening

# 11. Acceptance Criteria

-   Workflow follows approved lifecycle.
-   Invalid transitions are blocked.
-   Status changes are audited.
-   Notifications are generated correctly.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
