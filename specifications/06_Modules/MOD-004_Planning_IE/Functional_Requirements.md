# Planning and IE Business and Functional Requirements

Status: DRAFT

## Business requirements

| ID | Requirement |
|---|---|
| PLN-BR-001 | Confirmed orders must be planned against traceable factory, line, machine, manpower, calendar, and approved SMV capacity. |
| PLN-BR-002 | Capacity conflicts, overloads, changes, and recovery decisions must be visible and authorized. |
| PLN-BR-003 | SMV, operation bulletin, and line-balance revisions must preserve approved history and usage. |
| PLN-BR-004 | Plan-versus-actual and delivery-risk information must reconcile to authoritative order and production data. |

## IE standards

| ID | Functional requirement |
|---|---|
| PLN-FR-001 | IE users can maintain operations, machine types, work aids, skill requirements, and standard method references. |
| PLN-FR-002 | Users can record method/motion-study observations, analyst, date, conditions, evidence, and recommendations. |
| PLN-FR-003 | Users can record time-study cycles, observed time, rating, allowances, calculated standard time, and exclusions. |
| PLN-FR-004 | Users can create versioned style/operation SMV records and submit them for approval. |
| PLN-FR-005 | The system calculates garment SMV from approved operation values and records formula/version. |
| PLN-FR-006 | Users can create versioned operation bulletins with sequence, operation, machine type, attachment, SMV, manpower, and quality checkpoint. |
| PLN-FR-007 | Approved SMV/operation-bulletin versions are immutable and can be superseded only by approved revision. |
| PLN-FR-008 | Users can maintain operator-skill demand references and consume authorized skill availability snapshots from HR. |

## Capacity

| ID | Functional requirement |
|---|---|
| PLN-FR-009 | Users can maintain production calendars by factory, unit, floor, line, shift, work center, and effective period. |
| PLN-FR-010 | Calendars support working time, breaks, holidays, planned downtime, overtime, and approved exceptions. |
| PLN-FR-011 | The system calculates available minutes/capacity using calendar, manpower, efficiency, and approved SMV assumptions. |
| PLN-FR-012 | Users can view capacity by day/week/month and factory/line/work-center/machine type. |
| PLN-FR-013 | The system imports machine availability and planned-maintenance constraints from authoritative sources. |
| PLN-FR-014 | Capacity assumptions are versioned and every plan records the version used. |

## Order allocation and scheduling

| ID | Functional requirement |
|---|---|
| PLN-FR-015 | Users can create a plan only for a confirmed current order version. |
| PLN-FR-016 | Users can allocate order/style/SKU quantities to factory, unit, floor, line/work center, and planned dates. |
| PLN-FR-017 | The system checks delivery priority, capacity, line conflicts, machine/skill demand, and material-readiness constraints. |
| PLN-FR-018 | Users can reserve/book lines and define sequence, style changeover, setup duration, and predecessor/successor. |
| PLN-FR-019 | Users can create weekly, daily, and shift targets from approved allocations. |
| PLN-FR-020 | Planned quantities reconcile to allocatable order quantities after approved cancellation/hold/fulfilment adjustments. |
| PLN-FR-021 | Capacity overload or line conflict is blocked unless an authorized exception records justification and recovery. |

## Approval, revision, and monitoring

| ID | Functional requirement |
|---|---|
| PLN-FR-022 | Users can submit, return, reject, approve, publish, and supersede plan versions. |
| PLN-FR-023 | Plan revision clones the approved plan, records reason, and highlights date/line/quantity/resource deltas. |
| PLN-FR-024 | Order amendments and holds create planning-impact tasks and prevent silent stale planning. |
| PLN-FR-025 | Users can compare plan versus actual input/output/WIP supplied by Production. |
| PLN-FR-026 | The system identifies missed targets, overload, idle capacity, bottlenecks, and delivery risk using approved thresholds. |
| PLN-FR-027 | Users can create recovery plans with actions, owners, dates, expected quantity/time recovery, and status. |
| PLN-FR-028 | Users can create and compare line-balance versions using operation workload, workstation/operator allocation, and takt/cycle assumptions. |
| PLN-FR-029 | Users can search/filter plans by order, buyer, style, factory, line, date, version, status, risk, and owner. |
| PLN-FR-030 | The system provides capacity, allocation, line-loading, utilization, SMV, balance, plan-vs-actual, and recovery reports. |

## Non-functional requirements

| ID | Requirement |
|---|---|
| PLN-NFR-001 | Capacity/efficiency calculations are deterministic, versioned, and reproducible from stored inputs. |
| PLN-NFR-002 | Approved plan, SMV, bulletin, and balance versions are immutable. |
| PLN-NFR-003 | Planning calculations use fixed precision and explicit time/unit conversions. |
| PLN-NFR-004 | Planning ordinary operations must not weaken DEC-027 Core thresholds; board acceptance requires an approved additive horizon/line/factory/concurrent-planner profile and operation-specific percentile targets. |
| PLN-NFR-005 | Cross-module snapshots/events are timestamped, versioned, idempotent, and reconcilable. |
