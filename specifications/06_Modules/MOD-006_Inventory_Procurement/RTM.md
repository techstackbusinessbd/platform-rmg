# Document ID: INV-RTM-001 — Procurement and Inventory Atomic RTM

## RMG Woven Garments ERP & Production Traceability System

Status: ATOMIC TRACEABILITY BASELINE | Version: 1.0.0

| Requirement | Rule/DB | API/UI | Test |
|---|---|---|---|
| INV-FR-001 | INV-BR-011; INV-DB-001..002 | INV-API-001..002; INV-UI-001 | INV-TC-001..002 |
| INV-FR-002 | INV-BR-013; INV-DB-003 | INV-UI-002 | INV-TC-003 |
| INV-FR-003 | INV-BR-001; INV-DB-004 | INV-API-003; INV-UI-003 | INV-TC-003 |
| INV-FR-004 | INV-BR-002; INV-DB-005 | INV-API-004..005; INV-UI-003 | INV-TC-004 |
| INV-FR-005 | INV-DB-006 | INV-API-006..007; INV-UI-004 | INV-TC-005 |
| INV-FR-006 | INV-BR-002; INV-DB-005..006 | INV-API-008; INV-UI-004 | INV-TC-005 |
| INV-FR-007 | INV-BR-001; INV-DB-007 | INV-API-009..010; INV-UI-005 | INV-TC-006 |
| INV-FR-008 | INV-DB-008 | INV-UI-005 | INV-TC-006 |
| INV-FR-009 | INV-BR-003/014; INV-DB-009 | INV-API-011; INV-UI-006 | INV-TC-007..008 |
| INV-FR-010 | INV-BR-004; INV-DB-009 | INV-API-012; INV-UI-006 | INV-TC-009 |
| INV-FR-011 | INV-BR-007; INV-DB-010 | INV-API-011; INV-UI-006 | INV-TC-010 |
| INV-FR-012 | INV-BR-013; INV-DB-011..012 | INV-API-013; INV-UI-006 | INV-TC-010 |
| INV-FR-013 | INV-BR-005; INV-DB-012..013 | INV-API-014; INV-UI-007 | INV-TC-020 |
| INV-FR-014 | INV-BR-006/008; INV-DB-014 | INV-API-015; INV-UI-008 | INV-TC-011/019 |
| INV-FR-015 | INV-BR-006/007; INV-DB-012 | INV-API-016; INV-UI-008 | INV-TC-012..013 |
| INV-FR-016 | INV-BR-009/014; INV-DB-015 | INV-API-017..018; INV-UI-008 | INV-TC-014..015 |
| INV-FR-017 | INV-BR-012; INV-DB-012 | INV-UI-008 | INV-TC-012 |
| INV-FR-018 | INV-BR-010; INV-DB-016 | INV-API-019; INV-UI-009 | INV-TC-016 |
| INV-FR-019 | INV-BR-005/010; INV-DB-017 | INV-API-020; INV-UI-009 | INV-TC-017..018 |
| INV-FR-020 | INV-BR-015; INV-DB-018 | INV-UI-010 | INV-TC-020 |
| INV-NFR-001 | composite FK/RLS | all scoped APIs/UIs | INV-TC-013 |
| INV-NFR-002 | INV-DB-012..015 | movement commands | INV-TC-014..015/020 |
| INV-NFR-003 | INV-DB-013..014 | INV-API-015..018 | INV-TC-011/018 |
| INV-NFR-004 | audit columns/events | all mutations | INV-TC-001..020 |
| INV-NFR-005 | indexed query/profile | INV-API-014 | load case to be locked before performance UAT |
| INV-NFR-006 | INV-BR-014 | command APIs | INV-TC-007/015 |
| INV-NFR-007 | INV-SEC-001 | all | INV-TC-004/013/016 |
| INV-NFR-008 | retention/hold profile | ledger/report/export | retention case before release |

No requirement is implementation-ready if its exact OpenAPI schema, physical migration detail or executable fixture remains blank. These are the next controlled deltas, not developer assumptions.

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Created atomic requirement-to-test traceability | CONTROLLED DRAFT |
