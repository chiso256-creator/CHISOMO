debug_exact.php
<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

echo "<h1>Exact Login Debug</h1>";

// Simulate EXACTLY what login.php does
$email = sanitize($_POST['email'] ?? 'admin@ocrs.gov');
$password = $_POST['password'] ?? 'NewSecurePassword123';

echo "<h3>Input Values:</h3>";
echo "Email input: '" . $email . "'<br>";
echo "Email length: " . strlen($email) . "<br>";
echo "Password input: '" . $password . "'<br><br>";

// Step 1: Query database
echo "<h3>Step 1: Database Query</h3>";
$stmt = $conn->prepare("SELECT id, full_name, password, role, status FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

echo "Rows found: " . $result->num_rows . "<br>";

if ($result->num_rows === 0) {
    echo "❌ NO USER FOUND!<br>";
    echo "Trying without sanitize...<br>";
    $email2 = 'admin@ocrs.gov';
    $stmt2 = $conn->prepare("SELECT id, full_name, password, role, status FROM users WHERE email = ?");
    $stmt2->bind_param('s', $email2);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    echo "Rows found without sanitize: " . $result2->num_rows . "<br>";
    if ($result2->num_rows > 0) {
        $user = $result2->fetch_assoc();
        echo "Email in DB: '" . $user['email'] . "'<br>";
        echo "Email length in DB: " . strlen($user['email']) . "<br>";
    }
    exit;
}

$user = $result->fetch_assoc();
echo "✅ User found!<br>";
echo "User ID: " . $user['id'] . "<br>";
echo "Full name: " . $user['full_name'] . "<br>";
echo "Role: " . $user['role'] . "<br>";
echo "Status: " . $user['status'] . "<br><br>";

// Step 2: Password verify
echo "<h3>Step 2: Password Verification</h3>";
$verify = password_verify($password, $user['password']);
echo "password_verify result: " . ($verify ? "✅ TRUE" : "❌ FALSE") . "<br><br>";

// Step 3: Check status
echo "<h3>Step 3: Status Check</h3>";
if ($user['status'] === 'inactive') {
    echo "❌ Account is INACTIVE<br>";
} else {
    echo "✅ Account is ACTIVE<br>";
}

echo "<br><h3>Final Result: " . ($verify && $user['status'] !== 'inactive' ? "✅ SHOULD LOGIN SUCCESS" : "❌ LOGIN WOULD FAIL") . "</h3>";

// Show what sanitize function does
echo "<br><h3>Sanitize Function Test:</h3>";
echo "Function exists: " . (function_exists('sanitize') ? "YES" : "NO") . "<br>";
if (function_exists('sanitize')) {
    $test_email = 'admin@ocrs.gov';
    $sanitized = sanitize($test_email);
    echo "Original: '$test_email'<br>";
    echo "Sanitized: '$sanitized'<br>";
    echo "Are they same? " . ($test_email === $sanitized ? "YES" : "NO") . "<br>";
}
?>

<form method="POST">
<button type="submit">Run Test Again</button>
</form>