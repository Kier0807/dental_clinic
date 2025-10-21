# Directory Structure
## Dental Clinic Management System

Complete overview of the application directory structure and file organization.

```
dental_clinic_m/
│
├── 📁 admin/                          # Admin Module
│   ├── dashboard.php                  # Admin dashboard
│   ├── patients.php                   # Patient management
│   ├── doctors.php                    # Doctor management
│   ├── appointments.php               # Appointment management
│   ├── inventory.php                  # Inventory management
│   ├── bills.php                      # Billing management
│   ├── reports.php                    # System reports
│   ├── users.php                      # User management
│   ├── audit_logs.php                 # Audit log viewer
│   └── settings.php                   # System settings
│
├── 📁 doctor/                         # Doctor Module
│   ├── dashboard.php                  # Doctor dashboard
│   ├── appointments.php               # Doctor's appointments
│   ├── patients.php                   # Patient list
│   ├── clinical_notes.php             # Clinical notes management
│   ├── treatment_plans.php            # Treatment plans
│   ├── prescriptions.php              # Prescription management
│   ├── inventory.php                  # View inventory
│   └── profile.php                    # Doctor profile
│
├── 📁 patient/                        # Patient Module
│   ├── dashboard.php                  # Patient dashboard
│   ├── book_appointment.php           # Book new appointment
│   ├── appointments.php               # View appointments
│   ├── medical_records.php            # Medical records
│   ├── treatment_plans.php            # View treatment plans
│   ├── prescriptions.php              # View prescriptions
│   ├── bills.php                      # View bills
│   ├── messages.php                   # Messaging
│   └── profile.php                    # Patient profile
│
├── 📁 api/                            # API Endpoints
│   ├── auth.php                       # Authentication API
│   │   ├── POST ?action=login
│   │   ├── POST ?action=register
│   │   ├── POST ?action=logout
│   │   └── GET  ?action=check
│   │
│   ├── patients.php                   # Patient API
│   │   ├── GET    /                   # List patients
│   │   ├── GET    ?id={id}            # Get patient
│   │   ├── POST   /                   # Create patient
│   │   ├── PUT    ?id={id}            # Update patient
│   │   └── DELETE ?id={id}            # Delete patient
│   │
│   ├── appointments.php               # Appointment API
│   │   ├── GET    /                   # List appointments
│   │   ├── GET    ?id={id}            # Get appointment
│   │   ├── POST   /                   # Create appointment
│   │   ├── PUT    ?id={id}            # Update appointment
│   │   └── DELETE ?id={id}            # Cancel appointment
│   │
│   └── permissions.php                # Permission API
│       ├── GET  /                     # Get user permissions
│       └── POST /                     # Check permission
│
├── 📁 assets/                         # Static Assets
│   ├── 📁 css/
│   │   └── style.css                  # Custom styles
│   ├── 📁 js/
│   │   └── main.js                    # Custom JavaScript
│   └── 📁 images/
│       └── logo.png                   # Application logo
│
├── 📁 classes/                        # Core Classes
│   ├── Auth.php                       # Authentication class
│   │   ├── login()
│   │   ├── logout()
│   │   ├── register()
│   │   ├── isLoggedIn()
│   │   ├── getCurrentUser()
│   │   ├── hasRole()
│   │   └── hasPermission()
│   │
│   └── AuditLog.php                   # Audit logging class
│       ├── log()
│       └── getLogs()
│
├── 📁 config/                         # Configuration Files
│   ├── config.php                     # Application config
│   │   ├── App settings
│   │   ├── Path settings
│   │   ├── Session settings
│   │   ├── Security settings
│   │   └── Autoloader
│   │
│   └── database.php                   # Database config
│       └── Database class (Singleton)
│
├── 📁 database/                       # Database Files
│   └── schema.sql                     # Complete DB schema
│       ├── 16 Tables
│       ├── 3 Views
│       ├── Sample data
│       ├── Triggers
│       └── Indexes
│
├── 📁 middleware/                     # Middleware Classes
│   └── RoleMiddleware.php             # RBAC middleware
│       ├── requireAuth()
│       ├── requireRole()
│       ├── requirePermission()
│       ├── adminOnly()
│       ├── doctorOrAdmin()
│       ├── patientAccess()
│       ├── checkApiPermission()
│       └── canAccess()
│
├── 📁 models/                         # Data Models
│   ├── Patient.php                    # Patient model
│   │   ├── getAll()
│   │   ├── getById()
│   │   ├── getByUserId()
│   │   ├── create()
│   │   ├── update()
│   │   ├── delete()
│   │   └── getCount()
│   │
│   └── Appointment.php                # Appointment model
│       ├── getAll()
│       ├── getById()
│       ├── create()
│       ├── update()
│       ├── getTodayByDoctor()
│       └── getUpcomingByPatient()
│
├── 📁 views/                          # View Templates
│   ├── 📁 includes/                   # Shared Components
│   │   ├── admin_navbar.php           # Admin navigation bar
│   │   ├── admin_sidebar.php          # Admin sidebar menu
│   │   ├── doctor_navbar.php          # Doctor navigation bar
│   │   ├── doctor_sidebar.php         # Doctor sidebar menu
│   │   ├── patient_navbar.php         # Patient navigation bar
│   │   └── patient_sidebar.php        # Patient sidebar menu
│   │
│   └── 📁 errors/                     # Error Pages
│       ├── 403.php                    # Forbidden
│       ├── 404.php                    # Not Found
│       └── 500.php                    # Server Error
│
├── 📁 uploads/                        # User Uploads
│   ├── .htaccess                      # Security rules
│   └── [patient files]                # Patient documents
│
├── 📁 logs/                           # Application Logs
│   ├── error.log                      # Error logs
│   └── audit.log                      # Audit logs
│
├── 📄 index.php                       # Main Entry Point
│   └── Routes to role dashboards
│
├── 📄 login.php                       # Login Page
│   ├── Login form
│   └── Demo credentials
│
├── 📄 logout.php                      # Logout Handler
│   └── Session destruction
│
├── 📄 .htaccess                       # Apache Config
│   ├── Security headers
│   ├── URL rewriting
│   ├── Compression
│   ├── Caching
│   └── File protection
│
├── 📄 README.md                       # Main Documentation
│   ├── Features
│   ├── Installation
│   ├── Usage
│   └── API overview
│
├── 📄 INSTALLATION.md                 # Installation Guide
│   ├── Step-by-step setup
│   ├── Configuration
│   └── Troubleshooting
│
├── 📄 API_DOCUMENTATION.md            # API Documentation
│   ├── Endpoints
│   ├── Authentication
│   ├── Request/Response
│   └── Examples
│
├── 📄 SECURITY.md                     # Security Guide
│   ├── Security features
│   ├── Best practices
│   └── Compliance
│
└── 📄 DIRECTORY_STRUCTURE.md          # This File
    └── Complete structure overview
```

## File Naming Conventions

### PHP Files
- **Controllers/Pages**: `snake_case.php` (e.g., `dashboard.php`, `book_appointment.php`)
- **Classes**: `PascalCase.php` (e.g., `Auth.php`, `Patient.php`)
- **API**: `lowercase.php` (e.g., `patients.php`, `appointments.php`)

### Directories
- **lowercase** for all directories
- **Descriptive names** (e.g., `middleware`, `models`, `views`)

## Code Organization

### Classes (`/classes/`)
Core application logic and utilities:
- Authentication
- Authorization
- Audit logging
- Email handling
- File uploads

### Models (`/models/`)
Database interaction layer:
- One model per table
- CRUD operations
- Business logic
- Data validation

### Middleware (`/middleware/`)
Request/response interceptors:
- Authentication checks
- Authorization checks
- Role verification
- Permission validation

### Views (`/views/`)
Presentation layer:
- Reusable components
- Error pages
- Email templates
- Print layouts

### API (`/api/`)
RESTful endpoints:
- JSON responses
- HTTP methods (GET, POST, PUT, DELETE)
- Status codes
- Error handling

## Module Structure

Each role has its own module directory:

### Admin Module (`/admin/`)
Full system management:
- User management
- System configuration
- Reports and analytics
- Audit logs

### Doctor Module (`/doctor/`)
Clinical operations:
- Patient management
- Appointments
- Clinical notes
- Prescriptions

### Patient Module (`/patient/`)
Self-service portal:
- Appointments
- Medical records
- Bills and payments
- Communication

## Configuration Files

### `config/config.php`
Application-wide settings:
```php
- APP_NAME
- APP_VERSION
- APP_URL
- BASE_PATH
- SESSION_LIFETIME
- PASSWORD_MIN_LENGTH
- RECORDS_PER_PAGE
```

### `config/database.php`
Database connection:
```php
- DB_HOST
- DB_NAME
- DB_USER
- DB_PASS
- Database class (Singleton)
```

## Asset Organization

### CSS (`/assets/css/`)
- `style.css` - Main stylesheet
- Role-specific colors
- Responsive design
- Print styles

### JavaScript (`/assets/js/`)
- `main.js` - Common scripts
- jQuery plugins
- Form validation
- AJAX handlers

### Images (`/assets/images/`)
- Logos
- Icons
- Placeholders
- UI elements

## Database Structure

### Core Tables (16)
1. `users` - Authentication
2. `roles` - Role definitions
3. `permissions` - Permission list
4. `user_permissions` - Role-permission mapping
5. `patients` - Patient records
6. `doctors` - Doctor information
7. `appointments` - Scheduling
8. `clinical_notes` - Medical notes
9. `treatment_plans` - Treatment planning
10. `treatment_history` - Treatment records
11. `prescriptions` - Medications
12. `inventory` - Medical supplies
13. `inventory_transactions` - Stock movements
14. `bills` - Billing
15. `messages` - Communication
16. `audit_logs` - Activity tracking

### Views (3)
1. `v_users_with_roles` - User-role join
2. `v_doctor_stats` - Doctor statistics
3. `v_patient_summary` - Patient summary

## Security Layers

### File Protection
- `.htaccess` rules
- PHP execution disabled in uploads
- Directory browsing disabled
- Sensitive files hidden

### Access Control
- Session-based authentication
- Role-based authorization
- Permission-level checks
- Resource ownership validation

### Data Protection
- Prepared statements
- Input validation
- Output encoding
- HTTPS enforcement (production)

## Development vs Production

### Development
```
/dental_clinic_m/
├── Error display: ON
├── Logging: Verbose
├── HTTPS: Optional
└── Demo data: Included
```

### Production
```
/dental_clinic_m/
├── Error display: OFF
├── Logging: Errors only
├── HTTPS: Required
└── Demo data: Removed
```

## Recommended Permissions

### Linux/Unix
```bash
Directories: 755 (rwxr-xr-x)
PHP Files:   644 (rw-r--r--)
uploads/:    777 (rwxrwxrwx)
logs/:       777 (rwxrwxrwx)
config/:     750 (rwxr-x---)
```

### File Ownership
```bash
Owner: www-data (Apache user)
Group: www-data
```

## Extending the System

### Adding a New Module

1. Create module directory (e.g., `/billing/`)
2. Add to menu in sidebar includes
3. Create model class
4. Add API endpoint
5. Update permissions in database
6. Create views and controllers

### Adding a New Table

1. Add CREATE TABLE to `schema.sql`
2. Create model class in `/models/`
3. Add permissions to database
4. Create API endpoint
5. Add to admin interface
6. Update documentation

## Maintenance

### Daily
- Review error logs
- Check audit logs
- Monitor failed logins

### Weekly
- Database backup
- Clear old logs
- Update system

### Monthly
- Security audit
- Performance review
- User feedback review

---

**This structure is designed for scalability, security, and maintainability.**
