# Integration Landscape Baseline / Integration Landscape Baseline

Status: OWNER-APPROVED DOCUMENTATION SCOPE — EXECUTABLE CONTRACTS PENDING  
Version: 1.0.0  
Decision: FPA-006 Option A  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Approved phased candidates

| Integration | Authority boundary | Direction/protocol | Target freshness | Reconciliation |
|---|---|---|---:|---|
| Buyer PLM | PLM owns approved techpack/revision; ERP owns costing, order and production transactions | Bidirectional REST/OAuth2 | 15 minutes | Daily plus exception queue |
| Sewing Machine IoT | Device gateway owns raw readings; ERP owns validated production transactions | Inbound MQTT/REST | 60 seconds | Shift-end and daily |
| Biometric Device | Device owns raw punches; approved HR context owns interpreted attendance | Inbound API/device adapter | 5 minutes | Daily |

## Mandatory controls

- Each candidate requires a separately approved executable contract and affected-module entry gate.
- External systems cannot directly or silently overwrite ERP transaction truth.
- Versioned schemas/APIs, OAuth2 or scoped credentials, idempotency, bounded retry/backoff, dead-letter handling, correlation/audit and explicit accepted/rejected states are mandatory.
- Conflicts enter an exception queue; raw input remains distinguishable from validated ERP state.
- Daily reconciliation reports expose missing, duplicate, rejected, stale and unresolved items.
- PII and sensitive payloads are minimized and protected under the relevant approved data policy.
- FPA-009 now supplies the HR/privacy authority boundary; biometric execution remains blocked until its separately approved executable contract/module gate and detailed privacy/security values exist.
- Bank, customs, carrier, payroll, accounting or other external systems require a new approved scope/contract.

## Explicit boundary

Provider/vendor, endpoint, credential and commercial SLA remain contract-specific decisions. This baseline does not authorize vendor selection, credential use, network calls, software installation or integration execution.
