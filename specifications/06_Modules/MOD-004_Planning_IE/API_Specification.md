# Planning and IE API Specification

Status: DRAFT

All endpoints follow [API Standards](../../04_API/API_Standards.md).

| ID | Method and path | Permission | Purpose |
|---|---|---|---|
| PLN-API-001 | `GET/POST /api/v1/ie/operations` | IE view/manage | Operation catalogue |
| PLN-API-002 | `GET/POST /api/v1/ie/time-studies` | study view/manage | Time/method studies |
| PLN-API-003 | `GET/POST /api/v1/styles/{id}/smv-versions` | SMV view/manage | SMV versions |
| PLN-API-004 | `POST /api/v1/smv-versions/{id}/decision` | SMV approve | Approve/return/reject |
| PLN-API-005 | `GET/POST /api/v1/styles/{id}/operation-bulletins` | bulletin view/manage | Bulletin versions |
| PLN-API-006 | `POST /api/v1/operation-bulletins/{id}/decision` | bulletin approve | Decision |
| PLN-API-007 | `GET/POST /api/v1/capacity-calendars` | capacity view/manage | Calendars |
| PLN-API-008 | `GET /api/v1/capacity` | capacity view | Capacity query/snapshot |
| PLN-API-009 | `POST /api/v1/capacity/calculate` | capacity view | Server calculation preview |
| PLN-API-010 | `GET/POST /api/v1/production-plans` | plan view/manage | List/create plan |
| PLN-API-011 | `GET/PATCH /api/v1/production-plans/{id}` | plan view/manage | Plan workspace/draft |
| PLN-API-012 | `GET/PATCH /api/v1/plan-versions/{id}/allocations` | plan view/manage | Allocations |
| PLN-API-013 | `GET/PATCH /api/v1/plan-versions/{id}/line-bookings` | plan view/manage | Line bookings |
| PLN-API-014 | `GET/PATCH /api/v1/plan-versions/{id}/targets` | target view/manage | Targets |
| PLN-API-015 | `POST /api/v1/plan-versions/{id}/validate` | plan manage | Conflict/capacity validation |
| PLN-API-016 | `POST /api/v1/plan-versions/{id}/submit` | plan manage | Submit |
| PLN-API-017 | `POST /api/v1/plan-versions/{id}/decision` | plan approve | Approve/return/reject |
| PLN-API-018 | `POST /api/v1/plan-versions/{id}/publish` | plan approve | Publish version/events |
| PLN-API-019 | `POST /api/v1/production-plans/{id}/revise` | plan manage | Clone revision |
| PLN-API-020 | `POST /api/v1/plan-exceptions/{id}/decision` | overload approve | Decide exception |
| PLN-API-021 | `GET/POST /api/v1/line-balances` | balance view/manage | Balance versions |
| PLN-API-022 | `GET /api/v1/production-plans/{id}/actuals` | plan view | Plan-vs-actual |
| PLN-API-023 | `GET/POST /api/v1/recovery-plans` | recovery view/manage | Recovery actions |
| PLN-API-024 | `GET /api/v1/planning/risks` | plan view | Risk/bottleneck work queue |
| PLN-API-025 | `GET /api/v1/planning/dashboard` | plan view | Scoped planning dashboard |

Calculations occur server-side and return formula/input versions. Publish/revision/exception commands require optimistic version, reason, correlation ID, and idempotency key.
