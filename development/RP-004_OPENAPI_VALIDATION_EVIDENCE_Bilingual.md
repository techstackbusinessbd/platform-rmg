# RP-004 OpenAPI Validation Evidence / OpenAPI যাচাই প্রমাণ

| Field | Value |
|---|---|
| Version | 2.0.0 |
| Date/timezone | 2026-07-29, Asia/Dhaka |
| Scope | Documentation-only OpenAPI 3.1.2 source, fragments, bundle, inventory and companion matrices |
| Result | TARGETED ERROR/TEST METADATA REMEDIATION VALIDATION PASS — ACCOUNTABLE CHANGE REVIEW PENDING |
| Application implementation | NOT GRANTED |

## Validated evidence

| Check | Result |
|---|---|
| JSON syntax | PASS — 9/9 OpenAPI JSON files parsed |
| Declared dialect | PASS — source and bundle use OpenAPI 3.1.2 |
| Included operations | PASS — 110 |
| Unique `operationId` | PASS — 110/110 |
| Unique method/path pair | PASS — 110/110 |
| Modular Path Item references | PASS — 107/107 distinct paths resolved |
| External component references | PASS — all target files/fragments resolved |
| Source/bundle operation parity | PASS — operation ID, method and path sets equal |
| Slice 8 reconciliation | PASS — CORE-API-111 is explicit POST revoke; CORE-API-117 and CORE-API-145 excluded and tombstoned |
| Path parameters | PASS — every template parameter has a required path declaration |
| Frozen inventory | PASS — 110 included operations; retired IDs are not reused |
| Atomic functional disposition | PASS — literal CORE-FR-101..231 coverage 131/131 across included operations and explicit non-API dispositions |
| Non-empty operation error catalogue | PASS — 110/110; empty 0 |
| Exact error HTTP status map | PASS — 110/110; every mapped status exists in operation responses |
| Exact RP-005 test contract | PASS — 110/110 path/query/header/body/success/state/audit/cleanup metadata |
| Distinct exact operation cases | PASS — 821 (`110 success + 711 error/security/state`) |
| Source/bundle targeted metadata parity | PASS — differences 0 |

## Documentation findings carried forward

| Finding | Severity | Treatment/status |
|---|---|---|
| RP004-REV-F-001 — shared permissive request contract | Medium | CLOSED — 83/83 mutations now have operation-specific closed schemas; generic Command removed |
| RP004-REV-F-002 — missing exact behavior metadata | Medium | CLOSED — 110/110 success/rate/idempotency/audit contracts present |
| RP004-REV-F-003 — executable acceptance and contract-test mapping | Medium | DOCUMENTATION REMEDIATED — RP-005 exact catalogues; runtime execution remains downstream |
| RP004-REV-F-004 — 88/110 empty `x-error-catalog` values prevented deterministic error cases | Medium | REMEDIATED — 0 empty; exact status maps and stable operation/error case IDs added; accountable re-review pending |

No formal human sign-off is claimed by this evidence. Structural validation does not grant application, SQL, migration, seed, test or infrastructure authority.

## Read-only rerun scope

Validation parsed the JSON package, resolved source Path Item/component references, compared source and bundle operation triples, checked counts/uniqueness/tombstones and verified path-parameter declarations. It made no database, runtime or deployment connection.

## Remediation candidate hashes

| Artifact | SHA-256 |
|---|---|
| Modular source wrapper | `4322B06F415A98CFCACFCE87EF899CDAC243CC016C1528048F6F631C1B83E00C` |
| Deterministic bundle | `7C23F6A268E00889BAFACC7C0AB978C1F654FCC5DFEF4FC4F5370396DC86FD55` |
| `access.json` | `CB5CEE8E0140FB1854418B1278F3B6C9650FE71008550EA918346257EF1FA781` |
| `audit.json` | `1D6E374E0E5A4F4A3399F103A228CAF48A7593B6FD123EE87AF09F72F1F221DE` |
| `authentication.json` | `3EF11CBE451DFF3628300E382237A5657BC8832D02FDBF74E4DEE9A055AE5CA5` |
| `organization.json` | `CAF38B98D469B3D5FFB556298A6A6EBD3E21C2BF0A28DBA08EA0FB8EE5593744` |
| `provisioning.json` | `29D5C172C24B5734B2A1D32A360DCC18E69408800DF8925B7AB69ECB381E42BC` |
| `settings.json` | `E025E630EB3A39DA22B7A8718D02B22B1237D714716116F17C3F366653D7236D` |

The earlier accountable review remains historical evidence for the unchanged operation/request/response boundary. The new metadata candidate requires explicit accountable change review before it becomes a reviewed frozen baseline.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.1.0 | 2026-07-28 | Validated original 110-operation package | CONDITIONAL REVIEW BASELINE |
| 2.0.0 | 2026-07-29 | Validated error/status/test metadata remediation | TECHNICAL PASS; CHANGE REVIEW PENDING |
