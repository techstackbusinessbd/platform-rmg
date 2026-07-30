# Mobile, Scanner and Offline Scope Baseline / Mobile, Scanner ও Offline Scope Baseline

Status: OWNER-APPROVED DOCUMENTATION BASELINE — MOBILE/DEVICE EXECUTION NOT AUTHORIZED  
Version: 1.0.0  
Decision: FPA-011 Option A  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Approved phases

| Phase | Documentation scope |
|---|---|
| M1 | Flutter authenticated online barcode/QR scanning |
| M2 | Approved high-value shop-floor operations and device integrations |
| M3 | Bounded offline queue/synchronization after separate conflict-model approval |

Potential scan operations become scope only when their module gate is approved: fabric roll movement, lay/bundle identity, production input/output, quality/rework, finishing/packing/carton and shipment loading verification.

## Server-authoritative transaction boundary

Every scan requires server-side authentication, permission, tenant/factory/location, object state and quantity validation before acceptance. Until an M3 contract is approved, loss of server connectivity cannot be represented as a committed transaction.

The event envelope records operator, device, factory/location/workstation, object/barcode, quantity/UOM, device/server times, previous/new state, correlation/idempotency, accepted/rejected outcome/reason and genealogy/audit reference. Duplicate, replay, wrong-location, unauthorized-scope, invalid-state and over-quantity requests fail closed.

## Device controls

Named users, enrolled/revocable devices, scoped expiring tokens, encrypted local storage, screen/inactivity lock and lost-device revocation are mandatory. Shared passwords, embedded secrets and unrestricted local business datasets are prohibited. Root/jailbreak, camera/gallery/manual-entry and scanner location/operation permissions require controlled policy.

## M3 decision gate

Offline-capable operations, queue encryption/maximum retention, clock drift, replay, conflicts, quantity reservation, rejection UX, device loss/recovery and sync reconciliation require a separate approved M3 contract.

No mobile development, enrollment, token issuance, scan transaction, offline storage, integration or production execution is authorized by this baseline.
