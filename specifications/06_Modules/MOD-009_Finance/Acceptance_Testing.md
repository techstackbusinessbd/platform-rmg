# Document ID: FIN-TC-001 — Finance Acceptance Tests

## RMG Woven Garments ERP & Production Traceability System

Status: EXACT SCENARIO CATALOGUE — FIXTURES/OPENAPI/STATUTORY PROFILES TO BE LOCKED | Version: 1.0.0

| ID | Scenario | Expected result |
|---|---|---|
| FIN-TC-001 | create book/period/CoA versions | effective constraints and audit pass |
| FIN-TC-002 | cross-tenant/legal-entity read | denied without disclosure |
| FIN-TC-003 | submit balanced journal | submitted with captured policy/rate versions |
| FIN-TC-004 | submit unbalanced journal | atomic validation failure |
| FIN-TC-005 | preparer self-approval | forbidden; state unchanged |
| FIN-TC-006 | post approved journal | immutable ledger effect once |
| FIN-TC-007 | edit/delete posted journal | denied |
| FIN-TC-008 | reverse posted journal | linked equal/opposite entry and audit |
| FIN-TC-009 | duplicate source event | original result; no duplicate journal |
| FIN-TC-010 | posting to closed period | denied with stable error |
| FIN-TC-011 | approved reopen then post | scoped action and complete audit |
| FIN-TC-012 | AP invoice and partial settlement | open amount exact |
| FIN-TC-013 | settlement exceeds open amount | denied/approved policy path only |
| FIN-TC-014 | AR receipt allocation | balances/control account reconcile |
| FIN-TC-015 | duplicate bank import | no duplicate statement lines |
| FIN-TC-016 | bank match/unmatch/reconcile | one governed match history |
| FIN-TC-017 | missing currency/tax rule | posting/calculation blocked |
| FIN-TC-018 | control-account mismatch | exception and close block |
| FIN-TC-019 | trial balance/report | debit=credit; drill-through lineage complete |
| FIN-TC-020 | unauthorized financial export | denied and audited |

Executable cases fix actors/scopes/books/periods/rates/rules/requests/assertions/state/audit/cleanup/evidence. Migration/opening balance, performance, restore and statutory UAT are separate release gates.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created Finance scenario catalogue | CONTROLLED DRAFT |
