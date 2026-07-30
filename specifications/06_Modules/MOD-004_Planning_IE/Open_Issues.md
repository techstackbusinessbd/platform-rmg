# Document ID: PLN-ISS-001 — Planning and IE Decision Disposition Register

## RMG Woven Garments ERP & Production Traceability System

Status: DEC-061 ARCHITECTURE/PROFILE DISPOSITIONS APPROVED — INITIAL PROFILE VALUES DUE BEFORE UAT  
Version: 2.0.0 | Language: English + বাংলা

| ID | Approved disposition | Implementation effect | Remaining value gate |
|---|---|---|---|
| PLN-OPEN-001 | Capacity hierarchy is tenant/company/factory/unit with configurable floor/line/work-center resource grain | typed scope references, no free-form hierarchy | Planning + Factory owner |
| PLN-OPEN-002 | Shift/break/overtime/cross-midnight behavior is effective-dated factory calendar profile | UTC instants plus local business date/calendar version | HR/Operations |
| PLN-OPEN-003 | Planned efficiency comes from versioned factory/line/style-stage profile with explicit fallback | calculation records source/version | IE owner |
| PLN-OPEN-004 | Efficiency/capacity/balance/utilization formulas follow governed KPI catalogue with precision/rounding metadata | shared deterministic calculation service | IE + Product |
| PLN-OPEN-005 | IE owns SMV proposal; designated IE approver activates effective version; tolerance is profile | immutable SMV versions | IE Head |
| PLN-OPEN-006 | Estimated SMV is flagged, time/use bounded and cannot pass bulk planning after profile expiry without approval | warning/block and audit | IE + Planning |
| PLN-OPEN-007 | HR provides availability/skill snapshot and Maintenance provides machine-availability snapshot through owned contracts | no cross-module table mutation | HR + Maintenance + Architecture |
| PLN-OPEN-008 | Material readiness block/warn behavior is material/order/stage profile with reasoned override | explicit dependency result | Supply Chain + Planning |
| PLN-OPEN-009 | Overload threshold and approval are factory/resource/risk profiles | constrained allocation/revision workflow | Planning + Operations |
| PLN-OPEN-010 | Freeze horizon and emergency revision authority are versioned factory/buyer/order profiles | maker-checker revision and downstream notification | Planning Head |
| PLN-OPEN-011 | Bottleneck and delivery-risk scores are governed KPI/rule profiles with explanation and manual override audit | reproducible score | IE + Business |
| PLN-OPEN-012 | Plan/actual snapshot frequency and tolerance are profile-driven with watermark/reconciliation evidence | immutable snapshots | Planning + Production |

All decision subjects are architecturally resolved. Site-specific calendars, thresholds and formulas are controlled profiles due before affected UAT.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 2.0.0 | 2026-07-30 | Converted twelve open questions into governed architecture/profile dispositions | OWNER-APPROVED BOUNDARY |
