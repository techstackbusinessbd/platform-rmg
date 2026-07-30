# RP-004 Slice 8 Reconciliation Decisions / Slice 8 সমন্বয় সিদ্ধান্ত

| Field | Value |
|---|---|
| Version | 1.1.0 |
| Date | 2026-07-28 |
| Status | APPROVED — RECONCILED 110-OPERATION INVENTORY FREEZE AUTHORIZED |
| Candidate inventory | 112 unique IDs; CORE-FR-101..231 literal coverage complete after validation |
| Application implementation | NOT GRANTED |

## 1. Approved representation baseline

| Decision | Approved option |
|---|---|
| RP004-DEC-002 | B — OpenAPI 3.1.2 modular source/bundle |
| RP004-DEC-003 | A — channel-separated authentication |
| RP004-DEC-004 | A — server-derived session context |
| RP004-DEC-005 | B — risk-classified idempotency |
| RP004-DEC-006 | A — ETag/If-Match concurrency |
| RP004-DEC-007 | A — bounded page/per_page |
| RP004-DEC-008 | A — existing envelope plus exact Core errors |
| RP004-DEC-009 | C — minimal extensions plus companion matrices |
| RP004-DEC-010 | B — modular source, bundle and semantic governance |

## 2. Required reconciliation choices

### REC-001 — Authenticator enrollment decomposition

- Option A: one combined enrollment operation.
- Option B: separate begin and complete operations with opaque expiring enrollment ID. **Recommended.**
- Option C: factor-specific operation pairs.

Recommendation rationale: begin/complete preserves WebAuthn/TOTP challenge verification and no partial ACTIVE state without multiplying paths by factor type.

### REC-002 — Authenticator removal semantics

- Option A: HTTP DELETE on authenticator resource.
- Option B: explicit POST `/auth/authenticators/{id}/revoke`. **Recommended.**
- Option C: PATCH status.

Recommendation rationale: lifecycle is audited revoke with tier-minimum validation, not physical deletion.

### REC-003 — MFA recovery approval/application boundary

- Option A: expose request, approve/reject and separate public apply operation.
- Option B: expose request and approve/reject; successful approval triggers trusted one-time apply in the same governed transaction/system boundary. **Recommended.**
- Option C: checker directly edits authenticator resource.

Recommendation rationale: removes an unnecessary public apply race and keeps checker approval/version binding atomic. Candidate CORE-API-117 becomes a non-API system disposition.

### REC-004 — Recent reauthentication representation

- Option A: dedicated POST `/auth/reauthentication` returning only short-lived server-bound evidence. **Recommended.**
- Option B: repeat full login.
- Option C: every privileged operation embeds password/MFA fields.

Recommendation rationale: avoids credential duplication, allows five-minute evidence and session-ID rotation, and exposes no reusable token.

### REC-005 — Bootstrap versus routine activation

- Option A: one shared activation path.
- Option B: separate `/bootstrap/activate` and `/invitations/{id}/activate` operations with reusable internal schemas only. **Recommended.**
- Option C: bootstrap activation remains CLI-only.

Recommendation rationale: bootstrap has a distinct permanent-seal authority while intended recipient still needs a safe activation channel.

### REC-006 — Duplicate self-profile operation

- Option A: keep both `/auth/me` and `/me/profile`.
- Option B: retain CORE-API-103 `/auth/me`, merge CORE-FR-159 coverage, retire CORE-API-145 without reuse. **Recommended.**
- Option C: retain `/me/profile` and retire `/auth/me`.

Recommendation rationale: current approved draft already uses `/auth/me`; one canonical projection prevents drift.

## 3. Recommended freeze effect

If all recommended choices are approved:

- CORE-API-109/110 remain begin/complete enrollment operations.
- CORE-API-111 path becomes POST `/auth/authenticators/{authenticator_id}/revoke`.
- CORE-API-117 is retired as an included operation and becomes a trusted system disposition.
- CORE-API-123 remains dedicated reauthentication.
- CORE-API-101 and CORE-API-129 stay separate activation operations.
- CORE-API-145 is retired and CORE-FR-159 merges into CORE-API-103.
- Final included inventory becomes 110 operations (`112 - 2 retired`).
- Retired IDs remain tombstoned and may not be reused.
- Final freeze still requires automated ID/method-path/FR/permission/error/control validation.

## 4. Required approval statement

```text
RP004 Slice 8 REC-001 Option B approved.
RP004 Slice 8 REC-002 Option B approved.
RP004 Slice 8 REC-003 Option B approved.
RP004 Slice 8 REC-004 Option A approved.
RP004 Slice 8 REC-005 Option B approved.
RP004 Slice 8 REC-006 Option B approved.

Approved effect:
Freeze the reconciled 110-operation documentation inventory and proceed with
the documentation-only OpenAPI 3.1.2 source/bundle and companion matrices.

Application implementation authority:
NOT GRANTED.
```

## 5. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.1.0 | 2026-07-28 | Project Owner approved REC-001 B, REC-002 B, REC-003 B, REC-004 A, REC-005 B and REC-006 B; 110-operation freeze and documentation-only OpenAPI authoring authorized | APPROVED; APPLICATION IMPLEMENTATION NOT GRANTED |
| 1.0.0 | 2026-07-28 | Created six final cross-slice reconciliation decisions after complete candidate inventory extraction | APPROVAL REQUIRED BEFORE FINAL FREEZE |
