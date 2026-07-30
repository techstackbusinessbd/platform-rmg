# Document ID: MER-ISS-001 — Merchandising Decision Disposition Register

## RMG Woven Garments ERP & Production Traceability System

Status: DEC-061 ARCHITECTURE/PROFILE DISPOSITIONS APPROVED — INITIAL PROFILE VALUES DUE BEFORE UAT  
Version: 2.0.0 | Language: English + বাংলা

| ID | Approved disposition | Implementation effect | Remaining value gate |
|---|---|---|---|
| MER-OPEN-001 | Costing approval is versioned currency-aware threshold profile with maker-checker | workflow/permission engine reads captured profile version | Business + Finance before costing UAT |
| MER-OPEN-002 | Cost components/bases are governed formula catalogue, never hard-coded columns only | extensible component lines plus typed formula/version | Merchandising + Finance |
| MER-OPEN-003 | Store total cost, selling price, markup-on-cost and margin-on-sales; chosen commercial view is profile-controlled | deterministic calculations and both metrics available | Commercial owner |
| MER-OPEN-004 | Finance-owned rate source/type; costing captures rate, source, timestamp and lock reason at approval | immutable costing exchange snapshot | Finance Treasury |
| MER-OPEN-005 | Internal IDs are stable; displayed buyer/style/SKU codes and uniqueness are tenant/buyer profile rules | no business identity depends solely on mutable code | Master Data + Merchandising |
| MER-OPEN-006 | Sample types/routes are effective-dated buyer/product profiles | generic workflow with versioned route | Product Development |
| MER-OPEN-007 | Files use private governed object storage with hash/version; approved PLM adapter may reference external authority | attachment contract plus optional integration | Product + Security/Architecture |
| MER-OPEN-008 | PP/pilot requirements are buyer/product/risk profile; bulk-ready gate records applied version | deterministic handoff block | Product + Production |
| MER-OPEN-009 | Buyer decision evidence accepts governed attachment, portal/integration response or signed record with integrity metadata | evidence type catalogue | Business + Legal |
| MER-OPEN-010 | MOD-002 owns approved bulk-ready snapshot; MOD-003 exclusively owns sales/order aggregate creation | explicit idempotent handoff API/event | Product + Architecture complete |
| MER-OPEN-011 | KPI clock uses versioned business calendar, pause reason and SLA profile | auditable timer events | Product owner |
| MER-OPEN-012 | Attachment type/size/retention/sensitivity are versioned security/storage profiles | upload validation, encryption and lifecycle | Security + Compliance |

All decision subjects are architecturally resolved. Missing buyer/factory-specific values block the affected UAT/profile activation only and cannot be guessed by developers.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 2.0.0 | 2026-07-30 | Converted twelve open questions into governed architecture/profile dispositions | OWNER-APPROVED BOUNDARY |
