<?php
require_once 'config.php';
$pageTitle = 'Login';
$error = '';

if (isLoggedIn()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!$email || !$pass) {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, email, password, status FROM users WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($pass, $user['password'])) {
            if ($user['status'] === 'suspended') {
                $error = 'Your account has been suspended. Contact support@cybershield.mw';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                redirect('dashboard.php');
            }
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-content">
<div class="min-vh-content d-flex align-items-center py-5">
    <div class="container-fluid px-4">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">

                <div class="text-center mb-4">
                    <div class="brand-icon mx-auto mb-3" style="width:64px;height:64px;font-size:1.8rem;">
                        <i class="bi bi-shield-shaded"></i>
                    </div>
                    <h2 class="text-white fw-bold mb-1" style="font-family:var(--font-heading);letter-spacing:1px;">Welcome Back</h2>
                    <p class="text-cs-muted">Sign in to your CyberShield account</p>
                </div>

                <?php if($error): ?>
                <div class="alert alert-danger mb-4" data-auto-dismiss>
                    <i class="bi bi-exclamation-circle-fill"></i> <div><?php echo $error; ?></div>
                </div>
                <?php endif; ?>

                <div class="cyber-card">
                    <div class="card-body p-4">
                        <form method="POST" class="needs-validation" novalidate>

                            <div class="mb-4">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" 
                                           placeholder="your@email.com"
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                           style="border-radius:0 10px 10px 0 !important" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Password</label>
                                    <a href="#" style="font-size:12px;color:#00d4ff;text-decoration:none">Forgot password?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" id="loginPass" class="form-control" 
                                           placeholder="••••••••"
                                           style="border-radius:0 !important" required>
                                    <button class="btn" type="button" onclick="togglePassword('loginPass','toggleLoginIcon')"
                                            style="background:#1a3a5c;border:1px solid #1a3a5c;color:#6e8aad;border-radius:0 10px 10px 0">
                                        <i class="bi bi-eye" id="toggleLoginIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 mb-4">
                                <input type="checkbox" class="form-check-input" id="remember" style="border-radius:4px !important">
                                <label for="remember" style="font-size:13px;color:#6e8aad;">Remember me on this device</label>
                            </div>

                            <button type="submit" class="btn btn-cyber-primary w-100 py-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </button>

                        </form>
                    </div>
                </div>

                <p class="text-center mt-3 mb-3" style="font-size:13px;color:#6e8aad">
                    Don't have an account? <a href="register.php" style="color:#00d4ff;font-weight:600">Register free →</a>
                </p>

                <div class="text-center">
                    <div style="font-size:12px;color:#3a5a7a;margin-bottom:8px;">— OR —</div>
                    <a href="report.php" class="btn btn-cyber-outline w-100" style="font-size:13px">
                        <i class="bi bi-incognito me-2"></i>Continue without account (Anonymous)
                    </a>
                </div>

                <!-- Test credentials hint -->
                <div class="mt-4 p-3 rounded-3" style="background:rgba(245,166,35,0.05);border:1px solid rgba(245,166,35,0.15)">
                    <div style="font-size:11px;color:#f5a623;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:6px">
                        <i class="bi bi-info-circle me-1"></i>Demo Credentials
                    </div>
                    <div style="font-size:12px;color:#6e8aad">
                        Email: <span style="color:#e8f0f8">john.banda@gmail.com</span><br>
                        Password: <span style="color:#e8f0f8">User@123</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
</div>

<style>.min-vh-content { min-height: calc(100vh - 120px); }</style>
<script>
function togglePassword(id, iconId) {
    const input = document.getElementById(id);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') { input.type='text'; icon.className='bi bi-eye-slash'; }
    else { input.type='password'; icon.className='bi bi-eye'; }
}
</script>

<?php include 'includes/footer.php'; ?>
