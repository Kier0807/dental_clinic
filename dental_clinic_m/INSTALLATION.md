# Installation Guide
## Dental Clinic Management System

This guide will walk you through the complete installation process of the Dental Clinic Management System.

## Prerequisites

Before you begin, ensure you have the following installed:

- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP**: Version 8.0 or higher
- **MySQL**: Version 8.0 or higher
- **Composer**: (Optional, for dependencies)

### Required PHP Extensions
- PDO
- PDO_MySQL
- mbstring
- json
- session

## Step-by-Step Installation

### Step 1: Download and Extract

1. Download the dental clinic management system files
2. Extract to your web server directory:
   ```bash
   # For Apache (Ubuntu/Debian)
   /var/www/html/dental_clinic_m
   
   # For XAMPP (Windows)
   C:\xampp\htdocs\dental_clinic_m
   
   # For MAMP (Mac)
   /Applications/MAMP/htdocs/dental_clinic_m
   ```

### Step 2: Create MySQL Database

1. Access MySQL command line or phpMyAdmin

**Using Command Line:**
```bash
mysql -u root -p
```

2. Create the database:
```sql
CREATE DATABASE dental_clinic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON dental_clinic.* TO 'root'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 3: Import Database Schema

Navigate to the project directory and import the schema:

```bash
cd dental_clinic_m
mysql -u root -p dental_clinic < database/schema.sql
```

**Or using phpMyAdmin:**
1. Select the `dental_clinic` database
2. Click on "Import" tab
3. Choose `database/schema.sql`
4. Click "Go"

### Step 4: Configure Database Connection

Edit the file `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'dental_clinic');
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', 'your_password'); // Your MySQL password
```

### Step 5: Configure Application Settings

Edit the file `config/config.php`:

```php
// Update the APP_URL to match your installation
define('APP_URL', 'http://localhost/dental_clinic_m');

// For production, disable error display:
error_reporting(0);
ini_set('display_errors', 0);
```

### Step 6: Set Directory Permissions

**Linux/Mac:**
```bash
cd dental_clinic_m
chmod 755 -R .
chmod 777 uploads/
chmod 777 logs/
```

**Windows:**
- Right-click on `uploads` and `logs` folders
- Properties → Security → Edit
- Give "Full Control" to your web server user

### Step 7: Apache Configuration (Optional)

If you want clean URLs, create `.htaccess` file:

```apache
RewriteEngine On
RewriteBase /dental_clinic_m/

# Redirect to HTTPS (production only)
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Remove .php extension
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME}.php -f
RewriteRule ^(.*)$ $1.php [L]
```

### Step 8: Test Installation

1. Open your web browser
2. Navigate to: `http://localhost/dental_clinic_m`
3. You should be redirected to the login page

### Step 9: Login with Default Credentials

Test with the default accounts:

**Admin:**
- Email: `admin@dentalclinic.com`
- Password: `password`

**Doctor:**
- Email: `doctor@dentalclinic.com`
- Password: `password`

**Patient:**
- Email: `patient@dentalclinic.com`
- Password: `password`

### Step 10: Change Default Passwords

⚠️ **CRITICAL SECURITY STEP:**

1. Login as admin
2. Go to User Management
3. Change all default passwords
4. Update admin email address

## Post-Installation Configuration

### 1. Email Configuration (Optional)

Edit `config/config.php` and add:

```php
// Email settings
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM', 'noreply@dentalclinic.com');
```

### 2. Backup Configuration

Set up automated backups:

**Linux Cron Job:**
```bash
# Edit crontab
crontab -e

# Add daily backup at 2 AM
0 2 * * * mysqldump -u root -pYOUR_PASSWORD dental_clinic > /backups/dental_$(date +\%Y\%m\%d).sql
```

**Windows Task Scheduler:**
```batch
@echo off
set timestamp=%date:~-4,4%%date:~-10,2%%date:~-7,2%
mysqldump -u root -pYOUR_PASSWORD dental_clinic > C:\backups\dental_%timestamp%.sql
```

### 3. SSL Certificate (Production)

For production servers, install SSL certificate:

```bash
# Using Let's Encrypt (free)
sudo apt-get install certbot python3-certbot-apache
sudo certbot --apache -d yourdomain.com
```

## Troubleshooting

### Issue: "Database connection failed"

**Solution:**
1. Verify MySQL is running:
   ```bash
   sudo systemctl status mysql
   ```
2. Check credentials in `config/database.php`
3. Test connection:
   ```bash
   mysql -u root -p dental_clinic
   ```

### Issue: "Class not found"

**Solution:**
1. Check file paths in autoloader
2. Verify file permissions
3. Clear any opcode cache:
   ```bash
   sudo systemctl restart apache2
   ```

### Issue: "Session errors"

**Solution:**
1. Verify PHP session directory is writable:
   ```bash
   ls -la /var/lib/php/sessions
   ```
2. Update `php.ini`:
   ```ini
   session.save_path = "/tmp"
   session.gc_maxlifetime = 3600
   ```

### Issue: "File upload not working"

**Solution:**
1. Check `uploads/` directory permissions (777)
2. Update `php.ini`:
   ```ini
   upload_max_filesize = 10M
   post_max_size = 10M
   ```
3. Restart web server

### Issue: "Blank page after login"

**Solution:**
1. Enable error reporting in `config/config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
2. Check error logs:
   ```bash
   tail -f logs/error.log
   tail -f /var/log/apache2/error.log
   ```

## Verification Checklist

After installation, verify:

- [ ] Database tables created (16 tables)
- [ ] Can login with all three roles
- [ ] Admin dashboard loads correctly
- [ ] Doctor dashboard loads correctly
- [ ] Patient dashboard loads correctly
- [ ] Can create new patient
- [ ] Can schedule appointment
- [ ] Audit logs are recording
- [ ] File uploads working
- [ ] All permissions are correct

## Security Hardening

### Production Environment

1. **Disable error display:**
   ```php
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

2. **Remove default accounts** or change passwords

3. **Enable HTTPS only**

4. **Set secure session cookies:**
   ```php
   ini_set('session.cookie_httponly', 1);
   ini_set('session.cookie_secure', 1);
   ini_set('session.use_only_cookies', 1);
   ```

5. **Configure firewall:**
   ```bash
   sudo ufw allow 80/tcp
   sudo ufw allow 443/tcp
   sudo ufw enable
   ```

6. **Regular updates:**
   ```bash
   sudo apt update && sudo apt upgrade
   ```

## Performance Optimization

### PHP Configuration

Edit `php.ini`:
```ini
memory_limit = 256M
max_execution_time = 300
upload_max_filesize = 10M
post_max_size = 10M
opcache.enable = 1
opcache.memory_consumption = 128
```

### MySQL Optimization

Edit `my.cnf`:
```ini
[mysqld]
innodb_buffer_pool_size = 256M
query_cache_size = 32M
max_connections = 100
```

### Apache Optimization

Enable compression and caching:
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>

<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

## Getting Help

If you encounter issues:

1. Check the [README.md](README.md) for common issues
2. Review error logs in `logs/` directory
3. Enable debug mode in `config/config.php`
4. Contact support with:
   - PHP version
   - MySQL version
   - Error messages
   - Steps to reproduce

## Next Steps

After successful installation:

1. Explore admin dashboard
2. Add real doctors and patients
3. Configure system settings
4. Set up automated backups
5. Review audit logs regularly
6. Train staff on system usage

---

**Installation complete! 🎉**

Your Dental Clinic Management System is now ready to use.
