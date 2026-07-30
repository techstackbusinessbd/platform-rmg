# MOD-005 Production Performance and Retention Baseline

Status: OWNER-APPROVED DOCUMENTATION BASELINE — TEST/DATA/INFRASTRUCTURE EXECUTION NOT AUTHORIZED  
Version: 1.0.0  
Decision: PROD-ISSUE-012 Option A; additive to DEC-027  
Approval date: 2026-07-29

## Staged workload

| Dimension | P1 initial validation | P2 enterprise acceptance |
|---|---:|---:|
| Active factories | 2 | 10 |
| Active production lines | 40 | 200 |
| Concurrent scanners/mobile users | 250 | 1,000 steady / 2,000 peak |
| Active production orders | 500 | 2,500 |
| Fabric rolls | 500,000 | 5,000,000 |
| Lays | 100,000 | 2,000,000 |
| Bundles | 1,000,000 | 20,000,000 |
| Production/genealogy events | 25,000,000 | 500,000,000 |
| Cartons | 250,000 | 5,000,000 |
| Scan/movement writes | 50/sec steady; 150/sec peak | 200/sec steady; 600/sec peak |
| Production reads | 50/sec steady; 100/sec peak | 150/sec steady; 300/sec peak |

P3 resilience stress is 1,200 scan/movement requests/second for 10 minutes with 10% duplicate/replay mutation traffic and separately measured authorization/scope-negative traffic. Quantity duplication/loss and cross-scope exposure tolerance is zero.

## Operation acceptance

| Operation | P95 | P99 |
|---|---:|---:|
| Online scan accept/reject | ≤750 ms | ≤1.5 s |
| Quantity/state mutation | ≤1.5 s | ≤3 s |
| Bundle/carton detail | ≤1.5 s | ≤3 s |
| Single-object genealogy lookup | ≤2 s | ≤5 s |
| Line/WIP dashboard | ≤3 s | ≤5 s |
| Exception/reconciliation query | ≤3 s | ≤5 s |

Unexpected server errors remain below 0.5%, unexpected timeouts are zero, and correctness/security pass every run. Steady/peak/soak durations are 30 minutes/10 minutes/2 hours. Three runs are required; median performance passes while every run passes correctness, authorization, isolation and conservation.

## Retention

| Data class | Hot/searchable | Governed archive |
|---|---:|---:|
| Production/genealogy/movement | 2 years | At least 7 years |
| Lay/bundle/rework/carton lineage | 2 years | At least 7 years |
| Order close/reconciliation evidence | Active plus 2 years | At least 7 years |
| Scanner/device diagnostics | 90 days | Extended only for approved incident/legal hold |
| Raw machine/IoT telemetry | 90 days | Approved analytical/legal requirement |
| Aggregated production KPI | 2 years | 7 years |
| Security/audit events | DEC-023 | DEC-023/legal hold |
| Buyer/statutory records | Applicable approved rule | Longest applicable buyer/legal rule |

Archive is encrypted and integrity-manifested; legal hold/incident blocks purge; restore/reconciliation is tested; reports expose source/as-of. Expiry cannot silently break confirmed genealogy.

No dataset generation, production-data use, load execution, sizing/procurement, archive/purge, migration, seed or production execution is authorized.
