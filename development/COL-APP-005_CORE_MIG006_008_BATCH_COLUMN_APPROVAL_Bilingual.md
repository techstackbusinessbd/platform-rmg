# Document ID: COL-APP-005 — CORE-MIG-006..008 Batch Exact Column Approval

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | COL-APP-005 |
| Version | 1.1.0 |
| Authority | DEC-062 |
| Date/timezone | 2026-07-30, Asia/Dhaka |
| Migrations | CORE-MIG-006, 007 and 008 |
| Exact-column authority | [Core Physical Data Dictionary v1.3.0, sections 2 and 4](../specifications/06_Modules/MOD-001_Core/Physical_Data_Dictionary.md) |
| Authority SHA-256 | `a86256168d55421174f8e77a99df8b598344bbfee7ecb65c1927859f1c19570c` |
| Status | SYSTEM OWNER BATCH APPROVAL COMPLETE |
| Code/DDL | NOT AUTHORED / NOT EXECUTED |

## 1. Approval method

এই compact package Physical Data Dictionary-এর exact shared profiles plus each named `CORE-DB` section-কে column manifest হিসেবে freeze করে। নিচের প্রতিটি table-এ dictionary-listed columns-এর বাইরে proposed additional columns `NONE`। কোনো column add/remove/rename/retype হলে renewed DEC-062 approval প্রয়োজন।

## 2. CORE-MIG-006 provisioning lifecycles

| Physical ID | Table | Exact manifest | Additional columns |
|---|---|---|---|
| CORE-DB-118 | `provisioning_requests` | Dictionary §2 profiles + §4 CORE-DB-118 | NONE |
| CORE-DB-119 | `invitations` | Dictionary §2 profiles + §4 CORE-DB-119 | NONE |
| CORE-DB-120 | `invitation_delivery_attempts` | Dictionary §2 profiles + §4 CORE-DB-120 | NONE |
| CORE-DB-121 | `invitation_clearance_requests` | Dictionary §2 profiles + §4 CORE-DB-121 | NONE |
| CORE-DB-122 | `identity_reconciliation_cases` | Dictionary §2 profiles + §4 CORE-DB-122 | NONE |
| CORE-DB-123 | `identity_reconciliation_evidence` | Dictionary §2 profiles + §4 CORE-DB-123 | NONE |
| CORE-DB-124 | `sponsored_access_grants` | Dictionary §2 profiles + §4 CORE-DB-124 | NONE |
| CORE-DB-125 | `provisioning_events` | Dictionary §2 profiles + §4 CORE-DB-125 | NONE |
| CORE-DB-147 | `invitation_admission_attempts` | Dictionary §2 profiles + §4 CORE-DB-147 | NONE |

## 3. CORE-MIG-007 global approval and settings

| Physical ID | Table | Exact manifest | Additional columns |
|---|---|---|---|
| CORE-DB-133 | `setting_definitions` | Dictionary §2 profiles + §4 CORE-DB-133 | NONE |
| CORE-DB-134 | `tenant_setting_versions` | Dictionary §2 profiles + §4 CORE-DB-134 | NONE |
| CORE-DB-145 | `global_setting_versions` | Dictionary §2 profiles + §4 CORE-DB-145 | NONE |
| CORE-DB-148 | `global_approval_requests` | Dictionary §2 profiles + §4 CORE-DB-148 | NONE |

## 4. CORE-MIG-008 audit, hold, archive and jobs

| Physical ID | Table | Exact manifest | Additional columns |
|---|---|---|---|
| CORE-DB-135 | `audit_events` | Dictionary §2 profiles + §4 CORE-DB-135 | NONE |
| CORE-DB-136 | `legal_holds` | Dictionary §2 profiles + §4 CORE-DB-136 | NONE |
| CORE-DB-137 | `legal_hold_targets` | Dictionary §2 profiles + §4 CORE-DB-137 | NONE |
| CORE-DB-138 | `audit_archive_manifests` | Dictionary §2 profiles + §4 CORE-DB-138 | NONE |
| CORE-DB-139 | `audit_purge_requests` | Dictionary §2 profiles + §4 CORE-DB-139 | NONE |
| CORE-DB-140 | `audit_purge_manifest_items` | Dictionary §2 profiles + §4 CORE-DB-140 | NONE |
| CORE-DB-141 | `audit_purge_certificates` | Dictionary §2 profiles + §4 CORE-DB-141 | NONE |
| CORE-DB-142 | `audit_export_jobs` | Dictionary §2 profiles + §4 CORE-DB-142 | NONE |
| CORE-DB-143 | `system_job_executions` | Dictionary §2 profiles + §4 CORE-DB-143 | NONE |
| CORE-DB-146 | `global_security_audit_events` | Dictionary §2 profiles + §4 CORE-DB-146 | NONE |

## 5. Guardrails

- No default user, credential, permission, role, setting value, invitation, tenant, audit event or business data seed.
- JSON columns retain their dictionary/control-catalogue schema constraints; they are not hidden extension containers.
- Partition, constraint, index, RLS and grant implementation remains in its governed migration tranche.
- This batch approval covers exact columns only; runtime authoring/execution gates remain unchanged.

## 6. System Owner decision

Recorded statement:

> I approve COL-APP-004 v1.0.0 and COL-APP-005 v1.0.0 exact column manifests; additional columns NONE.

Recorded authority: System Owner explicit approval on 2026-07-30, Asia/Dhaka. This closes the pending authentication package and all remaining T006 table-column approvals; runtime gates remain.

## 7. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Compact DEC-062 batch package for remaining CORE-MIG-006..008 tables | OWNER DECISION PENDING |
| 1.1.0 | 2026-07-30 | Recorded System Owner batch approval; additional columns NONE | OWNER APPROVED — COLUMN CONTRACT ONLY |
