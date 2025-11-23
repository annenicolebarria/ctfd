# PLMUN Lost and Found Platform
## Quick Start Guide

### 🚀 Getting Started in 5 Minutes

#### Step 1: Database Setup (2 minutes)
1. Open your browser and go to: **http://localhost/phpmyadmin**
2. Click "New" in the left sidebar
3. Enter database name: `plmun_lostfound`
4. Click "Create"
5. Click "Import" tab
6. Choose file: `C:\xampp\htdocs\LaF\database\schema.sql`
7. Click "Go" button at the bottom
8. Wait for "Import has been successfully finished" message

#### Step 2: Run Setup Script (1 minute)
Open PowerShell and run:
```powershell
cd C:\xampp\htdocs\LaF
.\setup.ps1
```

#### Step 3: Access the System (1 minute)
1. Open browser: **http://localhost/LaF/**
2. You should see the homepage
3. Click "Login"
4. Use admin credentials:
   - Email: `admin@plmun.edu.ph`
   - Password: `password123`

#### Step 4: Test the System (1 minute)
1. After login, you'll see the admin dashboard
2. Navigate through the menu to explore features
3. Try creating a test user account from the homepage

### 📋 System URLs

- **Homepage**: http://localhost/LaF/
- **User Login**: http://localhost/LaF/login.php
- **Registration**: http://localhost/LaF/register.php
- **Admin Dashboard**: http://localhost/LaF/admin/dashboard.php
- **User Dashboard**: http://localhost/LaF/user/dashboard.php
- **phpMyAdmin**: http://localhost/phpmyadmin

### 👥 Default Accounts

#### Admin Account
- **Email**: admin@plmun.edu.ph
- **Password**: password123
- **Access**: Full system administration

### 🎯 Quick Feature Test

#### Test Lost Item Report
1. Register a new user account (or login as admin)
2. Go to "Report Lost Item"
3. Fill in the form:
   - Item Name: "Black iPhone 13"
   - Category: Electronics
   - Description: "Black iPhone 13 Pro with cracked screen protector"
   - Date Lost: Today's date
   - Location: Select from dropdown
   - Upload a sample phone image
4. Click "Submit Report"
5. Check if email notification is sent (if configured)

#### Test Found Item Submission
1. Login with another account (or create new)
2. Go to "Submit Found Item"
3. Fill similar details
4. System should automatically find match
5. Check "Matches" section

#### Test Admin Functions
1. Login as admin
2. Go to admin dashboard
3. Click "Matches"
4. Review pending matches
5. Approve or reject matches

### ⚙️ Configuration Checklist

#### Required Configuration
- [x] Database created and imported
- [x] Upload folders created with permissions
- [x] Apache and MySQL running

#### Optional Configuration (for production)
- [ ] Change admin password
- [ ] Configure email settings in `config/config.php`
- [ ] Update site URL in config
- [ ] Add PLMUN logo to `assets/images/plmun-logo.png`
- [ ] Configure SMTP for email notifications

### 🔧 Email Setup (Optional but Recommended)

For Gmail SMTP:
1. Enable 2-Factor Authentication on your Gmail account
2. Generate an App Password
3. Edit `C:\xampp\htdocs\LaF\config\config.php`:
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
```

### 📱 User Journey Examples

#### Scenario 1: Student Lost Their Phone
1. Student registers account
2. Reports lost iPhone with photo
3. System searches database
4. No match found yet
5. Another student finds the phone
6. Submits found item with photo
7. AI matches both items (85% similarity)
8. Both students get email notification
9. Lost item owner reviews match
10. Confirms it's their phone
11. Admin approves match
12. Student goes to Security Office
13. Shows ID and claims phone

#### Scenario 2: Found ID Card
1. Security staff finds ID card
2. Submits to system with photo
3. System searches for matching lost reports
4. Finds match (same ID number in description)
5. Owner gets email notification
6. Owner confirms match
7. Admin verifies and approves
8. Owner claims ID at Security Office

### 🐛 Common Issues & Solutions

#### "Database connection error"
**Solution**: 
- Make sure MySQL is running in XAMPP
- Check database name is `plmun_lostfound`
- Verify credentials in `config/database.php`

#### "Upload failed"
**Solution**:
- Check `uploads` folder exists
- Run: `icacls "C:\xampp\htdocs\LaF\uploads" /grant Everyone:F /T`
- Verify MAX_FILE_SIZE in config

#### "Page not found (404)"
**Solution**:
- Check Apache is running
- Verify URL: http://localhost/LaF/ (capital L and F)
- Check .htaccess if using URL rewriting

#### "Session expired too quickly"
**Solution**:
- Edit `config/config.php`
- Increase `SESSION_TIMEOUT` value (default 3600 = 1 hour)

#### "No matches found" (but items are similar)
**Solution**:
- Lower matching thresholds in `config/config.php`
- Default: IMAGE_MATCH_THRESHOLD = 0.75
- Try: 0.60 for more lenient matching
- Ensure both items have photos uploaded

### 📊 Testing Checklist

#### Basic Functionality
- [ ] Homepage loads
- [ ] User registration works
- [ ] User login works
- [ ] Admin login works
- [ ] Report lost item form submits
- [ ] Submit found item form submits
- [ ] Image upload works
- [ ] Dashboard displays correctly

#### AI Matching
- [ ] Image similarity calculation works
- [ ] Text similarity calculation works
- [ ] Matches are created automatically
- [ ] Match scores are reasonable
- [ ] Email notifications sent

#### Admin Functions
- [ ] Can view all items
- [ ] Can approve/reject matches
- [ ] Can manage users
- [ ] Can view audit logs
- [ ] Can generate reports

### 📚 Additional Resources

- **Full Documentation**: See `README.md`
- **Database Schema**: See `database/schema.sql`
- **API Documentation**: See individual API files in `api/` folder
- **AdminLTE Docs**: https://adminlte.io/docs/3.2/

### 🎓 Academic Compliance

This system is developed according to:
- **ISO/IEC 25010** quality standards
- **SDLC** methodologies
- **Best practices** in web development
- **Security** standards for educational institutions

### 📞 Support

For issues or questions:
- Check README.md for detailed documentation
- Review code comments for implementation details
- Contact PLMUN CIT Department

---

**Developed by**: CIT Students, PLMUN  
**Institution**: Pamantasan ng Lungsod ng Muntinlupa  
**Year**: 2025  
**Purpose**: Capstone Project - Information Technology

© 2025 PLMUN. All rights reserved.
