# RP-004 Core OpenAPI package

Status: RP-004 original specialist review complete; Option A error/test metadata remediation technically validated and accountable change re-review pending; application implementation authority is **NOT GRANTED**.

- `openapi.source.json`: modular OpenAPI 3.1.2 entry document.
- `paths/*.json`: six governed domain path fragments containing 110 operations.
- `components/shared.json`: shared envelopes, security schemes, parameters and error responses.
- `openapi.bundle.json`: deterministic single-file review bundle.

The source and bundle are contract-review artifacts. Every mutation has an operation-specific closed request schema; every operation has an exact documented success status, response-data projection, rate-limit class, idempotency policy, audit-event identifier, non-empty `x-error-catalog`, exact `x-error-status-map` and deterministic `x-rp005-test-contract`. RP-005 exact-case documentation exists, but accountable re-review, runtime evidence and implementation approval remain separate gates.
