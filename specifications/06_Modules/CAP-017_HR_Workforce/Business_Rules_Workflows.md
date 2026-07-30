# Document ID: HRW-BR-001 — HR and Workforce Rules and Workflows

## RMG Woven Garments ERP & Production Traceability System

Status: CONTROLLED DRAFT | Version: 1.0.0

`HRW-BR-001` employee identity does not automatically grant ERP access; `002` Core remains authentication/RBAC authority; `003` one active employment/assignment combination follows approved overlap rules; `004` lifecycle history is immutable/effective-dated; `005` separation/suspension access event is fail-safe, retryable and reconciled; `006` biometric system supplies attendance evidence only; `007` restricted fields use purpose/field permissions; `008` attachment/evidence is private and retention-controlled; `009` manager cannot approve restricted own lifecycle action where maker-checker applies; `010` payroll fields/calculation/payment are excluded; `011` corrections preserve prior values/evidence; `012` downstream events carry minimum necessary data.

Employment: `PRE_HIRE → ACTIVE → SUSPENDED/ON_LEAVE → ACTIVE → SEPARATED`, with linked transfer/promotion/renewal versions. Attendance import: `RECEIVED → VALIDATED → MATCHED/EXCEPTION → RECONCILED`.
