# Merchandising Role and Permission Matrix

Status: CONTROLLED DRAFT — DEC-026 buyer-scope semantics synchronized; atomic assignment permissions and role conformance pending

| Permission | Merchandiser | Senior Merchandiser | Costing Executive | Product Development | QA | Commercial Manager | Management |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| `mer.buyer.view` | Yes | Yes | Yes | Scoped | Scoped | Yes | Yes |
| `mer.buyer.manage` | Scoped | Yes | No | No | No | Yes | No |
| `mer.inquiry.manage` | Yes | Yes | View | View | View | View | View |
| `mer.costing.view` | Scoped | Yes | Yes | Limited | Limited | Yes | Yes |
| `mer.costing.manage` | Scoped | Yes | Yes | No | No | View | No |
| `mer.costing.approve` | No | Scoped | No | No | No | Yes | Threshold |
| `mer.quotation.manage` | Yes | Yes | View | No | No | Yes | View |
| `mer.quotation.approve` | No | Scoped | No | No | No | Yes | Threshold |
| `mer.technical.manage` | View | View | No | Yes | Scoped | No | View |
| `mer.sample.manage` | Yes | Yes | No | Yes | Scoped | View | View |
| `mer.sample.review` | View | View | No | Scoped | Yes | No | View |
| `mer.sample.approve.record` | Yes | Yes | No | Scoped | Scoped | No | View |
| `mer.handoff.create` | Scoped | Yes | No | View | View | View | No |
| `mer.override` | No | No | No | No | No | Scoped | Threshold |

`Scoped` under DEC-026 means atomic permission ∩ active organization scope ∩ active buyer assignment. A buyer-scoped role with no active assignment has no buyer-linked record access. `Yes`, `View` or `Threshold` does not silently mean all buyers; explicit all-authorized-buyers oversight must be separately grantable and organization-bounded.

Sensitive costing components, margin, buyer target price, and management approval must be masked unless atomic permission, organization scope, buyer assignment and sensitive-field authority all allow access. Buyer-portfolio grant/revoke/expiry follows applicable DEC-024 classification, reason and audit controls. Exact assignment-management permission codes remain an atomic RP/module specification decision.
