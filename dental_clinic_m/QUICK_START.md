# Quick Start Guide
## Dental Clinic Management System

Get up and running in 5 minutes!

## 🚀 Installation (3 Steps)

### Step 1: Database Setup
```bash
mysql -u root -p
CREATE DATABASE dental_clinic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

mysql -u root -p dental_clinic < database/schema.sql
```

### Step 2: Configure Database
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'dental_clinic');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');  // ← Change this
```

### Step 3: Set Permissions
```bash
chmod 755 -R dental_clinic_m/
chmod 777 dental_clinic_m/uploads/
chmod 777 dental_clinic_m/logs/
```

## 🎯 Access the System

Open browser and go to:
```
http://localhost/dental_clinic_m
```

## 🔑 Login Credentials

### Admin Access
```
Email: admin@dentalclinic.com
Password: password
```
**Can do:** Everything! User management, reports, settings, full access.

### Doctor Access
```
Email: doctor@dentalclinic.com
Password: password
```
**Can do:** Manage patients, appointments, clinical notes, prescriptions.

### Patient Access
```
Email: patient@dentalclinic.com
Password: password
```
**Can do:** Book appointments, view records, see bills.

⚠️ **Change these passwords immediately after first login!**

## 📱 What's Available

### Admin Dashboard
- View all statistics
- Manage users, doctors, patients
- Control inventory
- Generate reports
- View audit logs

### Doctor Portal
- Today's appointment schedule
- Patient records
- Write clinical notes
- Create prescriptions
- Manage treatment plans

### Patient Portal
- Book new appointments
- View medical records
- See upcoming appointments
- Check bills and payments
- View prescriptions

## 🔧 Common Tasks

### Add a New Patient (Admin/Doctor)
1. Login as Admin or Doctor
2. Click "Patients" in sidebar
3. Click "Add Patient" button
4. Fill in patient details
5. Save

### Schedule an Appointment
1. Login (any role)
2. Navigate to Appointments
3. Click "New Appointment"
4. Select patient, doctor, date, time
5. Submit

### View Reports (Admin)
1. Login as Admin
2. Click "Reports" in sidebar
3. Select report type
4. Choose date range
5. Generate

## 🔐 Security First!

### After Installation:
1. ✅ Change all default passwords
2. ✅ Update admin email
3. ✅ Review user permissions
4. ✅ Set up backups
5. ✅ Enable HTTPS (production)

## 📊 API Usage

### Login via API
```bash
curl -X POST http://localhost/dental_clinic_m/api/auth.php?action=login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@dentalclinic.com","password":"password"}' \
  -c cookies.txt
```

### Get Patients
```bash
curl -X GET http://localhost/dental_clinic_m/api/patients.php \
  -b cookies.txt
```

### Create Appointment
```bash
curl -X POST http://localhost/dental_clinic_m/api/appointments.php \
  -H "Content-Type: application/json" \
  -b cookies.txt \
  -d '{
    "patient_id": 1,
    "doctor_id": 1,
    "appointment_date": "2024-10-25",
    "appointment_time": "14:00:00",
    "reason": "Checkup"
  }'
```

## 🆘 Troubleshooting

### Can't Login?
- Check database connection in `config/database.php`
- Verify database was imported correctly
- Clear browser cookies

### Database Error?
- Ensure MySQL is running: `sudo systemctl status mysql`
- Check credentials in config
- Import schema: `mysql dental_clinic < database/schema.sql`

### Permission Denied?
- Check file permissions: `chmod 777 uploads/ logs/`
- Verify user role and permissions
- Review audit logs

### Blank Page?
- Enable errors in `config/config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```
- Check Apache error log: `tail -f /var/log/apache2/error.log`

## 📚 Next Steps

1. **Explore the Dashboards**
   - Login with different roles
   - Familiarize yourself with each interface

2. **Read Full Documentation**
   - `README.md` - Complete overview
   - `INSTALLATION.md` - Detailed setup
   - `API_DOCUMENTATION.md` - API reference
   - `SECURITY.md` - Security guidelines

3. **Configure for Production**
   - Change passwords
   - Enable HTTPS
   - Disable error display
   - Set up backups
   - Configure email

4. **Customize**
   - Update logo and branding
   - Adjust settings
   - Add custom fields
   - Configure permissions

## 💡 Pro Tips

### For Admins
- Review audit logs daily
- Regular database backups
- Monitor failed login attempts
- Keep user permissions updated

### For Doctors
- Complete clinical notes promptly
- Update treatment plans regularly
- Review today's schedule each morning
- Keep patient information current

### For Patients
- Keep contact information updated
- Book appointments in advance
- Review treatment plans
- Check bills regularly

## 🎯 Key Features at a Glance

| Feature | Admin | Doctor | Patient |
|---------|-------|--------|---------|
| Dashboard | ✅ | ✅ | ✅ |
| Patient Records | ✅ Full | ✅ Read/Edit | ✅ Own Only |
| Appointments | ✅ All | ✅ Own Schedule | ✅ Book/View |
| Clinical Notes | ✅ View All | ✅ Create/Edit | ❌ |
| Prescriptions | ✅ All | ✅ Create/View | ✅ View Own |
| Inventory | ✅ Manage | ✅ View | ❌ |
| Billing | ✅ Full | ✅ Create/View | ✅ View Own |
| Reports | ✅ All Reports | ✅ Own Stats | ❌ |
| User Management | ✅ | ❌ | ❌ |
| Settings | ✅ | ❌ | ❌ |

## 📞 Getting Help

### Documentation
- Main README: `README.md`
- Installation: `INSTALLATION.md`
- API Docs: `API_DOCUMENTATION.md`
- Security: `SECURITY.md`
- This Guide: `QUICK_START.md`

### Logs
- Error Log: `logs/error.log`
- Apache Log: `/var/log/apache2/error.log`
- MySQL Log: `/var/log/mysql/error.log`

### Support
- Check documentation first
- Review error logs
- Verify configuration
- Test with demo accounts

## ✅ Pre-Launch Checklist

Before going live:

- [ ] Import database schema
- [ ] Configure database connection
- [ ] Change all default passwords
- [ ] Update admin email
- [ ] Set file permissions
- [ ] Test all user roles
- [ ] Enable HTTPS
- [ ] Disable error display
- [ ] Set up automated backups
- [ ] Configure email settings
- [ ] Test appointment booking
- [ ] Test billing system
- [ ] Review security settings
- [ ] Train staff
- [ ] Create user accounts

## 🎉 You're Ready!

The system is now ready to use. Start by:

1. **Login as Admin**
2. **Add real doctors**
3. **Add real patients**
4. **Start scheduling appointments**

---

**Need more details? Check the full documentation in README.md**

*Happy Managing! 🦷✨*
