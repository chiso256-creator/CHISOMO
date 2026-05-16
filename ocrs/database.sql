-- OCRS Database Setup
-- Run this file in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS ocrs_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ocrs_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Crime reports table
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_number VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    crime_type VARCHAR(100) NOT NULL,
    incident_date DATE NOT NULL,
    incident_time TIME,
    location VARCHAR(255),
    description TEXT NOT NULL,
    suspect_info TEXT,
    evidence_file VARCHAR(255),
    status ENUM('pending', 'under_review', 'investigating', 'resolved', 'closed') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    assigned_to INT,
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- Activity log table
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Notifications table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin account (password: Admin@1234)
INSERT INTO users (full_name, email, phone, password, role) VALUES
('System Administrator', 'admin@ocrs.gov', '+265999000001', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample crime types reference (for UI)
CREATE TABLE IF NOT EXISTS crime_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50)
);

INSERT INTO crime_types (name, description, icon) VALUES
('Phishing', 'Fraudulent attempts to obtain sensitive information', 'bi-envelope-exclamation'),
('Online Fraud', 'Deceptive schemes conducted via the internet', 'bi-credit-card-2-front'),
('Identity Theft', 'Unauthorized use of someone else personal data', 'bi-person-x'),
('Cyberbullying', 'Harassment or bullying using digital technologies', 'bi-chat-square-dots'),
('Hacking', 'Unauthorized access to computer systems', 'bi-terminal'),
('Ransomware', 'Malware that encrypts files and demands payment', 'bi-lock'),
('Child Exploitation', 'Online sexual exploitation of minors', 'bi-shield-exclamation'),
('Data Breach', 'Unauthorized access to confidential data', 'bi-database-x'),
('Cyberstalking', 'Repeated harassment or threats using digital means', 'bi-eye'),
('Other', 'Any other cybercrime not listed above', 'bi-question-circle');
