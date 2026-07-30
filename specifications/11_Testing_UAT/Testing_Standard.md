# Testing and Traceability Standard

Status: CONTROLLED DRAFT — DEC-027 performance acceptance baseline linked; executable test cases/tooling and QA approval pending

## Test levels

- Unit tests for rules and calculations
- Feature/API tests for authorization, validation, workflows, and persistence
- Contract tests for integrations
- Component/UI tests for states and validation
- End-to-end tests for critical business journeys
- Security and performance tests before production release
- Business-owned UAT scenarios

## Test-case format

Each test has ID, linked requirement, priority, preconditions, data, steps, expected result, actual result, environment, evidence, status, tester, and date.

## Traceability rule

Every approved functional requirement must link to at least one acceptance criterion and test case. Every API, DB object, and UI screen must link back to a requirement.

## Release gate

- No open critical security defects
- No open severity-1 functional defects
- Approved requirements have passing evidence
- Migration and rollback are tested
- Backup restore is verified for production release
- Performance targets are met against the approved [DEC-027 Performance Baseline](Performance_Baseline.md) and every applicable module workload extension
- UAT sign-off is recorded

## Performance evidence rule

Performance evidence records the exact environment, dataset, traffic mix, load-tool configuration, request counts, throughput, operation-class P50/P95/P99, errors/timeouts, export timing, soak degradation, peak recovery and correctness/security results. Global averages or a pass from a materially different environment cannot satisfy DEC-027.
