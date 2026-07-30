# RP006-T001..T005 Execution Evidence / Foundation Execution প্রমাণ

| Field | Value |
|---|---|
| Evidence ID | RP006-EVD-001 |
| Date/timezone | 2026-07-29, Asia/Dhaka |
| Authority | RP-008 v1.0.0 exact Project Owner/User approval |
| Executed tasks | RP006-T001, T002, T003, T004, T005 |
| Result | PASS-WITH-RISK — BOUNDED FOUNDATION COMPLETE |
| T006+ | NOT AUTHORIZED / NOT EXECUTED |

## 1. Pre-change inventory

Before execution the workspace root contained only `.agents`, an empty/non-functional `.git` directory, `development`, `docs` and `specifications`. The approved targets `/backend`, `/web`, `/infrastructure`, `/.github` and `/development/evidence` did not exist.

`git status` returned “not a git repository”; no valid Git metadata, branch or baseline commit was available. The agent did not initialize or mutate `.git` because it was outside the exact authorized targets. This is the remaining checkpoint risk.

## 2. Resolved toolchain and immutable image evidence

| Component | Resolved version | Immutable evidence |
|---|---|---|
| PHP | 8.5.8 | php@sha256:58b996c35ce0511cdbaa1fc0476a194fd0221097d721ff7df5af0b6f1a3d0202 |
| Laravel project | 13.8.0 skeleton; framework 13.23.0 | composer.lock |
| Composer image | 2 channel resolved at execution | composer@sha256:5946476338742b200bb9ff88f8be56275ddae4b3949c72305cb0dbf10cfcb760 |
| Node.js | 24.18.0 | node@sha256:6f7b03f7c2c8e2e784dcf9295400527b9b1270fd37b7e9a7285cf83b6951452d |
| npm | 11.16.0 | packageManager plus Node image |
| React | 19.2.8 | package-lock.json |
| TypeScript | 6.0.3 | package-lock.json |
| Vite | 8.1.5 | package-lock.json |
| Tailwind CSS | 4.3.3 | package-lock.json |
| PostgreSQL | 18.4 | postgres@sha256:3a82e1f56c8f0f5616a11103ac3d47e632c3938698946a7ad26da0df1334744a |
| Redis | 8.6.5 | redis@sha256:aefcda4d4388a70e628ad5ebbf162ae65509b20ea3dd6eeac7dcbbb675d94dba |
| Docker Engine | 29.6.1 | local engine evidence |
| Docker Compose | 5.1.4 | standalone Compose evidence |

Host PHP was absent and host Node was 25.2.1. Builds and tests therefore used the approved pinned PHP 8.5 and Node 24 containers rather than host drift.

## 3. Created target manifest

| Target | Controlled-file count excluding vendor/node_modules/dist | Purpose |
|---|---:|---|
| `/backend` | 46 | API-only Laravel foundation, container, static analysis and smoke tests |
| `/web` | 16 | React/TypeScript/Vite/Tailwind foundation and smoke test |
| `/infrastructure` | 2 | isolated edge/data Compose contract and environment example |
| `/.github` | 1 | least-privilege quality workflow |
| root controlled files | 3 | README, `.gitignore`, `.editorconfig` |
| `/development/evidence` | 1 | this execution evidence |

Generated Laravel default User model, user/cache/job migrations, factory, seeder and bundled Blade/Vite UI were removed before validation because they exceeded T001..T005. The resulting repository contains no migration, seeder or factory file.

## 4. Validation results

| Validation | Result |
|---|---|
| Compose interpolation/config | PASS |
| Backend image build | PASS |
| Web image build | PASS |
| Composer strict validation | PASS |
| Composer locked advisory audit | PASS — no advisories |
| Laravel Pint format check | PASS — 19 files |
| PHPStan/Larastan level 6 | PASS — 0 errors |
| Backend tests | PASS — 2 tests, 2 assertions, 0 warnings |
| npm advisory audit | PASS — 0 vulnerabilities |
| ESLint | PASS |
| TypeScript build/typecheck | PASS |
| Vitest | PASS — 1/1 |
| Vite production build | PASS |
| PostgreSQL health | PASS |
| Redis health | PASS |
| Backend health `/up` | PASS — HTTP 200 |
| Web HTTP smoke | PASS — HTTP 200 |
| Isolated test teardown | PASS — containers, networks and named test volume removed |
| Residual project containers/volume | PASS — none |

## 5. Corrective evidence

1. Initial backend build tried to compile built-in OPcache and failed. Duplicate OPcache compilation was removed; rebuild passed.
2. Initial static analysis saw Laravel's removed default User model through default auth config. Static scope was restricted to implemented foundation code; no auth implementation was added.
3. Generated feature test expected `/`; it was corrected to the authorized framework `/up` health endpoint.
4. Advisory audit could not access registries from the isolated data network. Audit was moved to pinned, ephemeral network-enabled Composer/Node containers; both passed.
5. A single internal network prevented host smoke ports. Topology was corrected to a host-facing `edge` network and internal-only `data` network. PostgreSQL and Redis remained unexposed.

## 6. Security and exclusion proof

- No committed `.env` file was found outside ignored dependency trees.
- No migration, executable DDL, database role, RLS policy, factory or seed file exists.
- No authentication/authorization/bootstrap or ERP business feature was implemented.
- No production deployment, production data, real PII or real credential was used.
- PostgreSQL and Redis have no host port mapping.
- CI permission is `contents: read`; checkout credentials are not persisted and the action is commit-SHA pinned.
- Runtime images are digest-pinned; dependency lockfiles are present.
- Test credential text was explicitly non-production and existed only in process environment.

## 7. File hashes

| File | SHA-256 |
|---|---|
| backend/composer.json | 5753C98E28E2B63146056668D04EFFE4B602CA4C80D42922DEBE7AAB28991A87 |
| backend/composer.lock | B30EA572D826F8AA7491339368292F90460AFA741487A656A67772AA2228546B |
| backend/Dockerfile | CFCD2155B065D05C5B1FE2A1B4ECA3108E7B77820D3A0EA34DBED29A23D7C2D0 |
| web/package.json | 7176BD3ACFCB9100E7CBF77D6D27A79A0F54AAC445257167C462670EA1E07BCB |
| web/package-lock.json | 8F8FC59112D02FB9579C72BFE7F00B5A12F48323CB45292859A4FBA7FD81B9E2 |
| web/Dockerfile | 45EF7ABAFFD05D83D1B9794347E7591544F66D41CAA2DFE85AAB1FE87A3A345D |
| infrastructure/compose.local.yml | 141F04F6A4056BC8AAFE26660D8A698D279CD4F7CB65E34CA225F2463BD8E932 |
| .github/workflows/quality.yml | C0DDCC6123842704B8BFCAB5289A8E01A48930C8D4941F0832A93663E5D1CA17 |

These hashes were captured before this evidence file was added. Any later modification requires a delta hash refresh.

## 8. Rollback and next gate

The fixed test volume and all smoke containers/networks were removed. Source rollback, if requested, is limited to the newly created approved targets and root configuration files in Section 3.

## 9. Git repository follow-up

The Project Owner later supplied `https://github.com/techstackbusinessbd/platform-rmg.git`. Read-only remote inspection returned no refs, indicating an empty repository. The local empty `.git` directory was initialized on `main` and `origin` was connected to that URL. All project files remain untracked because Git author name/email are not configured; no identity was invented, no commit was created and nothing was pushed. A checkpoint commit and remote push require the owner's Git author email and explicit push instruction.

RP006-T001..T005 are complete. T006, migrations, schema, RLS, seed, authentication/business features, ERP modules, release and production remain NO-GO pending a new independent review and explicit Project Owner approval.
