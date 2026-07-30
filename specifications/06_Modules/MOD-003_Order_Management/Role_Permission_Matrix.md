# Order Role and Permission Matrix

Status: DRAFT

| Permission | Merchandiser | Senior Merchandiser | Planning | Commercial | Production Manager | Management | Auditor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| `ord.order.view` | Yes | Yes | Yes | Yes | Yes | Yes | Yes |
| `ord.order.manage` | Scoped | Yes | View | View | View | No | No |
| `ord.order.verify` | Scoped | Yes | Scoped | Scoped | View | No | No |
| `ord.order.approve` | No | Threshold | No | Scoped | No | Yes | No |
| `ord.amendment.manage` | Scoped | Yes | Impact input | Impact input | Impact input | No | No |
| `ord.amendment.approve` | No | Threshold | No | Scoped | No | Yes | No |
| `ord.order.hold` | No | Scoped | No | Scoped | Scoped | Yes | No |
| `ord.order.cancel` | No | No | No | Threshold | No | Yes | No |
| `ord.tna.manage` | Scoped | Yes | Yes | Scoped | Scoped | No | No |
| `ord.tna.waive` | No | Threshold | Threshold | Threshold | Threshold | Yes | No |
| `ord.value.view` | Scoped | Yes | Limited | Yes | Limited | Yes | Scoped |
| `ord.audit.view` | Scoped | Scoped | Scoped | Scoped | Scoped | Yes | Yes |

Threshold and scope values must come from an approved authority matrix, not hard-coded role names.
