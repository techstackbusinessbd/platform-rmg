# Planning and IE Role and Permission Matrix

Status: DRAFT

| Permission | Planner | Planning Manager | IE Executive | IE Manager | Production Manager | Factory Manager | Line Supervisor |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| `pln.capacity.view` | Yes | Yes | Yes | Yes | Yes | Yes | Scoped |
| `pln.calendar.manage` | Scoped | Yes | View | View | View | Approve | No |
| `pln.plan.manage` | Yes | Yes | View | View | Scoped | View | No |
| `pln.plan.approve` | No | Threshold | No | No | Scoped | Yes | No |
| `pln.overload.approve` | No | Threshold | No | No | No | Yes | No |
| `pln.target.manage` | Yes | Yes | View | View | Scoped | View | Scoped |
| `ie.study.manage` | No | View | Yes | Yes | View | View | Input |
| `ie.smv.manage` | No | View | Yes | Yes | View | View | No |
| `ie.smv.approve` | No | No | No | Yes | Scoped | Threshold | No |
| `ie.bulletin.manage` | View | View | Yes | Yes | Input | View | No |
| `ie.balance.manage` | View | View | Yes | Yes | Input | View | Scoped |
| `pln.recovery.manage` | Scoped | Yes | Input | Input | Yes | Approve | Input |

Approval thresholds and scope are configuration/authority-matrix data, not hard-coded role logic.
