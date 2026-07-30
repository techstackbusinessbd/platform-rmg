# Environment and DevOps Baseline

Status: CONTROLLED DRAFT — FPA-004/005/015 OPERATIONS/TOPOLOGY BASELINES APPROVED; EXECUTABLE PRODUCTION EVIDENCE PENDING  
Baseline version: 1.1.0

## Environments

`local -> CI -> QA/SIT -> UAT -> staging -> production`

Each environment has isolated configuration, database, secrets, storage, and external-integration credentials. Development uses private local file storage; test/staging/production use distinct private Amazon S3 buckets.

## Approved initial deployment model

- Local/CI use Docker Compose with isolated/ephemeral services as applicable.
- UAT/pilot and initial application production use immutable containers on hardened Linux VM(s) with production-specific Compose configuration.
- Single VM is not high availability and requires formally accepted downtime/recovery objectives.
- Production PostgreSQL is managed/dedicated and not co-located with the application VM except by approved temporary exception.
- Production Redis is managed/dedicated or equivalently isolated with an approved persistence/failover policy.
- Application VM local disk is not authoritative business-file storage.
- Production uses the approved [FPA-015 AWS Singapore Multi-AZ baseline](PRODUCTION_HOSTING_TOPOLOGY_BASELINE_Bilingual.md); exact sizing must be justified by workload/capacity evidence and demonstrate FPA-004.

## Approved reference performance environment — DEC-027

Performance acceptance uses an 8-vCPU/16-GB application-and-worker VM, dedicated 8-vCPU/32-GB SSD-backed PostgreSQL, dedicated 2-vCPU/4-GB Redis and a separate load-generator host. Production-optimized builds run with debug/profilers disabled, and every version, digest, resource limit, database parameter, dataset seed, cache state, network placement and load-tool configuration is recorded.

This fixed profile makes test evidence comparable; it does not approve production capacity, procurement or deployment. FPA-004 defines targets and FPA-015 defines the documentation topology; executable sizing/evidence and production authority remain pending.

## Bootstrap deliverables

- Backend, web, mobile, infrastructure, and documentation directories
- `.env.example` without secrets
- Dockerfiles and local/production Compose definitions (planned; not present until the approved Foundation Bootstrap Plan executes)
- Database migration/seed command
- Automated lint, test, and build pipeline
- Health/readiness endpoints
- Central log format with correlation IDs
- Backup and restore commands

## Approved source and CI/CD boundary

- Private GitHub monorepo and GitHub Actions.
- Protected `main`, pull-request review, required checks and CODEOWNERS.
- Least-privilege workflow permissions and protected deployment environments.
- CI builds/scans/signs or attests an immutable image; staging-tested exact digest is promoted to production.
- Production server does not build source or accept routine manual edits/deployment.
- Database migration is a separate controlled release step with backup and compatibility/rollback evidence.

## Deployment gates

- Immutable versioned build artifact
- Approved migration plan
- Automated tests passed
- Security/dependency scan passed
- Environment configuration validated
- Rollback decision and commands recorded
- Post-deployment smoke tests passed

## Operational values still required

FPA-004 approves availability/backup/RTO/RPO targets; FPA-005 approves [observability/on-call](OBSERVABILITY_ALERTING_ONCALL_BASELINE_Bilingual.md); FPA-015 approves the [AWS Singapore Multi-AZ documentation topology](PRODUCTION_HOSTING_TOPOLOGY_BASELINE_Bilingual.md). Named rosters, secondary-region review, accounts, sizing, configured controls and executable evidence still block production approval, not controlled specification work.
