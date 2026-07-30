# MOD-004 Planning and Industrial Engineering

Status: DRAFT  
Specification version: 0.1.0

## Scope

Capacity calendar, order allocation, line booking, loading plan, daily targets, SMV versions, operation bulletin, skill matrix, line balance, changeover, and recovery planning.

## Sources

- `SOP-013`, `SOP-014`
- `SRS-007`, `SRS-016`
- `MOD-004_Planning_Module_Bilingual.md`

## Included

- Factory/line/work-center capacity calendars
- Confirmed-order allocation and line booking
- Weekly/daily/shift production plans and targets
- Method/time study, SMV, operation bulletin, machine requirement
- Skill-demand references and line-balance versions
- Plan approval, revision, overload authorization, recovery actions
- Plan-versus-actual and bottleneck/readiness monitoring

## Excluded

- Employee attendance/payroll source ownership
- Machine maintenance execution
- Material reservation/procurement execution
- Shop-floor actual production transaction ownership

## Specification files

- [Requirements](Functional_Requirements.md)
- [Rules and workflows](Business_Rules_Workflows.md)
- [Permissions](Role_Permission_Matrix.md)
- [Database](Database_Specification.md)
- [API](API_Specification.md)
- [UI](UI_Specification.md)
- [Reports and notifications](Reports_Notifications.md)
- [Acceptance tests](Acceptance_Testing.md)
- [Traceability matrix](RTM.md)
- [Open issues](Open_Issues.md)

## Required decisions

- Capacity unit and calendar granularity
- SMV approval/version lifecycle
- Planning freeze horizon
- Replanning authority and exception escalation
- Relationship between planned and actual production quantities
