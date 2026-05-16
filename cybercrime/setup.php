<?php
// ============================================================
// CYBERSHIELD MALAWI - Database Setup Script
// Run this file ONCE to initialize the database
// URL: http://localhost/cybercrime/setup.php
// ============================================================

$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("<h2 style='color:red'>MySQL connection failed: " . $conn->connect_error . "</h2><p>Make sure XAMPP is running.</p>");
}

$sql_blocks = [];

// 1. Create Database
$sql_blocks[] = "CREATE DATABASE IF NOT EXISTS cybercrime_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";

$conn->query("CREATE DATABASE IF NOT EXISTS cybercrime_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db('cybercrime_db');

// 2. Users table
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    national_id VARCHAR(50),
    password VARCHAR(255) NOT NULL,
    status ENUM('active','suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 3. Complaints table
$conn->query("CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_id VARCHAR(30) UNIQUE NOT NULL,
    user_id INT,
    complainant_name VARCHAR(150) NOT NULL,
    complainant_email VARCHAR(150) NOT NULL,
    complainant_phone VARCHAR(20),
    crime_type VARCHAR(100) NOT NULL,
    incident_date DATE,
    incident_location VARCHAR(255),
    suspect_name VARCHAR(150),
    suspect_contact VARCHAR(100),
    description TEXT NOT NULL,
    status ENUM('pending','under_review','investigating','resolved','closed') DEFAULT 'pending',
    priority ENUM('low','medium','high','critical') DEFAULT 'medium',
    assigned_officer VARCHAR(150),
    officer_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)");

// 4. Evidence table
$conn->query("CREATE TABLE IF NOT EXISTS evidence (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL,
    tracking_id VARCHAR(30) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(100),
    file_size INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE
)");

// 5. Admins table
$conn->query("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin','admin','officer') DEFAULT 'officer',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 6. Activity log
$conn->query("CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_type ENUM('user','admin') DEFAULT 'user',
    user_id INT,
    action VARCHAR(255),
    details TEXT,
    ip_address VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 7. Insert default admin (password: Admin@123)
$adminPass = password_hash('Admin@123', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO admins (username, full_name, email, password, role) 
    VALUES ('admin', 'System Administrator', 'admin@cybershield.mw', '$adminPass', 'super_admin')");

// 8. Insert sample users
$pass1 = password_hash('User@123', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO users (full_name, email, phone, national_id, password) VALUES
    ('John Banda', 'john.banda@gmail.com', '+265 991 234 567', 'MW-1990-001234', '$pass1'),
    ('Mary Phiri', 'mary.phiri@yahoo.com', '+265 881 987 654', 'MW-1988-005678', '$pass1'),
    ('James Chirwa', 'james.chirwa@hotmail.com', '+265 999 111 222', 'MW-1995-009012', '$pass1')");

// 9. Insert sample complaints
$tracking_ids = ['MW-A1B2-2025-1001', 'MW-C3D4-2025-1002', 'MW-E5F6-2025-1003', 'MW-G7H8-2025-1004', 'MW-I9J0-2025-1005'];
$complaints = [
    ["MW-A1B2-2025-1001", 1, "John Banda", "john.banda@gmail.com", "+265 991 234 567", "Online Fraud", "2025-04-10", "Blantyre", "Unknown", "0888000000", "I received a message claiming I won a prize and was asked to pay MWK 50,000 to claim it. After paying, they disappeared.", "under_review", "high", "Officer Mwale"],
    ["MW-C3D4-2025-1002", 2, "Mary Phiri", "mary.phiri@yahoo.com", "+265 881 987 654", "Social Media Harassment", "2025-04-15", "Lilongwe", "Peter Kachingwe", "0999123456", "Someone created a fake Facebook profile using my photos and is harassing me and my contacts.", "investigating", "critical", "Officer Tembo"],
    ["MW-E5F6-2025-1003", 3, "James Chirwa", "james.chirwa@hotmail.com", "+265 999 111 222", "Identity Theft", "2025-04-20", "Mzuzu", "Unknown", "", "My mobile money account was accessed without my permission and MWK 120,000 was transferred out.", "pending", "high", NULL],
    ["MW-G7H8-2025-1004", 1, "John Banda", "john.banda@gmail.com", "+265 991 234 567", "Cyberbullying", "2025-04-25", "Blantyre", "Anonymous", "", "I am receiving threatening WhatsApp messages from an unknown number demanding money.", "resolved", "medium", "Officer Mwale"],
    ["MW-I9J0-2025-1005", 2, "Mary Phiri", "mary.phiri@yahoo.com", "+265 881 987 654", "Phishing Attack", "2025-05-01", "Lilongwe", "Unknown", "", "Received a fake Airtel Money SMS asking me to verify my account by clicking a link. I clicked and my PIN was compromised.", "pending", "medium", NULL],
];

foreach ($complaints as $c) {
    $conn->query("INSERT IGNORE INTO complaints 
        (tracking_id, user_id, complainant_name, complainant_email, complainant_phone, crime_type, incident_date, incident_location, suspect_name, suspect_contact, description, status, priority, assigned_officer) 
        VALUES ('{$c[0]}', {$c[1]}, '{$c[2]}', '{$c[3]}', '{$c[4]}', '{$c[5]}', '{$c[6]}', '{$c[7]}', '{$c[8]}', '{$c[9]}', '{$c[10]}', '{$c[11]}', '{$c[12]}', " . ($c[13] ? "'{$c[13]}'" : "NULL") . ")");
}

echo '<!DOCTYPE html>
<html>
<head>
<title>CyberShield Malawi - Setup</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body { background: #0a0f1e; color: #e0e6f0; font-family: "Segoe UI", sans-serif; }
.card { background: #0d1b2e; border: 1px solid #1a3a5c; }
.badge-success { background: #00d4aa; }
code { color: #00d4ff; background: #0a1628; padding: 2px 8px; border-radius: 4px; }
</style>
</head>
<body class="py-5">
<div class="container" style="max-width:700px">
    <div class="text-center mb-4">
        <div style="font-size:3rem">🛡️</div>
        <h2 class="text-white fw-bold">CyberShield Malawi</h2>
        <p class="text-info">Database Setup Complete</p>
    </div>
    <div class="card rounded-4 p-4">
        <h5 class="text-success mb-3"><i class="bi bi-check-circle-fill me-2"></i>Setup Successful!</h5>
        <p>The following have been created:</p>
        <ul class="list-unstyled">
            <li class="mb-2">✅ Database: <code>cybercrime_db</code></li>
            <li class="mb-2">✅ Tables: users, complaints, evidence, admins, activity_log</li>
            <li class="mb-2">✅ Sample data: 3 users, 5 complaints</li>
            <li class="mb-2">✅ Admin account created</li>
        </ul>
        <hr style="border-color:#1a3a5c">
        <h6 class="text-warning mb-3">Login Credentials:</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="p-3 rounded-3" style="background:#0a1628;border:1px solid #1a3a5c">
                    <div class="text-info small mb-1"><i class="bi bi-shield-lock me-1"></i>Admin Panel</div>
                    <div>URL: <code>/admin/login.php</code></div>
                    <div>Username: <code>admin</code></div>
                    <div>Password: <code>Admin@123</code></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-3" style="background:#0a1628;border:1px solid #1a3a5c">
                    <div class="text-info small mb-1"><i class="bi bi-person me-1"></i>User Account</div>
                    <div>Email: <code>john.banda@gmail.com</code></div>
                    <div>Password: <code>User@123</code></div>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-3 flex-wrap">
            <a href="index.php" class="btn btn-primary"><i class="bi bi-house me-2"></i>Go to Homepage</a>
            <a href="admin/login.php" class="btn btn-outline-info"><i class="bi bi-shield-lock me-2"></i>Admin Login</a>
        </div>
    </div>
    <div class="text-center mt-3 text-muted small">
        <i class="bi bi-trash me-1"></i>Delete setup.php after initialization for security.
    </div>
</div>
</body>
</html>';
?>
