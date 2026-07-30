# ATP-008: Form Request & Validation Template

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ATP-008
  Version       1.0
  Folder        08_AI_Templates
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Provide a standard template for implementing Form Request and Validation
layers according to the AI Development Framework (ADF).

ADF অনুসরণ করে Form Request এবং Validation Layer তৈরির জন্য একটি Standard
Template প্রদান করা।

# 2. Standard Folder Structure

app/ - Http/ - Requests/ - Module/

tests/ - Feature/Validation/

# 3. Standard Files

-   CreateRequest
-   UpdateRequest
-   FilterRequest (if required)
-   Custom Rule Classes
-   Validation Tests

# 4. Form Request Template

Responsibilities:

-   Authorize request
-   Define validation rules
-   Prepare input data
-   Provide custom messages
-   Handle validation failure

# 5. Validation Rule Template

Include:

-   Required fields
-   Data types
-   Length limits
-   Unique validation
-   Exists validation
-   Conditional rules
-   Custom business rules

# 6. Authorization Template

Verify:

-   User permissions
-   Role access
-   Resource ownership
-   Policy integration

# 7. Custom Error Message Template

Provide:

-   User-friendly messages
-   Field-specific errors
-   Localization support
-   Consistent API error format

# 8. Data Sanitization Rules

Apply:

-   Input cleaning
-   Format normalization
-   Safe data conversion
-   Invalid input prevention

# 9. API Validation Response Format

Standard response:

-   success
-   message
-   errors
-   validation fields
-   error code

# 10. Testing Template

Generate:

-   Required field tests
-   Invalid data tests
-   Authorization tests
-   Custom rule tests
-   API validation tests

# 11. Validation Checklist

-   Authorization implemented
-   Rules documented
-   Error messages clear
-   Security validation applied
-   Tests included
-   Documentation updated

# 12. Acceptance Criteria

-   Validation layer follows ADF standards.
-   Invalid data is handled consistently.
-   Security and business rules are enforced.
-   Generated artifacts are production-ready.

# 13. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
