# Observability, Alerting and On-call Baseline / Observability, Alerting ও On-call Baseline

Status: OWNER-APPROVED DOCUMENTATION BASELINE — INSTALLATION/PRODUCTION EXECUTION NOT AUTHORIZED  
Version: 1.0.0  
Decision: FPA-005 Option A / OPEN-POL-009  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Approved platform baseline

- OpenTelemetry for application telemetry instrumentation/transport standards.
- Prometheus for infrastructure and application metrics.
- Grafana for controlled dashboards.
- Loki for centralized application/container logs.
- Alertmanager for deduplicated, grouped and routed alerts.
- PostgreSQL, Redis, queues, API/service health, backup outcomes and certificate expiry are mandatory monitored categories.
- Passwords, tokens, secrets, raw sensitive payloads and unnecessary PII/business data are prohibited in telemetry.

## Severity and response targets

| Severity | Definition/example | Acknowledge target | Stakeholder update |
|---|---|---:|---:|
| SEV-1 Critical | Service unavailable, material data-integrity or security incident | 10 minutes | Every 30 minutes |
| SEV-2 High | Major degradation, queue or backup failure | 30 minutes | Every 60 minutes |
| SEV-3 Medium | Limited defect or capacity warning | 4 business hours | Daily while active |
| SEV-4 Low | Informational or improvement item | 2 business days | As required |

## Routing and accountability

- SEV-1 uses a 24x7 primary Operations on-call role.
- Backend, DBA or Security acts as secondary based on alert category.
- An unacknowledged SEV-1 escalates to secondary after 10 minutes and Operations/Engineering lead after 20 minutes.
- SEV-2 routes to Operations and the responsible engineering owner.
- SEV-3/4 creates a controlled ticket/backlog item.
- Email and an approved incident channel are the routing classes; provider/account/channel values require controlled configuration.
- Security incidents use a restricted channel and security runbook.
- Alert quality is reviewed monthly; an incident exercise occurs quarterly.

## Evidence and boundary

Named roster, rotation, contact paths, dashboards, rules, synthetic checks, retention, test alerts and exercise results are production-readiness evidence. This baseline does not authorize software installation, external notification, infrastructure mutation or production execution.
