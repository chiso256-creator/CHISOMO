<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – OCRS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $conn->prepare("SELECT id, full_name, password, role, status FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'inactive') {
                $error = 'Your account has been suspended. Contact admin.';
            } else {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role']      = $user['role'];

                // Log activity
                $ip = $_SERVER['REMOTE_ADDR'];
                $log = $conn->prepare("INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, 'User logged in', ?)");
                $log->bind_param('is', $user['id'], $ip);
                $log->execute();

                header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php'));
                exit;
            }
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-card fade-up">
        <div class="auth-logo">
            <div class="logo-box"><i class="bi bi-shield-lock-fill"></i></div>
            <h4 class="mb-0">OCRS Portal</h4>
            <p style="color:var(--text-muted);font-size:.83rem;">Online Cybercrime Reporting System</p>
        </div>

        <?php if ($error): ?>
        <div class="ocrs-alert alert-danger mb-3 auto-dismiss">
            <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="ocrs-form">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--primary);border-color:var(--border);color:var(--muted)"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--primary);border-color:var(--border);color:var(--muted)"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passwordField" class="form-control" placeholder="••••••••" required>
                    <button type="button" class="input-group-text" style="background:var(--primary);border-color:var(--border);color:var(--muted);cursor:pointer" onclick="togglePassword()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-ocrs btn w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
            </button>
        </form>

        <hr class="ocrs-divider">
        <p class="text-center mb-0" style="font-size:.85rem;color:var(--text-muted)">
            Don't have an account? <a href="register.php">Register here</a>
        </p>
        <p class="text-center mt-2 mb-0" style="font-size:.82rem;">
            <a href="index.php" style="color:var(--muted)"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
<script>
function togglePassword() {
    const f = document.getElementById('passwordField');
    const e = document.getElementById('eyeIcon');
    if (f.type === 'password') { f.type = 'text'; e.className = 'bi bi-eye-slash'; }
    else { f.type = 'password'; e.className = 'bi bi-eye'; }
}
</script>
</body>
</html>
