# Planning and IE Acceptance Criteria and Tests

Status: DRAFT

| AC ID | Acceptance criterion | Test ID |
|---|---|---|
| PLN-AC-001 | Planning rejects an unconfirmed or superseded order version. | PLN-TC-001 |
| PLN-AC-002 | Time-study/SMV calculation reproduces stored inputs, formula, precision, and approval. | PLN-TC-002 |
| PLN-AC-003 | Approved SMV/bulletin cannot be edited; revision retains prior usage/history. | PLN-TC-003 |
| PLN-AC-004 | Capacity calculation excludes breaks/downtime and includes only approved overtime. | PLN-TC-004 |
| PLN-AC-005 | Overlapping exclusive line bookings are blocked. | PLN-TC-005 |
| PLN-AC-006 | Planned quantities cannot exceed allocatable order balance without approved exception. | PLN-TC-006 |
| PLN-AC-007 | Overload exception records amount, period, reason, authority, and recovery. | PLN-TC-007 |
| PLN-AC-008 | Plan line/SKU totals reconcile to approved allocation and target quantities. | PLN-TC-008 |
| PLN-AC-009 | Published plan is immutable and revision shows correct resource/date/quantity deltas. | PLN-TC-009 |
| PLN-AC-010 | Order amendment/hold creates visible planning-impact task. | PLN-TC-010 |
| PLN-AC-011 | Plan-vs-actual never permits Planning to mutate Production source data. | PLN-TC-011 |
| PLN-AC-012 | Recovery action closure requires evidence and realized-impact review. | PLN-TC-012 |
| PLN-AC-013 | Published plan events are idempotent, retryable, and reconcilable. | PLN-TC-013 |
| PLN-AC-014 | Unauthorized users cannot plan another factory or approve beyond threshold. | PLN-TC-014 |
| PLN-AC-015 | Capacity/plan reports reconcile to approved versions and source snapshots. | PLN-TC-015 |

Tests include zero/negative minutes, overnight shifts, holidays, overtime, style changeover, partial order allocation, stale snapshots, rounding, and concurrent planners.
