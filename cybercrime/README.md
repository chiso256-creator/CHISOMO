# 🛡️ CyberShield Malawi — Cybercrime Reporting System

**Version:** 2.0 — Modern Bootstrap 5 UI  
**Platform:** PHP 7.4+ / MySQL 5.7+ / XAMPP

---

## 🚀 Quick Start (XAMPP)

### Step 1 — Copy Project
Place the `cybercrime` folder inside your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\cybercrime\
```

### Step 2 — Start XAMPP
- Start **Apache** and **MySQL** from XAMPP Control Panel

### Step 3 — Run Setup
Open your browser and go to:
```
http://localhost/cybercrime/setup.php
```
This will create the database, tables, and sample data automatically.

### Step 4 — You're Ready!
- **Public Portal:** `http://localhost/cybercrime/`
- **Admin Panel:** `http://localhost/cybercrime/admin/login.php`

---

## 🔐 Login Credentials

### Admin
| Field    | Value       |
|----------|-------------|
| Username | `admin`     |
| Password | `Admin@123` |

### Test User 1
| Field    | Value                  |
|----------|------------------------|
| Email    | `john.banda@gmail.com` |
| Password | `User@123`             |

### Test User 2
| Field    | Value                  |
|----------|------------------------|
| Email    | `mary.phiri@yahoo.com` |
| Password | `User@123`             |

---

## 📁 Project Structure

```
cybercrime/
├── index.php              ← Homepage
├── register.php           ← User Registration
├── login.php              ← User Login
├── logout.php             ← Logout
├── report.php             ← Report a Cybercrime
├── track.php              ← Track Complaint Status
├── upload_evidence.php    ← Upload Evidence Files
├── dashboard.php          ← User Dashboard
├── setup.php              ← Database Installer (delete after use)
├── config.php             ← DB config & helpers
├── .htaccess              ← Apache security rules
│
├── admin/
│   ├── login.php          ← Admin Login
│   ├── logout.php         ← Admin Logout
│   ├── dashboard.php      ← Admin Dashboard
│   ├── complaints.php     ← All Complaints List
│   ├── view_complaint.php ← View & Update Complaint
│   ├── users.php          ← User Management
│   ├── evidence.php       ← Evidence Files
│   └── includes/
│       ├── header.php
│       └── footer.php
│
├── includes/
│   ├── header.php         ← Public site header/navbar
│   └── footer.php         ← Public site footer
│
├── assets/
│   ├── css/
│   │   ├── style.css      ← Main stylesheet
│   │   └── admin.css      ← Admin panel styles
│   └── js/
│       └── main.js        ← JavaScript
│
└── uploads/
    └── evidence/          ← Uploaded evidence files
```

---

## ✨ Features

### Public Portal
- 🏠 Modern homepage with crime statistics
- 📋 Report cybercrime (with/without account)
- 🔍 Track complaint by Tracking ID
- 📎 Upload evidence files (drag & drop)
- 👤 User registration & login
- 📊 Personal dashboard

### Admin Panel
- 📊 Dashboard with statistics & charts
- 📋 Full complaint management with filters
- ✏️ Update status, priority, assign officers
- 💬 Add officer notes visible to complainant
- 👥 User management (activate/suspend)
- 📁 Evidence file management

---

## 🎨 Design Features
- Bootstrap 5 responsive layout
- Bootstrap Icons throughout
- Professional cybersecurity dark theme
- Mobile-friendly navbar & layouts
- Animated statistics counters
- Drag & drop file upload
- Password strength meter
- Status timeline for complaint tracking

---

## 🔒 Security Notes
- Delete `setup.php` after initial setup
- Change admin password from `Admin@123`
- Keep `config.php` credentials private
- Evidence uploads are restricted to allowed types only

---

## 📞 Support
**CyberShield Malawi** — National Cybercrime Unit  
Email: report@cybershield.mw | Hotline: +265 01 788 888
