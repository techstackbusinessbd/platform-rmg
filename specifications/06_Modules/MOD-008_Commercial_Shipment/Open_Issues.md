# Document ID: COM-ISS-001 — Commercial and Shipment Controlled Profile Register

## RMG Woven Garments ERP & Production Traceability System

Status: DEC-061 PROFILE-BASED DISPOSITION APPROVED — STATUTORY VALUES REQUIRE SPECIALIST APPROVAL  
Version: 1.0.0 | Language: English + বাংলা

| ID | Configurable decision boundary | Implementation contract | Value owner/gate |
|---|---|---|---|
| COM-OPEN-001 | shipment/incoterm/mode catalogue | versioned trade profile | Commercial before booking UAT |
| COM-OPEN-002 | booking/cutoff/SLA | buyer/carrier/port calendar profile | Commercial + Logistics |
| COM-OPEN-003 | carton allocation and split shipment | order/style/color/size conservation contract | Commercial + Order owner |
| COM-OPEN-004 | export document set | jurisdiction/buyer/bank profile; immutable issued version | Commercial + Legal/Compliance |
| COM-OPEN-005 | invoice/packing-list numbering | legal-entity fiscal sequence profile | Finance + Commercial |
| COM-OPEN-006 | bank/LC/contract rules | governed external reference and reconciliation | Finance + Commercial |
| COM-OPEN-007 | customs/carrier integration | provider-specific adapter and idempotent exchange | Architecture + Security + Commercial |
| COM-OPEN-008 | amendment/cancellation authority | maker-checker; issued documents corrected by linked amendment | Commercial Head |
| COM-OPEN-009 | shipment/proceeds closure | explicit documentary and reconciliation prerequisites | Commercial + Finance |
| COM-OPEN-010 | statutory retention | longest applicable legal/contract/hold rule | Legal/Tax/Compliance |

No statutory rate, form, bank or provider value is inferred. Missing approved profile blocks affected UAT/issuance but not generic contract authoring.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Replaced empty shell with controlled profile dispositions | APPROVED BOUNDARY |
