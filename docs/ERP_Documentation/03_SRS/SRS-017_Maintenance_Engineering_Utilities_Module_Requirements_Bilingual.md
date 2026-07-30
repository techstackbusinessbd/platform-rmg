# SRS-017: Maintenance, Engineering & Utilities Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-017
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define software requirements for the Maintenance, Engineering &
Utilities Module covering asset management, preventive maintenance,
breakdown maintenance, calibration and utility monitoring.

ERP-এর Maintenance, Engineering & Utilities Module-এর সফটওয়্যার চাহিদা
নির্ধারণ করা।

# 2. Module Scope

-   Asset Management
-   Equipment Register
-   Preventive Maintenance (PM)
-   Breakdown Maintenance
-   Work Order Management
-   Spare Parts Management
-   Calibration Management
-   Utility Monitoring (Power, Gas, Water, Air)
-   Maintenance KPI (MTBF, MTTR, Downtime)

# 3. User Roles

-   Maintenance Manager
-   Maintenance Engineer
-   Utility Engineer
-   Store Officer
-   Production Supervisor
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Asset Register

Create and maintain asset master with unique asset IDs.

## FR-002 Preventive Maintenance

Plan, schedule and record preventive maintenance activities.

## FR-003 Breakdown Maintenance

Record machine breakdowns, root cause and corrective actions.

## FR-004 Work Order Management

Create, assign, execute and close maintenance work orders.

## FR-005 Spare Parts Management

Track spare parts issue, return, stock and consumption.

## FR-006 Calibration Management

Maintain calibration schedules, certificates and history.

## FR-007 Utility Monitoring

Capture electricity, gas, water, steam and compressed air consumption.

## FR-008 KPI Monitoring

Calculate MTBF, MTTR, machine downtime and maintenance compliance.

## FR-009 Maintenance History

Maintain complete service history for each asset.

# 5. Validation Rules

-   Every asset shall have a unique Asset ID.
-   PM schedule shall exist before execution.
-   Work Orders require responsible personnel.
-   Calibration expiry shall generate alerts.
-   Breakdown closure requires root cause and corrective action.

# 6. Workflow

Asset Registration → PM Schedule → Work Order → Maintenance Execution →
Spare Parts Issue → Calibration → Utility Monitoring → KPI Review

# 7. Screens

-   Asset Master
-   PM Scheduler
-   Breakdown Entry
-   Work Order
-   Spare Parts Issue
-   Calibration Register
-   Utility Dashboard
-   Maintenance KPI Dashboard

# 8. Reports

-   Asset Register
-   PM Compliance Report
-   Breakdown Analysis
-   Work Order Status
-   Spare Parts Consumption
-   Calibration Due Report
-   Utility Consumption Report
-   MTBF / MTTR Report

# 9. Notifications

-   PM due reminder
-   Breakdown alert
-   Work order assigned
-   Calibration due
-   Low spare stock
-   Utility threshold exceeded

# 10. Acceptance Criteria

-   All assets are uniquely registered.
-   PM schedules execute as planned.
-   Breakdown history is fully traceable.
-   Utility data and KPIs are accurately reported.
-   Reports reflect approved maintenance transactions.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
