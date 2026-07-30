# MOD-005 Production Role and Permission Matrix

Status: REVIEW-READY CONTROLLED DRAFT — ROLE ASSIGNMENTS/EXECUTION NOT AUTHORIZED  
Version: 1.0.0

Permissions are atomic capabilities intersected with active tenant/company/factory/location/buyer assignment. Role names are templates, not grants.

| ID | Permission | Typical accountable role(s) | Sensitive control |
|---|---|---|---|
| PRD-PERM-001 | production-order.view | Planner, Production Manager, Auditor | Scoped only |
| PRD-PERM-002 | production-order.create | Planner | Approved source only |
| PRD-PERM-003 | production-order.release | Production Manager | Reason/version/audit |
| PRD-PERM-004 | production-order.cancel-close | Production Manager | Maker-checker class pending issue |
| PRD-PERM-005 | cutting.roll-allocate | Cutting Supervisor | MOD-006 authorization |
| PRD-PERM-006 | cutting.lay-manage | Marker Planner/Cutting Supervisor | Factory/order scope |
| PRD-PERM-007 | cutting.execute-reconcile | Cutting Supervisor | Quantity audit |
| PRD-PERM-008 | bundle.create-verify | Bundle Operator/Cutting QC | Duties separated where applicable |
| PRD-PERM-009 | bundle.split-merge-recut | Cutting Supervisor | Reason/approval |
| PRD-PERM-010 | production.transfer | Authorized source/destination operator | Location custody |
| PRD-PERM-011 | subprocess.dispatch | Subprocess Coordinator | Challan/custody |
| PRD-PERM-012 | subprocess.receive-reconcile | Receiver/QC | Variance approval |
| PRD-PERM-013 | line.load | Line Supervisor | Approved plan |
| PRD-PERM-014 | operator.assign | Line Supervisor/IE | Effective skill/scope |
| PRD-PERM-015 | operation.record | Sewing Operator/Scanner | Assigned operation/location |
| PRD-PERM-016 | production.hold | Production Manager/QA | Reason/audit |
| PRD-PERM-017 | production.hold-release | Authorized Manager/QA | Cannot self-bypass applicable review |
| PRD-PERM-018 | disposition.record | QA/Production | Original inspection linkage |
| PRD-PERM-019 | disposition.approve | Quality/Production Manager | Risk-tier maker-checker pending |
| PRD-PERM-020 | finishing.record | Finishing Operator | Assigned checklist |
| PRD-PERM-021 | finishing.release | Finishing QA/Supervisor | All required gates |
| PRD-PERM-022 | packing.record | Packing Operator | Instruction/version scope |
| PRD-PERM-023 | carton.verify-seal | Packing QC/Supervisor | Verification separation |
| PRD-PERM-024 | carton.reopen-cancel | Packing Manager | Reason/approval/audit |
| PRD-PERM-025 | packing.handoff | Packing/Commercial Coordinator | No shipment issuance |
| PRD-PERM-026 | genealogy.view | Authorized User/Auditor | Scope/redaction |
| PRD-PERM-027 | label.reissue | Authorized Supervisor | Reason and old/new linkage |
| PRD-PERM-028 | production.report-export | Manager/Auditor | Export reason/audit |

Permission, organization/buyer scope and active assignment are all required; UI visibility never substitutes server authorization.

PROD-ISSUE-010 governs disposition: DISP-0 containment cannot final-release by its creator; DISP-1 needs separate corrective maker/checker; DISP-2 needs independent Quality/Production and applicable Inventory/Finance/Commercial approval. Missing tier profiles default quantity-loss actions to DISP-2.
