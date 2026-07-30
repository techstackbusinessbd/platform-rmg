# Document ID: CORE-IMP-001 — Core Implementation Plan

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED — FOUNDATION COMPLETE; T006+ READINESS GATE ACTIVE  
Version: 1.0.0 | Language: English + বাংলা

## 1. Purpose

Tenant, organization, identity, access, settings, audit এবং secure bootstrap Core vertical slice বাস্তবায়ন করা।

## 2. Dependency

RP006-T001..T005 complete; `CORE-MIG-001..012`, `CORE-DB-101..149`, Core OpenAPI এবং RP-005 cases authoritative inputs।

## 3. Execution structure

| Task | Database | Backend/API | Frontend | Verification |
|---|---|---|---|---|
| CORE-IMP-001 / RP006-T006 | CORE-MIG-001..008 base schemas/tables only | migration runner; no business service | none | clean apply, reverse/reapply, schema/no-seed diff |
| CORE-IMP-002 / RP006-T007 | CORE-MIG-009..010 named integrity, exclusions and CORE-IDX-001..039 | no business service | none | constraint/index/concurrency parity |
| CORE-IMP-003 / RP006-T008 | CORE-MIG-011..012 FORCE-RLS, roles, grants and assertions | transaction-local context and pool cleanup boundary | none | RLS positive/negative/malformed/pool-reuse/drift suite |
| CORE-IMP-004 | identity/auth/bootstrap tables | protected bootstrap and auth APIs | activation/login/setup UI | security/contract/E2E |
| CORE-IMP-005 | organization/access/settings/audit | 110 OpenAPI operations | admin vertical slice | 821 operation + 10 NFR cases |

## 4. Security and integration

Sanctum, MFA/step-up, maker-checker, least privilege, no default credential, immutable audit এবং fail-closed tenant context mandatory। Other modules consume Core identities/scopes by API/service contract, never by bypassing ownership.

## 5. Acceptance criteria

- Database, API, UI and security evidence trace to Core stable IDs.
- Migration rollback and pool-reuse tenant-isolation tests pass.
- OpenAPI source/bundle/runtime parity is 110/110.
- No T006 task starts before current gate evidence is recorded.

## 6. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-30 | Added task-level Core implementation sequence | CONTROLLED |
