# Document ID: INV-UI-001 — Procurement and Inventory UI Specification

## RMG Woven Garments ERP & Production Traceability System

Status: IMPLEMENTATION-READY SCREEN INVENTORY | Version: 1.0.0

| ID | Screen | Core components/actions | Permission/state behavior |
|---|---|---|---|
| INV-UI-001 | Item and UOM Master | table, version drawer, conversion editor | manage action hidden/denied without permission |
| INV-UI-002 | Supplier Workspace | qualification, attachments, status timeline | sensitive terms restricted |
| INV-UI-003 | Requisition Workspace | demand lines, submit, approval timeline | stale/own-approval denial visible |
| INV-UI-004 | RFQ and Comparison | supplier response grid, equalization, decision | conflict/override reason required |
| INV-UI-005 | Purchase Order Workspace | version compare, schedules, approval | immutable approved version |
| INV-UI-006 | Receiving and Put-away | PO scan, lot/roll capture, QC state, bins | duplicate/tolerance/hold errors actionable |
| INV-UI-007 | Stock Inquiry | item/lot/roll/location/availability filters | organization scope enforced server-side |
| INV-UI-008 | Reservation/Issue/Transfer | demand picker, quantity, scan, dispatch/receive | insufficient stock and concurrency refresh |
| INV-UI-009 | Stock Count | freeze, blind count, variance, submit | counted quantity isolated by role |
| INV-UI-010 | Reconciliation Dashboard | exception queue, evidence, closure | export/close separately permissioned |

All screens support responsive keyboard-accessible interaction, loading/empty/error/forbidden/stale/success states, confirmation for irreversible commands and `bn-BD`/`en-BD` content rules.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created field/action/state screen contract | CONTROLLED DRAFT |
