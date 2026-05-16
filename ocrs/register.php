<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register – OCRS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (isLoggedIn()) { header('Location: dashboard.php'); exit; }

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['full_name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $phone    = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $name, $email, $phone, $hash);
            if ($stmt->execute()) {
                $success = 'Account created successfully! You can now login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<div class="auth-wrapper" style="align-items:flex-start;padding-top:2rem">
    <div class="auth-card fade-up" style="max-width:500px">
        <div class="auth-logo">
            <div class="logo-box"><i class="bi bi-shield-lock-fill"></i></div>
            <h4 class="mb-0">Create Account</h4>
            <p style="color:var(--text-muted);font-size:.83rem;">Register to file cybercrime reports</p>
        </div>

        <?php if ($error): ?>
        <div class="ocrs-alert alert-danger mb-3 auto-dismiss"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="ocrs-alert alert-success mb-3"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?> <a href="login.php">Login now</a></div>
        <?php endif; ?>

        <form method="POST" class="ocrs-form">
            <div class="mb-3">
                <label class="form-label">Full Name <span style="color:var(--danger)">*</span></label>
                <input type="text" name="full_name" class="form-control" placeholder="John Doe" required value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address <span style="color:var(--danger)">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" placeholder="+265 999 000 000" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label">Password <span style="color:var(--danger)">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Min 8 chars" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Confirm Password <span style="color:var(--danger)">*</span></label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                </div>
            </div>
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agreeTerms" required style="background:var(--primary);border-color:var(--border)">
                    <label class="form-check-label" for="agreeTerms" style="font-size:.83rem;color:var(--text-muted)">
                        I agree that information provided will be used for cybercrime investigation purposes only.
                    </label>
                </div>
            </div>
            <button type="submit" class="btn-ocrs btn w-100 mb-3">
                <i class="bi bi-person-plus me-1"></i> Create Account
            </button>
        </form>

        <hr class="ocrs-divider">
        <p class="text-center mb-0" style="font-size:.85rem;color:var(--text-muted)">
            Already have an account? <a href="login.php">Sign in</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
