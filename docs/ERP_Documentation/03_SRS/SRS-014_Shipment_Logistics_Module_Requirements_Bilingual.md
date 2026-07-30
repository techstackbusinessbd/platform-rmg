# SRS-014: Shipment & Logistics Module Requirements

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   SRS-014
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define detailed software requirements for the Shipment & Logistics
Module covering shipment planning, export logistics, dispatch and
delivery confirmation.

ERP-এর Shipment & Logistics Module-এর সফটওয়্যার চাহিদা নির্ধারণ করা।

# 2. Module Scope

-   Shipment Planning
-   Booking Management
-   Container Planning
-   Stuffing Management
-   Shipping Document Linking
-   Dispatch Management
-   Export Tracking
-   Delivery Confirmation

# 3. User Roles

-   Commercial Manager
-   Shipping Executive
-   Logistics Coordinator
-   Warehouse Supervisor
-   ERP Administrator

# 4. Functional Requirements

## FR-001 Shipment Planning

Create shipment plans from approved packing lists.

## FR-002 Booking Management

Manage vessel, airline or freight bookings.

## FR-003 Container Planning

Assign cartons to containers and monitor capacity utilization.

## FR-004 Stuffing Management

Record container stuffing details, seal numbers and loading status.

## FR-005 Shipping Documents

Link invoice, packing list, BL/AWB and export documents.

## FR-006 Dispatch Management

Record dispatch date, carrier and transport details.

## FR-007 Export Tracking

Track shipment milestones until delivery.

## FR-008 Delivery Confirmation

Record proof of delivery and close shipment.

# 5. Validation Rules

-   Only verified cartons can be assigned to shipments.
-   Shipment number shall be unique.
-   Mandatory export documents must be linked before dispatch.
-   Container capacity shall not be exceeded without authorization.
-   Closed shipments cannot be edited without approval.

# 6. Workflow

Packing List → Shipment Plan → Booking → Container Planning → Stuffing →
Dispatch → Export Tracking → Delivery Confirmation → Shipment Closure

# 7. Screens

-   Shipment Planning
-   Booking Entry
-   Container Planning
-   Stuffing Entry
-   Dispatch Register
-   Shipment Tracking
-   Delivery Confirmation

# 8. Reports

-   Shipment Register
-   Booking Status
-   Container Utilization
-   Dispatch Report
-   Export Tracking Report
-   Delivery Performance Report

# 9. Notifications

-   Shipment ready
-   Booking confirmed
-   Dispatch scheduled
-   Shipment delayed
-   Delivery confirmed

# 10. Acceptance Criteria

-   Shipment lifecycle is fully traceable.
-   Shipping documents are linked to every shipment.
-   Container utilization is accurately recorded.
-   Reports reflect approved shipment transactions.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
