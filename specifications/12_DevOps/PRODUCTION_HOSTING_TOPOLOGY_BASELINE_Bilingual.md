# Production Hosting and Topology Baseline / Production Hosting ও Topology Baseline

Status: OWNER-APPROVED DOCUMENTATION BASELINE — CLOUD/PRODUCTION EXECUTION NOT AUTHORIZED  
Version: 1.0.0  
Decision: FPA-015 Option A  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Primary region and topology

- Primary: AWS Asia Pacific (Singapore), `ap-southeast-1`.
- Public entry uses controlled DNS, TLS, WAF and load balancer.
- At least two hardened application VMs run in separate Availability Zones.
- Approved Docker Compose immutable application stack runs on each application VM; queue workers use controlled processes/containers.
- PostgreSQL uses a managed Multi-AZ deployment.
- Redis uses managed replication/failover.
- Object storage and service networks are private; database/Redis/internal services are not publicly exposed.
- Administrative access uses an approved VPN, bastion or equivalent restricted secure channel.
- Development, test, staging and production have separate account/environment boundaries.
- Secrets use an approved secret-management service and never enter source/images.
- The same tested immutable image digest is promoted from staging to production.

## Recovery and operations alignment

FPA-004 availability/RTO/RPO/PITR/backup/restore controls and FPA-005 observability/on-call controls apply. Encrypted recovery copies use a separate approved failure domain/location. The secondary recovery region remains subject to Legal/Security data-residency and cross-border-transfer review. Region-wide recovery requires an approved runbook and measured evidence; it is not assumed automated.

## Production entry evidence

- Bangladesh-factory latency measurement and acceptance.
- Regional service/version availability verification.
- Capacity/load evidence and cost/budget approval.
- Data-residency/cross-border review.
- Named cloud, account, Security and Operations owners.
- Threat model, network/data-flow diagrams and access review.
- Restore/DR, monitoring, alert routing and on-call evidence.
- Separate explicit production-deployment approval.

## Explicit boundary

This baseline does not authorize cloud account creation, procurement, credential use, infrastructure provisioning, deployment, data transfer or production execution.
