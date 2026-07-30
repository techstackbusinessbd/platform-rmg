# Document ID: INV-SEC-001 — Procurement and Inventory Role Permission Matrix

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED PERMISSION BASELINE | Version: 1.0.0

| Permission | Requester | Procurement | Approver | Warehouse | Quality | Inventory Controller | Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| `procurement.requisition.create` | ✓ | ✓ | — | — | — | — | view |
| `procurement.requisition.approve` | — | — | ✓ | — | — | — | view |
| `procurement.rfq.manage` | — | ✓ | — | — | — | — | view |
| `procurement.sourcing.approve` | — | — | ✓ | — | — | — | view |
| `procurement.po.create` | — | ✓ | — | — | — | — | view |
| `procurement.po.approve` | — | — | ✓ | — | — | — | view |
| `inventory.receipt.create` | — | — | — | ✓ | — | — | view |
| `inventory.receipt.disposition` | — | — | — | — | ✓ | — | view |
| `inventory.putaway.execute` | — | — | — | ✓ | — | — | view |
| `inventory.stock.view` | scoped | scoped | scoped | scoped | scoped | ✓ | scoped |
| `inventory.reserve` | — | — | — | scoped | — | ✓ | view |
| `inventory.issue` | — | — | — | ✓ | — | scoped | view |
| `inventory.transfer.create/receive` | — | — | — | scoped | — | ✓ | view |
| `inventory.count.manage` | — | — | — | counted role | — | ✓ | view |
| `inventory.adjustment.approve` | — | — | tiered | — | — | tiered | view |
| `inventory.export` | — | scoped | scoped | — | — | scoped | approved export |

Role names are templates; permissions and organization/buyer data scope are separate grants. Requester/creator cannot satisfy required independent approval.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created least-privilege permission baseline | CONTROLLED DRAFT |
