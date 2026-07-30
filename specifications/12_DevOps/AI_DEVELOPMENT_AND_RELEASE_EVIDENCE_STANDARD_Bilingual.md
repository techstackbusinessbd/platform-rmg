# AI Development and Release Evidence Standard / AI উন্নয়ন ও রিলিজ প্রমাণ মান

Status: CONTROLLED PROCEDURAL STANDARD — PRODUCTION EXECUTION NOT AUTHORIZED  
Version: 1.0.0

For every task/release, retain: task/approval/spec references, branch/commit, author/reviewer identities, changed-file manifest, dependency/lock changes, commands and environment versions, lint/type/build/test results, coverage, API/schema parity, migration up/down rehearsal where approved, security/secret/license/vulnerability results, container/image digest/SBOM, configuration delta, deployment/health/smoke evidence, observability checks, rollback rehearsal, deviations/residual risks and acceptance verdict.

Evidence must distinguish `PLANNED`, `EXECUTED`, `PASS`, `FAIL`, `NOT EXECUTED` and `ACCEPTED RISK`. Generated summaries do not replace raw logs/artifacts. Production promotion requires approved FPA-004/005/015, protected source controls, immutable artifact identity and explicit production authority.
