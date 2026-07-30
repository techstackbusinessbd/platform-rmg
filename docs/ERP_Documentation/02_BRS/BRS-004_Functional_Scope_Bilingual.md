# BRS-004: Functional Scope

## Business Requirement Specification (BRS)

  Field         Value
  ------------- ---------------------------------------------------------
  Project       RMG Woven Garments ERP & Production Traceability System
  Document ID   BRS-004
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

**English:** Define the functional scope of the ERP system and identify
the business modules to be implemented.

**বাংলা:** ERP সিস্টেমে বাস্তবায়নযোগ্য সকল ব্যবসায়িক মডিউলের কার্যপরিধি
নির্ধারণ করা।

# 2. Functional Scope Overview

The ERP shall support end-to-end business operations from Buyer Inquiry
to Shipment and Management Reporting.

ERP সিস্টেম Buyer Inquiry থেকে Shipment এবং Management Reporting পর্যন্ত
সম্পূর্ণ ব্যবসায়িক কার্যক্রম সমর্থন করবে।

# 3. Functional Modules

  Module                  Scope
  ----------------------- ------------------------------------
  Merchandising           Inquiry, Costing, Order Management
  Product Development     Tech Pack, Samples, PP Approval
  Commercial              LC, PI, Export Documents
  Procurement             PR, RFQ, PO, Supplier
  Store & Inventory       GRN, Issue, Transfer, Stock
  Production Planning     Capacity, Line Planning
  Cutting                 Lay, Marker, Bundle
  Print/Embroidery/Wash   Sub-process Tracking
  Sewing                  WIP, Output, Efficiency
  Finishing               Pressing, Measurement, Tagging
  Quality                 Inline, Endline, Final, AQL
  Packing                 Poly, Carton, Packing List
  Shipment                Booking, Container, Dispatch
  HR                      Employee, Attendance, Leave
  IE                      SMV, Time Study, Line Balance
  Maintenance             Asset, PM, Breakdown
  EHS                     Incident, PPE, Chemical
  Compliance              Audit, CAPA, Certificates
  Administration          User, Role, Approval
  Reporting               KPI, Dashboard, MIS

# 4. Cross-Functional Features

-   Multi Company
-   Multi Factory
-   Multi Unit
-   Multi Warehouse
-   Barcode & QR Traceability
-   Workflow Approval
-   Audit Trail
-   Document Management
-   Notifications
-   Role-Based Access

# 5. Out of Scope (Initial Release)

-   Finance & General Ledger
-   CRM
-   RFID Integration
-   AI Forecasting
-   IoT Device Integration

# 6. Functional Dependencies

-   Master Data must exist before transactions.
-   Approved workflows are required for controlled processes.
-   Traceability depends on barcode/QR implementation.
-   Reporting depends on validated operational data.

# 7. Acceptance Criteria

-   All listed modules are operational.
-   Users can complete business processes end-to-end.
-   Data flows across modules without duplication.
-   Reports reflect approved transactions.

# 8. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
