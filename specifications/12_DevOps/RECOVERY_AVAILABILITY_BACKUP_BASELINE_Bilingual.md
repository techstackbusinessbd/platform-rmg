# Recovery, Availability and Backup Baseline / Recovery, Availability ও Backup Baseline

Status: OWNER-APPROVED DOCUMENTATION BASELINE — IMPLEMENTATION/PRODUCTION EXECUTION NOT AUTHORIZED  
Version: 1.0.0  
Decision: FPA-004 Option A / OPEN-POL-008  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Service tiers

| Tier | Typical scope | Monthly availability | RTO | RPO |
|---|---|---:|---:|---:|
| Critical | Authentication, Core, stock, production genealogy and shipment transactions | 99.9% | 2 hours | 15 minutes |
| Standard | Merchandising, planning, procurement, quality and commercial services | 99.5% | 8 hours | 4 hours |
| Analytical | Reports, BI and AI processing | 99.0% | 24 hours | 24 hours |

Exact service classification must be recorded in each approved module/operations pack. A lower tier cannot be assigned merely to avoid a failed target.

## Backup and recovery controls

- PostgreSQL continuous WAL/PITR capability for the approved critical data boundary.
- Encrypted daily backups retained for 35 days.
- Encrypted monthly backups retained for 12 months.
- Annual/statutory retention follows the separately approved applicable legal policy; no value is inferred here.
- Recovery copies reside in a separate failure domain/location with restricted, audited access.
- Backup integrity/checksum and job outcome are monitored and retained as evidence.
- Restore tests occur quarterly; a disaster-recovery exercise occurs annually.
- Each exercise records dataset/snapshot identity, start/end times, achieved RTO/RPO, integrity/reconciliation, failures, owner, corrective action and retest.

## Gate and boundary

Production topology must demonstrate these targets after FPA-005 and FPA-015 decisions. This baseline does not authorize infrastructure purchase, deployment, production execution, restore against live data or any data operation.
