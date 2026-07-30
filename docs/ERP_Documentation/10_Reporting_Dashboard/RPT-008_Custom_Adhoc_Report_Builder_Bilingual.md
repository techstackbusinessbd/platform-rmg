# RPT-008: Custom & Ad-hoc Report Builder

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   RPT-008
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define enterprise standards for custom report creation, ad-hoc reporting
and reusable report templates.

ERP-এর Custom Report Builder, Ad-hoc Reporting এবং Reusable Report
Template-এর Standard নির্ধারণ করা।

# 2. Objectives

-   Self-service reporting
-   Flexible data analysis
-   Reusable report templates
-   Controlled data access
-   Faster decision making

# 3. Report Builder Architecture

PostgreSQL → Reporting Engine → Query Builder → Filter Engine → REST API
→ React Report Builder → Export Engine

# 4. Ad-hoc Report Generation

Users can: - Select module - Choose fields - Apply filters - Preview
data - Export reports - Save templates

# 5. Dynamic Filters

-   Date range
-   Company
-   Factory
-   Department
-   Buyer
-   Supplier
-   Warehouse
-   Status
-   Custom fields

# 6. Column Selection

-   Show/Hide columns
-   Column ordering
-   Computed fields
-   Field aliases
-   Responsive layouts

# 7. Grouping & Aggregation

-   Group by one or more fields
-   Sum
-   Count
-   Average
-   Minimum
-   Maximum
-   Subtotals & Grand totals

# 8. Sorting, Pagination & Templates

-   Multi-column sorting
-   Pagination
-   Saved report templates
-   Favorite reports
-   Shared templates (role-based)

# 9. Scheduling & Export

-   PDF
-   Excel
-   CSV
-   Scheduled delivery
-   Email distribution
-   Download history

# 10. Validation Rules

-   Role-based data access
-   Filter validation
-   Query timeout limits
-   Export logging
-   Approved fields only

# 11. Acceptance Criteria

-   Users create ad-hoc reports without development.
-   Templates can be saved and reused.
-   Reports export successfully.
-   Data access follows RBAC policies.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
