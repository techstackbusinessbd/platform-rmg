# API-002: Authentication & Authorization API Specification

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   API-002
  Version       1.0
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define secure authentication and authorization APIs for the ERP
platform.

ERP সিস্টেমের Authentication ও Authorization API-এর মানদণ্ড নির্ধারণ করা।

# 2. Scope

-   Login API
-   Logout API
-   Refresh Token API
-   Forgot Password API
-   Reset Password API
-   Change Password API
-   JWT Authentication
-   Role-Based Access Control (RBAC)
-   Permission Validation

# 3. Endpoints

  Method   Endpoint                       Purpose
  -------- ------------------------------ -------------------------
  POST     /api/v1/auth/login             User login
  POST     /api/v1/auth/logout            Logout
  POST     /api/v1/auth/refresh           Refresh access token
  POST     /api/v1/auth/forgot-password   Request password reset
  POST     /api/v1/auth/reset-password    Reset password
  POST     /api/v1/auth/change-password   Change current password

# 4. JWT Claims

-   user_id
-   username
-   company_id
-   roles
-   permissions
-   issued_at
-   expires_at

# 5. Standard Request

``` json
{
  "username":"user@example.com",
  "password":"********"
}
```

# 6. Standard Success Response

``` json
{
  "success":true,
  "access_token":"<jwt>",
  "refresh_token":"<token>",
  "expires_in":3600
}
```

# 7. Error Responses

-   INVALID_CREDENTIALS
-   ACCOUNT_LOCKED
-   TOKEN_EXPIRED
-   ACCESS_DENIED
-   VALIDATION_ERROR

# 8. Security Rules

-   HTTPS only
-   JWT required for protected APIs
-   Passwords stored using secure hashing
-   Account lock after repeated failed logins
-   Audit log for login/logout

# 9. RBAC Rules

-   Access based on assigned roles
-   Permissions validated for every request
-   Least-privilege principle

# 10. Acceptance Criteria

-   Authentication succeeds with valid credentials.
-   Invalid tokens are rejected.
-   RBAC is enforced.
-   Security events are logged.

# 11. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
