# SRS-007: Production Planning Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-007
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Production Planning Module
covering capacity planning, line planning, resource allocation and
production scheduling.

ERP-এর Production Planning Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Production Planning
-   Capacity Planning
-   Line Planning
-   Machine Allocation
-   Resource Planning
-   Production Calendar
-   Target Setting
-   Load Balancing
-   Order Scheduling

# 3. User Roles

-   Planning Manager
-   Production Planner
-   Factory Manager
-   IE Executive
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Production Plan

Create production plans based on confirmed orders.

## FR-002 Capacity Planning

Calculate available capacity by factory, line and machine.

## FR-003 Line Planning

Assign styles and orders to production lines.

## FR-004 Resource Planning

Allocate manpower, machines and working hours.

## FR-005 Production Calendar

Maintain holidays, shifts and working calendars.

## FR-006 Target Setting

Define daily, weekly and monthly production targets.

## FR-007 Load Balancing

Balance production load across lines and factories.

## FR-008 Order Scheduling

Schedule orders according to delivery priority and capacity.

## FR-009 Planning Revision

Revise plans with full version history and approval.

# 5. Validation Rules

-   Only confirmed orders can be planned.
-   Capacity cannot be exceeded without authorization.
-   Line conflicts are not permitted.
-   Planning revisions require approval.
-   Mandatory planning fields cannot be blank.

# 6. Workflow

Confirmed Order → Capacity Planning → Line Allocation → Resource
Allocation → Production Calendar → Target Setting → Execution → Plan
Revision

# 7. Screens

-   Planning Dashboard
-   Capacity Planner
-   Line Planner
-   Resource Allocation
-   Production Calendar
-   Target Entry
-   Planning Revision

# 8. Reports

-   Production Plan
-   Capacity Utilization
-   Line Loading
-   Machine Utilization
-   Planning vs Actual
-   Delivery Readiness

# 9. Notifications

-   Capacity exceeded
-   Planning approval pending
-   Delivery risk alert
-   Target achievement alert
-   Schedule revision notice

# 10. Acceptance Criteria

-   Production plans are generated from confirmed orders.
-   Capacity calculations are accurate.
-   Planning revisions are traceable.
-   Reports reflect approved planning data.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
