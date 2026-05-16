debug_login.php
<?php
require_once 'includes/db.php';

echo "<h1>Login Debug</h1>";

// Check what's actually in the database
$result = $conn->query("SELECT email, password, status, role FROM users WHERE id = 1");
$user = $result->fetch_assoc();

echo "<h3>Database Info:</h3>";
echo "Email: '" . $user['email'] . "'<br>";
echo "Email length: " . strlen($user['email']) . "<br>";
echo "Status: " . $user['status'] . "<br>";
echo "Role: " . $user['role'] . "<br>";
echo "Password hash: " . substr($user['password'], 0, 40) . "...<br><br>";

// Test passwords
$test_passwords = [
    'NewSecurePassword123',
    'Admin@1234',
    'admin@123',
    'password'
];

echo "<h3>Testing Passwords:</h3>";
foreach ($test_passwords as $test_pass) {
    $verify = password_verify($test_pass, $user['password']);
    echo "Password '$test_pass': " . ($verify ? "✅ MATCH" : "❌ No match") . "<br>";
}

echo "<br><h3>Try your own test:</h3>";
echo "<form method='POST'>";
echo "Enter password to test: <input type='text' name='test_pass'>";
echo "<button type='submit'>Test</button>";
echo "</form>";

if (isset($_POST['test_pass'])) {
    $input = $_POST['test_pass'];
    $result = password_verify($input, $user['password']);
    echo "<h3>Result: " . ($result ? "✅ SUCCESS - This password works!" : "❌ FAILED - Wrong password") . "</h3>";
}
?>