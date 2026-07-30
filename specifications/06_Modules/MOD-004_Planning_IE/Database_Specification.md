# Planning and IE Database Specification

Status: DRAFT

All tables follow [Database Standards](../../03_Database/Database_Standards.md).

```mermaid
erDiagram
    STYLES ||--o{ SMV_VERSIONS : has
    SMV_VERSIONS ||--o{ OPERATION_BULLETIN_VERSIONS : supports
    OPERATION_BULLETIN_VERSIONS ||--o{ BULLETIN_OPERATIONS : contains
    CAPACITY_CALENDARS ||--o{ CAPACITY_PERIODS : contains
    SALES_ORDER_VERSIONS ||--o{ PLAN_VERSIONS : planned
    PLAN_VERSIONS ||--o{ PLAN_ALLOCATIONS : contains
    PLAN_ALLOCATIONS ||--o{ LINE_BOOKINGS : books
    PLAN_VERSIONS ||--o{ PRODUCTION_TARGETS : targets
    PLAN_VERSIONS ||--o{ RECOVERY_PLANS : recovers
    OPERATION_BULLETIN_VERSIONS ||--o{ LINE_BALANCE_VERSIONS : balances
```

## Table catalogue

- `operations`, `machine_types`, `work_aids`, `skill_requirements` — `PLN-DB-001`
- `method_studies`, `time_studies`, `time_study_cycles` — `PLN-DB-002`
- `smv_versions`, `smv_operation_values`, `smv_approvals` — `PLN-DB-003`
- `operation_bulletin_versions`, `bulletin_operations` — `PLN-DB-004`
- `capacity_calendars`, `capacity_periods`, `calendar_exceptions` — `PLN-DB-005`
- `capacity_assumption_versions`, `capacity_snapshots` — `PLN-DB-006`
- `plan_headers`, `plan_versions`, `plan_allocations` — `PLN-DB-007`
- `line_bookings`, `changeover_plans`, `resource_requirements` — `PLN-DB-008`
- `production_targets`, `target_lines` — `PLN-DB-009`
- `plan_approvals`, `plan_exceptions`, `planning_impact_tasks` — `PLN-DB-010`
- `line_balance_versions`, `line_balance_workstations` — `PLN-DB-011`
- `plan_actual_snapshots`, `planning_risks`, `recovery_plans`, `recovery_actions` — `PLN-DB-012`

## Integrity

- Time values store unit and normalized minutes.
- Capacity/plan lines store formula version and referenced calendar, SMV, order, material, machine, and skill snapshot versions.
- Date ranges and line bookings use overlap validation.
- Allocation/target quantities use fixed precision and reconcile transactionally.
- Approved versions are append-only; effective supersession retains prior plan history.
- Actual snapshots identify source module/event and reconciliation timestamp.
