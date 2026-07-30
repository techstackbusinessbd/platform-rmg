# Order API Specification

Status: CONTROLLED DRAFT — DEC-026 downstream buyer-scope enforcement synchronized; atomic conformance pending

All endpoints follow [API Standards](../../04_API/API_Standards.md).

| ID | Method and path | Permission | Purpose |
|---|---|---|---|
| ORD-API-001 | `GET /api/v1/order-handoffs/{id}` | `ord.order.view` | Validate MOD-002 handoff |
| ORD-API-002 | `GET/POST /api/v1/buyer-pos` | order view/manage | List/register PO |
| ORD-API-003 | `GET/PATCH /api/v1/buyer-pos/{id}` | order view/manage | PO workspace/draft update |
| ORD-API-004 | `POST /api/v1/buyer-pos/{id}/verify` | `ord.order.verify` | Record verification |
| ORD-API-005 | `GET/POST /api/v1/orders` | order view/manage | List/create order |
| ORD-API-006 | `GET/PATCH /api/v1/orders/{id}` | order view/manage | Current order workspace/update draft |
| ORD-API-007 | `GET/PATCH /api/v1/order-versions/{id}/lines` | order view/manage | Styles/SKUs/ratios/schedules |
| ORD-API-008 | `POST /api/v1/order-versions/{id}/validate` | order manage | Reconciliation validation |
| ORD-API-009 | `POST /api/v1/order-versions/{id}/submit` | order manage | Submit approval |
| ORD-API-010 | `POST /api/v1/order-versions/{id}/decision` | order approve | Approve/return/reject |
| ORD-API-011 | `POST /api/v1/order-versions/{id}/confirm` | order approve | Confirm/publish version |
| ORD-API-012 | `GET/POST /api/v1/orders/{id}/amendments` | amendment view/manage | List/register amendment |
| ORD-API-013 | `GET/PATCH /api/v1/amendments/{id}` | amendment view/manage | Amendment workspace |
| ORD-API-014 | `GET /api/v1/amendments/{id}/impact` | amendment view | Consolidated impact |
| ORD-API-015 | `POST /api/v1/amendments/{id}/decision` | amendment approve | Decide amendment |
| ORD-API-016 | `POST /api/v1/orders/{id}/hold` | `ord.order.hold` | Hold/release |
| ORD-API-017 | `POST /api/v1/orders/{id}/cancel` | `ord.order.cancel` | Partial/full cancel |
| ORD-API-018 | `POST /api/v1/orders/{id}/close` | close permission | Close fulfilled order |
| ORD-API-019 | `GET/POST /api/v1/tna-templates` | TNA view/manage | Templates |
| ORD-API-020 | `GET/POST /api/v1/orders/{id}/tna` | TNA view/manage | View/generate TNA |
| ORD-API-021 | `POST /api/v1/tna-milestones/{id}/transition` | TNA manage | Start/complete/block/reopen/waive |
| ORD-API-022 | `POST /api/v1/tna-milestones/{id}/reschedule` | TNA manage | Change date/owner |
| ORD-API-023 | `GET /api/v1/orders/{id}/readiness` | order view | Downstream readiness summary |
| ORD-API-024 | `GET /api/v1/orders/{id}/timeline` | order view | Unified timeline |
| ORD-API-025 | `GET /api/v1/orders/work-queue` | order view | Risk/due/approval queue |

## Contract rules

- Every buyer-linked order/TNA list, detail, mutation, search, report/export and background operation revalidates DEC-026 permission ∩ organization scope ∩ inherited buyer assignment; request buyer identifiers are not authorization evidence.
- Confirmation and amendment-decision commands require optimistic version and idempotency key.
- Quantity/date/value deltas are calculated server-side.
- Downstream impact accepts signed/versioned responses from authorized modules, not arbitrary client values.
- Published order events use a versioned schema and outbox/reconciliation status.
