# Integration Standards

Status: DRAFT

Contract template: [Integration Contract Standard](INTEGRATION_CONTRACT_STANDARD_Bilingual.md)

Approved documentation landscape: [Integration Landscape Baseline](INTEGRATION_LANDSCAPE_BASELINE_Bilingual.md)

This directory contains specifications for integrating the ERP system with external parties.

## Identified Integrations

| Integration ID | System | Type | Protocol | Purpose |
|---|---|---|---|---|
| INT-B2B-01 | Buyer PLM | Inbound/Outbound | REST JSON | Sync Techpacks |
| INT-MCH-01 | Sewing Machine IoT | Inbound | MQTT / REST | Real-time production data |
| INT-HR-01 | Biometric Devices | Inbound | TCP / API | Attendance capture |

## Integration Rules

- External inbound requests must use OAuth2 / API Tokens (`DEC-003`).
- Outbound requests should be queued and retry on failure.
- A centralized API Gateway / Logging system must track all integration calls.

The three identified integrations are approved as phased documentation candidates under FPA-006. Each executable contract and affected-module gate still requires separate approval.
