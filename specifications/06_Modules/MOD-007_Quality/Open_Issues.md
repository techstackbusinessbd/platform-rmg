# Document ID: QMS-ISS-001 — Quality Controlled Profile Register

## RMG Woven Garments ERP & Production Traceability System

Status: DEC-061 PROFILE-BASED DISPOSITION APPROVED — INITIAL VALUES REQUIRED BEFORE UAT  
Version: 1.0.0 | Language: English + বাংলা

| ID | Configurable decision boundary | Implementation contract | Value owner/gate |
|---|---|---|---|
| QMS-OPEN-001 | AQL/sampling plans | versioned buyer/product/inspection-stage profile | Quality + Buyer requirement owner |
| QMS-OPEN-002 | defect catalogue/severity | governed effective-dated catalogue; no free-text severity | Quality before inspection UAT |
| QMS-OPEN-003 | pass/fail/hold/rework thresholds | stage/profile rule with recorded version | Quality + Production before UAT |
| QMS-OPEN-004 | inspection frequency | risk/buyer/process profile | Quality before shop-floor UAT |
| QMS-OPEN-005 | reinspection and escalation | explicit state machine; prior result immutable | Quality + Production |
| QMS-OPEN-006 | NCR/CAPA due dates and authority | severity-tiered workflow and maker-checker | Quality + Compliance |
| QMS-OPEN-007 | quality release override | restricted, reason/evidence, independent approval and expiry | Quality Head + Compliance |
| QMS-OPEN-008 | supplier/factory scoring | governed formula/grain/cutoff and lineage | Quality + Supply Chain |
| QMS-OPEN-009 | attachment/photo retention | sensitivity/retention profile; hash and access control | Quality + Security/Compliance |
| QMS-OPEN-010 | shipment quality gate | final inspection/release prerequisite contract | Quality + Commercial |

Missing initial values block the affected UAT/release only; implementation must support versioned profiles and immutable inspection history.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Replaced empty shell with controlled profile dispositions | APPROVED BOUNDARY |
