# PLMUN Intelligent Lost and Found Platform

An AI-powered web-based lost and found system for Pamantasan ng Lungsod ng Muntinlupa (PLMUN) that uses automated item identification and location mapping to streamline item recovery processes.

## Features

### Core Features
- **AI-Powered Matching System**
  - Image recognition using color histogram analysis
  - Text similarity matching using Levenshtein distance and keyword analysis
  - Automatic match scoring and ranking
  
- **User Management**
  - Role-based access control (Admin, Faculty, Staff, Student)
  - Secure authentication with session management
  - User profile management

- **Lost & Found Reporting**
  - Report lost items with detailed descriptions and photos
  - Submit found items with location tagging
  - Category-based organization

- **Location Mapping**
  - Campus-wide location database
  - Geolocation tagging for item reports
  - Interactive location selection

- **Real-Time Notifications**
  - Email alerts for match suggestions
  - In-app notification system
  - Status update notifications

- **Admin Dashboard**
  - Comprehensive system overview
  - Match verification and approval
  - User management
  - Reports and analytics
  - Audit logs

- **Chatbot Support**
  - 24/7 FAQ assistance
  - Keyword-based question matching
  - Reporting guidance

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (jQuery)
- **UI Framework**: AdminLTE 3.2
- **CSS Framework**: Bootstrap 4.6
- **Icons**: Font Awesome 6.4
- **Server**: Apache (XAMPP)

## Installation Instructions

### Prerequisites
- XAMPP (Apache + MySQL + PHP)
- Web browser (Chrome, Firefox, Edge)
- Text editor (VS Code recommended)

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP to `C:\xampp\`
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Setup Project Files
1. The project is already located in `C:\xampp\htdocs\LaF\`
2. All files have been created and organized

### Step 3: Create Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create a new database named `plmun_lostfound`
3. Import the schema:
   - Navigate to the database
   - Click "Import" tab
   - Choose file: `C:\xampp\htdocs\LaF\database\schema.sql`
   - Click "Go"

### Step 4: Configure Database Connection
1. Open `C:\xampp\htdocs\LaF\config\database.php`
2. Update credentials if needed (default):
   ```php
   private $host = "localhost";
   private $db_name = "plmun_lostfound";
   private $username = "root";
   private $password = "";
   ```

### Step 5: Create Upload Directories
Run this PowerShell command to create required folders:
```powershell
New-Item -ItemType Directory -Force -Path "C:\xampp\htdocs\LaF\uploads\lost"
New-Item -ItemType Directory -Force -Path "C:\xampp\htdocs\LaF\uploads\found"
New-Item -ItemType Directory -Force -Path "C:\xampp\htdocs\LaF\assets\images"
```

### Step 6: Set Folder Permissions
Ensure the uploads folder has write permissions:
```powershell
icacls "C:\xampp\htdocs\LaF\uploads" /grant Everyone:F /T
```

### Step 7: Access the System
1. Open browser and navigate to: http://localhost/LaF/
2. You should see the homepage

## Default Login Credentials

### Admin Account
- **Email**: admin@plmun.edu.ph
- **Password**: password123

⚠️ **Important**: Change the admin password immediately after first login!

## User Guide

### For Students/Faculty/Staff

#### Report a Lost Item
1. Login to your account
2. Click "Report Lost Item" from dashboard
3. Fill in item details:
   - Item name
   - Category
   - Description (be detailed!)
   - Date and time lost
   - Location
   - Upload photo
4. Submit report
5. Check email for match notifications

#### Submit a Found Item
1. Login to your account
2. Click "Submit Found Item"
3. Provide item details with photo
4. Tag the location where found
5. System automatically searches for matches

#### Claim Your Item
1. Review match notifications in email/dashboard
2. Verify the matched item
3. Confirm if it's yours
4. Wait for admin approval
5. Visit Security Office with valid ID
6. Sign claim form and retrieve item

### For Administrators

#### Review Matches
1. Login to admin panel
2. Navigate to "Matches"
3. Review pending matches
4. Verify ownership details
5. Approve or reject matches
6. Add notes if needed

#### Manage Items
- View all lost/found items
- Update item status
- Edit item details
- Delete inappropriate submissions

#### User Management
- View all registered users
- Activate/deactivate accounts
- Manage user roles
- Reset passwords

## Project Structure

```
LaF/
├── admin/                  # Admin panel
│   ├── dashboard.php
│   ├── lost-items.php
│   ├── found-items.php
│   ├── matches.php
│   ├── users.php
│   └── includes/
│       ├── header.php
│       └── footer.php
├── api/                    # API endpoints
│   ├── chatbot.php
│   └── notifications.php
├── assets/                 # Static assets
│   └── images/
├── config/                 # Configuration
│   ├── config.php
│   └── database.php
├── database/               # Database schema
│   └── schema.sql
├── includes/               # Common includes
│   ├── session.php
│   ├── functions.php
│   ├── ai-matching.php
│   └── email-notification.php
├── uploads/                # User uploads
│   ├── lost/
│   └── found/
├── user/                   # User panel
│   ├── dashboard.php
│   ├── report-lost.php
│   ├── submit-found.php
│   ├── lost-items.php
│   ├── found-items.php
│   ├── matches.php
│   └── includes/
│       ├── header.php
│       └── footer.php
├── index.php               # Homepage
├── login.php               # Login page
├── register.php            # Registration page
├── logout.php              # Logout handler
└── README.md               # This file
```

## AI Matching Algorithm

### Image Matching
1. Extract color histogram from uploaded images
2. Resize images to 100x100 for standardization
3. Compare histograms using correlation
4. Calculate dominant color matching
5. Generate similarity score (0-1)

### Text Matching
1. Extract keywords from item descriptions
2. Calculate keyword overlap
3. Use Levenshtein distance for overall text similarity
4. Weight keyword matching higher (70%)
5. Generate text similarity score (0-1)

### Combined Scoring
```
Final Match Score = (Image Similarity × 0.6) + (Text Similarity × 0.4)

Thresholds:
- Image Match: 75%
- Text Match: 60%
- Minimum Match Score: 60%
```

## Email Configuration

For production use, update email settings in `config/config.php`:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('SMTP_FROM_EMAIL', 'noreply@plmun.edu.ph');
```

**Note**: For Gmail, enable 2-factor authentication and generate an App Password.

## Security Features

- Password hashing using bcrypt
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- Session timeout after 1 hour of inactivity
- Role-based access control
- Audit logging for all actions
- File upload validation

## Testing Guidelines

### Alpha Testing (Development Phase)
- Test all user flows (register, login, report, submit, claim)
- Verify AI matching accuracy with sample items
- Check email notifications
- Test admin functions
- Validate form submissions and error handling

### Beta Testing (User Acceptance)
- Deploy to test environment
- Have real users test the system
- Collect feedback on usability
- Identify edge cases
- Measure system performance

### ISO/IEC 25010 Evaluation
- **Functional Suitability**: All features working as specified
- **Performance Efficiency**: Page load times < 3 seconds
- **Compatibility**: Works on Chrome, Firefox, Edge
- **Usability**: Intuitive interface, clear navigation
- **Reliability**: 99% uptime, error recovery
- **Security**: Authentication, authorization, data protection
- **Maintainability**: Well-documented, modular code
- **Portability**: Can run on any XAMPP/WAMP/LAMP stack

## Troubleshooting

### Database Connection Error
- Check MySQL is running in XAMPP
- Verify database name and credentials
- Import schema.sql if tables missing

### Upload Errors
- Check folder permissions
- Verify MAX_FILE_SIZE in config
- Ensure uploads folder exists

### Email Not Sending
- Configure SMTP settings in config.php
- Check spam/junk folder
- Verify email credentials

### Session Timeout
- Default timeout is 1 hour
- Adjust SESSION_TIMEOUT in config.php

## Future Enhancements

1. **Mobile Application**
   - Native Android/iOS apps
   - Push notifications
   - QR code scanning

2. **Advanced AI**
   - Deep learning image recognition
   - Object detection
   - Brand/model identification

3. **Real-time Location**
   - GPS integration
   - Live tracking
   - Campus map navigation

4. **Social Features**
   - Share on social media
   - User ratings
   - Reward system

## Support & Contact

**Developers**: CIT Students, PLMUN
**Institution**: Pamantasan ng Lungsod ng Muntinlupa
**Address**: University Road, Poblacion, Muntinlupa City
**Email**: admin@plmun.edu.ph

## License

This project is developed for academic purposes as part of the capstone project requirements for the College of Information Technology and Computer Studies, PLMUN.

© 2025 Pamantasan ng Lungsod ng Muntinlupa. All rights reserved.
