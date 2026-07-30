# HR, Workforce and Privacy Baseline / HR, Workforce ও Privacy Baseline

Status: OWNER-APPROVED DOCUMENTATION BASELINE — PAYROLL/DATA EXECUTION NOT AUTHORIZED  
Version: 1.0.0  
Decision: FPA-009 Option A  
Approval date: 2026-07-29  
Approved by: Project Owner/User

## Approved phased boundary

| Phase | Documentation scope |
|---|---|
| H1 | Employee/workforce master, employment lifecycle and organization assignment |
| H2 | Shift/roster, raw attendance intake, interpreted attendance, leave context, skills/training and compliance context |
| H3 | Payroll only after a separate Payroll BRD/SRS, HR/Privacy/Legal/Security review and explicit approval |

## Authority separation

- HR-approved employee record owns workforce identity and employment status.
- ERP Identity/Core owns login, roles, permissions and access scope.
- A biometric device owns only its raw punch event; the approved HR attendance process owns interpreted attendance and correction.
- A biometric event cannot directly create payroll or disciplinary transactions.
- Employment changes cannot silently grant unrestricted ERP permission; joiner/mover/leaver signals follow approved provisioning/access controls.

## Restricted data controls

Government identifiers, personal contact/address, birth date, bank/payment, compensation/payroll, medical, disciplinary/compliance and biometric data are restricted. Need-to-know field permissions, encryption, masking, controlled reason/approval/audit for export, scope-consistent search/report/integration and synthetic non-production test data are mandatory. Raw biometric images are not retained as templates by default.

Separation revokes access while preserving governed historical HR/audit records. Retention, deletion/anonymization, legal hold, biometric-template processing and data-subject workflows require HR/Privacy/Legal/Security-approved detailed values.

## Payroll and execution boundary

Salary/grade, attendance-to-payroll, overtime, bonus, deduction, benefit, tax/contribution, bank/payment, payslip, close/correction/reversal and retention rules remain outside this approval. No employee import, biometric execution, payroll calculation/payment, migration, seed or production action is authorized.
