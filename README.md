Tenant Management System Documentation
1. System Title
Tenant Management System
A web-based platform that allows property owners/landlords to register and manage tenants, collect rent directly through the system, adjust rent rates, handle complaints, and reduce direct physical or informal contact between landlords and tenants.

2. System Summary
The Tenant Management System is designed to help landlords manage rental properties, tenants, rent payments, complaints, and communication from a single web platform. Tenants can log in to view their rent invoices, make payments directly through the system, submit complaints, and track the status of their requests. Admins supervise the platform, approve landlords, manage users, monitor transactions, and resolve disputes.
The main goal of the system is to reduce direct landlord-tenant contact by replacing manual communication with structured digital processes such as rent invoices, payment gateways, complaint tickets, automated receipts, notices, and dashboards.
The system is suitable for rental houses, hostels, apartments, commercial rooms, and estate property management.

3. Main Objectives
    1. To allow landlords to register and manage properties, units, and tenants.
    2. To allow tenants to pay rent directly through the system.
    3. To automatically generate invoices, receipts, and payment records.
    4. To allow landlords to adjust rent rates for units or tenants.
    5. To allow tenants to file complaints and track complaint progress.
    6. To provide admins with control over platform users, payments, disputes, and system settings.
    7. To reduce direct contact between landlords and tenants by using structured communication and automated notifications.

4. Recommended Technology Stack
Backend Framework
    - Laravel
Admin Panel / Dashboard
    - Filament
Database
    - MySQL or PostgreSQL
Frontend
    - Laravel Blade / Livewire / Filament Panels
Authentication
    - Laravel authentication
    - Filament authentication
    - Role-based access control
Payment Integration
    - Mobile Money payment gateway
    - Card payment gateway
    - Bank transfer integration as a future enhancement
Notifications
    - Email notifications
    - SMS notifications
    - In-app notifications

5. Main Actors
5.1 Tenant
A tenant is a person who rents a room, apartment, house, shop, or other property unit from a landlord.
Tenant Responsibilities
    - Log in to the tenant portal.
    - View assigned property and unit details.
    - View rent invoices and due dates.
    - Pay rent directly through the system.
    - View payment history.
    - Download receipts.
    - Submit complaints or maintenance requests.
    - Track complaint status.
    - Receive notices from the landlord or admin.
    - Update basic profile information.
Tenant Permissions
A tenant can:
    - View only their own profile.
    - View only their assigned unit.
    - View only their own invoices and payments.
    - Pay rent through the system.
    - Create complaints.
    - View responses to their complaints.
    - Receive notices.
A tenant cannot:
    - View other tenants' information.
    - Change rent rates.
    - Approve payments.
    - Add properties or units.
    - Manage landlord records.

5.2 Landlord / Property Owner
A landlord is a property owner or manager who uses the system to manage rental units and tenants.
Landlord Responsibilities
    - Register and manage properties.
    - Add rooms, apartments, shops, or units.
    - Register tenants.
    - Assign tenants to units.
    - Set rent rates.
    - Adjust rent rates when needed.
    - View rent invoices and payment records.
    - Track paid, unpaid, and partially paid tenants.
    - View arrears.
    - Respond to tenant complaints.
    - Send notices to tenants.
    - View reports and summaries.
Landlord Permissions
A landlord can:
    - Manage their own properties.
    - Manage units belonging to their properties.
    - Register tenants under their properties.
    - Assign or remove tenants from units.
    - Set or adjust rent rates.
    - View payments related to their properties.
    - Respond to complaints from their tenants.
    - Send notices to their tenants.
    - View reports for their properties.
A landlord cannot:
    - Manage another landlord's properties.
    - Access another landlord's tenants.
    - Modify platform-wide settings.
    - Approve other landlords unless given admin rights.

5.3 Admin
An admin is the system supervisor responsible for managing the overall platform.
Admin Responsibilities
    - Approve or reject landlord accounts.
    - Manage all users.
    - Monitor all properties registered on the system.
    - Monitor transactions and payments.
    - Handle disputes between landlords and tenants.
    - Manage payment gateway settings.
    - Manage complaint categories.
    - Manage system settings.
    - Generate platform-wide reports.
Admin Permissions
An admin can:
    - View all users.
    - Approve landlords.
    - Suspend or activate user accounts.
    - View all properties.
    - View all payments.
    - Manage disputes.
    - Manage system configurations.
    - View audit logs.
    - Generate reports.

6. Other Possible Actors
6.1 Maintenance Worker
A maintenance worker may be added in future versions to handle assigned repair tasks.
Responsibilities
    - View assigned complaints.
    - Update repair progress.
    - Mark maintenance tasks as completed.
6.2 Payment Gateway
The payment gateway is an external service that processes tenant rent payments.
Responsibilities
    - Receive payment requests.
    - Process mobile money, card, or bank payments.
    - Send payment confirmation back to the system.
    - Notify the system when a payment succeeds, fails, or is cancelled.

7. System Scope
7.1 In Scope
The system will support:
    - User registration and login.
    - Role-based access control.
    - Landlord approval by admin.
    - Property registration.
    - Unit management.
    - Tenant registration.
    - Tenant-unit assignment.
    - Rent rate management.
    - Monthly invoice generation.
    - Direct rent payment through the system.
    - Payment tracking.
    - Receipt generation.
    - Complaint submission and tracking.
    - Notices and announcements.
    - Reports and dashboards.
7.2 Out of Scope for First Version
The following can be added later:
    - Native mobile app.
    - Advanced accounting.
    - Automatic tax calculations.
    - AI complaint classification.
    - Biometric tenant verification.
    - Integration with national ID systems.
    - Advanced landlord subscription billing.

8. Core System Modules
8.1 Authentication and User Management Module
This module manages user registration, login, roles, permissions, and account status.
Main Features
    - User registration.
    - Login and logout.
    - Password reset.
    - Role assignment.
    - Account approval.
    - Account suspension.
Roles
    - Admin
    - Landlord
    - Tenant
    - Maintenance Worker, optional future role

8.1.1 Implemented Login, Signup, and Account Creation Workflow
The system currently uses one shared public login page and one public signup flow.

Shared Login
    - All users log in from the same public login page: /login.
    - The login form does not ask the user to choose a role.
    - After successful login, the system checks the authenticated user's role.
    - Admin users are redirected to the admin Filament panel: /admin.
    - Landlord users are redirected to the landlord Filament panel: /landlord.
    - Tenant users are redirected to the tenant Filament panel: /tenant.

Admin Account Creation
    - Admin accounts are not created from the public website.
    - Admin accounts are manually created in the database by the system owner or developer.
    - Admin users must have role set to admin and status set to active.
    - Admin users use the shared /login page and are redirected to /admin.

Landlord Account Creation
    - Landlords are the only users allowed to sign up publicly from the website.
    - The public Get Started button opens the landlord signup page: /signup.
    - A new landlord account is created with role set to landlord.
    - A new landlord account is created with status set to pending.
    - After signup, the landlord is automatically logged in and redirected to /landlord.
    - Pending landlords can access the landlord dashboard.
    - Pending landlords see a dashboard message confirming that the account was created successfully.
    - The dashboard message informs them that admin approval will be completed in less than 12 hours.
    - Pending landlords should not be allowed to manage properties, units, tenants, invoices, or payments until approved.
    - Once an admin approves the landlord, the landlord status changes from pending to active.

Tenant Account Creation
    - Tenants do not sign up publicly.
    - Tenant accounts are invitation-based.
    - A tenant must enter the system through a landlord relationship.
    - The landlord will invite or create the tenant from the landlord panel.
    - The tenant account must be linked to the landlord who invited or created them.
    - After account setup, tenants use the shared /login page.
    - Tenant users are redirected to /tenant after login.

Landing Page Rules
    - The landing page keeps only two main account buttons at the top: Login and Get Started.
    - Login opens the shared login page.
    - Get Started opens the landlord signup page.
    - The landing page must not display separate role-based login buttons.
    - The landing page must not display public tenant signup.

8.2 Property Management Module
This module allows landlords to register and manage their properties.
Main Features
    - Add property.
    - Edit property.
    - Delete or deactivate property.
    - View property details.
    - View number of units.
    - View occupancy status.
Property Details
    - Property name
    - Property type
    - Location
    - Address
    - Description
    - Landlord owner
    - Status

8.3 Unit Management Module
A unit is a rentable space inside a property. It may be a room, apartment, shop, or house.
Main Features
    - Add unit.
    - Edit unit.
    - Set rent amount.
    - Mark unit as vacant or occupied.
    - Assign tenant to unit.
    - View unit history.
Unit Details
    - Unit number/name
    - Property ID
    - Unit type
    - Rent amount
    - Status
    - Description

8.4 Tenant Management Module
This module allows landlords to register and manage tenants.
Main Features
    - Add tenant.
    - Edit tenant details.
    - Assign tenant to a unit.
    - View tenant rent status.
    - View tenant payment history.
    - View tenant complaint history.
    - Deactivate tenant record when they leave.
Tenant Details
    - Full name
    - Phone number
    - Email address
    - National ID or identification number
    - Emergency contact
    - Assigned unit
    - Move-in date
    - Account status

8.5 Rent Rate Management Module
This module allows landlords to set and adjust rent charges.
Main Features
    - Set rent amount per unit.
    - Adjust rent rate.
    - Store rent rate history.
    - Apply new rent rate from a specific date.
    - Notify tenants about rent changes.
Important Rule
Rent changes should not silently overwrite past rent records. The system should keep rent rate history so that previous invoices and payments remain accurate.

8.6 Invoice Management Module
This module generates rent invoices for tenants.
Main Features
    - Generate monthly rent invoices.
    - View invoice status.
    - Track due dates.
    - Apply penalties if configured.
    - Support partial payments.
    - Support invoice cancellation by authorized users.
Invoice Statuses
    - Pending
    - Partially Paid
    - Paid
    - Overdue
    - Cancelled

8.7 Payment Management Module
This module allows tenants to pay rent directly through the system.
Main Features
    - Tenant selects an unpaid invoice.
    - Tenant chooses payment method.
    - System redirects or initiates payment through gateway.
    - Payment gateway processes payment.
    - Gateway sends confirmation to system.
    - System updates payment status.
    - Receipt is generated automatically.
Payment Statuses
    - Pending
    - Processing
    - Successful
    - Failed
    - Cancelled
    - Refunded
Payment Flow Rule
The system must not mark payment as successful immediately after the tenant clicks Pay. Payment should only be marked successful after confirmation from the payment gateway callback or webhook.

8.8 Receipt Management Module
This module generates receipts after successful payment.
Main Features
    - Generate receipt automatically.
    - Allow tenant to download receipt.
    - Allow landlord to view receipts.
    - Store receipt number.
    - Link receipt to payment and invoice.

8.9 Complaint Management Module
This module allows tenants to file complaints and track progress.
Main Features
    - Tenant submits complaint.
    - Landlord views complaint.
    - Landlord responds to complaint.
    - Complaint status is updated.
    - Tenant receives updates.
    - Admin may intervene in disputes.
Complaint Categories
    - Water
    - Electricity
    - Security
    - Repairs
    - Noise
    - Cleaning
    - Rent issue
    - Other
Complaint Statuses
    - Pending
    - In Review
    - Assigned
    - Resolved
    - Closed
    - Rejected

8.10 Notices and Announcements Module
This module allows landlords and admins to send structured communication to tenants.
Main Features
    - Landlord sends notice to one tenant.
    - Landlord sends notice to all tenants in a property.
    - Admin sends platform-wide notice.
    - Tenants view notices in their portal.
Notice Examples
    - Rent reminder
    - Water shortage notice
    - Maintenance notice
    - Security update
    - Rent rate adjustment notice

8.11 Reports and Dashboard Module
This module provides summaries and analytics.
Landlord Dashboard
    - Total properties
    - Total units
    - Occupied units
    - Vacant units
    - Expected rent
    - Collected rent
    - Outstanding arrears
    - Pending complaints
Tenant Dashboard
    - Current invoice
    - Outstanding balance
    - Payment history
    - Active complaints
    - Recent notices
Admin Dashboard
    - Total landlords
    - Total tenants
    - Total properties
    - Total transactions
    - Active disputes
    - Pending landlord approvals

9. Functional Requirements
9.1 User Management Requirements
ID	Requirement
FR-001	The system shall allow users to register and log in.
FR-002	The system shall support role-based access control.
FR-003	The system shall allow admins to approve or reject landlord accounts.
FR-004	The system shall allow users to reset passwords.
FR-005	The system shall allow admins to suspend user accounts.
9.2 Property and Unit Requirements
ID	Requirement
FR-006	The system shall allow landlords to register properties.
FR-007	The system shall allow landlords to add units under properties.
FR-008	The system shall allow landlords to edit property and unit details.
FR-009	The system shall show unit occupancy status.
FR-010	The system shall prevent tenants from being assigned to already occupied units unless explicitly allowed.
9.3 Tenant Requirements
ID	Requirement
FR-011	The system shall allow landlords to register tenants.
FR-012	The system shall allow landlords to assign tenants to units.
FR-013	The system shall allow tenants to view their assigned unit.
FR-014	The system shall allow tenants to view their invoice history.
FR-015	The system shall allow tenants to view payment history.
9.4 Rent and Invoice Requirements
ID	Requirement
FR-016	The system shall allow landlords to set rent rates.
FR-017	The system shall allow landlords to adjust rent rates.
FR-018	The system shall store rent rate history.
FR-019	The system shall generate rent invoices.
FR-020	The system shall track invoice status.
FR-021	The system shall support partial payments.
FR-022	The system shall show overdue invoices.
9.5 Payment Requirements
ID	Requirement
FR-023	The system shall allow tenants to pay rent directly through the system.
FR-024	The system shall connect to a payment gateway.
FR-025	The system shall update payment status after gateway confirmation.
FR-026	The system shall generate receipts after successful payment.
FR-027	The system shall allow tenants to download receipts.
FR-028	The system shall allow landlords to view payment reports.
9.6 Complaint Requirements
ID	Requirement
FR-029	The system shall allow tenants to submit complaints.
FR-030	The system shall allow landlords to view complaints from their tenants.
FR-031	The system shall allow landlords to respond to complaints.
FR-032	The system shall allow complaint status updates.
FR-033	The system shall allow admins to intervene in disputes.
9.7 Notice Requirements
ID	Requirement
FR-034	The system shall allow landlords to send notices to tenants.
FR-035	The system shall allow admins to send platform-wide notices.
FR-036	The system shall notify tenants about rent changes.
FR-037	The system shall notify tenants about payment confirmation.

10. Non-Functional Requirements
Category	Requirement
Security	The system shall protect user data using authentication and authorization.
Security	Passwords shall be encrypted.
Security	Tenants shall not access other tenants' data.
Performance	The system should load dashboard pages quickly.
Reliability	Payment status should only change after gateway confirmation.
Usability	The system should have simple dashboards for tenants and landlords.
Scalability	The system should support many landlords and tenants.
Availability	The system should be available most of the time.
Auditability	Important actions should be logged.
Maintainability	Code should follow Laravel and Filament best practices.

11. Use Case Diagram
                         +-----------------------------+
                         |  Tenant Management System   |
                         +-----------------------------+

      Tenant                         Landlord                         Admin
        |                               |                              |
        |                               |                              |
        |--- Login -------------------->|                              |
        |--- View Invoice ------------>|                              |
        |--- Pay Rent ---------------->|                              |
        |--- Download Receipt -------->|                              |
        |--- Submit Complaint -------->|                              |
        |--- View Notices ------------>|                              |
                                        |--- Register Property ------->|
                                        |--- Add Units -------------->|
                                        |--- Register Tenants -------->|
                                        |--- Assign Tenant to Unit --->|
                                        |--- Set Rent Rate ----------->|
                                        |--- Adjust Rent Rate -------->|
                                        |--- View Payments ----------->|
                                        |--- Respond to Complaints --->|
                                        |--- Send Notices ------------>|
                                                                       |--- Approve Landlords
                                                                       |--- Manage Users
                                                                       |--- Monitor Payments
                                                                       |--- Manage Disputes
                                                                       |--- Manage Settings

12. Main Use Cases
12.1 Tenant Pays Rent
Actor
Tenant
Preconditions
    - Tenant has an active account.
    - Tenant is assigned to a unit.
    - Invoice has been generated.
Main Flow
    1. Tenant logs in.
    2. Tenant opens invoices.
    3. Tenant selects unpaid invoice.
    4. Tenant clicks Pay Now.
    5. Tenant selects payment method.
    6. System sends payment request to gateway.
    7. Tenant completes payment.
    8. Gateway sends confirmation to system.
    9. System marks payment as successful.
    10. System updates invoice status.
    11. System generates receipt.
    12. Tenant downloads receipt.
Alternative Flow
    - If payment fails, the system marks payment as failed and allows tenant to try again.

12.2 Tenant Files Complaint
Actor
Tenant
Preconditions
    - Tenant is logged in.
Main Flow
    1. Tenant opens complaints page.
    2. Tenant selects complaint category.
    3. Tenant enters complaint description.
    4. Tenant submits complaint.
    5. System records complaint as Pending.
    6. Landlord receives notification.
    7. Landlord reviews complaint.
    8. Landlord responds or assigns repair.
    9. Complaint status is updated.
    10. Tenant receives update.

12.3 Landlord Registers Property
Actor
Landlord
Preconditions
    - Landlord account is approved.
Main Flow
    1. Landlord logs in.
    2. Landlord opens properties page.
    3. Landlord clicks Add Property.
    4. Landlord enters property details.
    5. System saves property.
    6. Landlord adds units under the property.

12.4 Landlord Adjusts Rent Rate
Actor
Landlord
Preconditions
    - Landlord has an existing property and unit.
Main Flow
    1. Landlord opens unit details.
    2. Landlord selects Adjust Rent.
    3. Landlord enters new rent amount.
    4. Landlord enters effective date.
    5. System saves rent rate history.
    6. System notifies affected tenant.
    7. Future invoices use the new rent rate.

12.5 Admin Approves Landlord
Actor
Admin
Preconditions
    - Landlord has registered.
Main Flow
    1. Admin logs in.
    2. Admin views pending landlord accounts.
    3. Admin reviews landlord details.
    4. Admin approves or rejects account.
    5. System updates landlord account status.
    6. Landlord receives notification.

13. Activity Diagram: Rent Payment Process
Start
  |
Tenant logs in
  |
Views unpaid invoice
  |
Clicks Pay Now
  |
Selects payment method
  |
System creates payment request
  |
Payment gateway processes payment
  |
Was payment successful?
  |----------------------|
 Yes                     No
  |                       |
Gateway confirms       Payment failed
  |                       |
System marks paid      System marks failed
  |                       |
Generate receipt       Tenant retries payment
  |
Update landlord dashboard
  |
Notify tenant and landlord
  |
End

14. Activity Diagram: Complaint Handling
Start
  |
Tenant submits complaint
  |
System records complaint as Pending
  |
Landlord receives notification
  |
Landlord reviews complaint
  |
Is complaint valid?
  |----------------------|
 Yes                     No
  |                       |
Set In Review          Reject complaint
  |                       |
Assign/handle issue    Notify tenant
  |
Update complaint progress
  |
Resolve complaint
  |
Tenant confirms or admin closes
  |
End

15. Sequence Diagram: Payment Confirmation
Tenant        System        Payment Gateway        Landlord
  |             |                  |                  |
  | Pay Now     |                  |                  |
  |------------>|                  |                  |
  |             | Create payment   |                  |
  |             |----------------->|                  |
  |             |                  | Process payment  |
  |             |                  |                  |
  |             | Callback result  |                  |
  |             |<-----------------|                  |
  |             | Update payment   |                  |
  |             | Update invoice   |                  |
  |             | Generate receipt |                  |
  | Receipt     |                  |                  |
  |<------------|                  |                  |
  |             | Notify landlord  |                  |
  |             |------------------------------------>|

16. Sequence Diagram: Complaint Submission
Tenant        System        Landlord        Admin
  |             |              |              |
  | Submit complaint           |              |
  |------------>|              |              |
  |             | Save complaint              |
  |             | Notify landlord             |
  |             |------------->|              |
  |             |              | Review       |
  |             |              |------------->|
  |             | Update status               |
  |<------------|              |              |
  | View update |              |              |

17. Entity Relationship Overview
User
 ??? Admin Profile
 ??? Landlord Profile
 ??? Tenant Profile

Landlord
 ??? owns many Properties

Property
 ??? has many Units

Unit
 ??? can be assigned to one active Tenant

Tenant
 ??? has many Invoices
 ??? has many Payments
 ??? has many Complaints

Invoice
 ??? belongs to Tenant
 ??? belongs to Unit
 ??? has many Payments

Payment
 ??? belongs to Invoice
 ??? generates one Receipt

Complaint
 ??? belongs to Tenant
 ??? belongs to Unit
 ??? may have many Complaint Responses

Notice
 ??? belongs to Landlord or Admin
 ??? may target Tenant, Property, or all users

18. Database Structure
18.1 users
Stores login and shared user account information.
Field	Type	Description
id	BIGINT PK	Unique user ID
name	VARCHAR	User full name
email	VARCHAR UNIQUE	User email
phone	VARCHAR	User phone number
password	VARCHAR	Encrypted password
role	ENUM	admin, landlord, tenant
status	ENUM	active, pending, suspended
email_verified_at	TIMESTAMP NULL	Email verification time
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.2 landlords
Stores landlord profile details.
Field	Type	Description
id	BIGINT PK	Unique landlord ID
user_id	BIGINT FK	References users.id
business_name	VARCHAR NULL	Landlord business name
national_id	VARCHAR NULL	Identification number
address	TEXT NULL	Physical address
approved_at	TIMESTAMP NULL	Approval date
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.3 tenants
Stores tenant profile details.
Field	Type	Description
id	BIGINT PK	Unique tenant ID
user_id	BIGINT FK	References users.id
landlord_id	BIGINT FK	References landlords.id
national_id	VARCHAR NULL	Tenant ID number
emergency_contact_name	VARCHAR NULL	Emergency contact name
emergency_contact_phone	VARCHAR NULL	Emergency contact phone
move_in_date	DATE	Date tenant entered property
status	ENUM	active, inactive
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.4 properties
Stores landlord property records.
Field	Type	Description
id	BIGINT PK	Unique property ID
landlord_id	BIGINT FK	References landlords.id
name	VARCHAR	Property name
type	ENUM	apartment, hostel, house, commercial, other
location	VARCHAR	General location
address	TEXT	Full address
description	TEXT NULL	Property description
status	ENUM	active, inactive
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.5 units
Stores rentable property units.
Field	Type	Description
id	BIGINT PK	Unique unit ID
property_id	BIGINT FK	References properties.id
unit_number	VARCHAR	Room/unit identifier
unit_type	ENUM	room, apartment, shop, house, other
current_rent_amount	DECIMAL	Current rent amount
status	ENUM	vacant, occupied, maintenance, inactive
description	TEXT NULL	Unit description
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.6 tenant_unit_assignments
Tracks which tenant occupies which unit.
Field	Type	Description
id	BIGINT PK	Assignment ID
tenant_id	BIGINT FK	References tenants.id
unit_id	BIGINT FK	References units.id
start_date	DATE	Occupancy start date
end_date	DATE NULL	Occupancy end date
status	ENUM	active, ended
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.7 rent_rates
Stores rent rate history.
Field	Type	Description
id	BIGINT PK	Rent rate ID
unit_id	BIGINT FK	References units.id
amount	DECIMAL	Rent amount
effective_from	DATE	Date rate starts applying
effective_to	DATE NULL	Date rate stops applying
changed_by	BIGINT FK	References users.id
reason	TEXT NULL	Reason for change
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.8 invoices
Stores rent invoices.
Field	Type	Description
id	BIGINT PK	Invoice ID
invoice_number	VARCHAR UNIQUE	Unique invoice number
tenant_id	BIGINT FK	References tenants.id
unit_id	BIGINT FK	References units.id
rent_rate_id	BIGINT FK	References rent_rates.id
billing_period_start	DATE	Billing start date
billing_period_end	DATE	Billing end date
due_date	DATE	Payment due date
amount_due	DECIMAL	Total expected amount
amount_paid	DECIMAL	Total paid amount
balance	DECIMAL	Remaining balance
status	ENUM	pending, partially_paid, paid, overdue, cancelled
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.9 payments
Stores payment transaction records.
Field	Type	Description
id	BIGINT PK	Payment ID
invoice_id	BIGINT FK	References invoices.id
tenant_id	BIGINT FK	References tenants.id
amount	DECIMAL	Amount paid
payment_method	ENUM	mobile_money, card, bank_transfer
gateway_provider	VARCHAR	Payment provider name
gateway_reference	VARCHAR UNIQUE NULL	Gateway transaction reference
status	ENUM	pending, processing, successful, failed, cancelled, refunded
paid_at	TIMESTAMP NULL	Payment completion time
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.10 receipts
Stores receipts for successful payments.
Field	Type	Description
id	BIGINT PK	Receipt ID
receipt_number	VARCHAR UNIQUE	Unique receipt number
payment_id	BIGINT FK	References payments.id
invoice_id	BIGINT FK	References invoices.id
tenant_id	BIGINT FK	References tenants.id
amount	DECIMAL	Receipt amount
issued_at	TIMESTAMP	Receipt issue time
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.11 complaints
Stores tenant complaints.
Field	Type	Description
id	BIGINT PK	Complaint ID
tenant_id	BIGINT FK	References tenants.id
unit_id	BIGINT FK	References units.id
landlord_id	BIGINT FK	References landlords.id
category	ENUM	water, electricity, security, repairs, noise, cleaning, rent_issue, other
title	VARCHAR	Complaint title
description	TEXT	Complaint details
status	ENUM	pending, in_review, assigned, resolved, closed, rejected
priority	ENUM	low, medium, high, urgent
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.12 complaint_responses
Stores responses made on complaints.
Field	Type	Description
id	BIGINT PK	Response ID
complaint_id	BIGINT FK	References complaints.id
user_id	BIGINT FK	References users.id
message	TEXT	Response message
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.13 notices
Stores notices sent to tenants.
Field	Type	Description
id	BIGINT PK	Notice ID
sender_id	BIGINT FK	References users.id
property_id	BIGINT FK NULL	Target property
tenant_id	BIGINT FK NULL	Target tenant
title	VARCHAR	Notice title
message	TEXT	Notice content
target_type	ENUM	single_tenant, property_tenants, all_users
created_at	TIMESTAMP	Created time
updated_at	TIMESTAMP	Updated time

18.14 audit_logs
Stores important system actions.
Field	Type	Description
id	BIGINT PK	Log ID
user_id	BIGINT FK	User who performed action
action	VARCHAR	Action performed
table_name	VARCHAR	Affected table
record_id	BIGINT NULL	Affected record
old_values	JSON NULL	Previous values
new_values	JSON NULL	New values
created_at	TIMESTAMP	Created time

19. Implementation Status
19.1 Implemented Features
The following features have been implemented and are currently functional:

Authentication and User Management
- Shared public login page at /login with role-based redirection
- Public landlord signup at /signup with pending status
- Admin accounts created manually in database
- Tenant invitation-based account creation via email
- Tenant password setup through secure email invitation link
- Role-based access control for admin, landlord, and tenant
- Landlord approval workflow for pending accounts

Admin Panel (/admin)
- User management with role and status filters
- Landlord approval resource for pending landlord accounts
- Full CRUD for properties, units, invoices, payments, receipts, complaints, notices
- System settings management

Landlord Panel (/landlord)
- Custom dashboard with stats overview widget
- Properties management (create, edit, view, delete)
- Units management with tenant assignment and occupancy status
- Tenant management with unit assignment and email invitation
- Invoice management with status tracking
- Payment tracking and receipt visibility
- Complaint management with status updates
- Notice creation and targeting (tenant, property, or all)
- Combined reports dashboard with occupancy and revenue widgets
- All resources scoped to landlord's own properties and units

Tenant Panel (/tenant)
- Custom dashboard with tenant-specific stats (current rent, outstanding balance, paid this month, open complaints)
- My Unit view showing assigned unit and property details
- Invoices list with status filter and simulated payment action
- Payments list with status filter
- Receipts list with printable receipt page
- Complaints submission and tracking with detail view
- Notices view showing published notices targeted to tenant, their property, or all tenants
- All resources scoped to authenticated tenant's data

Email Integration
- Brevo SMTP configured for real email delivery
- Tenant invitation emails with secure password setup links
- Email template for tenant invitations
- Password setup form for tenant onboarding

Data Seeding
- UgandaDemoDataSeeder with realistic Uganda-themed data
- Multiple landlords, properties, units, tenants, invoices, payments, receipts, complaints, and notices
- Demo data to populate dashboards and tables for testing

19.2 Recently Implemented Features
Payment Gateway Integration
- Flutterwave hosted checkout for Uganda mobile money and card payments
- Signed Flutterwave webhook handling with transaction verification
- Automatic invoice status updates and receipt generation after gateway confirmation
- Hourly reconciliation for pending Flutterwave payments with transaction IDs

Advanced Features
- Unit rent rate history tracking
- Scheduled monthly invoice generation and daily overdue invoice updates
- In-app and SMS rent adjustment notifications
- Complaint response system with landlord replies
- Brevo transactional SMS delivery with message logs
- Admin and landlord reporting widgets with revenue trend analytics
- Audit logging for important model and payment actions
- Downloadable PDF receipt generation
- Installable PWA shell with an offline fallback page

19.2.1 Pending Feature
- Maintenance worker role and assignment

19.2.2 Deployment Configuration Required
- Set APP_URL to the public HTTPS application URL.
- Set FLW_SECRET_KEY and FLW_WEBHOOK_SECRET_HASH, then register /api/webhooks/flutterwave in Flutterwave.
- Set BREVO_API_KEY and BREVO_SMS_SENDER for transactional SMS delivery.
- Run Laravel's scheduler every minute so monthly invoicing, overdue updates, and payment reconciliation execute automatically.

19.3 Technical Implementation
Framework and Tools
- Laravel 13.11.2
- Filament 5.6.4 for admin panels
- SQLite database for development
- Brevo SMTP for email delivery
- Role-based Filament panels (admin, landlord, tenant)

Database Models
- User (multi-role: admin, landlord, tenant)
- Property
- Unit
- Invoice
- Payment
- Receipt
- Complaint
- Notice
- SystemSetting
- UnitRentRate
- ComplaintReply
- SmsMessage
- AuditLog

Panel Routes
- /admin - Admin panel
- /landlord - Landlord panel
- /tenant - Tenant panel
- /login - Shared login
- /signup - Landlord signup
- /tenant/invitation/{token} - Tenant password setup
- /api/webhooks/flutterwave - Signed Flutterwave payment callback
- /payments/flutterwave/return - Flutterwave checkout return
- /tenant/receipts/{receipt}/pdf - Tenant PDF receipt download

20. Suggested Laravel Models
User
Landlord
Tenant
Property
Unit
TenantUnitAssignment
RentRate
Invoice
Payment
Receipt
Complaint
ComplaintResponse
Notice
AuditLog

20. Suggested Filament Resources
UserResource
LandlordResource
TenantResource
PropertyResource
UnitResource
RentRateResource
InvoiceResource
PaymentResource
ReceiptResource
ComplaintResource
NoticeResource

21. Suggested Dashboards
21.1 Admin Dashboard Widgets
    - Total users
    - Pending landlord approvals
    - Total landlords
    - Total tenants
    - Total payments
    - Failed payments
    - Open disputes
    - Recent activities
21.2 Landlord Dashboard Widgets
    - Total properties
    - Total units
    - Occupied units
    - Vacant units
    - Expected monthly rent
    - Collected rent
    - Outstanding balances
    - Pending complaints
21.3 Tenant Dashboard Widgets
    - Current rent invoice
    - Outstanding balance
    - Due date
    - Recent payments
    - Active complaints
    - Recent notices

22. Business Rules
    1. A landlord must be approved by an admin before managing properties.
    2. A property must belong to one landlord.
    3. A unit must belong to one property.
    4. A tenant can only view their own invoices, payments, complaints, and notices.
    5. A landlord can only manage properties they own.
    6. Rent changes must be stored in rent rate history.
    7. A payment must only be marked successful after payment gateway confirmation.
    8. A receipt must only be generated after successful payment.
    9. An invoice can be partially paid.
    10. A complaint must have a status.
    11. Admins can intervene in disputes.
    12. Important actions must be logged.

23. Security Considerations
    - Use encrypted passwords.
    - Use role-based authorization.
    - Protect payment callback routes.
    - Validate payment gateway signatures.
    - Prevent tenants from accessing other tenants' records.
    - Prevent landlords from accessing other landlords' properties.
    - Use HTTPS in production.
    - Store sensitive payment data carefully.
    - Avoid storing full card details.
    - Add audit logs for important actions.

24. Payment Gateway Considerations
The payment gateway should support:
    - Mobile Money payments.
    - Payment callbacks or webhooks.
    - Transaction reference numbers.
    - Payment status verification.
    - Refund handling if needed.
Recommended Payment Process
Create invoice
Tenant starts payment
System creates payment record as pending
Gateway processes payment
Gateway sends callback
System verifies callback
System marks payment successful or failed
System updates invoice
System generates receipt
System notifies tenant and landlord

25. MVP Version
The first version should include only the most important features.
MVP Features
    1. User login and role management.
    2. Admin approves landlords.
    3. Landlord adds properties.
    4. Landlord adds units.
    5. Landlord registers tenants.
    6. Landlord assigns tenants to units.
    7. Landlord sets rent rates.
    8. System generates invoices.
    9. Tenant pays rent through the system.
    10. System confirms payment and generates receipt.
    11. Tenant submits complaints.
    12. Landlord responds to complaints.
    13. Basic dashboards for admin, landlord, and tenant.

26. Future Enhancements
    - SMS rent reminders.
    - Mobile app for tenants.
    - Maintenance worker portal.
    - Automatic late payment penalties.
    - Tenant screening.
    - Lease agreement uploads.
    - Digital lease signing.
    - Landlord subscription plans.
    - Advanced financial reports.
    - WhatsApp notifications.
    - AI-powered complaint classification.
    - Multi-language support.

27. Conclusion
The Tenant Management System will provide a structured and reliable way for landlords and tenants to interact without depending on direct physical meetings or informal communication. By supporting property management, tenant records, rent payments, invoices, receipts, complaints, notices, and dashboards, the system can improve transparency, reduce disputes, and simplify rental management.
The recommended development approach is to build the system using Laravel and Filament, starting with a focused MVP and later expanding into advanced features such as mobile money integration, SMS reminders, maintenance worker assignment, and mobile app support.
