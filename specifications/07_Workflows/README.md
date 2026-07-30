# Workflow Standards

Status: DRAFT

Cross-cutting contract: [Production Genealogy and Traceability Standard](PRODUCTION_GENEALOGY_TRACEABILITY_STANDARD_Bilingual.md)

This directory contains specifications for standard workflows across the ERP system.

## Workflow Types

The following rows are draft candidates, not approved executable business rules.

| Workflow ID | Name | Trigger | Approver | Action |
|---|---|---|---|---|
| WF-APP-01 | PO Approval | PO Created | Procurement Manager | Notify via Email/In-app |
| WF-APP-02 | Costing Approval | Costing Sheet Finalized | Merchandising Head | Lock Costing |
| WF-NOT-01 | Delay Escalation | TNA Task Overdue | Assigned User / Manager | Escalate Alert |

## Workflow Definition Rules

- Workflows should be asynchronous.
- Failed workflow actions should be logged and retried.
- Every workflow must define a trigger, condition, and action.
