# PLMUN Lost and Found Platform
## Complete Installation Guide

### System Requirements

**Minimum Requirements:**
- **Operating System**: Windows 10/11, macOS, or Linux
- **RAM**: 2GB minimum, 4GB recommended
- **Storage**: 500MB free space
- **Browser**: Chrome 90+, Firefox 88+, Edge 90+, Safari 14+
- **Internet Connection**: For downloading dependencies

**Software Requirements:**
- XAMPP 8.0+ (includes Apache, MySQL, PHP)
- Web browser
- Text editor (optional for customization)

---

## Part 1: XAMPP Installation

### Step 1: Download XAMPP
1. Visit https://www.apachefriends.org/
2. Download XAMPP for Windows (8.0 or higher)
3. Save the installer (approximately 150MB)

### Step 2: Install XAMPP
1. Run the downloaded installer as Administrator
2. If prompted by Windows Defender, allow the installation
3. Select components to install:
   - ✅ Apache
   - ✅ MySQL
   - ✅ PHP
   - ✅ phpMyAdmin
   - ⬜ Others (optional)
4. Choose installation directory: `C:\xampp`
5. Uncheck "Learn more about Bitnami" (optional)
6. Click "Next" and wait for installation (5-10 minutes)
7. Click "Finish"

### Step 3: Start XAMPP Services
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Both should show green "Running" status
5. Note: If ports 80 or 443 are in use, stop conflicting services

**Port Conflict Solutions:**
- **Port 80**: Stop IIS, Skype, or other web servers
- **Port 3306**: Stop other MySQL instances
- **Alternative**: Configure Apache to use different port (8080)

---

## Part 2: Database Setup

### Step 1: Access phpMyAdmin
1. Open browser
2. Go to: `http://localhost/phpmyadmin`
3. You should see the phpMyAdmin interface

### Step 2: Create Database
1. Click "New" in the left sidebar
2. Enter database name: `plmun_lostfound`
3. Select collation: `utf8mb4_general_ci`
4. Click "Create"

### Step 3: Import Schema
1. Click on the `plmun_lostfound` database in the left sidebar
2. Click the "Import" tab at the top
3. Click "Choose File"
4. Navigate to: `C:\xampp\htdocs\LaF\database\schema.sql`
5. Scroll down and click "Go"
6. Wait for success message: "Import has been successfully finished"
7. You should see 8 tables created

**Verify Tables:**
- users
- lost_items
- found_items
- matches
- locations
- notifications
- audit_logs
- chatbot_faqs

---

## Part 3: Project Setup

### Step 1: Verify Project Location
The project should already be in: `C:\xampp\htdocs\LaF\`

If not, ensure all project files are in this directory.

### Step 2: Run Setup Script
Open PowerShell and run:
```powershell
cd C:\xampp\htdocs\LaF
Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass
.\setup.ps1
```

This script will:
- Create upload directories
- Set folder permissions
- Verify XAMPP services
- Display next steps

### Step 3: Manual Setup (if script fails)
Create required directories:
```powershell
mkdir C:\xampp\htdocs\LaF\uploads\lost
mkdir C:\xampp\htdocs\LaF\uploads\found
mkdir C:\xampp\htdocs\LaF\assets\images
```

Set permissions:
```powershell
icacls "C:\xampp\htdocs\LaF\uploads" /grant Everyone:F /T
```

### Step 4: Verify Installation
Open browser and visit: `http://localhost/LaF/`

You should see the homepage with:
- PLMUN Lost and Found title
- Navigation menu
- Login/Register buttons
- Feature descriptions

---

## Part 4: Configuration

### Step 1: Database Configuration (if needed)
Edit `C:\xampp\htdocs\LaF\config\database.php`:
```php
private $host = "localhost";      // Usually localhost
private $db_name = "plmun_lostfound";  // Database name
private $username = "root";       // Default XAMPP user
private $password = "";           // Default XAMPP password (empty)
```

### Step 2: Site Configuration
Edit `C:\xampp\htdocs\LaF\config\config.php`:
```php
// Update site URL if needed
define('SITE_URL', 'http://localhost/LaF/');

// Configure email (optional for now)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
```

### Step 3: Upload Logo (optional)
1. Prepare PLMUN logo image (PNG, 200x200px recommended)
2. Save as: `C:\xampp\htdocs\LaF\assets\images\plmun-logo.png`

---

## Part 5: First Login

### Step 1: Access Login Page
1. Go to: `http://localhost/LaF/login.php`
2. Use default admin credentials:
   - **Email**: `admin@plmun.edu.ph`
   - **Password**: `password123`
3. Click "Sign In"

### Step 2: Change Admin Password
1. After login, go to Settings or Profile
2. Change password immediately
3. Use strong password (min 8 characters, mix of letters, numbers, symbols)

### Step 3: Explore Admin Dashboard
You should see:
- Statistics (0 items initially)
- Navigation menu
- Recent items section
- System overview

---

## Part 6: Testing

### Test 1: User Registration
1. Open new incognito/private browser window
2. Go to: `http://localhost/LaF/register.php`
3. Fill registration form:
   - First Name: Test
   - Last Name: User
   - Email: test@student.plmun.edu.ph
   - Role: Student
   - Student ID: 2024-00001
   - Password: TestPass123
4. Submit and verify success

### Test 2: Report Lost Item
1. Login as test user
2. Click "Report Lost Item"
3. Fill form:
   - Item Name: Black iPhone 13
   - Category: Electronics
   - Description: Black iPhone with cracked screen
   - Date Lost: Today
   - Location: Select from dropdown
4. Upload sample image (any phone image)
5. Submit and check if successful

### Test 3: Submit Found Item
1. Create another test user
2. Login and click "Submit Found Item"
3. Enter similar item details
4. Upload similar image
5. Submit and check for automatic matching

### Test 4: Admin Review
1. Login as admin
2. Go to "Matches"
3. Review auto-generated match
4. Approve or reject match
5. Verify status update

---

## Part 7: Email Configuration (Production)

### For Gmail SMTP:
1. Enable 2-Factor Authentication:
   - Go to Google Account settings
   - Security → 2-Step Verification
   - Turn on

2. Generate App Password:
   - Security → App passwords
   - Select app: Mail
   - Select device: Other (PLMUN System)
   - Generate and copy password

3. Update configuration:
   ```php
   define('SMTP_HOST', 'smtp.gmail.com');
   define('SMTP_PORT', 587);
   define('SMTP_USERNAME', 'your-email@gmail.com');
   define('SMTP_PASSWORD', 'your-16-char-app-password');
   ```

### Test Email:
1. Report a lost item
2. Check if confirmation email arrives
3. Test match notification email

---

## Part 8: Production Deployment

### Pre-Deployment Checklist:
- [ ] Change all default passwords
- [ ] Configure email settings
- [ ] Update SITE_URL in config
- [ ] Enable HTTPS
- [ ] Set proper file permissions
- [ ] Disable error display
- [ ] Enable audit logging
- [ ] Test all features
- [ ] Backup database
- [ ] Document custom configurations

### Security Hardening:
1. **Enable HTTPS**:
   ```apache
   # In .htaccess, uncomment:
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

2. **Disable error display** in `config/config.php`:
   ```php
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

3. **Strong passwords**:
   - Admin password: 16+ characters
   - Mix uppercase, lowercase, numbers, symbols

4. **Regular backups**:
   ```bash
   # Backup database
   mysqldump -u root plmun_lostfound > backup.sql
   ```

---

## Part 9: Maintenance

### Daily Tasks:
- Monitor audit logs
- Review new item submissions
- Approve matches promptly
- Check system notifications

### Weekly Tasks:
- Database backup
- Review user accounts
- Check system performance
- Update chatbot FAQs

### Monthly Tasks:
- Generate usage reports
- Review security logs
- Update system documentation
- Clean up old items

---

## Troubleshooting Guide

### Issue 1: XAMPP won't start
**Apache won't start:**
- Check if port 80 is in use
- Stop IIS: `net stop w3svc`
- Change Apache port in httpd.conf

**MySQL won't start:**
- Check if port 3306 is in use
- Stop other MySQL instances
- Check my.ini configuration

### Issue 2: Database connection failed
**Solution:**
1. Verify MySQL is running
2. Check database name: `plmun_lostfound`
3. Verify credentials in database.php
4. Test phpMyAdmin access

### Issue 3: Upload errors
**Solution:**
1. Check folder exists: `uploads/lost/` and `uploads/found/`
2. Set permissions: `Everyone - Full Control`
3. Verify MAX_FILE_SIZE in config.php
4. Check Apache file upload settings

### Issue 4: No matches found
**Solution:**
1. Lower thresholds in config.php
2. Ensure images are uploaded for both items
3. Check AI matching logs
4. Verify items are in same category
5. Check date ranges (30-day window)

### Issue 5: Email not sending
**Solution:**
1. Configure SMTP settings in config.php
2. Generate Gmail app password
3. Check spam/junk folder
4. Test with test email
5. Check PHP mail logs

### Issue 6: Session timeout too fast
**Solution:**
Edit config.php:
```php
define('SESSION_TIMEOUT', 7200); // 2 hours instead of 1
```

---

## Support Resources

### Documentation:
- **README.md**: Complete system documentation
- **QUICKSTART.md**: 5-minute quick start guide
- **PROJECT_SUMMARY.md**: Project overview and features
- **INSTALLATION.md**: This file

### Code Documentation:
- Inline comments in all PHP files
- Function descriptions in includes/
- Database schema comments in schema.sql

### External Resources:
- AdminLTE: https://adminlte.io/docs/3.2/
- Bootstrap: https://getbootstrap.com/docs/4.6/
- PHP Manual: https://www.php.net/manual/
- MySQL Docs: https://dev.mysql.com/doc/

### Getting Help:
1. Check troubleshooting section above
2. Review code comments
3. Check browser console for errors
4. Review Apache/PHP error logs
5. Contact PLMUN CIT Department

---

## Post-Installation Checklist

### Verify Installation:
- [ ] XAMPP Apache running
- [ ] XAMPP MySQL running
- [ ] Database created and imported
- [ ] Upload folders created
- [ ] Homepage loads successfully
- [ ] Login page accessible
- [ ] Admin login works
- [ ] User registration works

### Security Checklist:
- [ ] Changed default admin password
- [ ] Configured email settings
- [ ] Set proper folder permissions
- [ ] Reviewed .htaccess settings
- [ ] Tested file upload limits
- [ ] Verified session security

### Functionality Checklist:
- [ ] User registration works
- [ ] Login/logout works
- [ ] Report lost item works
- [ ] Submit found item works
- [ ] Image upload works
- [ ] AI matching triggers
- [ ] Email notifications send
- [ ] Admin dashboard accessible
- [ ] Match approval works
- [ ] Chatbot responds

---

## Congratulations!

Your PLMUN Intelligent Lost and Found Platform is now installed and ready to use!

**Next Steps:**
1. Customize the system with PLMUN logo and colors
2. Add campus locations to the database
3. Train users on how to use the system
4. Monitor system usage and gather feedback
5. Make improvements based on user needs

**For Questions or Issues:**
Contact the PLMUN College of Information Technology and Computer Studies

---

© 2025 Pamantasan ng Lungsod ng Muntinlupa. All rights reserved.
