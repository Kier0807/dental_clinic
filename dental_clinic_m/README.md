# Dental Clinic Management System

A comprehensive PHP/MySQL dental clinic management system with role-based access control (RBAC) for three user types: Admin, Doctor, and Patient.

## 🚀 Features

### Role-Based Access Control
- **Admin**: Full system access, user management, reports, inventory, settings
- **Doctor**: Patient records, clinical notes, treatment plans, prescriptions, own schedule
- **Patient**: Personal info, appointments, treatment plans, bills, messaging

### Core Modules
1. **Patient Management** - All roles with different access levels
2. **Clinical Module** - Doctors + limited admin access
3. **Inventory Management** - Admin + limited doctor view
4. **Reporting** - Admin + doctor performance reports
5. **User Management** - Admin only
6. **Appointment System** - Scheduling with conflict detection
7. **Billing System** - Invoice generation and payment tracking
8. **Audit Logging** - Complete activity tracking for security

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- PDO extension enabled
- mod_rewrite enabled (for clean URLs)

## 🛠️ Installation

### 1. Clone or Extract Files
```bash
# Place all files in your web server directory
cd /var/www/html/dental_clinic_m
```

### 2. Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE dental_clinic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Import schema
mysql -u root -p dental_clinic < database/schema.sql
```

### 3. Configure Database Connection
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'dental_clinic');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
```

### 4. Set Permissions
```bash
chmod 755 -R /var/www/html/dental_clinic_m
chmod 777 -R /var/www/html/dental_clinic_m/uploads
chmod 777 -R /var/www/html/dental_clinic_m/logs
```

### 5. Access the Application
Navigate to: `http://localhost/dental_clinic_m`

## 🔐 Default Credentials

### Admin Account
- Email: `admin@dentalclinic.com`
- Password: `password`
- Access: Full system control

### Doctor Account
- Email: `doctor@dentalclinic.com`
- Password: `password`
- Access: Clinical operations

### Patient Account
- Email: `patient@dentalclinic.com`
- Password: `password`
- Access: Personal portal

**⚠️ IMPORTANT: Change these passwords immediately after installation!**

## 📁 Directory Structure

```
dental_clinic_m/
├── admin/                  # Admin dashboard and pages
│   └── dashboard.php
├── doctor/                 # Doctor portal
│   └── dashboard.php
├── patient/                # Patient portal
│   └── dashboard.php
├── api/                    # RESTful API endpoints
│   ├── auth.php           # Authentication API
│   ├── patients.php       # Patient management API
│   ├── appointments.php   # Appointment API
│   └── permissions.php    # Permission checking API
├── assets/
│   └── css/
│       └── style.css      # Custom styles
├── classes/               # Core classes
│   ├── Auth.php          # Authentication
│   └── AuditLog.php      # Audit logging
├── config/                # Configuration files
│   ├── config.php        # App configuration
│   └── database.php      # Database connection
├── database/              # Database files
│   └── schema.sql        # Complete database schema
├── middleware/            # Middleware classes
│   └── RoleMiddleware.php # RBAC middleware
├── models/                # Data models
│   ├── Patient.php
│   └── Appointment.php
├── views/                 # View templates
│   ├── includes/         # Shared includes
│   │   ├── admin_navbar.php
│   │   ├── admin_sidebar.php
│   │   ├── doctor_navbar.php
│   │   ├── doctor_sidebar.php
│   │   ├── patient_navbar.php
│   │   └── patient_sidebar.php
│   └── errors/           # Error pages
│       └── 403.php
├── uploads/              # File uploads (created automatically)
├── logs/                 # Application logs (created automatically)
├── index.php             # Main entry point
├── login.php             # Login page
├── logout.php            # Logout handler
└── README.md             # This file
```

## 🗄️ Database Schema

### Core Tables
- **users** - Central authentication table
- **roles** - Role definitions (admin, doctor, patient)
- **permissions** - Granular permissions
- **user_permissions** - Role-permission mapping
- **patients** - Patient records
- **doctors** - Doctor information
- **appointments** - Appointment scheduling
- **clinical_notes** - Medical notes
- **treatment_plans** - Treatment planning
- **prescriptions** - Medication prescriptions
- **inventory** - Medical supplies
- **bills** - Billing and payments
- **audit_logs** - Security and activity tracking

### Views
- **v_users_with_roles** - Users with role information
- **v_doctor_stats** - Doctor statistics
- **v_patient_summary** - Patient summary data

## 🔒 Security Features

### Authentication & Authorization
- Secure password hashing (bcrypt)
- Session-based authentication
- Role-based access control (RBAC)
- Permission-level authorization
- Account lockout after failed attempts

### Audit Logging
- All CRUD operations tracked
- IP address logging
- User agent tracking
- Old/new value comparison
- Timestamp for all actions

### Data Protection
- SQL injection prevention (PDO prepared statements)
- XSS protection
- CSRF protection (implement tokens)
- Input validation and sanitization
- Secure file upload handling

## 📡 API Endpoints

### Authentication
```
POST /api/auth.php?action=login
POST /api/auth.php?action=register
POST /api/auth.php?action=logout
GET  /api/auth.php?action=check
```

### Patients
```
GET    /api/patients.php           # List patients
GET    /api/patients.php?id={id}   # Get specific patient
POST   /api/patients.php           # Create patient
PUT    /api/patients.php?id={id}   # Update patient
DELETE /api/patients.php?id={id}   # Delete patient
```

### Appointments
```
GET    /api/appointments.php           # List appointments
GET    /api/appointments.php?id={id}   # Get specific appointment
POST   /api/appointments.php           # Create appointment
PUT    /api/appointments.php?id={id}   # Update appointment
DELETE /api/appointments.php?id={id}   # Cancel appointment
```

### Permissions
```
GET  /api/permissions.php            # Get user permissions
POST /api/permissions.php            # Check specific permission
```

### API Response Format
```json
{
    "success": true,
    "data": { ... },
    "message": "Operation successful"
}
```

## 🎨 Tech Stack

- **Backend**: PHP 8+
- **Database**: MySQL 8+
- **Frontend**: Bootstrap 5.3
- **Icons**: Font Awesome 6.4
- **JavaScript**: jQuery 3.7

## 📊 Role Permissions Matrix

| Permission | Admin | Doctor | Patient |
|------------|-------|--------|---------|
| User Management | ✅ | ❌ | ❌ |
| Patient Records (All) | ✅ | ✅ | ❌ |
| Patient Records (Own) | ✅ | ✅ | ✅ |
| Appointments (All) | ✅ | ✅* | ❌ |
| Appointments (Own) | ✅ | ✅ | ✅ |
| Clinical Notes | ✅ | ✅ | ❌ |
| Treatment Plans | ✅ | ✅ | ✅* |
| Prescriptions | ✅ | ✅ | ✅* |
| Inventory (Full) | ✅ | ❌ | ❌ |
| Inventory (View) | ✅ | ✅ | ❌ |
| Billing | ✅ | ✅** | ✅* |
| Reports (All) | ✅ | ❌ | ❌ |
| Reports (Own) | ✅ | ✅ | ❌ |
| System Settings | ✅ | ❌ | ❌ |
| Audit Logs | ✅ | ❌ | ❌ |

*View only | **Create and view | ✅ Full access

## 🔄 Workflow Examples

### Patient Registration & Appointment
1. Admin/Doctor creates patient record
2. Patient account is linked (optional)
3. Patient/Admin books appointment
4. System checks for conflicts
5. Appointment confirmation
6. Doctor completes appointment
7. Clinical notes added
8. Bill generated
9. Audit log updated

### Treatment Flow
1. Doctor examines patient
2. Creates clinical notes
3. Develops treatment plan
4. Patient views treatment plan
5. Doctor performs treatments
6. Updates treatment history
7. Prescriptions issued
8. Bills generated
9. Patient pays bills

## 🛡️ Best Practices

### For Administrators
- Change default passwords immediately
- Regularly review audit logs
- Monitor failed login attempts
- Keep user permissions updated
- Regular database backups
- Update system regularly

### For Developers
- Never commit sensitive data
- Use prepared statements always
- Validate all user input
- Implement CSRF protection
- Keep dependencies updated
- Follow coding standards
- Document all changes

### For Users
- Use strong passwords
- Don't share credentials
- Log out after use
- Report suspicious activity
- Keep contact info updated

## 🐛 Troubleshooting

### Database Connection Error
```
Solution: Check config/database.php credentials
Verify MySQL service is running
```

### Permission Denied
```
Solution: Check user role and permissions
Review audit logs for issues
Contact administrator
```

### File Upload Issues
```
Solution: Verify uploads/ directory exists
Check directory permissions (777)
Verify PHP upload_max_filesize
```

### Session Issues
```
Solution: Check PHP session configuration
Verify session.save_path is writable
Clear browser cookies
```

## 📝 License

This project is developed for educational and commercial use. Please review the license file for details.

## 👥 Support

For support, please contact:
- Email: support@dentalclinic.com
- Documentation: /docs
- Issue Tracker: GitHub Issues

## 🔄 Version History

### Version 1.0.0 (Current)
- Initial release
- Complete RBAC implementation
- Core modules (Patient, Appointment, Clinical, Inventory)
- API endpoints
- Audit logging
- Role-specific dashboards

## 🚀 Future Enhancements

- [ ] Email notifications
- [ ] SMS reminders
- [ ] Online payment integration
- [ ] Telehealth features
- [ ] Mobile application
- [ ] Advanced analytics
- [ ] Multi-language support
- [ ] Document management
- [ ] Insurance claim processing
- [ ] Appointment calendar sync

## 📚 Additional Resources

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Bootstrap Documentation](https://getbootstrap.com/docs/)
- [Security Best Practices](https://owasp.org/)

---

**Built with ❤️ for better dental care management**
