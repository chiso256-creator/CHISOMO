<?php
// ── config/db.php ─────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // change if your MySQL user differs
define('DB_PASS', '');           // XAMPP default is empty
define('DB_NAME', 'online_lms');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("<h2 style='color:red;font-family:sans-serif'>Database Error: " . $e->getMessage() . "</h2>");
        }
    }
    return $pdo;
}
