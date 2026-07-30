# Technology Baseline

Status: OWNER-APPROVED CONTROLLED BASELINE — RP006-T001..T005 COMPATIBILITY/LOCK VERIFICATION COMPLETE  
Baseline version: 1.1.0
Decision: RUN-DEC-002 / DEC-013  
Approval date: 2026-07-26  
Approved by: Project Owner/User

## Approved baseline

| Layer | Approved baseline | Reproducibility rule |
|---|---|---|
| Backend framework | Laravel 13.x | `^13.0`; exact compatible patch in `composer.lock` |
| Backend runtime | PHP 8.5.x | Exact production image patch and digest pinned |
| Web framework | React 19.2.x | Exact compatible patch in frontend lockfile |
| Web language | TypeScript 6.0.x | Exact patch locked |
| Web build tool | Vite 8.1.x | Exact patch locked |
| Styling | Tailwind CSS 4.3.x | Exact patch locked |
| Node runtime | Node.js 24.x LTS | Latest supported LTS patch; exact CI/container version pinned |
| Database | PostgreSQL 18.4 or later stable 18.x patch | Major 18 retained; supported patch applied and pinned |
| Cache and queue | Redis Open Source 8.6.x | Exact image patch and digest pinned |
| Mobile | Flutter 3.41 stable | Exact Flutter and bundled Dart SDK pinned |
| Container engine | Docker Engine 29.x | Supported stable patch documented and verified |
| Container composition | Docker Compose v2 | Exact supported plugin version documented |
| Source/CI | Private GitHub + GitHub Actions | Protected workflow, action SHA/version pinning and least privilege |
| API style | REST/JSON under approved `/api/v1` | Machine authority is the approved OpenAPI; DEC-011 was owner-approved on 2026-07-29 |

## Approved package and architecture boundaries

- Laravel Sanctum is the first-party web/mobile authentication baseline.
- Laravel Passport is not installed by default; add only for an approved OAuth2 integration after dependency review.
- Custom JWT is prohibited.
- TanStack Query v5 owns web server state.
- React local state, reducer, Context and URL state own their approved client-state categories.
- A global client store requires a documented exception and Frontend Architecture approval.
- Shadcn UI component source is project-owned and version-controlled; accessibility review is mandatory.
- PostgreSQL is the system of record; Redis is cache/queue/lock infrastructure, not business truth.
- Laravel filesystem abstraction owns file access; production managed objects use private Amazon S3.

## Version and dependency rules

1. `latest`, floating or unverified image tags are prohibited in reproducible local, CI and production baselines.
2. `composer.lock`, frontend package-manager lockfile and applicable mobile lockfile are committed.
3. Bootstrap resolves only stable releases compatible with the approved major/minor baseline.
4. Exact runtime patch, package version, image digest and compatibility result are recorded in the Foundation Bootstrap evidence.
5. Security/patch updates use controlled automated pull requests and must pass build, tests, migration and compatibility gates.
6. Major/minor baseline changes require impact analysis and explicit approval; patch changes follow controlled dependency policy.
7. Deprecated, vulnerable, malicious, unmaintained, license-incompatible or EOL dependencies fail the quality gate.
8. New dependencies require purpose, owner, license, security, maintenance and duplication review.
9. Dependency and platform review occurs at least twice yearly and after material security advisories.
10. Production and staging promote the same verified immutable artifact digest.

## Bootstrap verification evidence

RP006-T001..T005 evidence resolved and verified the approved baseline using pinned containers and lockfiles:

- PHP 8.5.8; Laravel skeleton 13.8.0/framework 13.23.0;
- Node 24.18.0/npm 11.16.0; React 19.2.8; TypeScript 6.0.3; Vite 8.1.5; Tailwind 4.3.3;
- PostgreSQL 18.4; Redis 8.6.5; Docker Engine 29.6.1; Docker Compose 5.1.4;
- backend/frontend build, lint/static analysis, dependency audit, tests and container health passed.

Future implementation must continue to enforce:

- official package constraints must be resolved without ignoring platform requirements;
- lockfiles and image digests must be generated in the approved bootstrap task;
- backend/frontend builds, unit smoke tests and container health checks must pass;
- dependency, secret, license and vulnerability scans must pass;
- resolved versions and exceptions must be attached to the bootstrap evidence।

## Revision history

| Version | Date | Description | Status |
|---|---|---|---|
| 1.0.0 | 2026-07-26 | Synchronized the approved latest-stable technology baseline from RUN-DEC-002 | OWNER-APPROVED; EXECUTABLE VERIFICATION PENDING |
| 1.1.0 | 2026-07-30 | Synchronized resolved RP006-T001..T005 versions, locks, digest and validation evidence | VERIFIED FOUNDATION BASELINE |
