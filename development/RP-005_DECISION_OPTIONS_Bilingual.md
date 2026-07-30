# RP-005 Decision Options / RP-005 সিদ্ধান্তের বিকল্প

| Field | Value |
|---|---|
| Version | 1.1.0 |
| Date | 2026-07-28 |
| Status | APPROVED — B/A/A/A/A/A/A/A/A/A |
| Scope | Documentation-only executable case and atomic RTM construction decisions |
| Test/application implementation | NOT GRANTED |

No recommended option becomes approved merely by appearing below.

## RP005-DEC-001 — Construction strategy

- Option A: author all cases first, then build RTM. Advantage: case-writing focus. Disadvantage: late orphan/coverage discovery.
- Option B: construct 185-row atomic RTM skeleton first, then author cases in domain slices with final reconciliation. Advantage: early coverage control and reviewable increments. Disadvantage: requires registry discipline. **Recommended.**
- Option C: start only with login/bootstrap critical cases. Advantage: smaller initial set. Disadvantage: cannot close RP-005 Core coverage.

## RP005-DEC-002 — Case ID taxonomy

- Option A: one sequential `CORE-TC-###` namespace with immutable IDs and separate family/layer fields. Advantage: stable and simple; preserves existing convention. Disadvantage: ID alone does not show layer. **Recommended.**
- Option B: layer prefixes such as API/DB/UI/SEC. Advantage: visible classification. Disadvantage: cross-layer cases and future layer changes create identity ambiguity.
- Option C: requirement-derived case IDs. Advantage: obvious link. Disadvantage: many cases per requirement and shared cases become awkward.

## RP005-DEC-003 — Legacy CORE-TC-001..022 treatment

- Option A: preserve each ID/meaning as umbrella evidence topic; add new atomic child cases and explicit mappings. Advantage: no identity break and full atomization. Disadvantage: retains an umbrella layer. **Recommended.**
- Option B: retire all 22 and replace them. Advantage: clean taxonomy. Disadvantage: breaks historical references.
- Option C: expand the meaning of existing IDs. Advantage: fewer IDs. Disadvantage: violates stable-ID governance.

## RP005-DEC-004 — Case specification representation

- Option A: controlled Markdown records plus machine-validated registry/matrices. Advantage: human-executable, reviewable and tool-neutral without test code. Disadvantage: later automation needs translation. **Recommended.**
- Option B: Gherkin feature files. Advantage: automation-adjacent. Disadvantage: executable artifact/tooling ambiguity and poor DB/performance evidence fit.
- Option C: spreadsheet-only catalogue. Advantage: convenient filtering. Disadvantage: diff/review and long-form step quality are weaker.

## RP005-DEC-005 — Variant granularity

- Option A: distinct stable case ID for every materially different expected outcome; data-only equivalents may use bounded examples. Advantage: calculable positive/negative/security coverage. Disadvantage: larger inventory. **Recommended.**
- Option B: one parameterized case per operation. Advantage: compact. Disadvantage: hides denial and rollback assertions.
- Option C: one case per requirement only. Advantage: exact 185 count. Disadvantage: shared operations and multiple risk variants are under-specified.

## RP005-DEC-006 — Atomic RTM model

- Option A: exactly one primary row per atomic BR/FR/NFR plus normalized child mappings for many-to-many references. Advantage: 185-row calculable coverage without wide-cell ambiguity. Disadvantage: multiple controlled files/views. **Recommended.**
- Option B: one very wide row with comma-separated references. Advantage: single table. Disadvantage: validation and review become fragile.
- Option C: operation-first RTM. Advantage: API-centric. Disadvantage: non-API and NFR authority becomes secondary/orphan-prone.

## RP005-DEC-007 — Evidence and execution-state lifecycle

- Option A: `PLANNED → REVIEWED → READY → EXECUTED-PASS/FAIL/BLOCKED`, with immutable execution-run evidence references; documentation starts at `PLANNED/NOT EXECUTED`. Advantage: honest, auditable separation of design and runtime proof. Disadvantage: more governance fields. **Recommended.**
- Option B: PASS/FAIL only. Advantage: simple. Disadvantage: cannot represent unexecuted or blocked evidence safely.
- Option C: free-text status. Advantage: flexible. Disadvantage: non-calculable.

## RP005-DEC-008 — Test data and environment contract

- Option A: symbolic deterministic fixture catalogue with tenant/actor/resource aliases, boundary values and isolation/cleanup rules; real PII/secrets prohibited. Advantage: reproducible and documentation-only safe. Disadvantage: later mapping to factories/fixtures required. **Recommended.**
- Option B: example production-like records embedded in cases. Advantage: readable realism. Disadvantage: privacy, drift and repeatability risk.
- Option C: leave data to implementers. Advantage: shorter documents. Disadvantage: cases are not independently executable.

## RP005-DEC-009 — Performance/NFR evidence model

- Option A: separate governed performance scenario catalogue tied to DEC-027, with fixed dataset/workload, warm-up, steady/peak/soak/export/recovery, three-run median and mandatory security-correctness gates. Advantage: reproducible and complete. Disadvantage: detailed planning effort. **Recommended.**
- Option B: attach latency assertions to functional cases. Advantage: fewer documents. Disadvantage: cannot govern load/soak/recovery evidence.
- Option C: defer all performance design to implementation. Advantage: immediate speed. Disadvantage: NFR traceability remains incomplete.

## RP005-DEC-010 — Completion recommendation and authority boundary

- Option A: RP-005 documentation can be recommended PASS-WITH-RISK when 185/185 requirements and 110/110 operations are mapped, all applicable case families are specified, validation is clean and only runtime execution remains; Project Owner acceptance permits RP-006 planning only. Advantage: honest separation of design from execution. Disadvantage: implementation remains gated. **Recommended.**
- Option B: require runtime execution before RP-005 documentation can close. Advantage: stronger evidence. Disadvantage: impossible under current no-execution authority and wrong dependency order.
- Option C: treat case-count completion as sufficient. Advantage: simple. Disadvantage: ignores quality, traceability and security coverage.

## Recommended approval statement

```text
RP005-DEC-001 Option B approved.
RP005-DEC-002 Option A approved.
RP005-DEC-003 Option A approved.
RP005-DEC-004 Option A approved.
RP005-DEC-005 Option A approved.
RP005-DEC-006 Option A approved.
RP005-DEC-007 Option A approved.
RP005-DEC-008 Option A approved.
RP005-DEC-009 Option A approved.
RP005-DEC-010 Option A approved.

Approved scope:
Documentation-only RP-005 atomic RTM skeleton, legacy-case disposition,
executable written case specifications, companion matrices and validation evidence.

Executable test/code authority:
NOT GRANTED.

Application, SQL, migration, seed and infrastructure authority:
NOT GRANTED.
```

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-28 | Published ten A/B/C decisions and recommended documentation-only RP-005 construction baseline | PROJECT OWNER SELECTION REQUIRED |
| 1.1.0 | 2026-07-28 | Recorded Project Owner approval of DEC-001 B and DEC-002..010 A with documentation-only construction authority | APPROVED; TEST EXECUTION/IMPLEMENTATION NOT GRANTED |
