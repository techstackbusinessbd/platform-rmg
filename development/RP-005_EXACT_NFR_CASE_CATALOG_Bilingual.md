# RP-005 Exact NFR and Performance Case Catalogue / নির্দিষ্ট NFR ও Performance Case Catalogue

| Field | Value |
|---|---|
| Document ID | RP005-D12 |
| Version | 1.0.0 |
| Status | DOCUMENTATION REMEDIATION COMPLETE — NOT EXECUTED |
| Authority | DEC-027; Performance Baseline 1.0.0; RP005-REV-F-007 |

## 1. Fixed dataset and environment

All cases use one tenant, 5 companies, 10 factories, 250 units/departments, 5,000 users, 500 authenticated sessions, 100 roles, 1,000 assignment/profile combinations, 50,000 user-organization assignments, 10,000,000 hot audit events, list queries over at least 100,000 eligible rows, audit queries over 1,000,000 candidate events and one 100,000-row export. Environment: application/worker 8-vCPU/16-GB; PostgreSQL dedicated 8-vCPU/32-GB SSD; Redis dedicated 2-vCPU/4-GB; separate unsaturated load-generator host; production-optimized build.

## 2. Exact cases

| Case ID | Profile and exact execution | Required assertion | Evidence |
|---|---|---|---|
| `CORE-NFRTC-001` | 30 min; 150 VU; 75 rps; 70% read/25% write/5% auth-admin | detail P50/P95/P99 <=300/750/1500 ms; list <=600/1500/3000; command <=500/1500/3000; login/context <=750/2000/3000; audit <=1500/3000/5000; unexpected errors <0.5%; timeout 0%; exposure 0 | per-class request count, throughput, percentiles, errors, timeouts, resource metrics |
| `CORE-NFRTC-002` | 10 min; 300 VU; 150 rps; same mix | all latency/error/timeout/isolation gates remain satisfied | same metrics plus saturation evidence |
| `CORE-NFRTC-003` | return immediately from peak to 150 VU/75 rps | steady-state P95 restored within 5 minutes | one-minute P95 series and queue/DB recovery |
| `CORE-NFRTC-004` | 2 hours; 150 VU; 75 rps; same mix | sustained latency degradation <=20%; no connection, worker or memory leak | first/last 15-minute percentiles and resource trend |
| `CORE-NFRTC-005` | authorized 100,000-row export over approved dataset | processing starts <=30 sec and completes <=5 min; exact authorized row count; no extra-tenant row | queue timestamps, artifact hash/count, authorization evidence |
| `CORE-NFRTC-006` | 30-day audit query over >=1,000,000 candidates | P50/P95/P99 <=1.5/3/5 sec; scoped correct result | query filter, candidate/result count, plan/latency evidence |
| `CORE-NFRTC-007` | each workload injects separately counted wrong-tenant, permission-denied and invalid traffic | exposure 0; denied traffic excluded from successful latency/throughput | response-code distribution and cross-tenant invariant |
| `CORE-NFRTC-008` | run CORE-NFRTC-001..007 three times with identical dataset/profile | median run passes every performance threshold; every run passes correctness/auth/isolation | three immutable run IDs and calculation sheet |
| `CORE-NFRTC-009` | cold start recorded, then excluded warm-up, then warm run | warm-up samples excluded; cold result separately reported | sample boundaries and cache state |
| `CORE-NFRTC-010` | load generator observation during every run | generator CPU/memory/network not saturated; otherwise run invalid | generator telemetry |

## 3. Exact calculation rules

- `error_rate = unexpected_error_responses / all_non-intentional_requests * 100`; must be `<0.5`.
- `timeout_rate = unexpected_timeouts / all_non-intentional_requests * 100`; must be `0`.
- `degradation = (final_15m_P95 - initial_15m_P95) / initial_15m_P95 * 100`; must be `<=20` for every operation class.
- Recovery passes when each steady-class P95 first returns to its approved threshold and stays there for three consecutive one-minute windows within five minutes.
- Three-run acceptance selects the median value per metric; all three runs must independently have zero isolation/correctness failures.

## 4. Evidence boundary

No runtime result is claimed. Exact image digests, OS/runtime/database/Redis versions, resource limits, DB parameters, dataset seed/hash, cache state, network placement and load-tool version/configuration must be populated by the separately authorized execution. Any blank field invalidates conformance rather than defaulting to PASS.

## 5. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-29 | Added exact DEC-027 dataset, workload, thresholds and calculations | DOCUMENTATION COMPLETE; NOT EXECUTED |
