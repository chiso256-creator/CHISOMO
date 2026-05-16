<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile – OCRS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$userId  = $_SESSION['user_id'];
$success = $error = '';

// Fetch current user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name  = sanitize($_POST['full_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        if (!$name) {
            $error = 'Full name is required.';
        } else {
            $upd = $conn->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
            $upd->bind_param('ssi', $name, $phone, $userId);
            if ($upd->execute()) {
                $_SESSION['full_name'] = $name;
                $success = 'Profile updated successfully.';
                $user['full_name'] = $name;
                $user['phone']     = $phone;
            } else {
                $error = 'Update failed.';
            }
        }
    } elseif ($action === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (!password_verify($current, $user['password'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 8) {
            $error = 'New password must be at least 8 characters.';
        } elseif ($new !== $confirm) {
            $error = 'New passwords do not match.';
        } else {
            $hash = password_hash($new, PASSWORD_BCRYPT);
            $upd  = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $upd->bind_param('si', $hash, $userId);
            if ($upd->execute()) {
                $success = 'Password changed successfully.';
            } else {
                $error = 'Password change failed.';
            }
        }
    }
}

$totalReports = $conn->prepare("SELECT COUNT(*) as c FROM reports WHERE user_id = ?");
$totalReports->bind_param('i', $userId);
$totalReports->execute();
$reportCount = $totalReports->get_result()->fetch_assoc()['c'];
?>

<nav class="ocrs-navbar">
    <button id="sidebarToggle" class="btn p-0 me-2 d-md-none" style="color:var(--text)"><i class="bi bi-list fs-4"></i></button>
    <a class="ocrs-brand" href="index.php"><span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span><span>OCRS</span></a>
    <div class="ms-auto d-flex gap-2">
        <span style="font-size:.85rem;color:var(--text-muted)"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['full_name']) ?></span>
        <a href="logout.php" class="btn btn-sm" style="color:var(--text-muted)"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>

<aside class="ocrs-sidebar">
    <div class="nav-section">Main Menu</div>
    <a href="dashboard.php" class="nav-link"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="report.php" class="nav-link"><i class="bi bi-plus-circle"></i> File New Report</a>
    <a href="my-reports.php" class="nav-link"><i class="bi bi-file-text"></i> My Reports</a>
    <a href="track.php" class="nav-link"><i class="bi bi-search"></i> Track Report</a>
    <div class="nav-section mt-3">Account</div>
    <a href="profile.php" class="nav-link active"><i class="bi bi-person"></i> My Profile</a>
    <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<main class="ocrs-main">
    <div class="page-header fade-up"><h2>My Profile</h2><p>Manage your account details and password.</p></div>

    <?php if ($success): ?>
    <div class="ocrs-alert alert-success mb-3 auto-dismiss fade-up"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="ocrs-alert alert-danger mb-3 auto-dismiss fade-up"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="ocrs-card fade-up text-center">
                <div style="width:72px;height:72px;background:rgba(0,212,255,.12);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;color:var(--accent);margin:0 auto 1rem">
                    <i class="bi bi-person-fill"></i>
                </div>
                <h5 class="mb-0"><?= htmlspecialchars($user['full_name']) ?></h5>
                <div style="font-size:.83rem;color:var(--text-muted)" class="mb-3"><?= htmlspecialchars($user['email']) ?></div>
                <span class="status-badge status-resolved mb-3 d-inline-block">Active Account</span>
                <hr class="ocrs-divider">
                <div class="d-flex justify-content-around text-center">
                    <div><div class="stat-num" style="font-size:1.4rem"><?= $reportCount ?></div><div class="stat-label">Reports Filed</div></div>
                    <div><div class="stat-num" style="font-size:1.4rem"><?= date('Y', strtotime($user['created_at'])) ?></div><div class="stat-label">Member Since</div></div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Update Profile -->
            <div class="ocrs-card fade-up fade-up-1 mb-4">
                <h5 class="mb-3"><i class="bi bi-pencil me-2" style="color:var(--accent)"></i>Update Profile</h5>
                <form method="POST" class="ocrs-form">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($user['full_name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" disabled value="<?= htmlspecialchars($user['email']) ?>">
                            <small style="color:var(--text-muted);font-size:.75rem">Email cannot be changed.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn-ocrs btn"><i class="bi bi-check-lg me-1"></i> Save Changes</button>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="ocrs-card fade-up fade-up-2">
                <h5 class="mb-3"><i class="bi bi-lock me-2" style="color:var(--accent)"></i>Change Password</h5>
                <form method="POST" class="ocrs-form">
                    <input type="hidden" name="action" value="change_password">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required placeholder="Min 8 characters">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn-ocrs btn"><i class="bi bi-lock me-1"></i> Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
