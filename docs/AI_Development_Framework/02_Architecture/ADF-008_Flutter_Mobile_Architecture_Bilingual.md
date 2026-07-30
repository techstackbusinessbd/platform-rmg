# ADF-008: Flutter Mobile Architecture

## RMG Woven Garments ERP & Production Traceability System

  Field         Value
  ------------- -----------------
  Document ID   ADF-008
  Version       1.0
  Folder        02_Architecture
  Language      English + বাংলা

# 1. Purpose / উদ্দেশ্য

Define the standard Flutter mobile architecture for all ERP mobile
modules.

ERP-এর সকল Mobile Module-এর জন্য Standard Flutter Architecture নির্ধারণ
করা।

# 2. Objectives

-   Feature-first architecture
-   Maintainable codebase
-   Offline capability
-   Secure mobile access
-   Consistent AI-generated implementation

# 3. Architecture Overview

User Action → Route → Screen → ViewModel/State → Service → Repository →
API / Local Storage → UI Update

# 4. Feature-Based Folder Structure

``` text
lib/
├── core/
├── features/
│   └── purchase_order/
│       ├── screens/
│       ├── widgets/
│       ├── models/
│       ├── repositories/
│       ├── services/
│       ├── state/
│       └── tests/
├── shared/
├── routes/
├── utils/
└── assets/
```

# 5. Navigation Strategy

-   go_router
-   Protected routes
-   Deep linking (if enabled)
-   Modular navigation

# 6. State Management

-   Approved state management only
-   Separate UI state from business logic
-   Immutable models preferred

# 7. API Integration Layer

-   Dio client
-   Central API configuration
-   Token refresh
-   Request/response interceptors
-   Standard error handling

# 8. Offline Synchronization

-   Local cache
-   Offline queue
-   Automatic sync
-   Conflict resolution
-   Sync status indicator

# 9. Secure Storage & Device Features

-   Secure credential storage
-   Biometric login (if enabled)
-   Camera integration
-   Barcode/QR scanner
-   Push notifications

# 10. Validation Rules

-   Feature-first structure maintained
-   Business logic outside UI
-   API access through service layer
-   Secure storage used for sensitive data
-   Offline sync tested

# 11. Acceptance Criteria

-   Mobile modules follow approved architecture.
-   Navigation is consistent.
-   Offline synchronization works correctly.
-   AI generates code in the correct structure.

# 12. Revision History

  Version   Description
  --------- ---------------
  1.0       Initial Draft

**End of Document**
