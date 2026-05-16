<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cybercrime_db');

// Site Configuration
define('SITE_NAME', 'CyberShield Malawi');
define('SITE_URL', 'http://localhost/cybercrime');
define('SITE_DOMAIN', '.mw');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;background:#0a0f1e;color:#ff4444;text-align:center;">
        <h2>⚠ Database Connection Failed</h2>
        <p>Please ensure XAMPP MySQL is running and the database is set up.</p>
        <p>Run <strong>setup.php</strong> first to initialize the database.</p>
        <a href="setup.php" style="color:#00d4ff;">Run Setup →</a>
    </div>');
}

$conn->set_charset("utf8");

// Helper functions
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(strip_tags(trim($data))));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function generateTrackingId() {
    return 'MW-' . strtoupper(substr(md5(uniqid()), 0, 4)) . '-' . date('Y') . '-' . rand(1000, 9999);
}

function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    if ($diff->d == 0) return $diff->h > 0 ? $diff->h . 'h ago' : $diff->i . 'm ago';
    if ($diff->d < 30) return $diff->d . 'd ago';
    return $ago->format('d M Y');
}
?>
