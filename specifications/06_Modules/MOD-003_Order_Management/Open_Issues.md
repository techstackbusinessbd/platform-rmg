# Document ID: ORD-ISS-001 — Order and TNA Decision Disposition Register

## RMG Woven Garments ERP & Production Traceability System

Status: DEC-061 ARCHITECTURE/PROFILE DISPOSITIONS APPROVED — INITIAL PROFILE VALUES DUE BEFORE UAT  
Version: 2.0.0 | Language: English + বাংলা

| ID | Approved disposition | Implementation effect | Remaining value gate |
|---|---|---|---|
| ORD-OPEN-001 | Buyer PO uniqueness uses tenant + buyer + normalized buyer PO + revision; profile may add company/year restriction | database/API duplicate contract | Order owner before UAT |
| ORD-OPEN-002 | Stable internal IDs plus configurable displayed order/style/SKU sequences | immutable references independent of display code | Master Data + Order owner |
| ORD-OPEN-003 | Quantity/ratio tolerance is buyer/product profile captured on order version | validation and override evidence | Order + Merchandising |
| ORD-OPEN-004 | Over/under shipment is buyer/order profile; exceeding it requires authorized amendment | fulfilment block and audit | Commercial + Buyer owner |
| ORD-OPEN-005 | Order/amendment approval uses amount/quantity/risk-tiered maker-checker profile | permissioned workflow | Business owner |
| ORD-OPEN-006 | TNA template, date basis, calendars and milestone criticality are versioned profiles | generated milestone snapshot retains source version | Planning + Merchandising |
| ORD-OPEN-007 | SLA/reminder/escalation is calendar-aware profile with durable notification events | deterministic timer/retry | Product owner |
| ORD-OPEN-008 | Downstream impact response has standard affected-object/status/blocker/action contract | idempotent consumer acknowledgements | Architecture complete |
| ORD-OPEN-009 | Partial cancellation requires immutable impact snapshot, purchased/produced quantity reconciliation and approval | no silent quantity reduction | Order + Supply Chain + Production |
| ORD-OPEN-010 | MOD-003 owns delivery requirement/allocation; MOD-008 owns booking, shipment execution and external documents | explicit handoff contract | Architecture complete |
| ORD-OPEN-011 | Fulfilled means all approved quantities are shipped or governed-cancelled and financial/material exceptions reconciled; closure is explicit | closure checklist/snapshot | Order + Commercial + Finance |
| ORD-OPEN-012 | Delivery risk is versioned rule/KPI profile; manual override requires reason, evidence and expiry | explainable score and audit | Planning + Business |

All decision subjects are architecturally resolved. Buyer-specific values remain controlled profiles due before affected UAT.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 2.0.0 | 2026-07-30 | Converted twelve open questions into governed architecture/profile dispositions | OWNER-APPROVED BOUNDARY |
