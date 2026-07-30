# AEP-015: AI Session Continuation & Context Handoff Prompt

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   AEP-015
  Version       1.0
  Folder        07_AI_Execution
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a reusable AI prompt for preserving context and transferring
development progress between AI sessions while complying with the AI
Development Framework (ADF).

ADF অনুসরণ করে একটি AI Session থেকে পরবর্তী Session-এ Development Context,
Progress এবং Pending Work নিরাপদভাবে স্থানান্তরের জন্য একটি Reusable AI
Prompt প্রদান করা।

# 2. Objectives

-   Preserve development context
-   Eliminate repeated onboarding
-   Maintain traceability
-   Support seamless continuation
-   Standardize session handoff

# 3. Context Preservation Rules

Always preserve: - Project overview - Current module - Active task -
Completed work - Pending work - Risks - Decisions - Relevant document
references

# 4. Conversation Memory Structure

Maintain: - Session ID - Date & version - Loaded documents - Current
milestone - Completed artifacts - Open questions - Blockers

# 5. Task Continuation Prompt

Before resuming: - Load previous handoff - Verify latest source
changes - Confirm pending tasks - Validate assumptions - Continue from
the last approved state

# 6. Progress Tracking Format

Track: - Planned tasks - In-progress tasks - Completed tasks - Deferred
items - Review status - Test status

# 7. Pending Items & Assumption Register

Record: - Pending features - Missing inputs - Temporary assumptions -
Required approvals - External dependencies

# 8. Open Issues Register

Include: - Issue ID - Description - Severity - Owner - Status -
Recommended action

# 9. Next Session Bootstrap Prompt

Provide: - Summary of completed work - Remaining objectives -
Recommended next steps - Required documents - Risks to monitor

# 10. Standard Output Format

Include: - Executive summary - Session status - Context snapshot -
Progress table - Pending actions - Risks - Next-session instructions

# 11. Acceptance Criteria

-   Context is preserved accurately.
-   Handoff is complete and traceable.
-   Next AI session can resume without loss of information.
-   Development continuity is maintained.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
