# OCRS – Online Cybercrime Reporting System
## Installation & Setup Guide

---

### Requirements
- PHP 7.4 or higher
- MySQL 5.7+ / MariaDB 10.3+
- Apache or Nginx web server (XAMPP / WAMP / LAMP)
- Browser with JavaScript enabled

---

### File Structure
```
ocrs/
├── index.php              ← Public landing page
├── login.php              ← User/Admin login
├── register.php           ← User registration
├── dashboard.php          ← User dashboard
├── report.php             ← File a new report (multi-step)
├── my-reports.php         ← User's report list
├── view-report.php        ← View single report
├── track.php              ← Public report tracker (no login)
├── profile.php            ← User profile & password
├── logout.php             ← Logout handler
├── database.sql           ← Database setup file
├── css/
│   └── style.css          ← Main stylesheet
├── js/
│   └── main.js            ← Main JavaScript
├── includes/
│   ├── db.php             ← Database connection
│   └── auth.php           ← Session & auth helpers
├── admin/
│   ├── dashboard.php      ← Admin overview
│   ├── reports.php        ← Manage all reports
│   ├── view-report.php    ← Update report status/priority
│   ├── users.php          ← Manage registered users
│   └── analytics.php     ← Charts & statistics
└── uploads/               ← Evidence file uploads (auto-created)
```

---

### Setup Steps

#### 1. Place Files
Copy the entire `ocrs/` folder into your web server root:
- XAMPP: `C:/xampp/htdocs/ocrs/`
- WAMP:  `C:/wamp64/www/ocrs/`
- Linux: `/var/www/html/ocrs/`

#### 2. Create Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **New** → Create database named `ocrs_db`
3. Select `ocrs_db` → click **Import**
4. Choose the file `database.sql` → click **Go**

#### 3. Configure Database Connection
Edit `includes/db.php` if your MySQL credentials differ:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // your MySQL username
define('DB_PASS', '');         // your MySQL password
define('DB_NAME', 'ocrs_db');
```

#### 4. Set Upload Permissions
Ensure the `uploads/` folder is writable:
```bash
chmod 755 uploads/
```
On Windows (XAMPP), this is handled automatically.

#### 5. Access the System
- **Public site:** `http://localhost/ocrs/`
- **Admin panel:** `http://localhost/ocrs/admin/dashboard.php`

---

### Default Admin Account
| Field    | Value              |
|----------|--------------------|
| Email    | admin@ocrs.gov     |
| Password | Admin@1234         |

> ⚠️ **Change the admin password immediately after first login!**

---

### Features
| Feature                        | User | Admin |
|--------------------------------|------|-------|
| Register & login               | ✅   | ✅    |
| File cybercrime report (3-step)| ✅   | —     |
| Upload evidence files          | ✅   | —     |
| Track report by reference #    | ✅   | ✅    |
| View own reports               | ✅   | —     |
| Update profile & password      | ✅   | ✅    |
| View & manage all reports      | —    | ✅    |
| Update report status/priority  | —    | ✅    |
| Assign reports to officers     | —    | ✅    |
| Add investigator notes         | —    | ✅    |
| Manage users (suspend/activate)| —    | ✅    |
| Analytics & charts             | —    | ✅    |

---

### Crime Types Supported
- Phishing
- Online Fraud
- Identity Theft
- Cyberbullying
- Hacking / Unauthorized Access
- Ransomware
- Child Exploitation
- Data Breach
- Cyberstalking
- Other

---

### Security Notes
- All passwords are hashed with `bcrypt`
- Inputs are sanitized with `htmlspecialchars` + `strip_tags`
- Session-based authentication with role checking
- File uploads restricted to safe extensions only
- SQL injection prevented via prepared statements

---

### Technologies Used
- **Backend:** PHP 7.4+, MySQL
- **Frontend:** Bootstrap 5.3, Bootstrap Icons 1.11
- **Charts:** Chart.js 4.4 (Admin Analytics)
- **Fonts:** Space Grotesk, JetBrains Mono (Google Fonts)

---

*OCRS – Built for law enforcement cybercrime divisions.*
