# Merchandising API Specification

Status: CONTROLLED DRAFT — DEC-026 buyer-scope enforcement synchronized; machine-readable OpenAPI and atomic assignment operations pending

All endpoints follow [API Standards](../../04_API/API_Standards.md).

| ID | Method and path | Permission | Purpose |
|---|---|---|---|
| MER-API-001 | `GET/POST /api/v1/buyers` | buyer view/manage | List/create buyers |
| MER-API-002 | `GET/PATCH /api/v1/buyers/{id}` | buyer view/manage | Buyer detail/update |
| MER-API-003 | `GET/POST /api/v1/inquiries` | inquiry view/manage | List/create inquiries |
| MER-API-004 | `GET/PATCH /api/v1/inquiries/{id}` | inquiry view/manage | Inquiry workspace/update |
| MER-API-005 | `POST /api/v1/inquiries/{id}/status` | inquiry manage | Hold/decline/cancel/advance |
| MER-API-006 | `GET/POST /api/v1/inquiries/{id}/costings` | costing view/manage | List/create version |
| MER-API-007 | `GET/PATCH /api/v1/costings/{id}` | costing view/manage | Costing detail/update draft |
| MER-API-008 | `POST /api/v1/costings/{id}/submit` | costing manage | Submit for approval |
| MER-API-009 | `POST /api/v1/costings/{id}/decision` | costing approve | Approve/reject/return |
| MER-API-010 | `POST /api/v1/costings/{id}/revise` | costing manage | Clone new version |
| MER-API-011 | `GET/POST /api/v1/inquiries/{id}/quotations` | quotation view/manage | List/create quotation |
| MER-API-012 | `POST /api/v1/quotations/{id}/submit` | quotation manage | Record buyer submission |
| MER-API-013 | `POST /api/v1/quotations/{id}/decision` | quotation manage | Record buyer decision |
| MER-API-014 | `GET/POST /api/v1/inquiries/{id}/tech-packs` | technical view/manage | List/create tech-pack version |
| MER-API-015 | `GET/POST /api/v1/tech-packs/{id}/boms` | technical view/manage | List/create BOM version |
| MER-API-016 | `GET/POST /api/v1/tech-packs/{id}/measurements` | technical view/manage | Measurement versions |
| MER-API-017 | `GET/POST /api/v1/sample-requests` | sample view/manage | List/create sample request |
| MER-API-018 | `GET /api/v1/sample-requests/{id}` | sample view | Sample workspace |
| MER-API-019 | `POST /api/v1/sample-requests/{id}/iterations` | sample manage | Create iteration |
| MER-API-020 | `POST /api/v1/sample-iterations/{id}/internal-review` | sample review | Record review |
| MER-API-021 | `POST /api/v1/sample-iterations/{id}/submit` | sample manage | Record buyer submission |
| MER-API-022 | `POST /api/v1/sample-submissions/{id}/decision` | sample decision permission | Buyer comment/decision |
| MER-API-023 | `GET/POST /api/v1/pp-meetings` | technical view/manage | PP meeting and actions |
| MER-API-024 | `POST /api/v1/inquiries/{id}/order-handoffs` | handoff create | Create immutable handoff |
| MER-API-025 | `GET /api/v1/merchandising/work-queue` | scoped view | Due/overdue work queue |

## API rules

- Every buyer-linked operation enforces atomic permission ∩ active organization scope ∩ active buyer assignment server-side; a path/query/body `buyer_id` is not authorization evidence.
- List/detail/mutation/search/export responses fail closed without revealing whether an unauthorized buyer/record exists.
- Background work and domain events carry resolved tenant/organization/buyer provenance; cache and idempotency boundaries include authorized scope.
- Buyer-portfolio grant/revoke/list/expiry operations require separate atomic IDs, permissions, schemas, errors, audit events and tests in the approved OpenAPI; this draft does not authorize endpoints by implication.
- Decision endpoints require decision code, date, actor/source, comment, and evidence where configured.
- Approved versions reject `PATCH`; revision endpoints create new versions.
- Cost calculations returned by the server include component breakdown, precision, exchange-rate source/date, and formula version.
- Attachment upload uses controlled file endpoints and scan status.
- All mutating actions record audit and domain timeline events.
