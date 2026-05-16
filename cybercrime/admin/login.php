<?php
require_once '../config.php';
$pageTitle = 'Admin Login';
$isAdmin = true;
$error = '';

if (isAdmin()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $pass     = $_POST['password'] ?? '';

    if (!$username || !$pass) {
        $error = 'Please enter your username and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, full_name, password, role FROM admins WHERE username=?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($pass, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];
            $conn->query("UPDATE admins SET last_login=NOW() WHERE id=" . (int)$admin['id']);
            redirect('dashboard.php');
        } else {
            $error = 'Invalid credentials. Access denied.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — CyberShield Malawi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
    body { display: flex; align-items: center; justify-content: center; min-height: 100vh; }
    body::after {
        content: '';
        position: fixed;
        inset: 0;
        background: radial-gradient(ellipse at 70% 30%, rgba(0,51,102,0.4) 0%, transparent 60%),
                    radial-gradient(ellipse at 20% 80%, rgba(0,212,255,0.06) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }
    </style>
</head>
<body>
<div class="container-fluid px-4" style="position:relative;z-index:1;max-width:480px">

    <!-- Warning banner -->
    <div class="text-center mb-4 p-3 rounded-3" style="background:rgba(255,45,85,0.08);border:1px solid rgba(255,45,85,0.2)">
        <div style="font-size:11px;color:#ff4d6d;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;">
            <i class="bi bi-shield-lock me-1"></i>RESTRICTED ACCESS — AUTHORIZED PERSONNEL ONLY
        </div>
    </div>

    <!-- Brand -->
    <div class="text-center mb-4">
        <div class="brand-icon mx-auto mb-3" style="width:72px;height:72px;font-size:2rem">
            <i class="bi bi-shield-shaded"></i>
        </div>
        <h2 class="text-white fw-bold mb-1" style="font-family:var(--font-heading);font-size:1.8rem;letter-spacing:2px">
            CYBERSHIELD <span style="color:var(--cs-accent)">MALAWI</span>
        </h2>
        <div style="font-size:11px;color:#6e8aad;text-transform:uppercase;letter-spacing:2px">
            Administration Panel
        </div>
    </div>

    <?php if($error): ?>
    <div class="alert alert-danger mb-4">
        <i class="bi bi-shield-x me-2"></i><?php echo $error; ?>
    </div>
    <?php endif; ?>

    <div class="cyber-card">
        <div class="card-body p-4">
            <form method="POST" class="needs-validation" novalidate>

                <div class="mb-4">
                    <label class="form-label">Admin Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Enter username"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                               style="border-radius:0 10px 10px 0 !important" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password" id="adminPass" class="form-control"
                               placeholder="••••••••" style="border-radius:0 !important" required>
                        <button class="btn" type="button" onclick="toggleAdminPass()"
                                style="background:#1a3a5c;border:1px solid #1a3a5c;color:#6e8aad;border-radius:0 10px 10px 0">
                            <i class="bi bi-eye" id="adminPassIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-cyber-primary w-100 py-3">
                    <i class="bi bi-shield-lock me-2"></i>Authenticate & Enter
                </button>
            </form>
        </div>
    </div>

    <!-- Demo hint -->
    <div class="mt-3 p-3 rounded-3 text-center" style="background:rgba(245,166,35,0.05);border:1px solid rgba(245,166,35,0.15)">
        <div style="font-size:11px;color:#f5a623;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">
            <i class="bi bi-info-circle me-1"></i>Demo Admin Credentials
        </div>
        <div style="font-size:12px;color:#6e8aad">
            Username: <span style="color:#e8f0f8">admin</span> &nbsp;|&nbsp; Password: <span style="color:#e8f0f8">Admin@123</span>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="../index.php" style="font-size:12px;color:#3a5a7a;text-decoration:none;">
            <i class="bi bi-arrow-left me-1"></i>Back to Public Portal
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleAdminPass() {
    const i = document.getElementById('adminPass');
    const icon = document.getElementById('adminPassIcon');
    if (i.type === 'password') { i.type='text'; icon.className='bi bi-eye-slash'; }
    else { i.type='password'; icon.className='bi bi-eye'; }
}
</script>
</body>
</html>
