<?php
require_once 'config.php';
$pageTitle = 'Register';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = sanitize($_POST['full_name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $nid     = sanitize($_POST['national_id'] ?? '');
    $pass    = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$pass) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($pass) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($pass !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $error = 'An account with this email already exists. <a href="login.php" style="color:#00d4ff">Login instead →</a>';
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, national_id, password) VALUES (?,?,?,?,?)");
            $stmt->bind_param('sssss', $name, $email, $phone, $nid, $hashed);
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                redirect('dashboard.php');
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-content">
<div class="page-hero">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-2 mb-2" style="font-size:13px;color:#6e8aad;">
            <a href="index.php" style="color:#6e8aad;text-decoration:none;"><i class="bi bi-house me-1"></i>Home</a>
            <i class="bi bi-chevron-right" style="font-size:10px;"></i>
            <span>Register</span>
        </div>
        <h1 class="page-hero-title"><i class="bi bi-person-plus me-2 text-accent"></i>Create Account</h1>
        <p class="page-hero-sub">Register to track your complaints and receive case updates</p>
    </div>
</div>

<div class="container-fluid px-4 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">

            <?php if($error): ?>
            <div class="alert alert-danger mb-4" data-auto-dismiss>
                <i class="bi bi-exclamation-circle-fill"></i> <div><?php echo $error; ?></div>
            </div>
            <?php endif; ?>

            <div class="cyber-card">
                <div class="card-body">
                    <form method="POST" class="needs-validation" novalidate>

                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-person-badge"></i> Personal Information
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name <span style="color:#ff4d6d">*</span></label>
                                    <input type="text" name="full_name" class="form-control" placeholder="e.g. John Banda" 
                                           value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address <span style="color:#ff4d6d">*</span></label>
                                    <input type="email" name="email" class="form-control" placeholder="you@example.com"
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="+265 9XX XXX XXX"
                                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">National ID <span style="font-size:10px;color:#6e8aad;font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></label>
                                    <input type="text" name="national_id" class="form-control" placeholder="e.g. MW-1990-001234"
                                           value="<?php echo htmlspecialchars($_POST['national_id'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-lock"></i> Set Password
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Password <span style="color:#ff4d6d">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="password" class="form-control" 
                                               placeholder="Min. 8 characters" required minlength="8">
                                        <button class="btn" type="button" id="togglePw" 
                                                style="background:#1a3a5c;border:1px solid #1a3a5c;color:#6e8aad;border-radius:0 10px 10px 0"
                                                onclick="togglePassword('password','togglePw')">
                                            <i class="bi bi-eye" id="togglePwIcon"></i>
                                        </button>
                                    </div>
                                    <div id="pwStrength"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password <span style="color:#ff4d6d">*</span></label>
                                    <input type="password" name="confirm_password" class="form-control" 
                                           placeholder="Repeat password" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-2 mb-4">
                            <input type="checkbox" class="form-check-input mt-1" id="terms" required style="border-radius:4px !important">
                            <label for="terms" style="font-size:13px;color:#6e8aad;">
                                I agree to the <a href="#" style="color:#00d4ff">Terms of Service</a> and 
                                <a href="#" style="color:#00d4ff">Privacy Policy</a>. I consent to my information being used for cybercrime investigation purposes.
                            </label>
                        </div>

                        <button type="submit" class="btn btn-cyber-primary w-100 py-3">
                            <i class="bi bi-person-check me-2"></i>Create My Account
                        </button>

                        <p class="text-center mt-3 mb-0" style="font-size:13px;color:#6e8aad">
                            Already have an account? <a href="login.php" style="color:#00d4ff;font-weight:600">Login →</a>
                        </p>
                    </form>
                </div>
            </div>

            <!-- Security note -->
            <div class="mt-3 p-3 rounded-3 d-flex align-items-start gap-2" style="background:rgba(0,212,255,0.05);border:1px solid rgba(0,212,255,0.1)">
                <i class="bi bi-shield-lock text-accent mt-1"></i>
                <div style="font-size:12px;color:#6e8aad">
                    Your information is encrypted and stored securely. It will only be used by authorized cybercrime officers during investigation.
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
function togglePassword(id, btnId) {
    const input = document.getElementById(id);
    const icon = document.getElementById(btnId).querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
