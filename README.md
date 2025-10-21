# Dental Clinic Management System

A comprehensive PHP/MySQL-based dental clinic management system with role-based access control for administrators, doctors, and patients.

## Features

### 🔐 Role-Based Access Control
- **Admin**: Full system access, user management, reports, inventory, settings
- **Doctor**: Patient records, clinical notes, treatment plans, prescriptions, schedule management
- **Patient**: Personal information, appointments, treatment plans, bills, messaging

### 📋 Core Modules
- **Patient Management**: Complete patient records with medical history
- **Clinical Module**: Clinical records, treatment plans, prescriptions
- **Appointment System**: Scheduling, calendar view, status management
- **Inventory Management**: Stock tracking, low stock alerts, expiry management
- **Billing System**: Invoice generation, payment tracking, financial reports
- **User Management**: Role-based user administration
- **Reporting**: Comprehensive reports for different user roles
- **Messaging**: Internal communication system

### 🛡️ Security Features
- Password hashing with PHP's password_hash()
- Session management with role-based access
- CSRF protection
- SQL injection prevention with prepared statements
- Audit logging for all user actions
- Input validation and sanitization

## Technology Stack

- **Backend**: PHP 8+
- **Database**: MySQL 8
- **Frontend**: Bootstrap 5, jQuery, Chart.js
- **Architecture**: MVC pattern with custom routing
- **Security**: Role-based middleware, audit logging

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Web server (Apache/Nginx)
- Composer (optional, for future dependencies)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd dental-clinic-management-system
   ```

2. **Configure environment**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` file with your database credentials:
   ```
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=dental_clinic_db
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

3. **Create database and import schema**
   ```bash
   mysql -u your_username -p
   ```
   ```sql
   CREATE DATABASE dental_clinic_db;
   USE dental_clinic_db;
   SOURCE database/schema.sql;
   ```

4. **Configure web server**
   
   **Apache**: Ensure mod_rewrite is enabled and point document root to the project directory.
   
   **Nginx**: Configure with appropriate PHP-FPM settings.

5. **Set permissions**
   ```bash
   chmod -R 755 storage/
   chmod -R 755 public/assets/
   ```

6. **Access the application**
   Open your browser and navigate to your configured domain/localhost.

## Default Login Credentials

After importing the database schema, you can login with:

- **Admin**: 
  - Email: `admin@dentalclinic.com`
  - Password: `admin123`

Additional demo users can be created through the admin panel.

## Database Schema

### Core Tables
- `users` - User authentication and basic information
- `roles` - System roles (admin, doctor, patient)
- `permissions` - Granular permissions
- `role_permissions` - Role-permission mapping
- `user_permissions` - User-specific permission overrides

### Business Logic Tables
- `patients` - Patient-specific information
- `doctors` - Doctor profiles and specializations
- `appointments` - Appointment scheduling and management
- `clinical_records` - Medical records and clinical notes
- `treatment_plans` - Treatment planning and tracking
- `prescriptions` - Medication prescriptions
- `inventory_items` - Medical supplies and equipment
- `bills` - Billing and invoicing
- `payments` - Payment tracking
- `messages` - Internal messaging system
- `audit_logs` - System audit trail

## API Endpoints

### Authentication
- `POST /login` - User login
- `GET /logout` - User logout

### Dashboard
- `GET /admin/dashboard` - Admin dashboard
- `GET /doctor/dashboard` - Doctor dashboard  
- `GET /patient/dashboard` - Patient dashboard
- `GET /api/dashboard/data` - Dashboard data (AJAX)

### Role-Based Routes
All routes are protected by role-based middleware ensuring users can only access authorized resources.

## Security Considerations

1. **Input Validation**: All user inputs are validated and sanitized
2. **SQL Injection Prevention**: Using prepared statements throughout
3. **XSS Protection**: Output escaping with htmlspecialchars()
4. **CSRF Protection**: Token-based CSRF protection
5. **Session Security**: Secure session configuration
6. **Password Security**: Strong password hashing
7. **Audit Trail**: Complete audit logging of user actions
8. **Role-Based Access**: Granular permission system

## File Structure

```
dental-clinic-management-system/
├── config/                 # Configuration files
│   ├── app.php
│   └── database.php
├── database/              # Database schema and migrations
│   └── schema.sql
├── public/                # Public web files
│   ├── index.php         # Application entry point
│   └── assets/           # CSS, JS, images
├── src/                   # Application source code
│   ├── Controllers/      # MVC Controllers
│   ├── Core/            # Core framework classes
│   └── Models/          # Data models
├── views/                # View templates
│   ├── admin/           # Admin views
│   ├── doctor/          # Doctor views
│   ├── patient/         # Patient views
│   ├── auth/            # Authentication views
│   ├── layouts/         # Layout templates
│   └── errors/          # Error pages
├── storage/              # Storage directory
│   └── sessions/        # Session files
├── .env.example         # Environment template
├── .htaccess           # Apache configuration
└── README.md           # This file
```

## Development

### Adding New Features
1. Create appropriate model in `src/Models/`
2. Add controller in `src/Controllers/`
3. Create views in `views/`
4. Add routes in `public/index.php`
5. Update database schema if needed

### Role-Based Development
When adding new features, always consider:
- Which roles should have access?
- What permissions are required?
- How to filter data based on user role?
- Audit logging requirements

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support and questions:
- Create an issue in the repository
- Check the documentation
- Review the code comments for implementation details

## Roadmap

Future enhancements may include:
- RESTful API for mobile app integration
- Advanced reporting and analytics
- Integration with external systems
- Multi-clinic support
- Telemedicine features
- Advanced inventory management
- Patient portal enhancements