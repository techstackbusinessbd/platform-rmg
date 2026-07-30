# Core Physical Database Traceability

Status: ENGINEERING-FEASIBILITY REMEDIATION COMPLETE — structural/semantic validation clean; formal specialist sign-off pending  
Version: 1.3.0  
Physical authority: [Physical Data Dictionary](Physical_Data_Dictionary.md) and [DB Control Catalogue](Physical_DB_Control_Catalog.md)

## 1. Traceability rule

Every `CORE-DB-101..149` table maps to exact upstream requirement/rule/control topics below. Acceptance topic is deterministic `AT-{REQUIREMENT-ID}` from the RP-002 catalogue and therefore is not repeated as a different ID. RP-005 must add executable DB-positive, negative, cross-tenant, concurrency, RLS, retention and secret-handling cases. A mapping does not authorize an API or migration.

## 2. Legacy logical-ID disposition

| Legacy logical ID | Atomic physical replacements | Disposition |
|---|---|---|
| CORE-DB-001 | CORE-DB-104 | Company logical summary decomposed |
| CORE-DB-002 | CORE-DB-105 | Factory logical summary decomposed |
| CORE-DB-003 | CORE-DB-106, CORE-DB-107, CORE-DB-108, CORE-DB-109 | Unit/Floor/Line/Department typed physical tables |
| CORE-DB-004 | CORE-DB-102, CORE-DB-111..117 | Canonical identity and separate security lifecycles |
| CORE-DB-005 | CORE-DB-103, CORE-DB-110 | Tenant membership and typed organization assignment |
| CORE-DB-006 | CORE-DB-126, CORE-DB-127, CORE-DB-128 | Role/permission decomposition |
| CORE-DB-007 | CORE-DB-129, CORE-DB-130, CORE-DB-131, CORE-DB-132 | Role assignment/approval/emergency/recertification decomposition |
| CORE-DB-008 | CORE-DB-133, CORE-DB-134 | Setting definition/version decomposition |
| CORE-DB-009 | CORE-DB-135..142 | Audit/query/export/hold/archive/purge decomposition |
| CORE-DB-010 | CORE-DB-130, CORE-DB-131, CORE-DB-132 | Privileged-access logical summary decomposed |
| CORE-DB-011 | CORE-DB-118..125 | Provisioning/reconciliation/sponsored lifecycle decomposition |

Legacy IDs remain logical history and are not migration/table identifiers.

## 3. Atomic physical mappings

| Physical ID/table | Exact primary requirement mappings | Rules/errors/security/permission mapping |
|---|---|---|
| CORE-DB-101 `tenants` | CORE-BR-001, CORE-BR-004, CORE-FR-101, CORE-FR-102, CORE-NFR-102 | CORE-RULE-024; CORE-ERR-003; tenant-context/RLS control |
| CORE-DB-102 `canonical_identities` | CORE-BR-005, CORE-FR-126, CORE-FR-127, CORE-FR-147, CORE-FR-148, CORE-FR-152, CORE-FR-153, CORE-FR-205, CORE-NFR-119, CORE-NFR-140, CORE-NFR-141, CORE-NFR-142 | CORE-RULE-004, CORE-RULE-014; CORE-ERR-017, CORE-ERR-021; DEC-029/038 |
| CORE-DB-103 `tenant_memberships` | CORE-FR-127, CORE-FR-138, CORE-FR-149, CORE-FR-150, CORE-FR-151, CORE-FR-154, CORE-FR-155, CORE-FR-157, CORE-FR-158, CORE-FR-159, CORE-FR-163 | CORE-RULE-008, CORE-RULE-015, CORE-RULE-021; user lifecycle permissions; DEC-038 |
| CORE-DB-104 `companies` | CORE-FR-101, CORE-FR-102, CORE-FR-103, CORE-FR-104, CORE-FR-105, CORE-FR-106, CORE-FR-119, CORE-FR-120, CORE-FR-121 | CORE-RULE-001, CORE-RULE-008, CORE-RULE-020, CORE-RULE-025; typed hierarchy makes circular parentage structurally impossible |
| CORE-DB-105 `factories` | CORE-FR-101, CORE-FR-102, CORE-FR-107, CORE-FR-108, CORE-FR-109, CORE-FR-110, CORE-FR-119, CORE-FR-121 | CORE-RULE-002, CORE-RULE-020, CORE-RULE-025; factory permissions |
| CORE-DB-106 `units` | CORE-FR-101, CORE-FR-102, CORE-FR-111, CORE-FR-112, CORE-FR-113, CORE-FR-114, CORE-FR-119, CORE-FR-121 | CORE-RULE-003, CORE-RULE-020, CORE-RULE-025; unit permissions |
| CORE-DB-107 `floors` | CORE-FR-101, CORE-FR-102, CORE-FR-197, CORE-FR-198, CORE-FR-199, CORE-FR-200, CORE-FR-119, CORE-FR-121 | CORE-RULE-003, CORE-RULE-020, CORE-RULE-026; floor permissions; DEC-030/039 |
| CORE-DB-108 `lines` | CORE-FR-101, CORE-FR-102, CORE-FR-201, CORE-FR-202, CORE-FR-203, CORE-FR-204, CORE-FR-119, CORE-FR-121 | CORE-RULE-003, CORE-RULE-020, CORE-RULE-026; line permissions; no Floor FK |
| CORE-DB-109 `departments` | CORE-FR-101, CORE-FR-102, CORE-FR-115, CORE-FR-116, CORE-FR-117, CORE-FR-118, CORE-FR-119, CORE-FR-121 | CORE-RULE-003, CORE-RULE-020, CORE-RULE-026; department permissions |
| CORE-DB-110 `membership_org_assignments` | CORE-FR-138, CORE-FR-139, CORE-FR-159, CORE-FR-160, CORE-FR-161, CORE-FR-162, CORE-FR-163, CORE-FR-178 | CORE-RULE-006, CORE-RULE-021, CORE-RULE-024; assignment/context permissions; DEC-040/042/043 |
| CORE-DB-111 `password_credentials` | CORE-FR-126, CORE-FR-127, CORE-FR-130, CORE-FR-131, CORE-NFR-120, CORE-NFR-121, CORE-NFR-122, CORE-NFR-123, CORE-NFR-139, CORE-NFR-140, CORE-NFR-147 | CORE-ERR-027, CORE-ERR-028; DEC-021/032/044 |
| CORE-DB-112 `password_history` | CORE-NFR-122, CORE-NFR-140, CORE-NFR-147 | Password previous-five control; SECRET-VERIFIER |
| CORE-DB-113 `authenticators` | CORE-FR-132, CORE-FR-133, CORE-FR-134, CORE-FR-211, CORE-FR-212, CORE-FR-213, CORE-FR-214, CORE-FR-215, CORE-FR-217, CORE-FR-218, CORE-NFR-131, CORE-NFR-132, CORE-NFR-133, CORE-NFR-134, CORE-NFR-144, CORE-NFR-145, CORE-NFR-146, CORE-NFR-148 | CORE-ERR-010, CORE-ERR-031, CORE-ERR-032, CORE-ERR-033; MFA recovery permissions |
| CORE-DB-114 `recovery_code_sets` | CORE-FR-216, CORE-FR-217, CORE-FR-218, CORE-NFR-135, CORE-NFR-145, CORE-NFR-148 | CORE-ERR-033; recovery lifecycle |
| CORE-DB-115 `recovery_codes` | CORE-FR-216, CORE-NFR-135, CORE-NFR-148 | Single-use/replay controls; SECRET-VERIFIER |
| CORE-DB-116 `password_reset_requests` | CORE-FR-129, CORE-FR-130, CORE-FR-208, CORE-FR-209, CORE-FR-210, CORE-NFR-136, CORE-NFR-137 | CORE-ERR-029, CORE-ERR-030; reset state machine |
| CORE-DB-117 `web_sessions` | CORE-FR-128, CORE-FR-135, CORE-FR-136, CORE-FR-137, CORE-FR-219, CORE-FR-220, CORE-FR-221, CORE-FR-222, CORE-FR-223, CORE-FR-224, CORE-NFR-127, CORE-NFR-128, CORE-NFR-129, CORE-NFR-130, CORE-NFR-138 | CORE-ERR-034, CORE-ERR-035, CORE-ERR-036; session permissions |
| CORE-DB-118 `provisioning_requests` | CORE-FR-140, CORE-FR-146, CORE-FR-147, CORE-FR-228, CORE-NFR-102 | CORE-RULE-013, CORE-RULE-030; invitation issue permission; DEC-037/045 |
| CORE-DB-119 `invitations` | CORE-FR-123, CORE-FR-124, CORE-FR-125, CORE-FR-140, CORE-FR-143, CORE-FR-144, CORE-FR-145, CORE-FR-146, CORE-FR-205, CORE-FR-206, CORE-FR-207 | CORE-RULE-016, CORE-RULE-017, CORE-RULE-027; CORE-ERR-013..016, CORE-ERR-025, CORE-ERR-026 |
| CORE-DB-120 `invitation_delivery_attempts` | CORE-FR-141, CORE-FR-142, CORE-FR-143 | CORE-RULE-017, CORE-RULE-018; delivery SLA/outcome audit |
| CORE-DB-121 `invitation_clearance_requests` | CORE-FR-225, CORE-FR-226, CORE-FR-227 | CORE-RULE-028; CORE-ERR-022, CORE-ERR-023; clearance request/approve permissions |
| CORE-DB-122 `identity_reconciliation_cases` | CORE-FR-147, CORE-FR-148 | CORE-RULE-014; CORE-ERR-017; reconcile permission |
| CORE-DB-123 `identity_reconciliation_evidence` | CORE-FR-147, CORE-FR-148, CORE-NFR-116 | Immutable evidence; SECRET/PII redaction |
| CORE-DB-124 `sponsored_access_grants` | CORE-FR-156, CORE-FR-157, CORE-FR-228, CORE-FR-229, CORE-FR-230, CORE-FR-231 | CORE-RULE-019, CORE-RULE-029; CORE-ERR-018, CORE-ERR-024; successor permissions |
| CORE-DB-125 `provisioning_events` | CORE-FR-140..158, CORE-FR-225..231, CORE-NFR-116 | CORE-RULE-010, CORE-RULE-025; immutable lifecycle provenance. RP-005 must expand each exact FR in these already-defined ranges before executable mapping |
| CORE-DB-126 `roles` | CORE-FR-164, CORE-FR-165, CORE-FR-166, CORE-FR-167, CORE-FR-168 | CORE-RULE-007, CORE-RULE-009; role permissions |
| CORE-DB-127 `permissions` | CORE-BR-002, CORE-FR-164, CORE-FR-169, CORE-FR-170, CORE-NFR-101 | Atomic permission authority; stable code |
| CORE-DB-128 `role_permissions` | CORE-FR-169, CORE-FR-170, CORE-FR-176, CORE-FR-178 | CORE-RULE-006, CORE-RULE-011, CORE-RULE-012; attach/detach permissions |
| CORE-DB-129 `membership_role_assignments` | CORE-FR-160, CORE-FR-161, CORE-FR-162, CORE-FR-163, CORE-FR-175, CORE-FR-176, CORE-FR-178 | CORE-RULE-006, CORE-RULE-021, CORE-RULE-023; grant/revoke controls |
| CORE-DB-130 `access_requests` | CORE-FR-171, CORE-FR-172, CORE-FR-173, CORE-FR-174, CORE-FR-175, CORE-FR-176, CORE-FR-177, CORE-FR-178 | CORE-RULE-011, CORE-RULE-012, CORE-RULE-022, CORE-RULE-023; CORE-ERR-011, CORE-ERR-012 |
| CORE-DB-131 `emergency_access_grants` | CORE-FR-179, CORE-FR-180, CORE-FR-181 | Restricted emergency rules; activate/review permissions |
| CORE-DB-132 `access_recertifications` | CORE-FR-182 | 90/180-day review; recertify permission |
| CORE-DB-133 `setting_definitions` | CORE-FR-183, CORE-FR-184, CORE-NFR-119 | CORE-RULE-009; override eligibility; DEC-047/055 |
| CORE-DB-134 `tenant_setting_versions` | CORE-FR-183, CORE-FR-184, CORE-FR-185, CORE-FR-186, CORE-FR-187, CORE-NFR-103 | CORE-RULE-021, CORE-RULE-025; CORE-ERR-006; tenant setting lifecycle; DEC-049/055 |
| CORE-DB-135 `audit_events` | CORE-BR-003, CORE-FR-188, CORE-FR-189, CORE-FR-190, CORE-NFR-116, CORE-NFR-119 | DEC-023/046; audit view; append-only/redaction/RLS |
| CORE-DB-136 `legal_holds` | CORE-FR-193, CORE-FR-194 | CORE-ERR-019; hold maker/checker permissions |
| CORE-DB-137 `legal_hold_targets` | CORE-FR-193, CORE-FR-194, CORE-FR-195, CORE-FR-196 | Hold scope and purge eligibility |
| CORE-DB-138 `audit_archive_manifests` | CORE-FR-191, CORE-FR-192, CORE-FR-195, CORE-FR-196 | Archive verification/checksum; DEC-023 |
| CORE-DB-139 `audit_purge_requests` | CORE-FR-195, CORE-FR-196 | CORE-ERR-019, CORE-ERR-020; purge request/approve permissions |
| CORE-DB-140 `audit_purge_manifest_items` | CORE-FR-195, CORE-FR-196 | Dry-run candidate/hold evidence; immutable |
| CORE-DB-141 `audit_purge_certificates` | CORE-FR-196, CORE-NFR-116 | Immutable seven-year completion proof |
| CORE-DB-142 `audit_export_jobs` | CORE-FR-191, CORE-FR-192, CORE-NFR-113 | Audit export permission; scope revalidation/object expiry |
| CORE-DB-143 `system_job_executions` | CORE-FR-141, CORE-FR-142, CORE-FR-145, CORE-FR-156, CORE-FR-157, CORE-FR-180, CORE-FR-182, CORE-FR-196, CORE-FR-230, CORE-FR-231 | Delayed action provenance/idempotency; tenant-scoped system actor |
| CORE-DB-144 `bootstrap_states` | CORE-FR-122, CORE-FR-123, CORE-FR-124, CORE-FR-125, CORE-FR-205, CORE-FR-206, CORE-FR-207 | CORE-RULE-027; CORE-ERR-025, CORE-ERR-026; protected CLI authority and permanent seal |
| CORE-DB-145 `global_setting_versions` | CORE-FR-183, CORE-FR-184, CORE-FR-185, CORE-FR-186, CORE-FR-187, CORE-NFR-103, CORE-NFR-119 | Global default lifecycle, typed one-of and override resolution; DEC-047/055 |
| CORE-DB-146 `global_security_audit_events` | CORE-BR-003, CORE-FR-188, CORE-FR-189, CORE-FR-190, CORE-NFR-116, CORE-NFR-119, CORE-NFR-141, CORE-NFR-142 | Platform-global security audit isolation; DEC-046/051 |
| CORE-DB-147 `invitation_admission_attempts` | CORE-FR-123, CORE-FR-124, CORE-FR-125, CORE-FR-140, CORE-FR-143, CORE-FR-144, CORE-FR-145, CORE-FR-146, CORE-NFR-124, CORE-NFR-125 | Serialized exact rolling-24-hour admission; DEC-028/054 |
| CORE-DB-148 `global_approval_requests` | CORE-BR-002, CORE-BR-003, CORE-FR-171..178, CORE-FR-183..190, CORE-NFR-101, CORE-NFR-116, CORE-NFR-119 | Global MC-1/MC-2 request/decision/apply evidence; DEC-024/055/058; tenant access request cannot approve global change |
| CORE-DB-149 `identity_blind_index_versions` | CORE-BR-005, CORE-FR-126, CORE-FR-127, CORE-FR-147, CORE-FR-148, CORE-FR-205, CORE-NFR-119, CORE-NFR-141, CORE-NFR-142 | Active/previous keyed-HMAC identity lookup and rotation evidence; DEC-052/059 |

## 4. Cross-cutting NFR disposition

| Exact NFR IDs | Physical disposition |
|---|---|
| CORE-NFR-101, CORE-NFR-102 | Permission mappings plus composite tenant FK/RLS; application permission remains command authority |
| CORE-NFR-103 | `version_no`, expected-version update and stable conflict; immutable tables prohibit update |
| CORE-NFR-104, CORE-NFR-105, CORE-NFR-106, CORE-NFR-107, CORE-NFR-108, CORE-NFR-109, CORE-NFR-110, CORE-NFR-111, CORE-NFR-112, CORE-NFR-113, CORE-NFR-114, CORE-NFR-115 | No data value persisted as acceptance authority; indexes/volume assumptions support later RP-005 performance evidence |
| CORE-NFR-116 | Immutable grants, partitioned audit and purge certificates |
| CORE-NFR-117, CORE-NFR-118 | No physical persistence beyond stable code/locale metadata; UI/localization/accessibility verification belongs to RP-005 |
| CORE-NFR-119 | Secret classifications and prohibited snapshot/export columns |
| CORE-NFR-120, CORE-NFR-121, CORE-NFR-122, CORE-NFR-123, CORE-NFR-139, CORE-NFR-140, CORE-NFR-147 | Password credential/history columns and checks; password content never persisted |
| CORE-NFR-124, CORE-NFR-125, CORE-NFR-126, CORE-NFR-141, CORE-NFR-142, CORE-NFR-143 | Identity hold/security telemetry, reset/session/audit facts; exact rate algorithm application/security service authority |
| CORE-NFR-127, CORE-NFR-128, CORE-NFR-129, CORE-NFR-130, CORE-NFR-131, CORE-NFR-138 | Session class/expiry/status, authenticator step-up evidence and audit; cookie flags remain HTTP contract |
| CORE-NFR-132, CORE-NFR-133, CORE-NFR-134, CORE-NFR-135, CORE-NFR-144, CORE-NFR-145, CORE-NFR-146, CORE-NFR-148 | Authenticator/recovery typed one-of, encryption/hash, factor metadata, restricted recovery and audit mappings |
| CORE-NFR-136, CORE-NFR-137 | Reset verifier, 15-minute expiry, source telemetry; equivalent response/timing remains service/test authority |
| CORE-BR-006 | No physical value persisted as performance acceptance; volume/index/partition assumptions support DEC-027 and executable RP-005 evidence |

## 5. DEC-048..056 remediation mapping

| Decision | Physical evidence |
|---|---|
| DEC-048 | CORE-DB-117 typed current-assignment FK; CORE-DB-132 four typed target FKs and exactly-one check |
| DEC-049 | Generated `effective_range`, generated typed `scope_key`, six exact GiST exclusions |
| DEC-050 | CORE-IDX-001..037 method/key/include/predicate/workload records; no default JSON GIN |
| DEC-051 | CORE-DB-135 tenant-only audit, CORE-DB-146 global audit, exact helpers/roles and per-table FORCE-RLS policy roots |
| DEC-052 | CORE-DB-102 normalization, blind indexes, authenticated PII envelope and telemetry prohibition |
| DEC-053 | CORE-DB-113 authenticated TOTP envelope; recovery codes remain salted one-way verifiers |
| DEC-054 | CORE-DB-147 immutable serialized admission ledger and rolling-window index |
| DEC-055 | CORE-DB-134 tenant overrides, CORE-DB-145 global defaults and deterministic resolution |
| DEC-056 | CORE-MIG-001..012 immutable documentation-only migration manifest |
| DEC-057 | Complete enumerated/catalogue/standard classification for every physical `code(n)` column and named enforcement rule |
| DEC-058 | CORE-DB-148 plus enforceable CORE-DB-145 approval FK and global approval role/CORE-IDX-038/retention controls |
| DEC-059 | CORE-DB-149, versioned provisioning/reconciliation blind indexes, dual-key lookup/backfill/retirement and CORE-IDX-039 |
| DEC-060 | [Laravel/RLS Integration Contract](../../../development/RP-003_LARAVEL_RLS_INTEGRATION_CONTRACT_Bilingual.md) plus separate global/tenant roles and mandatory RP-005 context-leak evidence |

## 6. Deterministic object-level traceability supplement

Every physical object inherits the exact `CORE-DB-*` table-row sources in section 3 and the matching object-family row below. This is a conjunctive mapping: neither the table row nor the family row alone is sufficient. RP-005 must still attach executable positive/negative/security/concurrency evidence; this section does not create test or implementation authority.

| Physical object family | Exact additional authority | Required downstream evidence |
|---|---|---|
| Shared profile IDs, tenant keys, audit actors/timestamps and `version_no` | DEC-038/043; CORE-NFR-101..103/116 | PK/FK, tenant-isolation, actor provenance and optimistic-conflict tests |
| Every named FK/composite parent key in the exact FK register | DEC-038..048; CORE-RULE-006/008/020/021/024..026 plus the child table's section-3 sources | Orphan, wrong-tenant, wrong-parent and restricted-delete negatives |
| Every table-specific status check and status-index predicate | DEC-041; exact Business Rules/Workflows lifecycle and stable errors mapped by the table row | Legal/illegal transition, terminal-state and predicate-membership tests |
| Generated `effective_range`, typed `scope_key` and six exclusion constraints | DEC-042/049; CORE-RULE-019/021/023 | Boundary, overlap, concurrency and half-open interval tests |
| CORE-IDX-001..039 | DEC-027/050/058/059 plus the indexed table's exact FR/NFR row | Existence, predicate vocabulary, query plan/cardinality and write-cost evidence |
| Tenant RLS helper, role and 33 exact policy roots | DEC-043/051; CORE-NFR-101/102; CORE-RULE-024 | Missing/malformed/wrong tenant, cross-tenant, role-owner and worker tests |
| Identity/provisioning PII blind-index and authenticated-envelope columns | DEC-052; CORE-FR-126/127/140/147/148/205; CORE-NFR-119/141/142 | Normalization, equality, rotation, decrypt authorization and telemetry-leak tests |
| TOTP/recovery/password/reset/session secret columns | DEC-021/022/032/036/044/053; CORE-NFR-120..140/144..148 as applicable | Hash/envelope, replay, expiry, revocation, safe response and secret-leak tests |
| `tenant_override_allowed`, typed value one-of checks and tenant/global setting exclusions | DEC-047/055; CORE-FR-183..187; CORE-NFR-103/119 | Override deny/allow, type/schema, effective resolution and secret-reference tests |
| Audit partitions, holds, archive/purge manifests/certificates and retention matrix | DEC-023/046/051; CORE-FR-188..196; CORE-NFR-116/119 | Append-only, hold precedence, archive integrity, bounded purge and certificate tests |
| High-volume/read-write/partition planning rows | DEC-027; CORE-NFR-104..115; CORE-BR-006 | DBA-confirmed cardinality, hot-size, trigger and query-plan evidence before implementation gate |
| CORE-MIG-001..012 and intentional non-FK register | DEC-048/056; Database Standards | Dependency/order, schema assertion, non-FK discriminator/snapshot and no-seed checks |

### 6.1 Targeted conformance finding disposition

| Finding | Remediation evidence | Desk disposition |
|---|---|---|
| RP003-CR-001 status/index predicate mismatch | Exact status-set assignment plus corrected CORE-IDX-013/017/021/027 predicates | REMEDIATED; semantic validation clean 2026-07-28 |
| RP003-CR-002 missing setting override control | CORE-DB-133 now includes `tenant_override_allowed boolean NOT NULL DEFAULT false`; named control updated | REMEDIATED; DBA/Security review pending |
| RP003-CR-003 incomplete FK closure | Exact FK/non-FK register plus literal typed-path and actor/reference expansion; web-session target key corrected | REMEDIATED v1.3; DBA/Architecture review pending |
| RP003-CR-004 stale provisioning index column | Summary now references CORE-IDX-016 and `intended_login_blind_index`; nonexistent column removed | REMEDIATED; structural validation clean 2026-07-28 |
| RP003-CR-005 incomplete provisioning PII envelope | CORE-DB-118 adds explicit algorithm and associated-data/rotation contract | REMEDIATED; Security review pending |
| RP003-CR-006 incomplete volume/partition ownership | Per-high-volume-family read/write, hot horizon, trigger and evidence-owner matrix added | REMEDIATED AS REVIEW ASSUMPTION; DBA confirmation pending |
| RP003-CR-007 insufficient object traceability | Conjunctive table-row plus object-family mapping added in this section | REMEDIATED FOR RP-003; RP-005 executable mapping remains pending |
| ENG-H03 incomplete physical code vocabularies | DEC-057 complete ENUM/CATALOGUE/STANDARD classification and named check rules | REMEDIATED v1.3; Product/DBA/Security review pending |
| ENG-H04 unenforceable global approval reference | DEC-058 CORE-DB-148 and literal CORE-DB-145 approval FK | REMEDIATED v1.3; Security/DBA/Architecture review pending |
| ENG-H05 blind-index rotation ambiguity | DEC-059 CORE-DB-149 plus explicit key-version, dual-key lookup, backfill and retirement contract | REMEDIATED v1.3; Security/DBA review pending |
| ENG-H06 missing Laravel/RLS integration boundary | DEC-060 documentation-only transaction/role/queue/pool contract | REMEDIATED v1.3; Backend/Security/DBA/Architecture review pending |

## 7. Orphan and dangling-reference gate

RP-003 cannot pass until automated validation confirms:

- exactly 49 unique `CORE-DB-101..149` table definitions and mappings;
- every table appears in dictionary, control catalogue and this RTM;
- every declared FK target exists and tenant composite parent key is catalogued;
- every declared code set, exclusion, RLS policy and index name resolves;
- every current FR/NFR has a physical mapping or explicit non-persistence disposition;
- no Line-to-Floor Core relationship, buyer scope, raw secret or executable migration/DDL exists;
- RP-005 replaces the one compact provenance range row with exact executable-case mappings before its own gate.

The 2026-07-28 validation rerun confirmed that every normative index predicate uses a defined status value, the stale index column is absent, all tables containing non-inline ID references have an exact FK/non-FK register row, and all 33 FORCE-RLS tables retain exact policy rows. Formal specialist feasibility/conformance review remains mandatory.

## 8. Review record

| Review layer | Reviewer/role | Date | Controlled scope/version | Result and residual risk |
|---|---|---|---|---|
| Engineering-feasibility remediation | Codex — Enterprise AI Development Agent; not a named human specialist | 2026-07-28 | Dictionary, Control Catalogue and DB Traceability v1.3.0 plus RLS contract v1.0.0 | ENG-H01..H06 documentation remediation applied; structural/semantic validation clean; no formal sign-off claimed |
| Formal DBA conformance | Named DBA | Pending | v1.3.0 after clean validation | Must confirm types, literal FK/constraint feasibility, volumes, indexes, partitions and migration order |
| Formal Security conformance | Named Security reviewer | Pending | v1.3.0 after clean validation | Must confirm RLS/roles, global approval, dual-key blind indexes, secret/PII lifecycle and audit controls |
| Formal Architecture conformance | Named Architect | Pending | v1.3.0 after clean validation | Must confirm bounded-context ownership, global/tenant separation, RLS integration and RP-004 dependency readiness |

## 9. Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-27 | Created atomic physical DB mapping and legacy logical-ID disposition; validation added CORE-DB-144 bootstrap-state mapping | REVIEW-READY; SPECIALIST CONFORMANCE PENDING |
| 1.1.0 | 2026-07-27 | Added CORE-DB-145..147 and explicit DEC-048..056 remediation evidence | DESK-CONFORMANCE PASS; FORMAL SPECIALIST SIGN-OFF PENDING |
| 1.2.0 | 2026-07-28 | Recorded targeted status/FK/index/setting/PII/volume/object-traceability remediation and transparent desk/formal review boundary | STRUCTURAL/SEMANTIC VALIDATION CLEAN; FORMAL SPECIALIST SIGN-OFF PENDING |
| 1.3.0 | 2026-07-28 | Mapped DEC-057..060, CORE-DB-148..149, literal FK/code/global-approval/blind-index/RLS-integration remediation and updated specialist boundary | STRUCTURAL/SEMANTIC VALIDATION CLEAN; FORMAL SPECIALIST SIGN-OFF PENDING |
