# Core RP-002 Requirement Traceability Catalogue

Status: REVIEW-READY CONTROLLED DRAFT — RP-002 v1.2 metadata/security correction complete; specialist conformance pending  
Catalogue version: 1.1.0  
Decision references: DEC-020..037

## Authority and resolution

This catalogue completes DEC-031 metadata without making RP-005 test design prematurely authoritative. Every exact requirement ID below resolves to one profile. Its stable acceptance topic is deterministically `AT-{REQUIREMENT-ID}`; for example `CORE-FR-197` resolves to `AT-CORE-FR-197`. RP-005 must add one or more executable test IDs against that topic. A requirement is incomplete if its ID is absent, appears more than once, resolves to a missing profile or has no executable mapping when RP-005 closes.

All profiles have priority `MUST`. Primary actor and scope are read with the atomic statement; the profile supplies the governed default and rationale. A narrower atomic statement always wins, but may never broaden authorization.

## Metadata profiles

| Profile | Source | Rationale | Primary actor | Scope | Acceptance contract |
|---|---|---|---|---|---|
| META-BR | DEC-020 and Core approved scope | Establish the mandatory Core business outcome before physical/API design | Product/Business owner | Foundation/Core | Business outcome is demonstrably covered by atomic FR/NFR mappings |
| META-ORG | DEC-009, DEC-030 and approved hierarchy | Provide complete fail-closed organization-master and authorization hierarchy | Organization administrator/system validator | Exact active tenant/company/factory/unit/floor/line/department grantable scope | Allowed action succeeds; invalid parent, scope, state and version fail without partial change |
| META-AUTH | DEC-003, DEC-019, DEC-021, DEC-022, DEC-032, DEC-035 and DEC-036 | Establish deterministic bootstrap, authentication, reset, MFA, session and context controls | Protected operator, named user, Security administrator or system actor as stated | Canonical identity plus SELF/GRANTABLE membership boundary | State transition, safe error, audit and revocation outcome match approved security values |
| META-PROV | DEC-024, DEC-025, DEC-028, DEC-029, DEC-033, DEC-034 and DEC-037 | Ensure governed identity provisioning, escalation, sponsorship and immutable lifecycle history | Provisioning maker, sponsor, independent checker, named user or system actor | Canonical identity plus exact grantable tenant/organization/effective-period boundary | Separation, limit, reason, immutable predecessor and expiry outcomes are proven |
| META-RBAC | DEC-009, DEC-022, DEC-024 and DEC-026 | Protect atomic permission, scope and classified access decisions | Authorized maker/checker/system actor | Equal-or-narrower GRANTABLE/INCIDENT boundary | Allow/deny, separation, expiry, one-time apply and audit outcomes are proven |
| META-SET | Approved Core settings boundary and DEC-024 | Preserve typed, versioned, effective and non-overwriting configuration | Authorized scoped administrator/system actor | Exact setting scope | Valid lifecycle succeeds; invalid type/version/scope fails without overwrite |
| META-AUD | DEC-023 and DEC-024 | Preserve scoped immutable evidence, hold and governed purge | Auditor, Legal/Compliance maker, independent checker or system actor | Assigned audit/LEGAL_CASE scope | Capture/query/export/hold/purge authorization, retention and evidence outcomes are proven |
| META-NFR-SEC | DEC-021, DEC-022 and DEC-032 | Convert approved security values into independently enforceable acceptance controls | Security/engineering control owner | Every affected Core authentication channel and identity tier | Boundary values, prohibited behavior, safe telemetry and secret handling are verified |
| META-NFR-PERF | DEC-027 | Make performance acceptance reproducible by operation class and workload | QA/performance owner | Approved Core reference environment and authorized datasets | P50/P95/P99, error, timeout, export, soak and recovery gates pass |
| META-NFR-QUAL | DEC-009, DEC-012, DEC-023 and UI baseline | Enforce authorization, concurrency, audit integrity, localization and accessibility | Engineering/QA owner | All applicable Core operations and screens | Server enforcement and measurable quality checks pass |

## Exact requirement-to-profile mapping

| Profile | Exact requirement IDs |
|---|---|
| META-BR | `CORE-BR-001`, `CORE-BR-002`, `CORE-BR-003`, `CORE-BR-004`, `CORE-BR-005`, `CORE-BR-006` |
| META-ORG | `CORE-FR-101`, `CORE-FR-102`, `CORE-FR-103`, `CORE-FR-104`, `CORE-FR-105`, `CORE-FR-106`, `CORE-FR-107`, `CORE-FR-108`, `CORE-FR-109`, `CORE-FR-110`, `CORE-FR-111`, `CORE-FR-112`, `CORE-FR-113`, `CORE-FR-114`, `CORE-FR-115`, `CORE-FR-116`, `CORE-FR-117`, `CORE-FR-118`, `CORE-FR-119`, `CORE-FR-120`, `CORE-FR-121`, `CORE-FR-197`, `CORE-FR-198`, `CORE-FR-199`, `CORE-FR-200`, `CORE-FR-201`, `CORE-FR-202`, `CORE-FR-203`, `CORE-FR-204` |
| META-AUTH | `CORE-FR-122`, `CORE-FR-123`, `CORE-FR-124`, `CORE-FR-125`, `CORE-FR-126`, `CORE-FR-127`, `CORE-FR-128`, `CORE-FR-129`, `CORE-FR-130`, `CORE-FR-131`, `CORE-FR-132`, `CORE-FR-133`, `CORE-FR-134`, `CORE-FR-135`, `CORE-FR-136`, `CORE-FR-137`, `CORE-FR-138`, `CORE-FR-139`, `CORE-FR-205`, `CORE-FR-206`, `CORE-FR-207`, `CORE-FR-208`, `CORE-FR-209`, `CORE-FR-210`, `CORE-FR-211`, `CORE-FR-212`, `CORE-FR-213`, `CORE-FR-214`, `CORE-FR-215`, `CORE-FR-216`, `CORE-FR-217`, `CORE-FR-218`, `CORE-FR-219`, `CORE-FR-220`, `CORE-FR-221`, `CORE-FR-222`, `CORE-FR-223`, `CORE-FR-224` |
| META-PROV | `CORE-FR-140`, `CORE-FR-141`, `CORE-FR-142`, `CORE-FR-143`, `CORE-FR-144`, `CORE-FR-145`, `CORE-FR-146`, `CORE-FR-147`, `CORE-FR-148`, `CORE-FR-149`, `CORE-FR-150`, `CORE-FR-151`, `CORE-FR-152`, `CORE-FR-153`, `CORE-FR-154`, `CORE-FR-155`, `CORE-FR-156`, `CORE-FR-157`, `CORE-FR-158`, `CORE-FR-159`, `CORE-FR-160`, `CORE-FR-161`, `CORE-FR-162`, `CORE-FR-163`, `CORE-FR-225`, `CORE-FR-226`, `CORE-FR-227`, `CORE-FR-228`, `CORE-FR-229`, `CORE-FR-230`, `CORE-FR-231` |
| META-RBAC | `CORE-FR-164`, `CORE-FR-165`, `CORE-FR-166`, `CORE-FR-167`, `CORE-FR-168`, `CORE-FR-169`, `CORE-FR-170`, `CORE-FR-171`, `CORE-FR-172`, `CORE-FR-173`, `CORE-FR-174`, `CORE-FR-175`, `CORE-FR-176`, `CORE-FR-177`, `CORE-FR-178`, `CORE-FR-179`, `CORE-FR-180`, `CORE-FR-181`, `CORE-FR-182` |
| META-SET | `CORE-FR-183`, `CORE-FR-184`, `CORE-FR-185`, `CORE-FR-186`, `CORE-FR-187` |
| META-AUD | `CORE-FR-188`, `CORE-FR-189`, `CORE-FR-190`, `CORE-FR-191`, `CORE-FR-192`, `CORE-FR-193`, `CORE-FR-194`, `CORE-FR-195`, `CORE-FR-196` |
| META-NFR-QUAL | `CORE-NFR-101`, `CORE-NFR-102`, `CORE-NFR-103`, `CORE-NFR-116`, `CORE-NFR-117`, `CORE-NFR-118`, `CORE-NFR-119` |
| META-NFR-PERF | `CORE-NFR-104`, `CORE-NFR-105`, `CORE-NFR-106`, `CORE-NFR-107`, `CORE-NFR-108`, `CORE-NFR-109`, `CORE-NFR-110`, `CORE-NFR-111`, `CORE-NFR-112`, `CORE-NFR-113`, `CORE-NFR-114`, `CORE-NFR-115` |
| META-NFR-SEC | `CORE-NFR-120`, `CORE-NFR-121`, `CORE-NFR-122`, `CORE-NFR-123`, `CORE-NFR-124`, `CORE-NFR-125`, `CORE-NFR-126`, `CORE-NFR-127`, `CORE-NFR-128`, `CORE-NFR-129`, `CORE-NFR-130`, `CORE-NFR-131`, `CORE-NFR-132`, `CORE-NFR-133`, `CORE-NFR-134`, `CORE-NFR-135`, `CORE-NFR-136`, `CORE-NFR-137`, `CORE-NFR-138`, `CORE-NFR-139`, `CORE-NFR-140`, `CORE-NFR-141`, `CORE-NFR-142`, `CORE-NFR-143`, `CORE-NFR-144`, `CORE-NFR-145`, `CORE-NFR-146`, `CORE-NFR-147`, `CORE-NFR-148` |

## RP-005 executable mapping gate

| Field | Current authority |
|---|---|
| Acceptance topic | Deterministic `AT-{REQUIREMENT-ID}` for every exact ID above |
| Executable test ID | Intentionally unassigned until approved RP-005 execution; absence is not RP-002 authority to invent a test |
| Completion rule | RP-005 cannot pass until every acceptance topic maps to positive, negative, scope/security and boundary cases as applicable |

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-27 | Created DEC-031 balanced inline metadata and exact requirement traceability catalogue for RP-002 v1.1 | REVIEW-READY; SPECIALIST CONFORMANCE PENDING |
| 1.1.0 | 2026-07-27 | Added exact mappings for RP-002 v1.2 remaining atomic DEC-021/022 controls | REVIEW-READY; SPECIALIST CONFORMANCE PENDING |
