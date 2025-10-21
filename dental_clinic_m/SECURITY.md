# Security Guidelines
## Dental Clinic Management System

This document outlines the security features and best practices for the Dental Clinic Management System.

## Security Features Implemented

### 1. Authentication & Authorization

#### Secure Password Storage
- Passwords are hashed using `password_hash()` with bcrypt algorithm
- Never stored in plain text
- Password verification using `password_verify()`

#### Session Management
- Secure session configuration
- Session timeout after 1 hour of inactivity
- Session regeneration on login
- Proper session destruction on logout

#### Account Protection
- Maximum 5 failed login attempts
- 15-minute lockout after failed attempts
- IP address tracking
- User agent logging

### 2. Role-Based Access Control (RBAC)

#### Three-Tier Role System
1. **Admin** - Full system access
2. **Doctor** - Clinical operations
3. **Patient** - Personal portal

#### Permission-Level Authorization
- Granular permissions for each module
- Permission checks at middleware level
- API endpoint protection
- Resource-level access control

### 3. Input Validation & Sanitization

#### SQL Injection Prevention
- PDO prepared statements for all queries
- Named parameters binding
- No raw SQL from user input

#### XSS Prevention
- `htmlspecialchars()` for output
- Content-Type headers set correctly
- Input sanitization

#### CSRF Protection
**TODO: Implement CSRF tokens**
```php
// Generate token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Validate token
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die('CSRF token validation failed');
}
```

### 4. Audit Logging

#### What's Logged
- User login/logout
- CRUD operations
- Permission changes
- Failed login attempts
- Suspicious activities

#### Logged Information
- User ID
- Action performed
- Table/resource affected
- Old and new values (JSON)
- IP address
- User agent
- Timestamp

### 5. File Upload Security

#### Restrictions
- Maximum file size: 5MB
- Allowed extensions: jpg, jpeg, png, pdf, doc, docx
- Files stored outside web root (recommended)
- PHP execution disabled in uploads directory

#### Validation
```php
$allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
$extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

if (!in_array($extension, $allowed)) {
    die('Invalid file type');
}

if ($_FILES['file']['size'] > MAX_FILE_SIZE) {
    die('File too large');
}
```

### 6. Database Security

#### Connection Security
- PDO with exception mode
- Connection timeout settings
- Credentials in separate config file
- No hardcoded credentials in code

#### Query Security
- Prepared statements always
- Type-safe parameter binding
- No dynamic SQL construction

#### Triggers
- Audit triggers for sensitive tables
- Automatic logging of changes

### 7. Error Handling

#### Production Settings
```php
// Disable error display
error_reporting(0);
ini_set('display_errors', 0);

// Log errors instead
ini_set('log_errors', 1);
ini_set('error_log', BASE_PATH . '/logs/error.log');
```

#### Custom Error Pages
- 403 Forbidden
- 404 Not Found
- 500 Internal Server Error

### 8. HTTPS/SSL

#### Production Requirements
- SSL certificate required
- Force HTTPS redirection
- Secure cookie flag
- HSTS header

```apache
# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# HSTS
Header set Strict-Transport-Security "max-age=31536000; includeSubDomains"
```

## Security Checklist

### Installation Security

- [ ] Change all default passwords
- [ ] Update admin email address
- [ ] Remove or disable default accounts
- [ ] Set proper file permissions (755 for files, 777 for uploads/logs)
- [ ] Update `config/database.php` with strong password
- [ ] Enable HTTPS
- [ ] Configure firewall rules

### Production Security

- [ ] Disable error display
- [ ] Enable error logging
- [ ] Implement CSRF protection
- [ ] Set up automated backups
- [ ] Configure SSL certificate
- [ ] Enable security headers
- [ ] Review audit logs regularly
- [ ] Update dependencies regularly
- [ ] Implement rate limiting
- [ ] Set up intrusion detection

### Code Security

- [ ] Never use `eval()`
- [ ] Always validate input
- [ ] Always sanitize output
- [ ] Use prepared statements
- [ ] Implement proper authorization
- [ ] Log security events
- [ ] Handle errors gracefully
- [ ] Keep dependencies updated

## Common Vulnerabilities & Mitigations

### 1. SQL Injection

**Risk:** Malicious SQL code execution

**Mitigation:**
- ✅ PDO prepared statements
- ✅ Named parameters
- ✅ No dynamic SQL

### 2. Cross-Site Scripting (XSS)

**Risk:** Malicious JavaScript execution

**Mitigation:**
- ✅ `htmlspecialchars()` for output
- ✅ Content-Type headers
- ⚠️ Content Security Policy (CSP) - Recommended

### 3. Cross-Site Request Forgery (CSRF)

**Risk:** Unauthorized actions on behalf of authenticated users

**Mitigation:**
- ⚠️ CSRF tokens - **TODO: Implement**
- ✅ SameSite cookie attribute
- ✅ Referer validation

### 4. Session Hijacking

**Risk:** Unauthorized session access

**Mitigation:**
- ✅ Secure session configuration
- ✅ Session regeneration on login
- ✅ HTTPS only cookies (production)
- ✅ HttpOnly flag

### 5. Brute Force Attacks

**Risk:** Password guessing

**Mitigation:**
- ✅ Login attempt limiting
- ✅ Account lockout
- ⚠️ CAPTCHA - Recommended
- ⚠️ Two-factor authentication - Future enhancement

### 6. File Upload Vulnerabilities

**Risk:** Malicious file execution

**Mitigation:**
- ✅ File type validation
- ✅ File size limits
- ✅ PHP execution disabled in uploads
- ✅ Files stored with random names

### 7. Information Disclosure

**Risk:** Sensitive data exposure

**Mitigation:**
- ✅ Error messages don't reveal system info
- ✅ Directory browsing disabled
- ✅ Sensitive files protected
- ✅ Version info hidden

## Security Best Practices

### For Administrators

1. **Password Policy**
   - Minimum 8 characters
   - Mix of upper/lower case, numbers, symbols
   - Change every 90 days
   - No password reuse

2. **Access Control**
   - Principle of least privilege
   - Regular permission audits
   - Remove inactive users
   - Monitor admin activities

3. **Monitoring**
   - Review audit logs daily
   - Monitor failed login attempts
   - Check for unusual activities
   - Set up alerts for suspicious behavior

4. **Backups**
   - Daily automated backups
   - Store backups off-site
   - Test backup restoration
   - Encrypt backup files

### For Developers

1. **Code Security**
   ```php
   // ✅ Good
   $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
   $stmt->execute(['id' => $id]);
   
   // ❌ Bad
   $query = "SELECT * FROM users WHERE id = " . $_GET['id'];
   $result = $db->query($query);
   ```

2. **Input Validation**
   ```php
   // Always validate
   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
       throw new Exception('Invalid email');
   }
   
   // Type check
   $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
   if ($id === false) {
       throw new Exception('Invalid ID');
   }
   ```

3. **Output Encoding**
   ```php
   // Always encode
   echo htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');
   
   // For JSON
   echo json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
   ```

### For Users

1. **Password Security**
   - Use strong, unique passwords
   - Don't share credentials
   - Change password if suspected compromise
   - Don't write down passwords

2. **Session Security**
   - Log out when finished
   - Don't use public computers
   - Clear browser cache
   - Don't save passwords in browser

3. **Reporting**
   - Report suspicious activities
   - Report system errors
   - Report unauthorized access
   - Report lost devices

## Security Incident Response

### If Security Breach Detected

1. **Immediate Actions**
   - Isolate affected systems
   - Change all passwords
   - Review audit logs
   - Disable compromised accounts

2. **Investigation**
   - Determine scope of breach
   - Identify affected data
   - Document timeline
   - Preserve evidence

3. **Remediation**
   - Patch vulnerabilities
   - Restore from backup if needed
   - Implement additional controls
   - Update security policies

4. **Notification**
   - Notify affected users
   - Report to authorities if required
   - Document lessons learned
   - Update security procedures

## Compliance Considerations

### HIPAA Compliance (Healthcare Data)

If storing protected health information (PHI):

- [ ] Encryption at rest and in transit
- [ ] Access control and audit trails
- [ ] Business associate agreements
- [ ] Regular security assessments
- [ ] Incident response plan
- [ ] Staff training

### GDPR Compliance (EU Data)

If processing EU citizen data:

- [ ] Lawful basis for processing
- [ ] Data minimization
- [ ] Right to be forgotten
- [ ] Data portability
- [ ] Breach notification
- [ ] Privacy by design

## Security Resources

### Tools
- [OWASP ZAP](https://www.zaproxy.org/) - Security testing
- [phpstan](https://phpstan.org/) - Static analysis
- [psalm](https://psalm.dev/) - Security analysis

### References
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security Guide](https://www.php.net/manual/en/security.php)
- [MySQL Security](https://dev.mysql.com/doc/refman/8.0/en/security.html)

## Regular Security Tasks

### Daily
- Review audit logs
- Monitor failed logins
- Check system errors

### Weekly
- Review user permissions
- Check for updates
- Backup verification

### Monthly
- Security audit
- Password policy review
- Access control review
- Update dependencies

### Quarterly
- Penetration testing
- Security training
- Policy updates
- Disaster recovery drill

---

**Security is an ongoing process. Stay vigilant!** 🔒
