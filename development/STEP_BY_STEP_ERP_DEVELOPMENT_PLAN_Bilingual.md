# DEV-PLAN-001: Step-by-Step ERP Development Plan / ধাপে ধাপে ERP উন্নয়ন পরিকল্পনা

## RMG Woven Garments ERP & Production Traceability System

| Field | Value |
|---|---|
| Document ID | DEV-PLAN-001 |
| Version | 1.38.0 |
| Status | DEC-061/DR-001 OWNER-AUTHORIZED DOCUMENTATION READINESS EXECUTION — FOUNDATION COMPLETE; STAGED IMPLEMENTATION GATES APPLY |
| Folder | `development/` |
| Language | বাংলা + English technical terms |
| Document Type | Development Execution Plan |
| Created Date | 2026-07-26 |
| Owner | System Owner/Project Owner — recorded project user |
| Approvers | Business, Architecture, Security, DBA, Product and Operations — to be assigned |
| Source | `docs/`, `specifications/`, and `.agents/` controlled project guidance |

---

## 1. Purpose / উদ্দেশ্য

এই document-এর উদ্দেশ্য হলো বর্তমান business documentation-কে একটি secure, modular, traceable এবং production-ready ERP application-এ রূপান্তরের বাস্তব, ধাপে ধাপে development পথ নির্ধারণ করা।

এই plan অনুসরণ করে development team যেন:

- অনুমোদন ছাড়া business, architecture বা security decision না নেয়;
- database-first ও specification-first development অনুসরণ করে;
- প্রতিটি feature-এর requirement থেকে test এবং release পর্যন্ত traceability রাখে;
- approved transaction history overwrite না করে;
- multi-company এবং multi-factory data isolation নিশ্চিত করে;
- production genealogy অক্ষুণ্ণ রাখে;
- ছোট vertical slice দিয়ে architecture প্রমাণ করার পরে বড় module তৈরি করে;
- automated test, security gate এবং operational readiness ছাড়া production release না দেয়।

এই document নিজে কোনো technology, business rule, scope বা security decision approve করে না। যেখানে conflict বা অনির্ধারিত বিষয় আছে, সেখানে কাজ বন্ধ রেখে সংশ্লিষ্ট approver-এর সিদ্ধান্ত নিতে হবে।

---

## 2. Current Project Assessment / বর্তমান অবস্থা

বর্তমান checkout-এ controlled documentation-এর পাশাপাশি RP006-T001..T005 Laravel/React/Compose/CI foundation baseline, dependency locks, health contracts এবং smoke tests আছে। Core machine-readable OpenAPI ও detailed Core contracts আছে; business schema/migrations/authentication/features এখনো staged implementation tasks। DEC-061/DR-001 full documentation readiness সক্রিয় করেছে এবং module/capability packs dependency order-এ physical/OpenAPI/executable-evidence delta সম্পন্ন করবে।

### 2.1 Strengths / শক্তি

- Woven RMG order-to-shipment domain coverage বিস্তৃত।
- Buyer থেকে shipment পর্যন্ত traceability লক্ষ্য সংজ্ঞায়িত।
- Audit, approval, versioning, RBAC এবং data scope-এর প্রয়োজন উল্লেখ আছে।
- Core, Merchandising, Order Management এবং Planning/IE-এর controlled draft specification আছে।
- Security, testing, deployment এবং AI governance-এর reference guidance আছে।

### 2.2 Readiness gaps / প্রস্তুতির ঘাটতি

- Technology version ও module taxonomy conflict রয়েছে।
- একাধিক architecture/security decision এখনো proposed বা open।
- Production, Inventory, Quality এবং Commercial/Shipment-এর controlled module packs অসম্পূর্ণ।
- OpenAPI, physical data dictionary এবং executable test cases নেই।
- Approved workload, RTO, RPO এবং remaining security/operations policy values নির্ধারিত নয়; audit lifecycle DEC-023-এ approved।
- Documentation-to-code alignment যাচাইয়ের জন্য executable codebase নেই।

### 2.3 Engineering conclusion / প্রকৌশল সিদ্ধান্ত

Development সরাসরি সব module দিয়ে শুরু করা যাবে না। প্রথমে governance decisions, executable repository baseline এবং Core vertical slice সম্পন্ন করতে হবে।

---

## 3. Documentation Authority / Document কর্তৃত্ব

Conflict হলে development team নিচের authority order অনুসরণ করবে:

```text
Approved Decision Record / ADR
        ↓
Approved Scope Matrix
        ↓
Approved Controlled Specification
        ↓
Approved Module BRD/SRS/Workflow
        ↓
Source SOP/BRS/SRS and Business Overview
        ↓
Development and AI Guidelines
```

### 3.1 Rules / নিয়ম

1. `DRAFT`, `OPEN`, `PROPOSED` বা `TBD` item implementation decision নয়।
2. Conflict পাওয়া গেলে issue register-এ লিখে affected work `BLOCKED` করতে হবে।
3. কোনো developer বা AI agent hidden assumption দিয়ে conflict resolve করবে না।
4. Approved decision-এ approver, date, rationale, impact এবং superseded reference থাকতে হবে।
5. Requirement change হলে DB, API, UI, test, documentation এবং release impact একসঙ্গে update করতে হবে।

---

## 4. Mandatory Decisions Before Bootstrap / Bootstrap-এর পূর্বশর্ত

নিচের decisionগুলো approved না হওয়া পর্যন্ত application bootstrap শুরু করা যাবে না।

| Decision ID | Decision | Available alternatives | Required approver | Status |
|---|---|---|---|---|
| RUN-DEC-001 | Canonical module taxonomy | Hybrid: 23 business/menu modules grouped into 10 backend bounded contexts | Project Owner/User + Architecture | APPROVED — 2026-07-26 |
| RUN-DEC-002 | Latest stable technology baseline | Laravel 13.x, PHP 8.5.x and the approved stack in section 4.1 | Project Owner/User + Architecture | APPROVED — 2026-07-26 |
| RUN-DEC-003 | Authentication model | Hybrid: Sanctum web session/cookie, scoped Sanctum mobile tokens, Passport only for required external OAuth2 | Project Owner/User + Security + Architecture | APPROVED — 2026-07-26 |
| RUN-DEC-004 | Tenant isolation model | Shared PostgreSQL database/schema with mandatory scoped columns, application enforcement, composite constraints and RLS | Project Owner/User + Security + DBA | APPROVED — 2026-07-26 |
| RUN-DEC-005 | Primary-key strategy | Governed hybrid: UUIDv7 for business/genealogy entities, justified BIGINT for internal high-volume technical rows, composite keys for pure relationships | Project Owner/User + DBA + Architecture | APPROVED — 2026-07-26 |
| RUN-DEC-006 | Repository layout | Single monorepo with Laravel modular monolith, 23 React business modules and shared contracts/infrastructure/test boundaries | Project Owner/User + Engineering | APPROVED — 2026-07-26 |
| RUN-DEC-007 | CI/CD platform | Private GitHub monorepo with GitHub Actions, protected branches/environments, least-privilege workflows and immutable release artifacts | Project Owner/User + Engineering + DevOps | APPROVED — 2026-07-26 |
| RUN-DEC-008 | Web state strategy | TanStack Query for server state; React local/reducer/context and URL state; global store only by approved exception | Project Owner/User + Frontend Architecture | APPROVED — 2026-07-26 |
| RUN-DEC-009 | File/object storage | Private local disk for development; private Amazon S3 for test/staging/production through Laravel filesystem abstraction | Project Owner/User + Architecture + Security | APPROVED — 2026-07-26 |
| RUN-DEC-010 | Initial deployment model | Hardened Linux VM(s) with Docker Compose, immutable images and controlled promotion; topology sized by approved availability requirements | Project Owner/User + DevOps + Security | APPROVED — 2026-07-26 |
| RUN-DEC-011 | Bootstrap administrator lifecycle | Audited one-time CLI invitation for a named administrator, 30-minute single-use activation, mandatory MFA and automatic bootstrap retirement | Project Owner/User + Security + Product | APPROVED — 2026-07-26 |
| RUN-DEC-012 | Supported language policy | Selectable `en-BD` and `bn-BD` localization from foundation with stable English technical contracts and governed multilingual business data/reports | Project Owner/User + Product + Business | APPROVED — 2026-07-26 |

### 4.1 Approved latest-stable technology baseline

`RUN-DEC-002` অনুযায়ী project latest stable, production-supported এবং mutually compatible technology ব্যবহার করবে। Alpha, beta, release candidate, nightly বা unsupported release production baseline হিসেবে ব্যবহার করা যাবে না।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

| Layer | Approved baseline | Pinning rule |
|---|---|---|
| Backend framework | Laravel 13.x | `^13.0` compatibility range; exact resolved version in `composer.lock` |
| Backend runtime | PHP 8.5.x | Exact production image patch and digest pinned |
| Web framework | React 19.2.x | Exact compatible patch locked in frontend lockfile |
| Web language | TypeScript 6.0.x | Exact patch locked |
| Web build tool | Vite 8.1.x | Exact patch locked |
| Styling | Tailwind CSS 4.3.x | Exact patch locked |
| Node runtime | Node.js 24.x LTS | Latest supported LTS patch; exact CI/container version pinned |
| Database | PostgreSQL 18.4 or later stable 18.x patch | Major 18 retained; current supported minor/patch applied |
| Cache and queue | Redis Open Source 8.6.x | Exact image patch and digest pinned |
| Mobile | Flutter 3.41 stable | Exact Flutter and bundled Dart SDK version pinned |
| Container engine | Docker Engine 29.x | Supported stable installation; CI/runtime compatibility validated |
| Container orchestration | Docker Compose v2 | Exact supported plugin version documented in environment baseline |

#### Version-management rules

1. `latest` container tag production, CI বা reproducible local environment-এ ব্যবহার করা যাবে না।
2. `composer.lock` এবং frontend package-manager lockfile source control-এ commit করতে হবে।
3. Bootstrap-এর সময় approved major/minor-এর latest compatible stable patch resolve করে lock করতে হবে।
4. Security এবং patch updates automated dependency pull request-এর মাধ্যমে আসবে।
5. Automated tests, migration validation, build এবং compatibility checks pass না করলে dependency update merge হবে না।
6. Major version upgrade আলাদা impact analysis, migration plan এবং explicit approval ছাড়া হবে না।
7. Deprecated, vulnerable বা EOL dependency CI quality gate-এ block করতে হবে।
8. বছরে অন্তত দুইবার controlled dependency and platform review করতে হবে।
9. PostgreSQL beta এবং Node.js Current release production baseline নয়; PostgreSQL latest GA এবং Node.js latest LTS ব্যবহার করতে হবে।
10. Shadcn UI component source project-owned code হিসেবে version-controlled থাকবে; imported component changes review এবং accessibility tests ছাড়া update হবে না।

#### Official baseline references

- [Laravel 13 release notes and support policy](https://laravel.com/docs/13.x/releases.)
- [PHP supported versions](https://www.php.net/supported-versions.php)
- [React versions](https://react.dev/versions)
- [Node.js release policy](https://nodejs.org/en/about/previous-releases)
- [PostgreSQL versioning policy](https://www.postgresql.org/support/versioning/)
- [TypeScript 6.0 release notes](https://www.typescriptlang.org/docs/handbook/release-notes/typescript-6-0.html)
- [Vite 8.1 release announcement](https://vite.dev/blog/announcing-vite8-1)
- [Tailwind CSS releases](https://tailwindcss.com/blog)
- [Redis 8.6 release announcement](https://redis.io/blog/announcing-redis-86-performance-improvements-streams/)
- [Flutter SDK archive](https://docs.flutter.dev/install/archive)
- [Docker Engine release notes](https://docs.docker.com/engine/release-notes/29/)

### 4.2 Approved hybrid module taxonomy

`RUN-DEC-001` অনুযায়ী Option C বা hybrid modular structure অনুমোদিত। Business capability, menu, permission, reporting এবং ownership level-এ ২৩টি stable module থাকবে। Backend implementation-এ related modules ১০টি bounded context-এ group হবে, যাতে business visibility অক্ষুণ্ণ রেখেও excessive code fragmentation এড়ানো যায়।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

| No. | Business/Menu Module | Stable code | Backend bounded context |
|---:|---|---|---|
| 01 | Dashboard | `DASH` | Platform Core |
| 02 | Master Data | `MST` | Platform Core |
| 03 | Merchandising | `MER` | Customer and Product |
| 04 | Product Development | `PDV` | Customer and Product |
| 05 | Order Management | `ORD` | Customer and Product |
| 06 | Planning and IE | `PLN` | Planning and IE |
| 07 | Procurement | `PRC` | Supply Chain |
| 08 | Inventory and Warehouse | `INV` | Supply Chain |
| 09 | Cutting | `CUT` | Manufacturing |
| 10 | Production | `PRD` | Manufacturing |
| 11 | Subprocess Management | `SUB` | Manufacturing |
| 12 | Quality Management | `QLT` | Quality |
| 13 | Finishing and Packing | `FNP` | Manufacturing |
| 14 | Commercial and Export | `COM` | Fulfilment and Commercial |
| 15 | Shipment and Logistics | `SHP` | Fulfilment and Commercial |
| 16 | Maintenance and Engineering | `MNT` | Workforce, Assets and Compliance |
| 17 | HR and Workforce | `HRW` | Workforce, Assets and Compliance |
| 18 | EHS and Compliance | `EHS` | Workforce, Assets and Compliance |
| 19 | Finance and Accounting | `FIN` | Finance |
| 20 | Reports and Analytics | `RPT` | Intelligence |
| 21 | AI Intelligence | `AII` | Intelligence |
| 22 | Administration | `ADM` | Platform Core |
| 23 | System Settings | `SYS` | Platform Core |

#### Approved backend bounded contexts

1. **Platform Core** — Dashboard, Master Data, Administration and System Settings।
2. **Customer and Product** — Merchandising, Product Development and Order Management।
3. **Planning and IE** — Capacity, SMV, TNA planning handoff and line planning।
4. **Supply Chain** — Procurement, Inventory and Warehouse।
5. **Manufacturing** — Cutting, Production, Subprocess, Finishing and Packing।
6. **Quality** — Inspection, defects, AQL, rework and CAPA।
7. **Fulfilment and Commercial** — Commercial/Export, Shipment and Logistics।
8. **Workforce, Assets and Compliance** — Maintenance, HR/Workforce and EHS/Compliance।
9. **Finance** — Finance and Accounting with independently protected access and transaction boundaries।
10. **Intelligence** — Reports/Analytics and AI Intelligence with read-model and governed action boundaries।

#### Module-boundary rules

1. Menu, permission, report এবং requirement ID-তে stable module code ব্যবহার করতে হবে।
2. একটি business module অন্য module-এর table-এ direct write করতে পারবে না।
3. Cross-context change application service, approved API বা domain event-এর মাধ্যমে হবে।
4. একটি bounded context monolith-এর ভেতরে modular package হিসেবে শুরু করতে পারবে; microservice বাধ্যতামূলক নয়।
5. Database ownership table/data-dictionary level-এ স্পষ্ট করতে হবে।
6. Shared master data Platform Core থেকে controlled reference হিসেবে ব্যবহার হবে।
7. Finance, costing, payroll, commercial এবং compliance permission আলাদাভাবে restricted থাকবে।
8. Reporting/AI operational transaction table-এ uncontrolled write করতে পারবে না।
9. Module number, stable code বা ownership পরিবর্তনে আলাদা impact analysis ও approval লাগবে।
10. Existing controlled specifications এই taxonomy অনুযায়ী পরবর্তী approved documentation change-এ map করতে হবে; এই decision নিজে legacy source document rewrite অনুমোদন করে না।

### 4.3 Approved hybrid authentication architecture

`RUN-DEC-003` অনুযায়ী Option A hybrid authentication architecture অনুমোদিত। First-party web, first-party mobile এবং external machine/client integration-এর প্রয়োজন অনুযায়ী পৃথক, standard authentication boundary থাকবে।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

| Client type | Approved authentication | Primary controls |
|---|---|---|
| React web SPA | Laravel Sanctum stateful cookie/session | `HttpOnly`, `Secure`, approved `SameSite`, CSRF, session rotation and server-side authorization |
| Flutter mobile | Laravel Sanctum scoped bearer token | Device identity, abilities/scopes, expiry, last-used tracking and remote revocation |
| External machine-to-machine integration | Laravel Passport OAuth2 client credentials only where OAuth2 is required | Client scopes, secret rotation, expiry, revocation and audit |
| External delegated user integration | Passport authorization code with PKCE only when an approved integration requires delegated access | PKCE, redirect allowlist, consent/policy, short-lived access and refresh-token controls |
| Internal service/background job | No user-token impersonation by default | Signed internal identity or trusted queue context with tenant and actor provenance |

#### Authentication rules

1. Custom JWT implementation নিষিদ্ধ।
2. Public self-registration থাকবে না; approved admin, invitation বা HR provisioning flow ব্যবহার হবে।
3. Web token `localStorage` বা readable browser storage-এ রাখা যাবে না।
4. Login সফল হলে session identifier regenerate করতে হবে।
5. Logout-এ server session invalidate এবং CSRF token regenerate করতে হবে।
6. Password reset, password change, user suspension, role/scope reduction এবং security incident-এ affected session/token revoke করতে হবে।
7. Mobile token device name/ID, abilities, issued time, expiry, last-used time এবং revoke metadata রাখবে।
8. Lost or retired device-এর token remotely revoke করা যাবে।
9. Production external integration-এ wildcard `*` scope নিষিদ্ধ; least-privilege scopes ব্যবহার করতে হবে।
10. OAuth2 client secret plain text-এ store/log করা যাবে না এবং approved policy অনুযায়ী rotate করতে হবে।
11. Login, failed login, lockout, logout, password reset, MFA, session revoke, token issue/revoke এবং OAuth client change audit করতে হবে।
12. Authentication শুধু identity প্রমাণ করবে; permission এবং tenant scope প্রতিটি protected operation-এ আলাদাভাবে enforce করতে হবে।
13. Missing permission, invalid tenant context বা expired/revoked credential fail closed হবে।
14. Login, password reset, token issue এবং sensitive endpoints Redis-backed rate limit ব্যবহার করবে।
15. Exact password/session/token values DEC-021, MFA role/factor/recovery DEC-022, audit lifecycle DEC-023, maker-checker DEC-024, routine provisioning DEC-025, buyer-scope phase DEC-026, Core performance baseline DEC-027 এবং invitation/sponsored-access atomic values DEC-028-এ approved; remaining policies আলাদা decision অনুসরণ করবে।

#### Package boundary

- Laravel Sanctum first-party SPA এবং mobile token-এর default authentication package।
- Laravel Passport bootstrap phase-এ install করা বাধ্যতামূলক নয়; approved OAuth2 integration requirement এলে controlled dependency review-এর পরে যোগ হবে।
- Fortify বা equivalent headless authentication actions ব্যবহার করা হলে UI ownership React application-এ থাকবে এবং server-side validation/audit বজায় থাকবে।
- Authentication package version approved Laravel 13/PHP 8.5 baseline-এর latest compatible stable release হিসেবে lockfile-এ pin হবে।

#### Required authentication tests

- Valid/invalid login and logout।
- CSRF rejection and secure cookie behavior।
- Session fixation prevention।
- Login/password-reset rate limiting।
- Suspended/expired user rejection।
- Session revoke after password or privilege change।
- Mobile token scope, expiry and revocation।
- Lost-device token revocation।
- OAuth2 client scope and secret-revocation tests when Passport is introduced।
- Cross-company permission and tenant-isolation tests after authentication।
- Audit-event completeness and sensitive-value redaction।

#### Official references

- [Laravel Sanctum](https://laravel.com/docs/13.x/sanctum)
- [Laravel Passport](https://laravel.com/docs/13.x/passport)
- [Laravel Authentication](https://laravel.com/docs/13.x/authentication)
- [Laravel Rate Limiting](https://laravel.com/docs/13.x/rate-limiting)

### 4.4 Approved tenant-isolation architecture

`RUN-DEC-004` অনুযায়ী Option A shared database/shared schema architecture অনুমোদিত। একটি customer/business group বা tenant-এর company/factory/unit data একই PostgreSQL database ও schema-তে থাকবে, কিন্তু application, database constraints এবং Row-Level Security দিয়ে isolation enforce হবে। ভবিষ্যতে unrelated SaaS customer আলাদা deployment/database boundary পেতে পারে; এই decision একটি tenant-এর ভেতরের multi-company model নির্ধারণ করে।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### Approved hierarchy

```text
Tenant / Business Group
→ Company
→ Factory
→ Unit
→ Floor / Line / Department
```

| Scope field | Meaning | Requirement |
|---|---|---|
| `tenant_id` | Highest customer/business-group isolation boundary | All tenant-scoped business rows: required |
| `company_id` | Legal or operating company | Required where company ownership applies |
| `factory_id` | Manufacturing site | Required where factory ownership applies |
| `unit_id` | Optional operating unit | Required only for unit-scoped data |

Tenant-neutral/global reference tables explicit allowlist ছাড়া তৈরি করা যাবে না। Global-table status data dictionary ও security review-এ document করতে হবে।

#### Database controls

1. Tenant-scoped table-এ `tenant_id NOT NULL` থাকবে।
2. Tenant-scoped business uniqueness-এ tenant key অন্তর্ভুক্ত হবে, যেমন `UNIQUE (tenant_id, business_code)`।
3. Cross-tenant reference বন্ধ করতে parent table-এ `(tenant_id, id)` unique key এবং child table-এ composite foreign key ব্যবহার করতে হবে।
4. Company/factory/unit relationship database constraint দিয়ে enforce করতে হবে; application validation একমাত্র control হবে না।
5. Tenant-scoped transactional এবং sensitive table-এ PostgreSQL Row-Level Security enable করতে হবে।
6. Applicable table-এ `FORCE ROW LEVEL SECURITY` ব্যবহার করতে হবে, যাতে ordinary table-owner behavior accidental bypass না করে।
7. Runtime application database role table owner, superuser বা `BYPASSRLS` role হবে না।
8. RLS policy-তে existing row-এর জন্য `USING` এবং insert/update-এর জন্য `WITH CHECK` থাকবে।
9. Missing বা invalid tenant context default deny/fail closed হবে।
10. Migration/maintenance privileged role interactive application request-এ ব্যবহার করা যাবে না।

#### Application controls

1. Authenticated session/token এবং approved user assignment থেকে active tenant resolve করতে হবে।
2. Request-এর client-supplied `tenant_id`, `company_id` বা `factory_id` authorization ছাড়া trust করা যাবে না।
3. Repository/query layer mandatory tenant scope প্রয়োগ করবে; controller-level filtering যথেষ্ট নয়।
4. User-এর permitted company/factory/unit scope প্রতিটি protected operation-এ separately verify করতে হবে।
5. Active tenant switch হলে authorization revalidation, session/context rotation এবং audit event লাগবে।
6. Background job-এ tenant ID, actor/system identity এবং correlation ID বহন করতে হবে।
7. Scheduled command explicit tenant iteration ছাড়া scoped data process করতে পারবে না।
8. Cache key, lock key, search index, object-storage path এবং export artifact-এ tenant namespace থাকবে।
9. Reports, dashboards এবং analytics transactional API-এর সমান scope rules অনুসরণ করবে।
10. Cross-tenant support access approved break-glass flow, limited duration, reason এবং audit ছাড়া হবে না।

#### Connection and context safety

- Tenant context request/transaction boundary-এ set এবং completion/rollback-এর পরে clear করতে হবে।
- Persistent worker, queue worker বা connection pool-এ previous tenant context reuse করা যাবে না।
- Context setting এবং business query একই controlled transaction/connection boundary-এ execute করতে হবে।
- CLI, migration, test এবং maintenance mode-এর explicit role/context policy থাকতে হবে।
- RLS শুধু defense-in-depth; application authorization এবং permission checks বাদ দেওয়া যাবে না।

#### Required tenant-isolation tests

- Cross-tenant read, create, update, delete and export rejection।
- Forged `tenant_id`/`company_id`/`factory_id` rejection।
- Invalid company/factory/unit hierarchy rejection।
- Missing tenant context default-deny behavior।
- Composite unique এবং foreign-key enforcement।
- RLS `USING` এবং `WITH CHECK` behavior।
- Queue, scheduler, cache, report, search and file-storage isolation।
- Connection reuse-এর পরে tenant-context leakage test।
- Tenant switch authorization and audit test।
- Break-glass support access expiry and audit test।
- Backup/restore and reconciliation boundary test।

#### Official references

- [PostgreSQL Row Security Policies](https://www.postgresql.org/docs/current/sql-createpolicy.html)
- [PostgreSQL FORCE ROW LEVEL SECURITY](https://www.postgresql.org/docs/current/sql-altertable.html)
- [PostgreSQL Constraints](https://www.postgresql.org/docs/18/ddl-constraints.html)

### 4.5 Approved governed hybrid primary-key strategy

`RUN-DEC-005` অনুযায়ী Option C governed hybrid primary-key strategy অনুমোদিত। Business, master, transactional, integration এবং traceability/genealogy entity-এর default primary key UUIDv7 হবে। কেবল documented high-volume internal technical rows-এ BIGINT এবং pure relationship table-এ composite key ব্যবহার করা যাবে।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### Default UUIDv7 boundary

নিচের entity categories PostgreSQL native `uuid` type এবং UUIDv7 ব্যবহার করবে:

- tenant, company, factory, unit and organization structures;
- users, roles and identity-bearing assignments;
- buyers, suppliers and business partners;
- inquiries, costings, quotations and product-development records;
- styles, orders, buyer POs and supplier POs;
- BOMs, measurements, tech packs and approved versions;
- material lots, fabric rolls, lays, bundles and optional pieces;
- production movements, inspections, CAPA and workflow instances;
- cartons, shipments, attachments and external integration resources।

#### Controlled BIGINT exceptions

BIGINT identity কেবল local/internal এবং high-volume technical record-এ ব্যবহার করা যাবে, যেমন:

- import staging rows;
- outbox/integration delivery attempts;
- queue or job execution attempts;
- temporary processing rows;
- high-frequency device telemetry;
- partition-local technical sequences।

প্রতিটি BIGINT exception-এর data-volume estimate, lifecycle, external-reference requirement, partition strategy এবং DBA approval physical data dictionary-তে লিখতে হবে। Business/genealogy object শুধু storage optimization-এর জন্য BIGINT-এ নামানো যাবে না।

#### Composite and controlled keys

- Pure relationship table-এ পৃথক identity প্রয়োজন না হলে composite primary/unique key ব্যবহার করা যাবে।
- Tenant-scoped relationship key-তে `tenant_id` অন্তর্ভুক্ত করতে হবে।
- Country, currency, UOM এবং stable controlled catalogue approved natural code ব্যবহার করতে পারে।
- Mutable name, description, buyer reference বা display number primary key হতে পারবে না।

#### Business identifiers

Human-readable identifier primary key থেকে আলাদা থাকবে:

```text
id          = UUIDv7 technical identity
order_no    = controlled human-readable order number
po_no       = controlled buyer/supplier PO number
bundle_no   = controlled traceability label number
carton_no   = controlled packing/shipment number
```

Business identifier-এর uniqueness approved tenant/company/year/buyer scope অনুযায়ী composite constraint দিয়ে enforce করতে হবে। Business identifier পরিবর্তনযোগ্য হলে history/version এবং alias/reference policy থাকতে হবে।

#### Mandatory implementation rules

1. Default business `id` PostgreSQL native `uuid`; text/varchar নয়।
2. UUID default generation PostgreSQL 18 `uuidv7()` বা approved RFC-compatible application generator দিয়ে হবে।
3. একই relationship chain-এ PK এবং FK datatype consistent হতে হবে।
4. Primary key immutable এবং domain meaning-free হবে।
5. Client-generated UUID format/version, tenant ownership এবং duplicate conflict server-side validate করতে হবে।
6. UUID embedded timestamp business/audit timestamp নয়; authoritative `created_at`/`occurred_at` আলাদা থাকবে।
7. API-তে internal BIGINT technical identifiers expose করা যাবে না, যদি record external identity না হয়।
8. Join table-এ synthetic ID audit/version/event reference প্রয়োজন হলে তবেই যোগ করা যাবে।
9. UUID/BIGINT exception module developer নিজে নিতে পারবে না; data dictionary এবং DBA review আবশ্যক।
10. Index, partition এবং FK impact migration review-এ যাচাই করতে হবে।
11. Tenant-safe composite FK-তে `(tenant_id, referenced_id)` pattern প্রয়োগ করতে হবে যেখানে cross-tenant reference risk আছে।
12. Existing populated table-এর key strategy পরিবর্তনে আলাদা migration, compatibility এবং rollback approval লাগবে।

#### Required tests

- UUIDv7 generation, uniqueness and version validation।
- Concurrent create/import collision behavior।
- Client-supplied invalid/wrong-version UUID rejection।
- Tenant-safe composite FK enforcement।
- Business-number scoped uniqueness।
- UUID serialization in API/OpenAPI and frontend types।
- BIGINT exception overflow/sequence and partition behavior।
- Offline/mobile-created identity reconciliation।
- Import/export round-trip identity preservation।
- Genealogy links remain intact across revision, void and migration।

#### Official references

- [PostgreSQL UUID Type](https://www.postgresql.org/docs/current/datatype-uuid.html)
- [PostgreSQL UUIDv7 Function](https://www.postgresql.org/docs/current/functions-uuid.html)
- [PostgreSQL Numeric Types](https://www.postgresql.org/docs/current/datatype-numeric.html)

### 4.6 Approved monorepo and modular-monolith layout

`RUN-DEC-006` অনুযায়ী Option A single monorepo অনুমোদিত। Backend একটি Laravel modular monolith হিসেবে approved ১০টি bounded context অনুসরণ করবে; React web approved ২৩টি business/menu module অনুসরণ করবে। Mobile, infrastructure, contracts, documentation এবং cross-application tests একই repository-তে থাকবে।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### Approved root structure

```text
/
├── backend/
├── web/
├── mobile/
├── infrastructure/
├── contracts/
├── specifications/
├── docs/
├── development/
├── tests/
├── scripts/
├── .github/
├── compose.yml
├── .env.example
└── README.md
```

#### Backend modular-monolith structure

```text
backend/
├── app/
│   ├── Modules/
│   │   ├── PlatformCore/
│   │   ├── CustomerProduct/
│   │   ├── PlanningIE/
│   │   ├── SupplyChain/
│   │   ├── Manufacturing/
│   │   ├── Quality/
│   │   ├── FulfilmentCommercial/
│   │   ├── WorkforceAssetsCompliance/
│   │   ├── Finance/
│   │   └── Intelligence/
│   ├── Shared/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── routes/
├── tests/
│   ├── Unit/
│   ├── Feature/
│   ├── Architecture/
│   └── Security/
├── composer.json
└── composer.lock
```

প্রতিটি backend bounded context-এর logical structure:

```text
Context/
├── Domain/
├── Application/
├── Infrastructure/
├── Http/
├── Policies/
├── Events/
├── Listeners/
└── Tests/
```

Laravel framework integration-এর প্রয়োজন অনুযায়ী exact service-provider, route এবং migration discovery bootstrap implementation plan-এ নির্ধারিত হবে। Folder তৈরি করাই boundary enforcement নয়; dependency rules architecture tests-এ enforce করতে হবে।

#### React web structure

```text
web/
├── src/
│   ├── app/
│   ├── modules/
│   │   ├── dashboard/
│   │   ├── master-data/
│   │   ├── merchandising/
│   │   ├── product-development/
│   │   ├── order-management/
│   │   └── ...remaining approved business modules
│   ├── shared/
│   │   ├── components/
│   │   ├── forms/
│   │   ├── tables/
│   │   ├── permissions/
│   │   └── utilities/
│   ├── api/
│   ├── auth/
│   └── test/
├── package.json
└── package-manager-lockfile
```

Frontend feature modules approved ২৩টি business/menu identity অনুসরণ করবে। Backend bounded-context naming frontend menu structure-এর বিকল্প নয়।

#### Mobile boundary

```text
mobile/
├── lib/
│   ├── core/
│   ├── features/
│   ├── api/
│   ├── auth/
│   ├── scanning/
│   └── offline/
├── test/
├── integration_test/
└── pubspec.lock
```

Mobile feature delivery Phase 2 হলে executable mobile bootstrap আলাদা approval পর্যন্ত deferred থাকবে; API/auth/device/offline boundaries specification-এ সংরক্ষিত থাকবে।

#### Contracts and infrastructure

```text
contracts/
├── openapi/
├── events/
├── schemas/
└── examples/

infrastructure/
├── docker/
├── nginx/
├── postgres/
├── redis/
├── monitoring/
├── backup/
└── environments/
```

Approved OpenAPI machine-readable API authority হবে। Production secret, generated credential, database dump বা sensitive environment value repository-তে রাখা যাবে না।

#### Root test boundary

Root `tests/` cross-application validation-এর জন্য:

- OpenAPI and event contract tests;
- end-to-end business journeys;
- performance/load tests;
- security and tenant-isolation tests;
- backup/restore and disaster-recovery tests।

Application-local unit/component/feature tests সংশ্লিষ্ট `backend/`, `web/` বা `mobile/` project-এর ভেতরে থাকবে।

#### Repository rules

1. Backend context অন্য context-এর table/model-এ direct write করতে পারবে না।
2. Cross-context communication application service, approved interface/API বা domain event দিয়ে হবে।
3. `Shared` business-logic dumping ground হবে না; cross-context abstraction-এর explicit owner থাকবে।
4. Microservice দিয়ে শুরু করা হবে না; independently justified extraction-এর জন্য ADR লাগবে।
5. Requirement, API, database, UI এবং test change সম্ভব হলে একই traceable pull request-এ থাকবে।
6. Dependency lockfiles commit করতে হবে; generated build artifacts commit করা যাবে না।
7. Path-based CI, CODEOWNERS, protected branches, secret scanning এবং architecture-boundary tests ব্যবহার করতে হবে।
8. Migration owner bounded context/module অনুযায়ী শনাক্ত করতে হবে।
9. Root README one-command local startup এবং validation commands document করবে।
10. Platform release tag coordinated backend/web/contracts/database release নির্দেশ করবে।
11. `.github/` approved workflow location; actual workflow files Foundation Bootstrap Plan ও execution approval-এর পরে তৈরি হবে।
12. এই decision directory authority দেয়; actual scaffold/code creation-এর জন্য Foundation Bootstrap Plan এবং আলাদা execution approval লাগবে।

### 4.7 Approved GitHub and GitHub Actions CI/CD platform

`RUN-DEC-007` অনুযায়ী Option A private GitHub monorepo এবং GitHub Actions CI/CD platform অনুমোদিত। CI pull request quality gates চালাবে; release workflow immutable artifacts তৈরি করবে; production deployment implementation `RUN-DEC-010` deployment-model approval পর্যন্ত blocked থাকবে।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### Repository protection

- Repository private GitHub organization/project ownership-এর অধীনে থাকবে।
- `main` protected branch; direct push, force push এবং branch deletion নিষিদ্ধ।
- Pull request এবং required status checks mandatory।
- CODEOWNERS review affected path অনুযায়ী required হবে।
- Material change-এর পরে stale approval dismiss করতে হবে।
- Required checks bypass restricted এবং audited হবে।
- Production deployment initiator নিজের deployment approve করতে পারবে না।
- Private repository plan required environment-review/protection feature support না করলে production deployment enable করা যাবে না।

#### Approved workflow set

```text
.github/workflows/
├── ci-backend.yml
├── ci-web.yml
├── ci-contracts.yml
├── ci-documentation.yml
├── ci-security.yml
├── ci-e2e.yml
├── release.yml
└── deploy.yml
```

Reusable workflow ব্যবহার করা যাবে, তবে permission, input, secret এবং caller trust boundary explicit হতে হবে।

#### Pull-request quality flow

```text
Changed-path detection
→ Dependency installation
→ Format and lint
→ Static analysis
→ Unit and feature/component tests
→ OpenAPI and schema validation
→ Migration validation
→ Architecture-boundary tests
→ Tenant-isolation tests
→ Dependency/secret/security scans
→ Production builds
```

#### Backend gates

- `composer.json`/`composer.lock` consistency and security audit;
- PHP format and static analysis;
- unit, feature, authorization and security tests;
- PostgreSQL migration and constraint/RLS validation;
- Laravel route/API contract validation;
- architecture/bounded-context dependency tests।

#### Web gates

- frozen lockfile installation;
- TypeScript strict type check;
- lint and unit/component tests;
- production Vite build;
- accessibility smoke checks;
- API/OpenAPI generated-client or contract drift detection।

#### Contract and documentation gates

- OpenAPI lint, validation and breaking-change detection;
- event/schema validation;
- requirement-ID and atomic RTM validation;
- duplicate document-ID and broken-link detection;
- Markdown/Mermaid structural validation;
- approved-version/status metadata checks।

#### Workflow security

1. Default `GITHUB_TOKEN` permission read-only; job-specific minimum permission grant করতে হবে।
2. Third-party action full commit SHA-তে pin করতে হবে।
3. Fork/untrusted pull request environment secret পাবে না।
4. `pull_request_target` trusted-code review ছাড়া ব্যবহার করা যাবে না।
5. Long-lived cloud credential-এর পরিবর্তে supported target-এ GitHub OIDC ব্যবহার করতে হবে।
6. Secrets protected environment/organization scope-এ রাখতে হবে; repository code/log/artifact-এ নয়।
7. Dependency review, secret scanning, static analysis এবং container/image scanning চালাতে হবে।
8. Release artifact-এর SBOM, checksum এবং provenance/attestation তৈরি করতে হবে।
9. Workflow log-এ token, secret, connection string বা sensitive data redact করতে হবে।
10. Workflow/action update dependency-review process অনুসরণ করবে।

#### Environments and deployment protection

```text
CI
→ QA / SIT
→ UAT
→ Staging
→ Production
```

- Environment-specific variables এবং secrets আলাদা থাকবে।
- UAT, staging এবং production deployment protected branch/tag থেকে হবে।
- Required reviewer এবং prevent-self-review production-এ mandatory।
- Production concurrency group একবারে একটি active deployment অনুমোদন করবে।
- Environment protection pass না হওয়া পর্যন্ত deployment secret পাওয়া যাবে না।
- Deployment, approval, rejection, bypass এবং rollback event audit করতে হবে।
- Production deployment job `RUN-DEC-010` approval ও approved runbook ছাড়া active হবে না।

#### Runner policy

- Default CI runner GitHub-hosted ephemeral runner।
- Private network access প্রয়োজন হলে controlled self-hosted runner ব্যবহার করা যাবে।
- Self-hosted runner production application/database server-এর সঙ্গে shared হবে না।
- Untrusted/fork pull request privileged self-hosted runner-এ চলবে না।
- Runner image, tools এবং base dependencies pin এবং regularly patch করতে হবে।
- Runner credential/job workspace execution শেষে clean/revoke করতে হবে।

#### Release artifact policy

- Semantic platform version এবং immutable artifacts।
- Backend, web, contracts এবং database migration compatibility manifest।
- Release notes, SBOM, checksum এবং attestation।
- Migration এবং rollback plan reference।
- UAT/change/security approval evidence।
- Artifact build একবার; approved environment promotion-এ একই artifact ব্যবহার।

#### Official references

- [GitHub Deployments and Environments](https://docs.github.com/en/actions/reference/workflows-and-actions/deployments-and-environments)
- [GitHub Deployment Environments](https://docs.github.com/en/actions/concepts/workflows-and-actions/deployment-environments)
- [GitHub Actions OIDC](https://docs.github.com/en/actions/reference/security/oidc)
- [GitHub Artifact Attestations](https://docs.github.com/en/actions/how-tos/secure-your-work/use-artifact-attestations/increase-security-rating)

### 4.8 Approved tiered web-state strategy

`RUN-DEC-008` অনুযায়ী Option A tiered state ownership অনুমোদিত। TanStack Query v5 server-state authority হবে। React component/local reducer, React Context এবং URL search parameters নিজ নিজ সীমিত client-state responsibility পালন করবে। Zustand বা অন্য global store default dependency নয়; documented exception এবং architecture approval ছাড়া যোগ করা যাবে না।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### State ownership map

| State category | Approved owner |
|---|---|
| API list/detail/reference data | TanStack Query |
| Current authenticated user | TanStack Query; server authoritative |
| Permissions and organization scope | TanStack Query; server authoritative |
| Active tenant selection | Server-validated session plus lightweight React Context |
| Search, filter, sort, page and shareable tabs | URL search parameters |
| Modal, drawer, disclosure and local tab | Component-local React state |
| Complex single-screen workflow | Local `useReducer` |
| Form values, dirty state and field errors | Form-local state |
| Theme and locale | React Context with approved non-sensitive persistence |
| Toast/notification presentation | Shared UI service; not business source of truth |
| Cross-route client-only state | Exception review; Zustand only if approved |
| Offline mobile state | Mobile/offline architecture; web global store নয় |

#### Server-state rules

1. TanStack Query cache frontend server-state-এর single source of truth।
2. Query result Zustand, Context বা local state-এ duplicate/copy করা যাবে না।
3. Derived values query `select`, memoized calculation বা render stage-এ তৈরি হবে; duplicate derived state নয়।
4. `useEffect` দিয়ে remote data অন্য state container-এ synchronize করা যাবে না।
5. Query keys centralized, typed এবং module-owned factory দিয়ে তৈরি হবে।
6. Stale time, garbage collection এবং refetch policy resource volatility/sensitivity অনুযায়ী হবে; এক global value সব resource-এ নয়।
7. `401`, `403`, `409` এবং `422` response automatic retry হবে না।
8. Eligible network/`5xx` retry bounded হবে এবং mutation retry idempotency ছাড়া হবে না।
9. Route/tenant/logout change-এ in-flight request cancellation support করতে হবে।
10. Request waterfall কমাতে approved route-level prefetch ব্যবহার করতে হবে।

#### Tenant-safe query-key and cache policy

Tenant-scoped query key-তে tenant/company এবং resource scope থাকবে:

```ts
['tenant', tenantId, 'company', companyId, 'orders', normalizedFilters]
```

- Required scope ছাড়া tenant query disabled/fail closed থাকবে।
- Tenant switch-এর আগে active scoped mutations cancel/settle policy প্রয়োগ করতে হবে।
- Tenant switch, logout, role reduction বা scope change-এ affected cache remove/invalidate করতে হবে।
- Previous tenant data নতুন tenant screen-এ flash/render করা যাবে না।
- Cache/query key-তে password, token, secret বা sensitive raw value থাকবে না।
- Costing, payroll, finance, commercial এবং compliance response persistent browser storage-এ cache করা যাবে না।
- Query devtools production-এ disabled বা security-approved configuration অনুসরণ করবে।

#### Mutation policy

- Server response authoritative; client state business completion ঘোষণা করবে না।
- Mutation success-এর পরে targeted cache update/invalidation হবে।
- Pending state duplicate submit বন্ধ করবে; eligible command idempotency key ব্যবহার করবে।
- `409` stale-version/conflict dedicated UI state ও refresh/reconcile action দেখাবে।
- Optimistic update কেবল low-risk, reversible এবং explicitly tested UI action-এ অনুমোদিত।
- Approval/rejection, inventory movement, production posting, quality disposition, shipment confirmation, costing/finance change এবং permission/tenant change-এ optimistic business success নিষিদ্ধ।
- Allowed optimistic mutation failure-এ rollback এবং user-visible reconciliation বাধ্যতামূলক।

#### Global-store exception gate

Zustand বা অন্য client store শুধু তখন বিবেচিত হবে যখন state:

- remote/server state নয়;
- URL/form/component/context state দিয়ে যুক্তিসঙ্গতভাবে সমাধান হয় না;
- একাধিক distant route-এ প্রয়োজন;
- owner, lifecycle এবং reset behavior স্পষ্ট;
- persistence and sensitivity policy reviewed;
- tests এবং architecture rationale আছে।

Redux Toolkit বা অন্য enterprise state framework যোগ করতে আলাদা architecture decision এবং dependency review লাগবে।

#### Required tests

- Tenant/company-scoped query-key isolation।
- Tenant switch and logout cache purge।
- Permission/scope-change invalidation।
- No cross-tenant cached-data flash।
- URL filter/sort/page restore and share behavior।
- Query pending/error/success/background-refetch states।
- Mutation success, validation, authorization and conflict states।
- Duplicate-submit prevention and idempotency integration।
- Sensitive cache persistence rejection।
- Allowed optimistic update rollback।
- Request-waterfall and prefetch performance checks।

#### Official references

- [TanStack Query v5](https://tanstack.com/query/v5)
- [TanStack Query Queries](https://tanstack.com/query/v5/docs/framework/react/guides/queries)
- [TanStack Query Prefetching](https://tanstack.com/query/v5/docs/framework/react/guides/prefetching)
- [React Managing State](https://react.dev/learn/managing-state)
- [React Sharing State](https://react.dev/learn/sharing-state-between-components)

### 4.9 Approved file and object-storage strategy

`RUN-DEC-009` অনুযায়ী Option A storage strategy অনুমোদিত। Development environment private local filesystem ব্যবহার করবে। Test, staging এবং production private Amazon S3 bucket ব্যবহার করবে। Application Laravel filesystem abstraction-এর মাধ্যমে storage access করবে; application database বা web server public directory-তে managed business-file binary রাখা যাবে না।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### Environment and storage map

| Environment | Approved storage | Mandatory boundary |
|---|---|---|
| Local development | Laravel private local disk | Developer machine only; production data নিষিদ্ধ |
| Automated test | Isolated fake/ephemeral disk by default; dedicated private S3 test bucket for integration tests | Test data only; deterministic cleanup |
| Staging | Dedicated private Amazon S3 staging bucket | Production bucket/credentials থেকে সম্পূর্ণ পৃথক |
| Production | Dedicated private Amazon S3 production bucket(s) | Public access blocked; least-privilege service identity |

- Environment-এর মধ্যে bucket বা credentials reuse করা যাবে না।
- Data classification, retention বা access boundary ভিন্ন হলে separate bucket ব্যবহার করতে হবে।
- Tenant isolation শুধু object-key prefix-এর ওপর নির্ভর করবে না; application authorization, object metadata scope এবং bucket/IAM controls একসঙ্গে প্রয়োগ হবে।
- Storage provider access Laravel-owned adapter/service boundary দিয়ে হবে; business module সরাসরি provider SDK call করবে না, approved infrastructure exception ছাড়া।

#### Object identity and database metadata

Database file content নয়, authoritative metadata রাখবে। প্রতিটি managed object record-এ অন্তত থাকবে:

- UUIDv7 object/attachment ID;
- tenant, company, factory/unit scope যেখানে প্রযোজ্য;
- owning module, entity type এবং entity ID;
- opaque generated object key; original filename key হিসেবে ব্যবহার নয়;
- original display filename, media type, extension এবং byte size;
- SHA-256 checksum;
- storage disk/provider, bucket এবং provider version ID;
- classification, lifecycle/retention class এবং legal-hold status যেখানে প্রযোজ্য;
- upload state: `PENDING`, `QUARANTINED`, `SCANNING`, `AVAILABLE`, `REJECTED`, `DELETED`;
- uploader, created/verified/deleted timestamps এবং audit correlation ID;
- replacement/supersession reference; approved historical version overwrite নয়।

Object key tenant-aware হবে, কিন্তু sensitive business data বা original filename প্রকাশ করবে না। একটি indicative pattern:

```text
{environment}/{tenant_uuid}/{module}/{yyyy}/{mm}/{object_uuid}
```

#### Upload, access and validation flow

```text
Create authorized upload intent
        ↓
Issue short-lived constrained upload URL or server upload
        ↓
Upload to quarantine key/location
        ↓
Verify size + extension + MIME signature + checksum
        ↓
Malware scan and module-specific validation
        ↓
Promote/copy to approved private object location
        ↓
Persist provider version ID and audit event
        ↓
Expose only through authorized short-lived download URL
```

1. Upload intent-এর আগে authenticated user, permission, tenant scope, owning record এবং allowed file policy যাচাই হবে।
2. Presigned upload URL short-lived, object-key-specific এবং size/content constraints দ্বারা সীমিত হবে।
3. Client-provided filename, MIME type বা extension trusted হবে না; server-side signature validation বাধ্যতামূলক।
4. Quarantine/scanning শেষ হওয়ার আগে file business workflow-এ `AVAILABLE` হবে না।
5. Executable, macro-enabled বা archive type module-specific allowlist ছাড়া rejected হবে।
6. Download URL short-lived হবে এবং authorization check-এর পরে তৈরি হবে; bucket/object public করা যাবে না।
7. Costing, commercial, compliance, HR/payroll এবং sensitive attachment access audit করতে হবে।
8. File preview/thumbnail derivative আলাদা object এবং source-object relation হিসেবে tracked হবে।

#### Encryption, versioning and immutability

- TLS ছাড়া object transfer নিষিদ্ধ।
- Production object server-side encryption বাধ্যতামূলক; key-management choice security/deployment policy-তে অনুমোদিত হবে।
- Approved business-document bucket-এ S3 Versioning enabled থাকবে; provider version ID metadata-তে সংরক্ষণ হবে।
- Application replacement নতুন object/version তৈরি করবে; approved transaction evidence silent overwrite করবে না।
- Object Lock defaultভাবে সব bucket-এ enable নয়। DEC-023 অনুযায়ী required WORM archive bucket-এ Versioning + Governance Mode ব্যবহার হবে; bypass segregated two-person control-এ থাকবে। Compliance Mode-এর irreversible use আলাদা Legal + Security approval ছাড়া নিষিদ্ধ।
- Encryption key deletion এবং retention configuration privileged, dual-controlled operational action হবে।

#### Deletion, retention and recovery

- UI delete সাধারণত logical deletion/request; direct permanent provider deletion নয়।
- Retention class, legal hold, transaction status এবং approval workflow যাচাই ছাড়া purge করা যাবে না।
- Lifecycle rule non-current version, temporary upload, rejected quarantine এবং derived object-এর জন্য পৃথক হবে।
- Incomplete upload এবং abandoned `PENDING` record bounded cleanup job দ্বারা reconcile হবে।
- Backup/replication, region, recovery objective এবং restore drill `RUN-DEC-010` deployment decision ও approved RPO/RTO policy-এর সঙ্গে final হবে।
- Restore test-এ metadata-object consistency, checksum এবং authorization পুনরায় যাচাই করতে হবে।

#### Required tests and security gates

- Cross-tenant upload/download/list/delete denial।
- Expired, modified এবং wrong-scope signed URL rejection।
- MIME spoofing, double extension, oversized file এবং disallowed archive rejection।
- Malware/quarantine failure and timeout handling।
- Checksum mismatch and partial upload reconciliation।
- Version replacement, restore and audit-chain integrity।
- Private-access and public-access-block configuration test।
- Least-privilege IAM policy and credential-rotation test।
- Retention/legal-hold protected deletion rejection যেখানে enabled।
- Database metadata বনাম S3 object/version consistency reconciliation।

#### Official references

- [Laravel 13 Filesystem Adapter](https://api.laravel.com/docs/13.x/Illuminate/Filesystem/FilesystemAdapter.html)
- [Amazon S3 Encryption](https://docs.aws.amazon.com/AmazonS3/latest/userguide/UsingEncryption.html)
- [Amazon S3 Versioning](https://docs.aws.amazon.com/AmazonS3/latest/userguide/Versioning.html)
- [Amazon S3 Object Lock](https://docs.aws.amazon.com/AmazonS3/latest/userguide/object-lock.html)
- [Amazon S3 Access Control](https://docs.aws.amazon.com/AmazonS3/latest/userguide/access-management.html)

### 4.10 Approved initial deployment model

`RUN-DEC-010` অনুযায়ী Option A deployment model অনুমোদিত। Application workload hardened Linux VM-এ Docker Compose দিয়ে চালানো হবে। CI immutable container image তৈরি করবে এবং একই verified image digest environment-এর মধ্যে promote হবে। Initial model Kubernetes নয়; approved scale, availability বা organizational trigger পূরণ হলে আলাদা ADR দিয়ে managed orchestration বিবেচিত হবে।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### Environment topology

| Environment | Approved initial topology | Availability position |
|---|---|---|
| Local development | Developer machine-এ Docker Compose | Production data/credentials নিষিদ্ধ |
| CI | Ephemeral isolated containers | Test lifetime-এর পরে destroyed |
| Test/UAT | Dedicated hardened Linux VM এবং environment-specific Compose override | Non-production; approved test window |
| Pilot | Hardened Linux VM; monitored limited rollout | Accepted downtime এবং rollback plan প্রয়োজন |
| Production | Hardened Linux application VM(s), external load balancer/reverse proxy যেখানে একাধিক node | VM count approved RTO/RPO, load ও availability target দ্বারা নির্ধারিত |

- একটিমাত্র VM high availability নয় এবং single point of failure। Single-VM production শুধু formally accepted downtime/RTO এবং recovery plan থাকলে অনুমোদিত।
- Production go-live-এর আগে concurrent users, factory/site count, transaction throughput, batch/report load, RTO, RPO এবং availability target benchmark ও approve করতে হবে।
- Production PostgreSQL application container/VM-এর সঙ্গে co-located হবে না, approved temporary exception ছাড়া; managed বা dedicated database service ব্যবহার হবে।
- Production Redis managed/dedicated isolated service হবে; cache, queue এবং lock data-এর persistence/failover policy পৃথকভাবে নির্ধারিত হবে।
- Managed business file approved private Amazon S3-এ থাকবে; application VM local disk authoritative file storage নয়।

#### Approved service composition

Initial Compose topology logicalভাবে অন্তত নিচের workload আলাদা করবে:

```text
TLS edge / load balancer
        ↓
Web server / reverse proxy
        ↓
Laravel application container(s)
        ├── Queue worker container(s)
        ├── Scheduler container (single active execution)
        └── Observability integrations

External dependencies:
PostgreSQL + Redis + Amazon S3 + mail/integration providers
```

- React production asset version immutable application release-এর অংশ হবে।
- Web, application, worker এবং scheduler একই release digest/config compatibility অনুসরণ করবে।
- Queue worker process graceful stop/restart এবং bounded job timeout support করবে।
- Scheduler duplicate execution ঠেকাতে distributed lock/single-server control ব্যবহার করবে।
- Long-running report/import/export workload web request container থেকে পৃথক queue-তে চলবে।

#### Image and runtime controls

1. CI-approved source commit থেকে container image build হবে; production server source build করবে না।
2. Runtime, OS base এবং application dependencies version/digest pinned থাকবে।
3. Staging-verified exact image digest production-এ promote হবে; production tag rebuild নয়।
4. Image registry private হবে; pull identity least privilege এবং credential rotation অনুসরণ করবে।
5. Container non-root user-এ চলবে যেখানে প্রযুক্তিগতভাবে সম্ভব।
6. Application code filesystem read-only হবে; লিখন শুধু explicitly mounted ephemeral/runtime path-এ।
7. Production container-এ development dependency, debugger, test fixture বা source secret থাকবে না।
8. Health/readiness check, restart policy, resource reservation/limit এবং log rotation বাধ্যতামূলক।
9. Image vulnerability, secret, license এবং provenance/attestation gate CI policy অনুসরণ করবে।
10. Production Compose override development bind mount, exposed debug port এবং verbose error display সরিয়ে দেবে।

#### Network, TLS and secret controls

- Public ingress শুধু approved TLS endpoint দিয়ে হবে; database, Redis, worker এবং internal management port public হবে না।
- VM firewall/default-deny rule, restricted administration path এবং audited break-glass access থাকবে।
- Secret repository, image, Compose manifest বা CI log-এ রাখা যাবে না।
- Runtime secret approved secret manager/secured environment injection দিয়ে সরবরাহ হবে; rotation ও revocation test করতে হবে।
- Production `APP_DEBUG=false`; trusted proxy, secure cookie, HSTS এবং forwarded-header policy security review পাস করবে।
- Container-to-service connection TLS এবং least-privilege service credential ব্যবহার করবে যেখানে supported।
- Direct manual SSH deployment নিষিদ্ধ; emergency access time-bound, approved এবং audit logged হবে।

#### Release and rollback flow

```text
Approved commit/tag
        ↓
CI build + test + scan + sign/attest
        ↓
Push immutable image digest
        ↓
Deploy same digest to staging
        ↓
Smoke/UAT/security approval
        ↓
Pre-deployment backup and compatibility check
        ↓
Controlled database migration
        ↓
Production deployment + health/smoke verification
        ↓
Monitor or execute approved rollback/forward-fix
```

- Deployment operation idempotent এবং auditable হবে।
- Database migration আলাদা controlled step; application startup-এ uncontrolled automatic migration নয়।
- Destructive বা irreversible migration expand/migrate/contract pattern, backup, restore proof এবং explicit approval ছাড়া চলবে না।
- Backward-compatible release দিয়ে rolling/sequential node deployment support করতে হবে যেখানে multi-VM topology ব্যবহৃত।
- Rollback plan application image, configuration, database compatibility এবং queue payload compatibility cover করবে।
- Failed health check automatic traffic withdrawal/rollback policy trigger করবে; exact threshold operations runbook-এ approved হবে।

#### Operations, backup and observability

- Centralized structured logs-এ request/correlation ID, tenant-safe context এবং release version থাকবে; secret/PII redaction বাধ্যতামূলক।
- Application, queue, scheduler, database connection, Redis, disk, CPU, memory, latency, error rate এবং business-critical job monitoring থাকবে।
- Alert ownership, severity, escalation এবং acknowledgement target deployment runbook-এ নির্ধারিত হবে।
- VM configuration reproducible infrastructure automation দিয়ে সংজ্ঞায়িত হবে; console-only undocumented configuration নয়।
- OS/container security patch cadence, vulnerability SLA এবং maintenance window অনুমোদিত operations policy অনুসরণ করবে।
- Database backup, PITR যেখানে available, configuration backup এবং restore drill approved RPO/RTO পূরণ করবে।
- Application VM disposable হিসেবে design হবে; authoritative database/object data local VM lifecycle-এর ওপর নির্ভর করবে না।

#### Kubernetes/orchestration reconsideration triggers

নিচের এক বা একাধিক trigger material হলে managed orchestration option আলাদা ADR-এ মূল্যায়ন করতে হবে:

- approved availability target Compose/VM topology দিয়ে নিরাপদভাবে পূরণ হচ্ছে না;
- frequent multi-service independent deployments প্রয়োজন;
- sustained horizontal autoscaling বা বহু worker node প্রয়োজন;
- multiple engineering teams-এর namespace/policy isolation প্রয়োজন;
- multi-region/multi-cluster workload scheduling requirement অনুমোদিত;
- manual VM operations delivery reliability বা recovery objective বাধাগ্রস্ত করছে;
- managed Kubernetes-এর operational ownership, budget এবং expertise নিশ্চিত হয়েছে।

#### Required verification

- Clean VM থেকে reproducible provisioning এবং deployment।
- Staging-to-production identical image-digest promotion।
- Secret absence in image layers, manifests and logs।
- Non-root/read-only runtime এবং prohibited port exposure checks।
- Health/readiness, restart and graceful worker shutdown tests।
- Scheduler single-execution and distributed-lock test।
- Database migration success, failure and rollback/forward-fix rehearsal।
- Load, soak, queue backlog and resource-limit validation।
- VM/application failure and external dependency outage drills।
- Backup restoration and approved RPO/RTO measurement।
- Release audit trail and emergency-access audit verification।

#### Official references

- [Docker Compose in Production](https://docs.docker.com/compose/how-tos/production/)
- [Docker Compose File Merge](https://docs.docker.com/compose/how-tos/multiple-compose-files/merge/)
- [Kubernetes Production Environment Considerations](https://kubernetes.io/docs/setup/production-environment/)

### 4.11 Approved bootstrap-administrator lifecycle

`RUN-DEC-011` অনুযায়ী Option A one-time CLI bootstrap invitation অনুমোদিত। কোনো default, seeded, shared বা permanent bootstrap credential থাকবে না। Authorized operator audited command দিয়ে নির্দিষ্ট named individual-এর জন্য short-lived activation invitation তৈরি করবে। Successful activation ও handover-এর পরে bootstrap capability automatically retired থাকবে।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### Lifecycle

```text
Approved bootstrap request/ticket
        ↓
Authorized operator runs protected CLI command
        ↓
Named identity + scope + reason validated
        ↓
Cryptographically random single-use invitation created
        ↓
Secure out-of-band delivery and acknowledgement
        ↓
Recipient identity verification
        ↓
Password/passkey setup + mandatory MFA enrollment
        ↓
Named administrator account activated
        ↓
Invitation revoked and bootstrap capability locked
        ↓
Second named security administrator created and verified
```

#### Bootstrap creation rules

1. Production bootstrap শুধু protected CLI/application command দিয়ে হবে; public first-run web wizard থাকবে না।
2. Command শুধু approved deployment/administration context এবং authorized operator চালাতে পারবে।
3. Request-এ unique ticket/approval reference, intended person, verified email/employee identity, initial organization scope, reason এবং requester থাকবে।
4. Invitation অন্য active/pending identity, previously consumed request বা locked bootstrap state-এর সঙ্গে conflict করলে command fail closed করবে।
5. Command idempotency key/approval reference reuse detect করবে; retry duplicate administrator তৈরি করবে না।
6. Initial privilege minimum bootstrap administration scope হবে; costing, payroll, commercial, compliance বা business transaction posting/approval permission implicit নয়।
7. Source code, migration, seeder, image, Compose manifest বা environment template-এ admin username/password/token থাকবে না।
8. `admin`, `root`, `superadmin` বা অন্য shared human account নিষিদ্ধ। Service identity human administrator হিসেবে ব্যবহার করা যাবে না।

#### Invitation and secret controls

- Activation secret cryptographically secure random, single-use এবং issuance থেকে সর্বোচ্চ 30 মিনিট valid হবে।
- Database-এ raw secret রাখা যাবে না; versioned approved password-hashing/KDF mechanism দিয়ে verifier/hash সংরক্ষণ হবে।
- Secret log, audit payload, analytics, exception trace, CI output, shell history, support ticket বা email body-তে লেখা যাবে না।
- Invitation শুধু approved secret-delivery/out-of-band channel দিয়ে intended recipient-কে দেওয়া হবে; identity এবং delivery acknowledgement আলাদাভাবে recorded হবে।
- URL থাকলে TLS-only, exact environment/host-bound এবং sensitive referrer/cache leakage প্রতিরোধী হবে।
- প্রথম successful consumption, expiry, cancellation বা replacement-এ secret irrevocably invalid হবে।
- Repeated invalid/expired use rate-limit, audit এবং security alert trigger করবে।
- নতুন invitation issue করলে একই request-এর আগের pending invitation revoke হবে।

#### Activation requirements

1. Recipient identity bootstrap request-এর named identity-এর সঙ্গে exact match করতে হবে।
2. Activation-এর আগে invitation state, expiry, environment, intended identity এবং bootstrap lock atomically যাচাই হবে।
3. Strong password অথবা approved passkey setup এবং MFA enrollment সম্পূর্ণ না হওয়া পর্যন্ত account active হবে না।
4. Privileged production administrator-এর জন্য phishing-resistant authenticator supported হলে preferred/required policy হবে; exact authenticator and recovery policy security specification-এ approved হবে।
5. MFA recovery code শুধু একবার প্রদর্শিত হবে, hashed form-এ stored হবে এবং secure storage acknowledgement লাগবে।
6. Activation transaction invitation consume, user activate, role/scope assign এবং bootstrap lock atomically করবে; partial success reconcile/rollback হবে।
7. Activation-এর পরে existing sessions ছাড়া নতুন authenticated session issue হবে এবং security-sensitive action-এ recent re-authentication লাগবে।
8. User, role, permission, scope, factor enrollment, source context এবং correlation ID immutable audit event-এ থাকবে; secret value থাকবে না।

#### Retirement and handover

- First successful bootstrap activation-এর সঙ্গে initial bootstrap capability locked হবে।
- Bootstrap invitation create command locked state-এ defaultভাবে reject করবে।
- First named administrator approved process-এ কমপক্ষে দ্বিতীয় named security administrator তৈরি ও verify করবে, যেন এক-person dependency না থাকে।
- দুই named administrator shared credential ব্যবহার করবে না এবং তাদের routine business account থেকে privileged account আলাদা রাখা হবে।
- Initial temporary privilege থাকলে approved handover শেষে remove/replace হবে; permanent unrestricted privilege default নয়।
- Bootstrap mechanism daily administration বা emergency break-glass account নয়। Break-glass lifecycle, custody, monitoring এবং review আলাদা security policy/ADR-এ থাকবে।
- Dormant, transferred, terminated বা compromised administrator lifecycle centralized identity/offboarding control অনুসরণ করবে।

#### Controlled re-bootstrap and recovery

Bootstrap পুনরায় খোলা exceptional security operation:

1. Existing named admin recovery প্রথমে চেষ্টা করতে হবে।
2. Re-bootstrap-এর জন্য documented incident/change reference, business owner এবং security approval লাগবে।
3. Two-person control/separation of duties প্রয়োগ হবে; requester একা approve ও execute করতে পারবে না।
4. Time-bound unlock শুধু একটি intended invitation তৈরির অনুমতি দেবে এবং creation/timeout-এর পরে re-lock হবে।
5. Unlock, invitation, delivery, activation, privilege change ও re-lock high-severity audit/alert তৈরি করবে।
6. Suspected compromise হলে existing privileged sessions, tokens, factors এবং recovery artifacts revoke/review হবে।
7. Recovery শেষে security review, root-cause record এবং access recertification বাধ্যতামূলক।

#### Audit and monitoring events

- Bootstrap requested, approved, denied, unlocked and re-locked।
- Invitation issued, delivered/acknowledged, expired, revoked and consumed।
- Invalid, replayed, rate-limited and wrong-identity activation attempt।
- Administrator activated, MFA enrolled/reset and recovery code regenerated।
- Initial role/scope assigned, elevated, reduced or removed।
- Second named administrator created and verified।
- Privileged session/token issued, revoked and suspicious-use alert।

Audit record secret-free, append-only/tamper-evident এবং restricted security visibility অনুসরণ করবে।

#### Required tests and security gates

- Fresh installation-এ default/shared administrator অনুপস্থিতি।
- Unauthorized environment/operator CLI execution denial।
- Required ticket, named identity, scope এবং reason validation।
- Duplicate command/idempotency and concurrency race prevention।
- 30-minute expiry boundary, single-use and replay rejection।
- Raw token absence from database, logs, exception and audit output।
- Wrong identity/environment/host activation denial।
- MFA অসম্পূর্ণ থাকলে activation denial।
- Atomic activation, role assignment, token consumption and bootstrap lock।
- Successful activation-এর পরে bootstrap command rejection।
- Second named-admin handover and separate-account enforcement।
- Controlled two-person re-bootstrap, timeout and automatic re-lock।
- Session/token revocation and compromised-admin recovery rehearsal।
- Audit completeness, alert delivery and secret redaction verification।

#### Official references

- [OWASP Secrets Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html)
- [OWASP Multifactor Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Multifactor_Authentication_Cheat_Sheet.html)
- [OWASP Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html)
- [NIST SP 800-63B Authentication and Phishing Resistance](https://pages.nist.gov/800-63-4/sp800-63b.html)

### 4.12 Approved language and localization policy

`RUN-DEC-012` অনুযায়ী Option A localization-from-foundation policy অনুমোদিত। Web, mobile, notification এবং supported human-facing output selectable English/Bangla localization architecture অনুসরণ করবে। Machine contracts ও technical identifiers stable English থাকবে; business data-এর source language, legal meaning এবং audit history translation দ্বারা পরিবর্তিত হবে না।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED

#### Supported locales and fallback

| Concern | Approved rule |
|---|---|
| Supported locales | `en-BD` and `bn-BD` |
| Bootstrap/system default | `en-BD` |
| Organization default | Authorized configuration; supported locale only |
| User preference | Organization policy-এর মধ্যে individual override |
| Fallback | Requested locale → organization default → `en-BD` → controlled missing-translation error |
| Locale identifier | BCP 47 language tag |

- Locale নির্বাচন authentication/tenant context অনুযায়ী server-validated হবে।
- Unsupported or malformed locale silently arbitrary locale-এ যাবে না; approved fallback ও telemetry অনুসরণ করবে।
- User locale পরিবর্তন business data, stored currency, timezone বা source-language value পরিবর্তন করবে না।
- API client explicit supported locale চাইতে পারবে শুধু human-readable message/output-এর জন্য; machine code/field অপরিবর্তিত থাকবে।

#### UI and message rules

1. Normal application screen user-selected একটি locale দেখাবে; প্রতিটি label-এ fixed English+Bangla পাশাপাশি দেখানো default নয়।
2. Menu, page title, label, validation, error, notification, help text, empty state এবং accessibility text localization catalog থেকে আসবে।
3. Frontend/backend code-এ hard-coded user-facing sentence নিষিদ্ধ, approved technical/developer-only output ছাড়া।
4. Translation key stable, namespaced এবং module-owned হবে; display sentence key হিসেবে ব্যবহার করা যাবে না।
5. Variable interpolation typed/validated হবে; HTML/raw markup translation-এ defaultভাবে নিষিদ্ধ।
6. Plural, number, date, currency এবং unit formatting locale-aware library/CLDR data ব্যবহার করবে; manual string concatenation নয়।
7. Missing, stale বা unapproved translation production gate fail করবে; raw translation key end user-কে দেখানো যাবে না।
8. English ও Bangla layout, wrapping, truncation, keyboard navigation, screen-reader name এবং responsive behavior test করতে হবে।

#### Stable technical-contract policy

নিচের identifier এবং machine value English/ASCII ও locale-independent থাকবে:

- source-code symbol, class, function এবং database identifier;
- API route, request/response field এবং schema name;
- permission/role key এবং policy identifier;
- event, command, queue এবং integration topic name;
- machine-readable status, reason এবং error code;
- configuration/environment key;
- object-storage key এবং audit-event type;
- metric, log field এবং trace attribute name।

উদাহরণ:

```json
{
  "status": "APPROVED",
  "code": "ORDER_APPROVAL_COMPLETED",
  "message": "অর্ডার অনুমোদন সম্পন্ন হয়েছে"
}
```

`status` এবং `code` কখনো translate হবে না; `message` requested supported locale অনুযায়ী human-readable হবে। Business logic translated message/label compare করে চলবে না।

#### Business-data language policy

- Buyer/export-facing source data buyer-approved spelling ও ভাষায় সংরক্ষিত হবে।
- User-entered source value machine/AI translation দিয়ে overwrite করা যাবে না।
- Translated value প্রয়োজন হলে source value থেকে পৃথক field/translation record, locale, translator/reviewer, status এবং timestamps থাকবে।
- AI translation শুধু `DRAFT` suggestion; authorized human approval ছাড়া official value, label, report বা communication হবে না।
- Style, PO, SKU, barcode, HS code, color/size code, currency code এবং transaction reference translate হবে না।
- ব্যক্তি/প্রতিষ্ঠানের legal name approved legal form-এ থাকবে; alternate display/transliteration পৃথকভাবে traceable হবে।
- Free-text note language tag/locale ধারণ করতে পারবে, কিন্তু audit/approval history immutable থাকবে।
- Duplicate entity detection translated/transliterated value-এর ওপর একা নির্ভর করবে না।

#### Date, time, number, unit and currency rules

- Database/API canonical timestamp ISO 8601-compatible UTC instant হবে; relevant business timezone/offset আলাদাভাবে traceable থাকবে।
- UI user/organization timezone ও locale অনুযায়ী format করবে; stored instant mutate করবে না।
- Ambiguous numeric date যেমন `01/02/2026` critical UI/report-এ ব্যবহার করা যাবে না; ISO বা unambiguous localized month-name format লাগবে।
- Financial amount fixed-precision decimal এবং ISO 4217 currency code দিয়ে সংরক্ষিত হবে; binary floating point নয়।
- Measurement canonical unit/value-এ stored হবে; localized display conversion approved precision/rounding rule অনুসরণ করবে।
- Transaction reference, quantity entry, barcode, machine integration এবং export/commercial document Latin digits ব্যবহার করবে।
- Bangla narrative/UI label বাংলা হবে, কিন্তু locale formatting accounting value বা calculation semantics বদলাবে না।
- Parsing localized number/date input strict ও round-trip tested হবে; ambiguous input fail validation করবে।

#### Reports, documents and exports

প্রতিটি approved report/template manifest-এ output language নির্ধারিত থাকবে:

- English;
- বাংলা; অথবা
- explicitly approved bilingual layout।

Rules:

1. Buyer/export/commercial document buyer, bank, customs বা authority requirement অনুযায়ী সাধারণত English হবে।
2. Local statutory/compliance document applicable authority rule অনুযায়ী বাংলা/English হবে।
3. Report locale source business data-এর language বা legal spelling silently translate করবে না।
4. Bangla PDF/print-এ licensed, tested এবং embedded Unicode font ব্যবহার হবে।
5. PDF, print, Excel, barcode, label এবং mobile view-এর বাংলা glyph shaping/line-break visual QA বাধ্যতামূলক।
6. CSV/machine export UTF-8 এবং invariant approved schema/header ব্যবহার করবে; localized CSV আলাদা explicitly declared format হবে।
7. Report footer/metadata-তে template version, locale, timezone, generated time এবং generator identity থাকবে।
8. Digit, font বা translation failure official report release block করবে; rasterized text দিয়ে search/accessibility নষ্ট করা যাবে না।

#### Database, search and sorting

- Database, connection এবং export encoding UTF-8 হবে।
- Original stored spelling/searchable value সংরক্ষিত থাকবে; normalized search representation derivative হবে।
- English ও বাংলা search requirement representative UAT dataset দিয়ে validate হবে।
- PostgreSQL ICU collation field-specific DBA approval, index/performance test এবং upgrade/reindex plan ছাড়া ব্যবহার করা যাবে না।
- Primary key, foreign key, unique business code এবং integration identifier deterministic comparison ব্যবহার করবে।
- Case/accent/locale-insensitive search equality বা legal identity equality হিসেবে reuse করা যাবে না।
- Collation/ICU version change deployment migration impact হিসেবে detect, review এবং প্রয়োজনমতো reindex করতে হবে।
- Transliteration fuzzy search সহায়ক হতে পারে; authoritative match/authorization decision নয়।

#### Translation governance

- Product/Business approved bilingual ERP glossary terminology authority হবে।
- প্রতিটি key-এর owner module, English source, Bangla translation, context, status এবং last-reviewed version থাকবে।
- `DRAFT`, `REVIEWED`, `APPROVED`, `DEPRECATED` translation lifecycle থাকবে।
- Sensitive legal, commercial, costing, compliance এবং HR/payroll terminology domain approver review করবে।
- Translation change code review, screenshot/report impact এবং regression test অনুসরণ করবে।
- Deprecated key usage build/lint gate detect করবে; telemetry content secret/PII capture করবে না।
- New language যোগ করতে আলাদা scope, glossary, locale data, report coverage এবং UAT approval লাগবে।

#### Accessibility and content quality

- Page/document language metadata সঠিক BCP 47 tag ব্যবহার করবে।
- Locale switch accessible name ও keyboard operation support করবে।
- Bangla text image-এর মধ্যে embed করে UI label বানানো যাবে না।
- Translation concise, domain-correct এবং equivalent action/risk প্রকাশ করবে; security warning দুর্বলভাবে paraphrase নয়।
- Mixed-language technical term approved glossary অনুযায়ী consistent হবে।
- Truncation অর্থ বা amount/status লুকাতে পারবে না; tooltip একমাত্র access path নয়।

#### Required tests and release gates

- `en-BD` এবং `bn-BD` catalog completeness ও unused/deprecated key check।
- Fallback chain, invalid locale এবং tenant/user preference isolation।
- No hard-coded user-facing text lint/static analysis যেখানে enforceable।
- API machine code/field stability across locale requests।
- English/Bangla validation, authorization and conflict message rendering।
- Date/timezone, decimal, currency, unit and plural round-trip tests।
- Transaction code/barcode/identifier non-translation tests।
- Business source value preservation and approved-translation workflow।
- English/Bangla search, sort, normalization and unique-key safety tests।
- Responsive UI, accessibility and long-label overflow visual QA।
- PDF/print/Excel/CSV/barcode Unicode, font embedding and layout QA।
- Translation approval/audit trail and AI-draft non-publication test।
- Collation-version drift detection and reindex rehearsal যেখানে ICU index ব্যবহৃত।

#### Official references

- [W3C Language Tags and Locale Identifiers](https://www.w3.org/TR/ltli/)
- [Unicode Common Locale Data Repository](https://cldr.unicode.org/)
- [Unicode CLDR Number Symbols](https://cldr.unicode.org/translation/number-currency-formats/number-symbols)
- [PostgreSQL 18 Locale Support](https://www.postgresql.org/docs/18/locale.html)
- [PostgreSQL 18 Collation Definition](https://www.postgresql.org/docs/18/sql-createcollation.html)

### 4.13 Approved authentication security values

`DEC-021` অনুযায়ী Option A balanced enterprise authentication policy approved। Detailed controlled authority হলো [Security Baseline](../specifications/10_Security/Security_Baseline.md)।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED; Security conformance pending

| Control | Approved baseline |
|---|---|
| Password | Minimum 15, maximum support at least 128, Unicode/passphrase allowed, no composition rule, compromised/common blocklist |
| Password rotation | No periodic expiry; force only for compromise/recovery/authorized security action |
| Password storage | Calibrated Argon2id, unique salt, previous 5 reuse blocked |
| Login throttling | Progressive delay after 5 failures; 15-minute hold at 10 failures within 15 minutes; repeat triggers 1-hour hold/alert |
| Normal web session | 30-minute idle, 8-hour absolute, maximum 5 active sessions |
| Privileged session | 15-minute idle, 4-hour absolute, maximum 2 active sessions |
| Session renewal | Login/elevation and at least every 60 minutes |
| Privileged step-up | Authentication age no more than 5 minutes plus approved MFA for designated protected actions |
| Password reset | 15-minute, single-use, securely stored token; no automatic login; sessions/mobile tokens revoked on success |
| Mobile Sanctum token | Maximum 8 hours/one shift; explicit abilities; no initial refresh token; secure device storage and remote revocation |

`OPEN-POL-001` is resolved by DEC-021। MFA classification DEC-022 এবং maker-checker DEC-024-এ resolved। DEC-021 নিজে কোনো account, role, code বা infrastructure তৈরি করে না।

#### Required verification

- Password boundary, blocklist, history and Argon2id benchmark tests।
- Enumeration-safe throttling and hold-window tests।
- Normal/privileged idle, absolute, renewal and concurrency tests।
- Cookie, CSRF, logout, expiry and revocation tests।
- Step-up age/MFA and atomic failure tests।
- Reset expiry, single-use, replay and session/token revocation tests।
- Mobile token ability, expiry and remote-revocation tests।
- Audit completeness and secret redaction tests।

### 4.14 Approved risk-tiered MFA and recovery policy

`DEC-022` অনুযায়ী Option A risk-tiered MFA policy approved। Detailed controlled authority হলো [Security Baseline](../specifications/10_Security/Security_Baseline.md#61-approved-risk-tiered-mfa-policy--dec-022)।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED; Security/UX/Operations conformance pending

| Tier | Covered roles/users | Approved requirement |
|---|---|---|
| Tier 1 | Bootstrap, System/Security Admin, MFA recovery admin, privilege/scope/secret authority, break-glass and ERP-affecting infrastructure admin | Phishing-resistant WebAuthn/FIDO2 mandatory; at least two independent authenticators including one hardware/roaming key; TOTP alone rejected |
| Tier 2 | Organization Admin, sensitive auditor/approver, Finance/Costing/Commercial/Compliance/HR and high-impact operational roles | MFA mandatory; WebAuthn preferred, governed TOTP transitional fallback |
| Tier 3 | Routine office/read-only/shop-floor/self-service users | Organization-configurable or risk-triggered MFA |

Approved recovery boundary:

- 10 single-use saved recovery codes, at least 128-bit random each, hashed at rest;
- Tier-1 recovery requires remaining WebAuthn factor or verified identity plus two-person Security approval;
- one recovery code/helpdesk operator alone cannot restore Tier-1 access;
- reset revokes affected sessions/tokens/factor and restricts the account until approved re-enrollment;
- 24-hour elevated monitoring follows exceptional Tier-1 recovery;
- SMS/voice/email OTP is not approved privileged MFA; security questions are prohibited;
- biometric template remains local to authenticator/device, never stored by ERP server।

`OPEN-POL-002` is resolved by DEC-022। Maker-checker routing is resolved by DEC-024।

#### Required verification

- Role-to-tier classification and enforcement tests।
- WebAuthn enrollment/login/step-up/origin/RP-binding/revocation tests।
- Tier-1 two-authenticator minimum and TOTP-only denial।
- TOTP window, drift, replay and encrypted-seed tests।
- Recovery-code randomness, hash, single-use and regeneration tests।
- Tier-1 two-person recovery, restricted state, notifications and monitoring evidence।

### 4.15 Approved tiered audit lifecycle policy

`DEC-023` অনুযায়ী Option A tiered audit retention, archive, legal-hold এবং verified-purge policy approved। Detailed controlled authority হলো [Security Baseline](../specifications/10_Security/Security_Baseline.md#13-approved-audit-lifecycle--dec-023)।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED; Legal/Tax/Compliance, Security, DBA and Architecture conformance pending

| Class | Approved boundary | Hot/searchable | Total retention |
|---|---|---:|---:|
| `AUD-SEC` | Authentication telemetry | 12 months | 2 years |
| `AUD-PRIV` | Privilege, scope, recovery, secret, export, hold and purge events | 24 months | 7 years |
| `AUD-CORE` | Core identity, organization, master/configuration lifecycle | 12 months | 7 years |
| `AUD-TXN` | Transaction, genealogy, quality and shipment audit | 24 months | 7 years |
| `AUD-STAT` | Finance/tax/payroll/customs/bond/commercial/compliance evidence | 24 months | 12 years or longer applicable legal/contract/hold period |
| `AUD-OPS` | Non-audit operational/debug logs | 30 days | Maximum 90 days |

Archive package encrypted, checksum/manifest verified, tenant-scoped এবং legal-hold aware হবে। Active hold expiry/purge override করবে। Purge retention expiry, no hold/dispute/investigation এবং archive verification ছাড়া চলবে না। Privileged/statutory purge DEC-024 MC-1 approval অনুসরণ করবে।

`OPEN-POL-003` is resolved by DEC-023। এই decision application scaffold, migration, lifecycle job, bucket mutation বা production purge authorize করে না।

#### Required verification

- Lifecycle-class mapping and boundary tests।
- Hot-to-archive completeness, manifest/checksum and retrieval tests।
- Legal-hold authorization, no-expiry and purge-block tests।
- Purge eligibility, dry-run, bounded-batch, maker-checker and certificate tests।
- Encryption-key lifetime, Object Lock governance-bypass and export-expiry tests।

### 4.16 Approved risk-tiered maker-checker policy

`DEC-024` অনুযায়ী Option A risk-tiered privileged-access maker-checker policy approved। Detailed controlled authority হলো [Security Baseline](../specifications/10_Security/Security_Baseline.md#14-approved-privileged-access-maker-checker-policy--dec-024)।

Approval date: 2026-07-26  
Approved by: Project Owner/User  
Decision status: APPROVED; Security, Business/Product, Architecture and UX/Operations conformance pending

| Class | Approved boundary | Control |
|---|---|---|
| MC-1 | System/Security/recovery/break-glass, privileged templates, global scope, audit/hold/purge/retention-bypass, key/secret/security authority and privileged support | Named maker + independent non-target Security checker; Tier-1 MFA step-up within 5 minutes |
| MC-2 | Organization Admin and Finance/Costing/Commercial/Compliance/HR/Payroll/sensitive audit/approval or scope expansion | Named maker + independent Business/Data Owner or Security checker; approved MFA step-up within 5 minutes |
| MC-0 | Revoke/reduce, lock/suspend/deactivate, expiry and pre-approved Tier-3 job profile inside existing scope | Immediate authorized action; reason, notification and immutable audit; no checker delay |

Self-grant/self-approval prohibited। Pending request 24 ঘণ্টায় expire করবে; material change prior approval invalidate করবে; approved request একবার atomically apply হবে। Emergency access authorized Incident Commander-এর জন্য সর্বোচ্চ 60 মিনিট, Tier-1 WebAuthn, incident reference, real-time alert, automatic revoke এবং 4 ঘণ্টার মধ্যে independent review-এ সীমাবদ্ধ। Permanent privilege, self-recovery, audit disable, legal-hold removal, key deletion বা retention bypass emergency path-এ নিষিদ্ধ। MC-1 access 90 দিনে এবং MC-2 access 180 দিনে review হবে।

`OPEN-POL-004` is resolved by DEC-024। এই decision code, migration, account, assignment বা emergency access create করার execution authority দেয় না।

#### Required verification

- MC classification, maker/checker/target separation and self-grant denial।
- Checker permission/scope, five-minute step-up and 24-hour expiry।
- Material-change invalidation, one-time atomic apply and partial-failure rollback।
- Immediate MC-0 revocation and privileged-reinstatement routing।
- Emergency prohibited-action, 60-minute auto-revoke and four-hour review।
- 90/180-day recertification and termination/transfer review।

### 4.17 Approved governed-hybrid routine user provisioning

`DEC-025` অনুযায়ী Option A governed hybrid routine provisioning source and lifecycle approved। Detailed controlled authority হলো [Security Baseline](../specifications/10_Security/Security_Baseline.md#15-approved-governed-hybrid-routine-provisioning--dec-025)।

Approval date: 2026-07-27  
Approved by: Project Owner/User  
Decision status: APPROVED; Product, Security, HR/Integration and Architecture conformance pending

| Population/boundary | Approved source | Authority rule |
|---|---|---|
| Current Foundation/Core routine user | Audited named local invitation | Sponsor/operator, intended identity, organization scope and effective period recorded; public self-registration prohibited |
| Employee after separately approved integration | HR joiner/mover/status/leaver event | HR supplies employment facts; ERP independently approves account linkage, role, permission and scope |
| SSO/IdP user | IdP authentication only | No automatic account/entitlement without approved SCIM/API; JIT privilege or scope grant prohibited |
| Contractor/auditor/buyer representative/non-employee | Governed local invitation | Named sponsor, bounded effective period and expiry/review required |

Lifecycle হবে `authorized source/sponsor request → identity match/collision check → invited/pending → verified activation → active → mover reconciliation → suspended/deactivated → historical identity retained`। Email similarity alone identity link করবে না। Ambiguous/stale/out-of-order source event fail closed reconciliation-এ যাবে। Local invitation named, single-use এবং expiring হবে; reissue আগের pending invitation revoke করবে। Exact routine invitation expiry/delivery SLA RP-002 atomic control approval-এ নির্ধারিত হবে; bootstrap-এর 30-minute value অনুমান করে reuse করা যাবে না।

ERP role, permission, tenant/company/factory/unit scope, account status এবং DEC-024 MC classification-এর final authority থাকবে। Pre-approved Tier-3 profile existing scope-এ MC-0 হতে পারে; MC-1/MC-2 grant approved checker flow অনুসরণ করবে। Mover event obsolete access immediately remove করবে এবং replacement elevation আলাদা request হবে। Termination/contract-end/offboarding session/token ও pending invitation/access request revoke করে account suspend/deactivate করবে, কিন্তু historical user/transaction/audit reference hard-delete করবে না। Manual/source-outage exception named, reasoned, time-bound, audited এবং recovery-এর পরে reconciled হবে।

`OPEN-POL-005` is resolved by DEC-025। Current Core slice-এ HR/SCIM/SSO integration implementation যোগ হয়নি; separately approved integration contract ছাড়া তা excluded থাকবে। এই decision code, migration, account, invitation, external connection, role বা scope assignment তৈরি করার execution authority দেয় না।

#### Required verification

- Named invitation issue/reissue/revoke/expire/consume এবং intended-identity tests।
- Duplicate/collision, source provenance এবং fail-closed reconciliation tests।
- Mover obsolete-access removal এবং MC-1/MC-2 replacement-grant routing।
- Leaver session/token/pending-request revocation এবং historical-reference retention।
- Future approved HR/SCIM idempotency, version/order এবং SSO-without-provisioning denial tests।

### 4.18 Approved first-affected-module mandatory buyer scope

`DEC-026` অনুযায়ী Option A approved: buyer-scoped authorization Foundation/Core implementation slice থেকে excluded থাকবে এবং প্রথম affected module `MOD-002 Merchandising` থেকে mandatory হবে। Detailed controlled authority হলো [Security Baseline](../specifications/10_Security/Security_Baseline.md#16-approved-first-affected-module-buyer-scope--dec-026)।

Approval date: 2026-07-27  
Approved by: Project Owner/User  
Decision status: APPROVED; Product, Business, Security and Architecture conformance pending

Effective buyer-linked access হবে:

```text
Atomic Permission
∩ Active Tenant/Organization Scope
∩ Active Buyer Assignment
∩ Record Status/Sensitivity Controls
```

Buyer assignment organization authority শুধু narrow করবে; tenant/company/factory/unit scope expand করতে পারবে না। Buyer-scoped role-এর active assignment না থাকলে access fail closed হবে। Explicit `all authorized buyers` oversight/management scope আলাদা grantable authority হবে; role name, UI filter বা client-supplied `buyer_id` থেকে infer করা যাবে না।

MOD-002 inquiry, style, costing, quotation, sample এবং order-handoff buyer lineage বহন করবে। পরবর্তী Order/TNA/material/production/quality/shipment record controlled lineage থেকে buyer scope inherit করবে। API list/detail/mutation, search, report, export, background job, cache এবং event একই server-side scope প্রয়োগ করবে। Orphan/conflicting lineage protected processing block ও reconciliation করবে। Sensitive costing/margin buyer scope pass করলেও আলাদা permission/masking ছাড়া দৃশ্যমান হবে না।

Buyer-portfolio assignment effective period, reason, grant/revoke actor এবং audit রাখবে এবং applicable DEC-024 MC classification অনুসরণ করবে। Core শুধু module-contributed scope constraint-এর fail-closed extension boundary রাখবে; buyer table, assignment বা business workflow Core slice-এ implement করবে না।

`OPEN-POL-006` is resolved by DEC-026 এবং `CORE-OPEN-008` Foundation/Core-এর জন্য closed। এই decision code, schema, migration, assignment, endpoint বা UI create করার execution authority দেয় না। MOD-002 atomic specification এবং পৃথক execution approval ছাড়া buyer-scope implementation শুরু হবে না।

#### Required verification

- Permission/organization/buyer-assignment intersection এবং no-assignment fail-closed tests।
- Cross-buyer list/detail/mutation/search/report/export/background-job/cache isolation।
- Buyer-lineage inheritance এবং orphan/conflict rejection।
- Explicit all-buyers authority, assignment grant/revoke/expiry এবং audit evidence।
- Sensitive costing/margin permission ও masking tests।

### 4.19 Approved staged balanced enterprise performance baseline

`DEC-027` অনুযায়ী Option A staged balanced enterprise baseline approved। Detailed controlled authority হলো [Performance Baseline](../specifications/11_Testing_UAT/Performance_Baseline.md)।

Approval date: 2026-07-27  
Approved by: Project Owner/User  
Decision status: APPROVED; Product, Architecture, Operations and QA/Performance conformance plus executable evidence pending

Approved Core profile: 1 tenant, 5 companies, 10 factories, 250 units/departments, 5,000 named users, 500 concurrent authenticated sessions, 150 steady/300 peak active users এবং 75 steady/150 peak requests per second। Request mix 70% read, 25% write এবং 5% authentication/administration। Dataset-এ 50,000 organization assignments, 10 million hot audit events, 100,000 eligible list records, 30-day/1-million-candidate audit query এবং 100,000-row export থাকবে।

Reference acceptance environment: 8-vCPU/16-GB application-and-worker VM, dedicated 8-vCPU/32-GB SSD-backed PostgreSQL, dedicated 2-vCPU/4-GB Redis এবং separate load generator। এটি production sizing/HA authority নয়।

| Operation class | P50 | P95 | P99 |
|---|---:|---:|---:|
| Simple detail/reference read | <=300 ms | <=750 ms | <=1.5 s |
| Normal paginated list/search | <=600 ms | <=1.5 s | <=3 s |
| Normal create/update/status command | <=500 ms | <=1.5 s | <=3 s |
| Login/context switch | <=750 ms | <=2 s | <=3 s |
| Complex audit query | <=1.5 s | <=3 s | <=5 s |
| Core UI interactive-ready | <=1.5 s | <=3 s | <=5 s |

Unexpected server error `<0.5%`, unexpected timeout `0%` এবং scope/correctness exposure `0` হতে হবে। 100,000-row authorized export 30 seconds-এর মধ্যে start ও 5 minutes-এর মধ্যে complete হবে। 30-minute steady, 10-minute peak এবং 2-hour soak চলবে; soak degradation সর্বোচ্চ 20%, resource leak শূন্য এবং peak শেষে 5 minutes-এর মধ্যে steady P95 restore হবে। তিনটি reproducible run-এর median performance pass করবে; প্রতিটি run correctness/security gate pass করবে।

Future module order/style/SKU, scan, transaction, planning horizon, report range এবং attachment workload আলাদা additive profile যোগ করবে; Core baseline silently weaken করা যাবে না। `OPEN-POL-007` এবং `CORE-OPEN-009` DEC-027-এ resolved। এই decision production sizing, RTO/RPO, code, infrastructure, seed বা load-test script execution authorize করে না।

#### Required verification

- Fixed environment/dataset/version এবং request-mix evidence।
- Operation-class P50/P95/P99, throughput, error ও timeout gates।
- Export start/completion এবং authorization-scope verification।
- Steady/peak/recovery/soak resource-leak ও degradation tests।
- Three-run reproducibility এবং every-run correctness/security evidence।

### 4.20 Approved routine invitation values and BRG-RP-002 content execution

`DEC-028` অনুযায়ী routine invitation 24 hours valid; dispatch attempt 5 minutes-এর মধ্যে এবং provider outcome 30 minutes-এর মধ্যে record হবে। Reissue previous pending invitation atomically revoke করবে, rolling 24 hours-এ maximum 3 attempts permit করবে এবং two expiries/three delivery failures-এর পরে sponsor/operator review ছাড়া further issue block করবে। Sponsored non-employee grant maximum 90 days; earlier contract end wins, 14/3-day reminders হবে, expiry-তে automatic deactivation/session-token/pending-request revocation হবে এবং renewal automatic নয়।

Approval date: 2026-07-27  
Approved by: Project Owner/User  
Decision status: APPROVED; Product, Security and Operations/HR conformance pending

Approved documentation execution অনুযায়ী `BRG-RP-002` content completed as review-ready controlled draft:

- legacy compound `CORE-FR-001..021` এবং `CORE-NFR-001..005` new meaning-এ reuse না করে superseded mapping দেওয়া হয়েছে;
- `CORE-FR-101..196` এবং `CORE-NFR-101..119` atomic catalog তৈরি হয়েছে;
- `CORE-RULE-001..025`, `CORE-ERR-001..020` এবং state/exception/rollback/audit workflows নির্ধারিত হয়েছে;
- atomic permission catalogue, role templates, tenant/company/factory/unit/department scopes, MC/MFA separation contract তৈরি হয়েছে;
- `CORE-UI-001..014` field/action/state/error/permission contract তৈরি হয়েছে;
- grouped RTM superseded হিসেবে marked; atomic RTM RP-005-এ হবে;
- physical data types/constraints RP-003, OpenAPI operations/schemas RP-004 এবং executable tests/evidence RP-005-এ থাকবে।

RP-002 content execution application code, migration, endpoint, UI component, seed, account/invitation বা infrastructure create করেনি। Product, Business, Security, Architecture এবং Frontend/UX conformance approval না হওয়া পর্যন্ত RP-002 implementation authority নয় এবং RP-003 dependency gate pass নয়।

#### Required conformance review

- Business/Product: actor, field, lifecycle, exception এবং user-impact completeness।
- Security: permission/scope, MFA/MC, invitation, recovery, audit/hold/purge separation।
- Architecture: module boundary, stable error, concurrency/idempotency এবং downstream contract fitness।
- Frontend/UX: field/action/state, accessibility, localization এবং safe denied/error experience।

### 4.21 Approved RP-002 v1.1 targeted remediation — DEC-029..037

Project Owner/User 2026-07-27-এ নয়টি atomic remediation decision approve করেছেন:

1. `DEC-029`: normalized verified login/email-এর platform-global canonical identity; authorization আলাদা tenant membership/role/scope grant।
2. `DEC-030`: Floor, Line এবং Department Unit-এর first-class sibling child; Core কোনো Line-to-Floor association define করবে না, optional operational association first affected Production/Planning contract-এ non-authorizing boundary হিসেবে আসবে।
3. `DEC-031`: inline priority/actor/scope plus governed source/rationale/acceptance traceability catalogue।
4. `DEC-032`: DEC-021/022 security values independently enforceable atomic FR/NFR।
5. `DEC-033`: invitation escalation operator-maker plus independent Security checker; clearance limit reset/issue করে না।
6. `DEC-034`: sponsored renewal immutable separately approved successor grant।
7. `DEC-035`: bootstrap issue protected CLI/operator authority, application RBAC নয়; setup-এর পরে permanently sealed।
8. `DEC-036`: reset, MFA এবং session-এর explicit end-to-end state machine।
9. `DEC-037`: initial routine invitation-এ mandatory structured business reason।

Approved documentation execution-এ existing IDs-এর meaning অপরিবর্তিত রেখে `CORE-FR-197..231`, `CORE-NFR-120..138`, `CORE-RULE-026..031`, `CORE-ERR-021..036`, Floor/Line scopes/permissions, `CORE-UI-015..016` এবং authentication UI states যোগ হয়েছে। `Requirement_Traceability_Catalog.md` প্রতিটি exact BR/FR/NFR ID-কে metadata profile ও deterministic acceptance topic দেয়; executable test mapping RP-005 পর্যন্ত blocked।

এই execution documentation-only। কোনো source code, migration, endpoint/OpenAPI implementation, UI component, test, seed, account, invitation বা infrastructure পরিবর্তন হয়নি। RP-002 status `v1.1 REMEDIATED — SPECIALIST CONFORMANCE PENDING`; agent নিজে Product/Business/Security/Architecture/Frontend-UX approval ঘোষণা করেনি।

### 4.22 RP-002 v1.2 conformance correction

Project Owner/User-এর explicit documentation-only approval অনুযায়ী v1.1 desk-review-এর তিনটি residual mismatch correct হয়েছে:

- প্রতিটি current `CORE-BR-*`, `CORE-FR-*` এবং `CORE-NFR-*` row-এ explicit `Priority`, `Primary actor` এবং `Scope` metadata যোগ হয়েছে; section profile আর inline metadata-এর বিকল্প নয়।
- remaining DEC-021/022 controls `CORE-NFR-139..148` হিসেবে atomize হয়েছে: full/Unicode password handling, non-recoverability, successful-login counter reset, privileged attack alert, governed hold release, complete authenticator allow/prohibit boundary, factor-change metadata/notification/audit, Tier-1 monitoring/cooling, Argon2id migration এবং Tier-2/3 recovery boundary।
- Core UI/DB/permission/rule authority থেকে Line-to-Floor operational association সরানো হয়েছে। Core hierarchy শুধু Unit-এর first-class sibling Floor/Line/Department রাখে; optional association first affected Production/Planning module-এর future non-authorizing contract।

Correction কোনো নতুন policy/decision, code, migration, API implementation, UI component বা executable test authorize করেনি। Status `RP-002 v1.2 CONFORMANCE-CORRECTED — SPECIALIST CONFORMANCE PENDING`।

### 4.23 Project Owner RP-002 desk acceptance and RP-003 planning authority

2026-07-27-এ Project Owner/User `RP-002 v1.2` desk-conformance result accept করেছেন। Product, Business, Security, Architecture এবং Frontend/UX named specialist sign-off এখনো pending এবং এই acceptance সেগুলো complete হিসেবে দাবি করে না।

একই approval শুধু documentation-only `RP-003` physical Core data-dictionary planning authorize করেছে। [RP-003 Plan](RP-003_CORE_PHYSICAL_DATA_DICTIONARY_PLAN_Bilingual.md) deliverables, work-package sequence, atomic decision queue, validation এবং DBA/Security/Architecture gate নির্ধারণ করে। এটি physical dictionary execution, table/column choice, SQL/DDL, migration, model, seed, test বা implementation authorize করে না। প্রথম required atomic topic `RP003-SUB-001` canonical identity/tenant-membership physical separation।

### 4.24 Approved RP-003 atomic decisions and physical dictionary execution

Project Owner/User `RP003-SUB-001..010` Option A approve করেছেন; controlled register-এ `DEC-038..047` হিসেবে synchronized। Approved documentation-only execution-এ validation-complete 44-table `CORE-DB-101..144` physical dictionary, named constraint/index/RLS/sensitivity/retention/partition/migration-order control catalogue এবং physical DB traceability তৈরি হয়েছে।

Legacy logical `CORE-DB-001..011`-এর explicit atomic disposition আছে; এগুলো migration/table ID নয়। Global canonical identity/tenant membership separation, typed organization tables/path, named code checks, half-open exclusion ranges, transaction-local tenant context, dedicated auth/provisioning lifecycles, UUIDv7 partitioned audit এবং typed setting values approved choices অনুযায়ী applied। Core-তে Line-to-Floor relationship নেই।

Execution কোনো executable DDL/SQL, migration, model, seed, database role credential, test বা application code তৈরি করেনি। Original package পরবর্তী targeted remediation-এ 47 এবং engineering-feasibility remediation-এ 49 physical table (`CORE-DB-101..149`) হয়েছে। DEC-057 complete code classification, DEC-058 global approval evidence, DEC-059 dual-key blind-index rotation এবং DEC-060 Laravel/RLS transaction boundary controlled হয়েছে। Status `RP-003 v1.3 VALIDATION/SPECIALIST CONFORMANCE PENDING`; RP-004 এবং implementation এখনো blocked।

### 4.25 Approved engineering-feasibility remediation — DEC-057..060

2026-07-28 Project Owner/User ENG-H03..H06 Option A documentation-only remediation approve করেছেন। Applied boundary:

- every physical `code(n)` is ENUM, CATALOGUE or STANDARD-classified with named enforcement;
- global privileged setting/security change uses CORE-DB-148, never tenant `access_requests`;
- canonical identity lookup uses CORE-DB-149 active/previous keyed-HMAC versions with collision-safe backfill and governed retirement;
- tenant Laravel command/query/job uses explicit transaction-local PostgreSQL context under the [Laravel/RLS Integration Contract](RP-003_LARAVEL_RLS_INTEGRATION_CONTRACT_Bilingual.md);
- web-session current-assignment FK target tuple and grouped FK declarations are corrected/expanded;
- no source code, SQL, migration, seed, OpenAPI or infrastructure was created.

These approvals authorize controlled documentation alignment only. Actual framework classes, database objects, key operations and tests require RP-003 specialist acceptance, RP-004/RP-005 completion, RP-006 approval and explicit execution authority.

### 4.26 RP-003 conditional gate acceptance and RP-004 planning

2026-07-28-এ Project Owner Abdul Khaled GE-001 non-independent multidisciplinary RP-003 review result accept করেছেন। Checklist `60/60`, recommendations `5/5`, reviewer identity/date complete এবং `RP003-REV-F-001..009` Low/treatment-approved। RP-003 conditional documentation gate result `PASS-WITH-RISK`; এটি independent specialist conformance বা implementation GO নয়।

[RP-004 Core OpenAPI Plan](RP-004_CORE_OPENAPI_PLAN_Bilingual.md) documentation-onlyভাবে তৈরি হয়েছে। Plan future operation inventory, shared schemas/security, tenant context, idempotency/concurrency, error/audit mapping, physical/atomic traceability, parser/lint validation এবং review gates নির্ধারণ করে। কোনো OpenAPI YAML/JSON, route, controller, code, SQL, migration, seed, test বা infrastructure তৈরি হয়নি। পরবর্তী permitted action শুধু plan review এবং approval পেলে `RP004-DEC-001` operation-inventory options preparation।

Project Owner Abdul Khaled plan approve করেছেন। [RP004-DEC-001 Options](RP-004_DECISION_OPTIONS_Bilingual.md)-এ one-pass complete inventory (A), staged domain-slice inventory with final freeze (B), এবং minimum bootstrap/auth-first partial inventory (C) তুলনা করা হয়েছে; Option B selected। এই approval শুধু documentation inventory execution authorize করে; OpenAPI authoring এবং implementation authorized নয়।

Project Owner Option B approve করেছেন। [Core Operation Inventory](RP-004_CORE_OPERATION_INVENTORY_Bilingual.md)-তে shared registry এবং Slice 1 authentication/session/protected-bootstrap boundary-এর 23 candidate operation, 7 explicit non-API disposition, atomic coverage index ও 5 open review question নথিভুক্ত হয়েছে। Slice status `DRAFT — NON-AUTHORITATIVE`; final cross-slice reconciliation/freeze এবং OpenAPI authoring আলাদাভাবে gated।

[RP004-DEC-002..010 Options](RP-004_DECISION_OPTIONS_002_010_Bilingual.md)-এ dialect/layout, authentication schemes, tenant context, idempotency, concurrency, pagination, envelope/error, governance metadata এবং breaking-change governance-এর A/B/C comparison ও recommended batch প্রস্তুত হয়েছে। Project Owner selection ছাড়া remaining inventory freeze বা OpenAPI authoring শুরু হবে না।

### Decision deliverable

প্রতিটি approved decision-এর জন্য ADR বা decision-register entry থাকতে হবে:

```text
Decision ID
Context
Options considered
Selected option
Rationale
Security impact
Database impact
API/UI impact
Migration impact
Approvers
Approval date
Effective version
```

---

## 5. Target Development Lifecycle / উন্নয়ন জীবনচক্র

প্রতিটি feature বা module নিচের lifecycle অনুসরণ করবে:

```text
Requirement Analysis
→ Business Workflow
→ Data Model
→ API Contract
→ UI Specification
→ Security Review
→ Test Design
→ User Approval
→ Database Implementation
→ Backend Implementation
→ Frontend Implementation
→ Integration
→ Automated Validation
→ UAT
→ Release Approval
→ Deployment
→ Monitoring and Support
```

কোনো dependency layer বাদ দেওয়া যাবে না।

---

## 6. Phase 0 — Specification and Decision Readiness

### 6.1 Objective

Development শুরু করার আগে scope, architecture, data এবং security ambiguity দূর করা।

### 6.2 Activities

1. সব conflicting technology এবং architecture statement register করা।
2. `RUN-DEC-001` থেকে `RUN-DEC-012` review ও approve করা।
3. MVP এবং Phase 2/3 scope অনুমোদন করা।
4. Core module-এর atomic requirement তৈরি করা।
5. Requirement IDs globally unique কি না যাচাই করা।
6. Core physical data dictionary তৈরি করা।
7. Core OpenAPI contract তৈরি করা।
8. Core UI field/action/state specification তৈরি করা।
9. Core test cases executable detail-এ লেখা।
10. Atomic RTM তৈরি করা।

### 6.3 Required Core traceability

```text
Business Goal
→ CORE-BR-xxx
→ CORE-FR-xxx / CORE-NFR-xxx
→ CORE-RULE-xxx
→ CORE-DB-xxx
→ CORE-API-xxx
→ CORE-UI-xxx
→ CORE-AC-xxx
→ CORE-TC-xxx
→ Release
```

### 6.4 Exit criteria

- Core scope approved।
- Required decisions approved।
- Open critical issue শূন্য।
- Core DB/API/UI/test specification reviewed।
- Core RTM atomic এবং complete।
- Foundation implementation plan explicitly approved।

---

## 7. Phase 1 — Executable Repository Bootstrap

### 7.1 Approved logical structure

`RUN-DEC-006` অনুযায়ী approved monorepo target structure:

```text
/
├── backend/
├── web/
├── mobile/
├── infrastructure/
│   ├── docker/
│   ├── nginx/
│   ├── monitoring/
│   └── backup/
├── contracts/
│   ├── openapi/
│   ├── events/
│   ├── schemas/
│   └── examples/
├── specifications/
├── docs/
├── development/
├── tests/
│   ├── contract/
│   ├── e2e/
│   ├── performance/
│   └── security/
├── scripts/
├── .github/
├── .env.example
├── compose.yml
└── README.md
```

### 7.2 Backend bootstrap

- Approved Laravel/PHP versions pin করতে হবে।
- PostgreSQL connection configure করতে হবে।
- Redis cache/queue configure করতে হবে।
- Standard JSON response এবং error envelope implement করতে হবে।
- Correlation ID middleware implement করতে হবে।
- Authentication baseline package configure করতে হবে।
- Permission এবং activity/audit package approval অনুযায়ী configure করতে হবে।
- Health এবং readiness endpoints দিতে হবে।
- Static analysis, formatter এবং test runner configure করতে হবে।

### 7.3 Web bootstrap

- React + TypeScript strict mode।
- Approved component library ও Tailwind theme।
- Routing, error boundary এবং authentication shell।
- Approved server-state client।
- Standard form, table, drawer/modal, notification এবং permission components।
- Accessibility এবং responsive baseline।
- Unit/component/e2e test configuration।

### 7.4 Mobile boundary

Mobile Phase 2 হলে এই phase-এ production feature নয়। শুধু:

- API compatibility boundary;
- token/security decision;
- device identity strategy;
- barcode scanner abstraction;
- offline-sync ADR placeholder;
- future directory/package boundary।

### 7.5 Infrastructure bootstrap

- Local containers: backend, web, PostgreSQL, Redis এবং mail/testing service।
- Secret-free `.env.example`।
- Persistent development volumes।
- Migration এবং seed commands।
- One-command local startup।
- Structured logs।
- Health checks।
- Backup এবং restore smoke commands।

### 7.6 CI quality gates

প্রতিটি pull request-এ:

- dependency installation;
- formatting check;
- lint/static analysis;
- backend unit/feature tests;
- frontend unit/component tests;
- production build;
- migration validation;
- dependency/security scan;
- secret scan;
- OpenAPI validation;
- documentation link/ID validation।

### 7.7 Exit criteria

- Fresh checkout documented command দিয়ে run করে।
- CI pipeline pass করে।
- Empty database migration/seed cycle সফল।
- Health/readiness endpoints pass।
- Backup/restore smoke test pass।
- কোনো secret repository-তে নেই।

---

## 8. Phase 2 — Core Foundation Vertical Slice

### 8.1 Scope

```text
System Initialization
→ Company
→ Factory/Unit
→ User
→ Authentication
→ Roles and Permissions
→ Organization Data Scope
→ Audit Events
→ System Settings
→ Menu and Basic Dashboard
```

### 8.2 Database work

Approved physical data dictionary অনুযায়ী:

- organization hierarchy tables;
- users and authentication metadata;
- roles, permissions and assignments;
- scoped user assignments;
- settings/version tables;
- append-only audit events;
- bootstrap/setup state;
- indexes, unique constraints এবং FKs;
- created/updated/approved/void metadata;
- retention এবং archive hooks।

### 8.3 Security rules

- Random temporary bootstrap secret।
- Secret secure channel-এ deliver করতে হবে।
- First login-এ forced password change।
- Setup completion-এর পরে bootstrap account mandatory expiry/retirement—approved policy অনুযায়ী।
- Shared account নিষিদ্ধ।
- Server-side permission validation।
- Missing permission/scope fail closed।
- প্রতিটি scoped query-তে tenant scope apply।
- Privileged changes maker-checker বা approved compensating control অনুসরণ করবে।
- Login, permission, scope, configuration এবং export audit করতে হবে।

### 8.4 Backend work

- Initialization service।
- Organization service।
- User lifecycle service।
- Role/permission service।
- Tenant-context resolver।
- Scope-enforcing repository/query layer।
- Audit service।
- Settings service।
- Transaction boundaries এবং domain events।
- Validation, error handling এবং safe logging।

### 8.5 API work

Endpoint-by-endpoint specification-এ থাকতে হবে:

- requirement ID;
- method এবং path;
- permission;
- tenant scope;
- request schema;
- validation;
- response schema;
- error codes;
- audit event;
- rate limit;
- idempotency/version conflict behavior;
- linked acceptance tests।

### 8.6 Web work

- First-run setup wizard।
- Login/password-change flow।
- Company/factory/unit management।
- User management।
- Role/permission matrix।
- Scope-assignment UI।
- Audit-log viewer।
- Settings screen।
- Menu shell ও dashboard landing page।
- Loading, empty, denied, validation, conflict এবং failure states।

### 8.7 Testing

- Authentication positive/negative tests।
- Brute-force/rate-limit tests।
- Tenant-isolation tests।
- Permission fail-closed tests।
- Role/scope escalation tests।
- Bootstrap lifecycle tests।
- Immutable audit-event tests।
- CRUD validation tests।
- Menu authorization tests।
- Concurrent update/version-conflict tests।
- Setup wizard e2e tests।

### 8.8 Exit criteria

- Fresh installation থেকে setup complete করা যায়।
- Unauthorized cross-company access সম্ভব নয়।
- Core audit events verified।
- Backend/frontend/security tests pass।
- Core UAT signed off।
- Core RTM evidence complete।

---

## 9. Standard Module Development Pack

Core-এর পরে প্রতিটি module development-এর আগে একই controlled pack থাকতে হবে:

1. `README.md` — scope, dependency, owner এবং status।
2. `Functional_Requirements.md` — atomic BR/FR/NFR।
3. `Business_Rules_Workflows.md` — rules, states, transitions, exceptions।
4. `Role_Permission_Matrix.md` — action এবং data-scope matrix।
5. `Database_Specification.md` — ERD, tables, fields, constraints, indexes।
6. `API_Specification.md` এবং OpenAPI।
7. `UI_Specification.md` — screens, fields, actions, validation, states।
8. `Reports_Notifications.md` — report formulas, access, delivery এবং events।
9. `Acceptance_Testing.md` — executable test cases।
10. `RTM.md` — individual requirement rows।
11. `Open_Issues.md` — unresolved decisions এবং blockers।

Module pack approved না হলে module implementation শুরু করা যাবে না।

---

## 10. Module Delivery Sequence

Delivery sequence approved hybrid module taxonomy অনুসরণ করবে। Dependency-safe sequence:

### Phase 3 — Merchandising and Product Development

- Buyer and contact management
- Inquiry/RFQ
- Costing and quotation versions
- Tech pack
- BOM and measurement
- Sampling and approvals
- Approved order handoff

Key gates: costing formula, currency policy, sample types, buyer evidence এবং approval authority।

### Phase 4 — Order Management and TNA

- Buyer PO and order structure
- Style/color/size/SKU breakdown
- Delivery schedule
- Amendments and cancellation
- TNA templates and milestones
- Order readiness and handoff

Key gates: PO uniqueness, tolerance, numbering, amendment authority এবং closure definition।

### Phase 5 — Procurement and Inventory

- Purchase requisition
- Supplier and sourcing
- Supplier PO
- Material receipt and GRN
- Inspection and quarantine
- Lot/fabric-roll identity
- Stock ledger and reservations
- Issue, return, transfer and adjustment

Key rules: no direct balance overwrite; every balance comes from controlled ledger movements।

### Phase 6 — Planning, IE, Cutting and Production

- Capacity calendar
- SMV and operation bulletin
- Line allocation
- Production plan and freeze/revision
- Fabric roll allocation
- Lay and marker
- Bundle generation
- Subprocess movement
- Sewing input/output/WIP
- Finishing movement

Required genealogy:

```text
Buyer
→ PO
→ Style
→ Color/Size
→ Material Lot
→ Fabric Roll
→ Lay
→ Bundle
→ Piece (optional)
→ Carton
→ Shipment
```

প্রতিটি movement-এ actor, time, location, quantity, previous state, new state এবং source transaction থাকতে হবে।

### Phase 7 — Quality, Packing and Shipment

- Incoming, inline, end-line এবং final inspection
- Defect catalogue
- AQL rules
- Rework/repair/reject
- CAPA
- Packing instructions
- Poly/carton building
- Carton genealogy
- Shipment allocation and dispatch

Key gates: AQL configuration, defect ownership, rework reconciliation এবং shipment tolerance।

### Phase 8 — Commercial and Reporting

- Export/commercial documents
- LC/payment tracking within approved scope
- Shipment document checklist
- Operational and management reports
- KPI definitions
- Scheduled/exported reports

General Ledger implementation শুধুমাত্র approved phase/scope অনুযায়ী হবে।

### Phase 9 — HR, Maintenance and EHS

- HR/workforce integration boundary
- Skill/manpower context
- Machine and maintenance schedule
- Breakdown and spare-parts link
- EHS/compliance records

Payroll, country-specific compliance এবং external integration আলাদা approval ছাড়া implement হবে না।

### Phase 10 — AI Intelligence

AI transactional foundation এবং verified historical data ছাড়া শুরু হবে না। প্রতিটি AI feature-এ বাধ্যতামূলক:

```text
Business problem
→ Input data and quality rules
→ Processing and feature logic
→ Model/baseline
→ Output and confidence
→ Human review
→ Business action
→ Outcome feedback
→ Monitoring and retraining decision
```

Required controls:

- explainability proportional to business impact;
- model/data version;
- access control;
- PII and sensitive-data protection;
- bias and quality evaluation;
- drift monitoring;
- human override;
- no autonomous approval or financial posting;
- fallback when model unavailable।

---

## 11. Database-First Development Standard

Feature development-এর আগে database impact document করতে হবে:

- entity ownership;
- table and field definitions;
- PK/FK strategy;
- tenant scope;
- unique constraints;
- status/state constraints;
- numeric precision and currency rules;
- indexes and expected query patterns;
- audit fields;
- versioning/immutability;
- retention and sensitivity;
- migration and rollback strategy;
- data reconciliation impact।

### Transaction protection

- Approved transaction hard delete করা যাবে না।
- Cancellation/void/reversal reason ও approverসহ হবে।
- Inventory quantity direct update করা যাবে না।
- Costing/order/plan/BOM approved version overwrite করা যাবে না।
- Historical genealogy link ভাঙা যাবে না।
- Corrective migration-এর audit এবং reconciliation evidence রাখতে হবে।

---

## 12. API-First Development Standard

প্রতিটি API:

- `/api/v1` বা approved version policy অনুসরণ করবে;
- authentication এবং authorization আলাদাভাবে enforce করবে;
- tenant scope server-side resolve করবে;
- typed validation ব্যবহার করবে;
- standard success/error response দেবে;
- correlation ID বহন করবে;
- sensitive errors/logs redact করবে;
- retried command-এ idempotency support করবে;
- conflict/stale version-এ `409` behavior define করবে;
- audit/domain events document করবে;
- OpenAPI contract এবং contract tests রাখবে।

Implementation এবং approved OpenAPI mismatch হলে CI fail করতে হবে।

---

## 13. UI/UX Development Standard

প্রতিটি screen specification-এ:

- screen ID এবং route;
- purpose এবং roles;
- data scope;
- entry conditions;
- fields, types, required rules;
- actions এবং permission;
- status transitions;
- API dependencies;
- audit impact;
- loading/empty/error/denied/conflict states;
- responsive behavior;
- keyboard এবং accessibility requirements;
- acceptance tests।

Sensitive costing, commercial, payroll বা compliance data permission ও scope ছাড়া render/export করা যাবে না।

---

## 14. Testing Strategy

### 14.1 Test levels

- Unit tests — calculations, rules, state transitions।
- Database tests — constraints, tenant scope, ledger and immutability।
- Feature/API tests — auth, permission, validation, workflow and persistence।
- Contract tests — OpenAPI and external integrations।
- Component tests — UI states and validation।
- E2E tests — critical business journeys।
- Security tests — OWASP risks, privilege escalation and tenant isolation।
- Performance tests — approved workload and percentile targets।
- UAT — business-owned scenarios and signed evidence।

### 14.2 Test-case format

```text
Test ID
Requirement ID
Priority
Preconditions
Test data
Steps
Expected result
Actual result
Environment/build
Evidence
Status
Tester
Execution date
```

### 14.3 Critical end-to-end scenarios

1. Inquiry থেকে approved order handoff।
2. Order amendment-এর downstream impact।
3. BOM থেকে procurement এবং material receipt।
4. Fabric roll থেকে lay এবং bundle genealogy।
5. Bundle production থেকে quality/rework।
6. Bundle/piece থেকে carton এবং shipment traceability।
7. Unauthorized cross-company access rejection।
8. Approved transaction revision/void audit।
9. Backup restore এবং reconciliation।

---

## 15. Security and Compliance Gates

Production-এর আগে approve এবং verify করতে হবে:

- password policy;
- MFA-required roles;
- lockout/rate limiting;
- session and token lifetime;
- refresh/revocation policy;
- privileged access review;
- maker-checker requirements;
- encryption and key management;
- sensitive-field classification/masking;
- attachment scanning;
- audit retention;
- log redaction;
- backup access;
- incident response;
- vulnerability and dependency management।

Critical security defect খোলা থাকলে release blocked।

---

## 16. Performance and Operational Readiness

DEC-027 Foundation/Core-এর measurable workload, reference environment, P50/P95/P99, export, soak এবং recovery baseline approve করেছে। Generic “3 seconds” বা “99.9%” target একা acceptance evidence নয়। পরবর্তী module profile-এ যোগ করতে হবে:

- concurrent users;
- factories/companies;
- yearly orders/styles/SKUs;
- material movements;
- daily barcode scans;
- production transactions per minute;
- report date range এবং row count;
- attachment volume;
- peak-hour profile;
- P50/P95/P99 targets;
- background-job latency;
- availability calculation method।

Operational decisions:

- hosting/topology;
- environment sizing;
- backup frequency এবং retention;
- RPO/RTO;
- monitoring platform;
- alert routing;
- on-call ownership;
- deployment and rollback;
- archive/partitioning;
- disaster-recovery exercise schedule।

---

## 17. Release and Deployment Process

```text
Approved scope
→ Release candidate
→ Automated validation
→ Security and performance validation
→ Migration rehearsal
→ Backup/restore verification
→ UAT sign-off
→ Change approval
→ Production deployment
→ Smoke tests
→ Monitoring
→ Release closure
```

### Release gate

- Approved requirements only।
- RTM complete।
- Automated tests pass।
- No critical/security blocker।
- Migration এবং rollback rehearsed।
- Backup restore verified।
- Performance target met।
- UAT signed।
- Runbook এবং monitoring ready।
- Responsible owner এবং rollback authority available।

---

## 18. Definition of Ready / কাজ শুরু করার শর্ত

একটি feature `READY` যখন:

- business purpose স্পষ্ট;
- requirement approved;
- dependency identified;
- workflow এবং exception defined;
- DB/API/UI impact reviewed;
- permission এবং tenant scope defined;
- acceptance tests prepared;
- open blocking decision নেই;
- estimate এবং owner assigned;
- user execution approval recorded।

---

## 19. Definition of Done / কাজ সম্পন্ন হওয়ার শর্ত

একটি feature `DONE` যখন:

- approved requirement implemented;
- migration reviewed এবং tested;
- validation এবং error handling complete;
- authorization এবং data scope enforced;
- audit event verified;
- API/OpenAPI synchronized;
- UI states complete;
- unit, integration, security এবং relevant e2e tests pass;
- documentation ও RTM updated;
- UAT evidence recorded;
- CI pass;
- deployment/rollback impact documented;
- unresolved issue register updated।

---

## 20. Master Execution Checklist

### Governance

- [ ] Canonical authority approved
- [ ] Module taxonomy approved
- [ ] MVP scope approved
- [ ] Technology baseline approved
- [ ] Authentication model approved
- [ ] Tenancy model approved
- [ ] PK strategy approved
- [ ] CI/deployment platform approved

### Specification

- [ ] Atomic requirements
- [ ] Workflow/state machine
- [ ] Permission matrix
- [ ] Physical data dictionary
- [ ] OpenAPI
- [ ] UI specification
- [ ] Reports/events specification
- [ ] Executable test cases
- [ ] Atomic RTM
- [ ] Open issues reviewed

### Repository

- [ ] Backend bootstrapped
- [ ] Web bootstrapped
- [ ] Infrastructure/config bootstrapped
- [ ] Local containers running
- [ ] `.env.example` verified
- [ ] Health/readiness endpoints
- [ ] CI quality gates
- [ ] Backup/restore smoke commands

### Security

- [ ] Bootstrap lifecycle secured
- [ ] Authentication tested
- [ ] RBAC tested
- [ ] Tenant isolation tested
- [ ] Audit logging tested
- [ ] Secret scan pass
- [ ] Dependency scan pass
- [ ] Sensitive data rules verified

### Release

- [ ] Automated tests pass
- [ ] Migration rehearsal pass
- [ ] Performance test pass
- [ ] Security test pass
- [ ] UAT signed
- [ ] Runbook ready
- [ ] Monitoring/alerts ready
- [ ] Rollback ready
- [ ] Production approval recorded

---

## 21. Risks and Controls

| Risk | Impact | Required control |
|---|---|---|
| Conflicting specifications | Wrong architecture and rework | Approve authority and ADRs first |
| Big-bang ERP implementation | Long feedback cycle and integration failure | Deliver small vertical slices |
| Missing tenant enforcement | Cross-company data exposure | Central scope layer plus isolation tests |
| Direct transaction edits | Audit/genealogy loss | Immutable versions and reversal workflows |
| Generic API documentation | Backend/frontend mismatch | OpenAPI plus contract tests |
| Weak test traceability | Unverified requirements | Atomic RTM and executable test evidence |
| Undefined performance workload | Meaningless SLA results | Approve measurable workload model |
| Persistent bootstrap admin | Privilege compromise | Expiring secret and mandatory retirement |
| Premature AI | Unsafe or valueless outputs | Verified data and business-action gate |
| Incomplete operational plan | Unrecoverable incident | Backup, RTO/RPO, monitoring and runbook |

---

## 22. Recommended First Delivery / প্রথম কার্যকর ডেলিভারি

প্রথম delivery হবে না “Complete ERP”। প্রথম delivery হবে:

> Secure, tested, containerized Foundation + Core vertical slice.

Minimum demonstration:

1. Fresh checkout থেকে documented command-এ system run।
2. Temporary bootstrap credential secureভাবে তৈরি।
3. Forced password change।
4. Company এবং factory setup।
5. User, role, permission এবং data scope setup।
6. Login এবং authorized dashboard।
7. Cross-company access rejection।
8. Audit trail-এ setup এবং security events।
9. Automated backend/frontend/security tests।
10. CI, backup/restore smoke এবং deployment runbook evidence।

এই foundation approved হওয়ার পরই Merchandising vertical slice শুরু হবে।

---

## 23. Change and Approval Rule

এই plan-এর কোনো phase execute করার আগে scope-specific implementation plan তৈরি এবং user approval নিতে হবে। Approval এক phase-এর জন্য হলে তা অন্য phase, business rule, architecture decision, database change বা deployment-এর permission হিসেবে গণ্য হবে না।

Change request-এ থাকতে হবে:

- current design;
- proposed change;
- reason;
- affected requirements;
- database/API/UI/security/test impact;
- migration/backward-compatibility impact;
- risk;
- required approvers;
- approval evidence।

---

## 24. Revision History

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-26 | Initial step-by-step development execution plan created after explicit user approval | DRAFT |
| 1.1.0 | 2026-07-26 | Approved latest-stable technology baseline and reproducible version-pinning policy added under RUN-DEC-002 | DRAFT |
| 1.2.0 | 2026-07-26 | Approved Option C hybrid taxonomy with 23 business modules and 10 bounded contexts under RUN-DEC-001 | DRAFT |
| 1.3.0 | 2026-07-26 | Approved Option A hybrid authentication architecture under RUN-DEC-003 | DRAFT |
| 1.4.0 | 2026-07-26 | Approved Option A shared-schema layered tenant-isolation architecture under RUN-DEC-004 | DRAFT |
| 1.5.0 | 2026-07-26 | Approved Option C governed hybrid UUIDv7/BIGINT/composite primary-key strategy under RUN-DEC-005 | DRAFT |
| 1.6.0 | 2026-07-26 | Approved Option A monorepo and Laravel modular-monolith repository layout under RUN-DEC-006 | DRAFT |
| 1.7.0 | 2026-07-26 | Approved Option A private GitHub and GitHub Actions CI/CD platform under RUN-DEC-007 | DRAFT |
| 1.8.0 | 2026-07-26 | Approved Option A tiered TanStack Query and React web-state strategy under RUN-DEC-008 | DRAFT |
| 1.9.0 | 2026-07-26 | Approved Option A private local-development and Amazon S3 non-local object-storage strategy under RUN-DEC-009 | DRAFT |
| 1.10.0 | 2026-07-26 | Approved Option A hardened Linux VM and Docker Compose initial deployment model under RUN-DEC-010 | DRAFT |
| 1.11.0 | 2026-07-26 | Approved Option A one-time CLI bootstrap-administrator invitation and mandatory-retirement lifecycle under RUN-DEC-011 | DRAFT |
| 1.12.0 | 2026-07-26 | Approved Option A selectable `en-BD`/`bn-BD` localization and multilingual-data/report governance under RUN-DEC-012 | DRAFT |
| 1.13.0 | 2026-07-26 | Approved Option A authentication security values under DEC-021 and resolved OPEN-POL-001 | DRAFT |
| 1.14.0 | 2026-07-26 | Approved Option A risk-tiered MFA/authenticator/recovery policy under DEC-022 and resolved OPEN-POL-002 | DRAFT |
| 1.15.0 | 2026-07-26 | Approved Option A tiered audit lifecycle policy under DEC-023 and resolved OPEN-POL-003 | DRAFT |
| 1.16.0 | 2026-07-26 | Approved Option A risk-tiered maker-checker policy under DEC-024 and resolved OPEN-POL-004 | DRAFT |
| 1.17.0 | 2026-07-27 | Approved Option A governed-hybrid routine provisioning policy under DEC-025 and resolved OPEN-POL-005 | DRAFT |
| 1.18.0 | 2026-07-27 | Approved Option A first-affected-module mandatory buyer-scope policy under DEC-026 and resolved OPEN-POL-006 | DRAFT |
| 1.19.0 | 2026-07-27 | Approved Option A staged balanced enterprise baseline under DEC-027 and resolved OPEN-POL-007 | DRAFT |
| 1.20.0 | 2026-07-27 | Recorded DEC-028 atomic invitation/sponsored-access values and BRG-RP-002 review-ready content execution | DRAFT — RP-002 CONFORMANCE PENDING |
| 1.21.0 | 2026-07-27 | Synchronized DEC-029..037 and executed documentation-only RP-002 v1.1 targeted remediation | DRAFT — RP-002 v1.1 CONFORMANCE PENDING |
| 1.22.0 | 2026-07-27 | Applied RP-002 v1.2 per-row metadata, remaining security atomization and Core Line-to-Floor boundary correction | DRAFT — RP-002 v1.2 CONFORMANCE PENDING |
| 1.23.0 | 2026-07-27 | Recorded Project Owner RP-002 v1.2 desk acceptance and created documentation-only RP-003 planning package | DRAFT — RP-003 PLANNING AUTHORIZED; EXECUTION NOT AUTHORIZED |
| 1.24.0 | 2026-07-27 | Synchronized DEC-038..047 and executed 44-table documentation-only RP-003 physical dictionary/control/traceability package | DRAFT — RP-003 CONFORMANCE PENDING |
| 1.25.0 | 2026-07-27 | Synchronized DEC-048..056 and completed RP-003 v1.1 technical documentation remediation plus desk-conformance rerun | DRAFT — FORMAL SPECIALIST SIGN-OFF PENDING |
| 1.26.0 | 2026-07-28 | Synchronized DEC-057..060 and RP-003 v1.3 ENG-H01..H06 documentation-only engineering-feasibility remediation, including CORE-DB-148..149 and Laravel/RLS contract | DRAFT — VALIDATION CLEAN; FORMAL SPECIALIST SIGN-OFF PENDING |
| 1.27.0 | 2026-07-28 | Recorded RP-003 GE-001 conditional documentation PASS-WITH-RISK acceptance and created RP-004 documentation-only OpenAPI planning package | DRAFT — RP-004 PLAN REVIEW PENDING; OPENAPI AUTHORING/IMPLEMENTATION NOT GRANTED |
| 1.28.0 | 2026-07-28 | Recorded RP-004 plan approval and created RP004-DEC-001 A/B/C operation-inventory construction options with Option B recommendation | DRAFT — DEC-001 SELECTION PENDING; OPENAPI AUTHORING/IMPLEMENTATION NOT GRANTED |
| 1.29.0 | 2026-07-28 | Recorded RP004-DEC-001 Option B approval and created staged operation registry plus Slice 1 authentication/session/protected-bootstrap candidate inventory | DRAFT — SLICE 1 REVIEW PENDING; OPENAPI AUTHORING/IMPLEMENTATION NOT GRANTED |
| 1.30.0 | 2026-07-28 | Published RP004-DEC-002..010 decision options/recommended batch after validated Slice 1 candidate inventory | DRAFT — DEC-002..010 APPROVAL PENDING; IMPLEMENTATION NOT GRANTED |
| 1.31.0 | 2026-07-28 | Recorded DEC-002..010 approvals, completed Slices 2–7 and validated 112 unique candidate operations with 131/131 Core FR coverage | DRAFT — SLICE 8 RECONCILIATION APPROVAL PENDING; IMPLEMENTATION NOT GRANTED |
| 1.32.0 | 2026-07-28 | Recorded Slice 8 REC-001..006 approvals, froze 110 operations and prepared/structurally validated documentation-only OpenAPI 3.1.2 modular source, bundle and companion matrices | DRAFT — RP-004 SPECIALIST CONTRACT REVIEW PENDING; IMPLEMENTATION NOT GRANTED |
| 1.33.0 | 2026-07-28 | Completed AI-assisted RP-004 specialist technical contract review, closed F-001/F-002, transferred executable mapping to RP-005 and recommended PASS-WITH-RISK | DRAFT — FORMAL HUMAN APPROVAL PENDING; IMPLEMENTATION NOT GRANTED |
| 1.34.0 | 2026-07-28 | Recorded Abdul Khaled's accountable Backend/Security/Architecture/Product-Business PASS-WITH-RISK decisions and Low treatment approval against frozen hashes | DRAFT — RP-005 DOCUMENTATION PLANNING NEXT; IMPLEMENTATION NOT GRANTED |
| 1.35.0 | 2026-07-28 | Created RP-005 documentation-only executable-case/atomic-RTM plan and ten A/B/C decision options with recommended baseline | DRAFT — RP005-DEC-001..010 SELECTION PENDING; CASE/RTM EXECUTION NOT GRANTED |
| 1.36.0 | 2026-07-28 | Recorded RP005 decisions and constructed 185-row atomic RTM, 364 written cases, 22 legacy dispositions, 110-operation/49-DB matrices and validation evidence | DRAFT — RP-005 SPECIALIST REVIEW PENDING; TEST EXECUTION/IMPLEMENTATION NOT GRANTED |
| 1.37.0 | 2026-07-29 | Completed Option A exact error/test metadata, deterministic fixtures, 821 operation cases, 10 NFR cases, 185-row addendum, RP-006 bootstrap plan and RP-007 NO-GO evidence package | DRAFT — ACCOUNTABLE REVIEW/DEC-010/011/IMPLEMENTATION AUTHORITY PENDING |

---

**End of Document**
