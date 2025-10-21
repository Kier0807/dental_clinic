# Installation Guide - Dental Clinic Management System

## Quick Start

### 1. System Requirements
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Web server (Apache/Nginx)
- Extensions: PDO, PDO_MySQL, JSON

### 2. Download and Setup
```bash
# Clone or download the project
git clone <repository-url>
cd dental-clinic-management-system

# Set up environment
cp .env.example .env
```

### 3. Configure Environment
Edit `.env` file with your database credentials:
```env
APP_NAME="Dental Clinic Management System"
APP_URL=http://localhost
APP_DEBUG=true

DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=dental_clinic_db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Database Setup
```sql
-- Create database
CREATE DATABASE dental_clinic_db;

-- Import schema
mysql -u your_username -p dental_clinic_db < database/schema.sql

-- Optional: Import demo data
mysql -u your_username -p dental_clinic_db < database/demo_data.sql
```

### 5. Set Permissions
```bash
chmod -R 755 storage/
chmod -R 755 public/assets/
```

### 6. Web Server Configuration

#### Apache
Ensure `.htaccess` is working and `mod_rewrite` is enabled.

#### Nginx
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/dental-clinic-management-system/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 7. Run Setup Check
```bash
# Via web browser
http://your-domain.com/setup.php

# Or via command line
php setup.php
```

### 8. Access the System
- URL: `http://your-domain.com`
- Default Admin: `admin@dentalclinic.com` / `admin123`

## Default User Accounts

After importing the schema, you can login with:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@dentalclinic.com | admin123 |

## Post-Installation

1. **Change Default Passwords**: Immediately change all default passwords
2. **Configure System Settings**: Update clinic information in admin panel
3. **Create Users**: Add doctors and staff members
4. **Test Functionality**: Create test appointments and records
5. **Backup Setup**: Configure regular database backups

## Troubleshooting

### Common Issues

#### Database Connection Error
- Check database credentials in `.env`
- Ensure MySQL service is running
- Verify database exists and user has permissions

#### Permission Errors
```bash
# Fix file permissions
chmod -R 755 storage/
chmod -R 755 public/assets/
chown -R www-data:www-data storage/
```

#### 404 Errors
- Check web server configuration
- Ensure `.htaccess` is working (Apache)
- Verify document root points to `public/` directory

#### Session Issues
- Check `storage/sessions/` directory exists and is writable
- Verify session configuration in `config/app.php`

### Debug Mode
Enable debug mode in `.env`:
```env
APP_DEBUG=true
```

### Log Files
Check PHP error logs and web server logs for detailed error information.

## Security Considerations

### Production Deployment
1. Set `APP_DEBUG=false` in production
2. Use HTTPS for all connections
3. Configure proper file permissions
4. Regular security updates
5. Strong passwords for all accounts
6. Regular database backups
7. Monitor audit logs

### Recommended Server Configuration
```apache
# .htaccess security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
```

## Support

For installation issues:
1. Check this guide thoroughly
2. Run `setup.php` for system diagnostics
3. Check server error logs
4. Verify all requirements are met
5. Review file permissions

## Advanced Configuration

### Custom Domain
Update `APP_URL` in `.env` to match your domain.

### Email Configuration
Configure SMTP settings in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### Timezone
Set your timezone in `.env`:
```env
TIMEZONE=America/New_York
```

### Performance Optimization
- Enable PHP OPcache
- Use a reverse proxy (Nginx)
- Configure database query caching
- Optimize images and assets
- Use CDN for static assets

That's it! Your Dental Clinic Management System should now be up and running.