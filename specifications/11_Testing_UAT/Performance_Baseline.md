# Performance Acceptance Baseline

Status: OWNER-APPROVED CONTROLLED BASELINE — specialist conformance and executable evidence pending  
Version: 1.0.0  
Decision reference: DEC-027 / Option A — Staged Balanced Enterprise Baseline  
Effective date: 2026-07-27

## 1. Purpose and authority

This document is the measurable Foundation/Core performance-acceptance authority. It replaces an unqualified generic three-second statement with an approved dataset, traffic profile, reference environment, percentiles, duration and evidence method.

This is not production sizing, capacity procurement, HA, availability, RTO or RPO approval. Those values remain under OPEN-POL-008. It does not authorize application code, infrastructure, seed data, performance scripts or execution.

## 2. Approved staged boundary

The profile below is the Foundation/Core baseline. Every later high-volume module adds an approved workload profile for its own dominant dimensions—such as orders/styles/SKUs, material movements, barcode scans, production transactions, planning horizons, report ranges and attachment volume—without silently weakening this Core baseline.

## 3. Reference workload and dataset

| Dimension | Approved baseline |
|---|---:|
| Tenant/business group | 1 |
| Companies | 5 |
| Factories | 10 |
| Units/departments | 250 |
| Named users | 5,000 |
| Concurrent authenticated sessions | 500 |
| Simultaneously active virtual users | 150 steady; 300 peak |
| API traffic | 75 requests/second steady; 150 requests/second peak |
| Request mix | 70% read; 25% write; 5% authentication/administration |
| Active roles | 100 |
| Atomic assignment/profile combinations | 1,000 |
| User organization assignments | 50,000 |
| Hot searchable audit events | 10,000,000 |
| Normal list page | 50 rows from at least 100,000 eligible records |
| Audit/report query | 30-day range over at least 1,000,000 candidate events |
| Export test | 100,000 authorized rows |
| Steady-load duration | 30 minutes |
| Peak-load duration | 10 minutes |
| Soak duration | 2 hours at steady load |

Dataset generation records seed/version, distribution, tenant/organization ownership, active/inactive ratios, assignment cardinality and audit time distribution. Authorization-negative traffic is measured separately and cannot be used to make successful-operation latency appear lower.

## 4. Reference performance environment

| Component | Fixed reference profile |
|---|---|
| Application and worker VM | 8 vCPU; 16 GB RAM |
| PostgreSQL | Dedicated 8 vCPU; 32 GB RAM; SSD-backed storage |
| Redis | Dedicated 2 vCPU; 4 GB RAM |
| Load generator | Separate host; its resource saturation invalidates the run |
| Application mode | Production-optimized build; debug/profiler disabled |

Every run records OS/container, application/runtime/database/Redis versions, image digests, resource limits, database parameters, dataset version, cache warm/cold state, network placement and load-tool version/configuration. Unrecorded or materially different resources cannot claim conformance to this baseline.

## 5. Approved latency thresholds

Latency is measured end-to-end at the load generator for completed requests. Server timings are diagnostic evidence, not a substitute.

| Operation class | P50 | P95 | P99 |
|---|---:|---:|---:|
| Simple detail/reference read | <= 300 ms | <= 750 ms | <= 1.5 s |
| Normal paginated list/search | <= 600 ms | <= 1.5 s | <= 3 s |
| Normal create/update/status command | <= 500 ms | <= 1.5 s | <= 3 s |
| Login/context switch | <= 750 ms | <= 2 s | <= 3 s |
| Complex audit query | <= 1.5 s | <= 3 s | <= 5 s |
| Core UI interactive-ready | <= 1.5 s | <= 3 s | <= 5 s |

`Core UI interactive-ready` means navigation start until critical authorized content and the primary action are usable in the approved browser/network profile; file downloads and queued exports are measured separately.

## 6. Additional acceptance gates

- Unexpected HTTP/server error rate is below 0.5%. Expected, intentionally generated authorization/validation responses are reported separately and never counted as successful throughput.
- Unexpected timeout rate is 0%.
- Cross-tenant, organization, permission or other approved data-scope exposure is 0 under every workload level.
- A 100,000-row authorized export starts processing within 30 seconds and completes within 5 minutes.
- After the two-hour steady soak, sustained latency degradation is at most 20%, with no connection, worker, memory or other resource leak.
- After peak traffic returns to steady load, steady-state P95 is restored within 5 minutes.
- The approved profile is executed three times. The median run must pass every performance threshold, and every run must pass all correctness, authorization and isolation gates.

## 7. Execution and evidence protocol

1. Validate environment, versions, resources, dataset cardinality and data distribution before load.
2. Warm up without including warm-up samples in acceptance percentiles; preserve a separately reported cold-start measurement.
3. Execute steady, peak, recovery and soak profiles with the approved request mix and think-time model.
4. Record request counts, throughput, P50/P95/P99/max, errors/timeouts, queue lag, CPU, memory, disk, DB connections/locks, Redis and application-worker metrics.
5. Correlate failed/slow samples through non-secret correlation IDs and retain sanitized evidence.
6. Report every threshold independently; averaging percentiles or hiding a failing operation class in a global aggregate is prohibited.
7. A failed correctness, authorization or isolation check fails the run regardless of latency.

## 8. Module extension and rebaseline rules

- Merchandising adds buyer/style/costing/sample/report cardinality before its performance gate.
- Order/TNA adds order lines/SKUs/milestones, amendment concurrency and work-queue ranges.
- Inventory/production adds material movements, barcode scans and production transactions per minute.
- Planning adds date horizon, line/factory cardinality and concurrent planner scenarios.
- Reporting adds approved date range, candidate rows, export size and concurrent analytical workload.
- A module profile may define stricter or operation-specific thresholds. Weakening this baseline requires a superseding approved decision with evidence.
- Material topology, data-volume or traffic growth outside the approved envelope triggers rebaseline and capacity review before production commitment.

## 9. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-27 | Recorded DEC-027 Option A staged balanced enterprise workload and performance thresholds | OWNER-APPROVED; SPECIALIST CONFORMANCE PENDING |
