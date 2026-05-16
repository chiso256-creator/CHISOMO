<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users – OCRS Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireLogin();
requireAdmin();

$pending = $conn->query("SELECT COUNT(*) as c FROM reports WHERE status='pending'")->fetch_assoc()['c'];
$success = $error = '';

// Toggle status
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    $cur = $conn->prepare("SELECT status FROM users WHERE id = ? AND role = 'user'");
    $cur->bind_param('i', $uid);
    $cur->execute();
    $row = $cur->get_result()->fetch_assoc();
    if ($row) {
        $ns = $row['status'] === 'active' ? 'inactive' : 'active';
        $conn->prepare("UPDATE users SET status = ? WHERE id = ?")->execute() ||
        ($upd = $conn->prepare("UPDATE users SET status = ? WHERE id = ?")) && $upd->bind_param('si', $ns, $uid) && $upd->execute();
        $success = "User status updated.";
    }
}

$users = $conn->query("SELECT u.*, COUNT(r.id) as report_count FROM users u LEFT JOIN reports r ON r.user_id = u.id GROUP BY u.id ORDER BY u.created_at DESC");
?>

<nav class="ocrs-navbar">
    <button id="sidebarToggle" class="btn p-0 me-2 d-md-none" style="color:var(--text)"><i class="bi bi-list fs-4"></i></button>
    <a class="ocrs-brand" href="../index.php">
        <span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span>
        <span>OCRS <span class="sub">Admin</span></span>
    </a>
    <div class="ms-auto"><a href="../logout.php" class="btn btn-sm" style="color:var(--text-muted)"><i class="bi bi-box-arrow-right"></i></a></div>
</nav>

<aside class="ocrs-sidebar">
    <div class="nav-section">Admin Panel</div>
    <a href="dashboard.php" class="nav-link"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="reports.php" class="nav-link"><i class="bi bi-file-text"></i> All Reports
        <?php if ($pending > 0): ?><span class="badge-count"><?= $pending ?></span><?php endif; ?>
    </a>
    <a href="users.php" class="nav-link active"><i class="bi bi-people"></i> Users</a>
    <a href="analytics.php" class="nav-link"><i class="bi bi-bar-chart"></i> Analytics</a>
    <div class="nav-section mt-3">System</div>
    <a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<main class="ocrs-main">
    <div class="page-header fade-up"><h2>Users</h2><p>Manage registered accounts.</p></div>

    <?php if ($success): ?>
    <div class="ocrs-alert alert-success mb-3 auto-dismiss fade-up"><i class="bi bi-check-circle-fill"></i> <?= $success ?></div>
    <?php endif; ?>

    <div class="ocrs-card fade-up">
        <div class="table-responsive">
            <table class="ocrs-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Reports</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($u = $users->fetch_assoc()): ?>
                <tr>
                    <td style="color:var(--text-muted)"><?= $u['id'] ?></td>
                    <td><strong><?= htmlspecialchars($u['full_name']) ?></strong></td>
                    <td style="font-size:.83rem"><?= htmlspecialchars($u['email']) ?></td>
                    <td style="font-size:.82rem;color:var(--text-muted)"><?= htmlspecialchars($u['phone'] ?: '—') ?></td>
                    <td>
                        <span class="status-badge <?= $u['role']==='admin' ? 'priority-critical' : 'status-reviewing' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td><?= $u['report_count'] ?></td>
                    <td style="font-size:.82rem;color:var(--text-muted)"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <span class="status-badge <?= $u['status']==='active' ? 'status-resolved' : 'status-closed' ?>">
                            <?= ucfirst($u['status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($u['role'] !== 'admin'): ?>
                        <a href="?toggle=<?= $u['id'] ?>" class="btn btn-sm btn-ocrs-outline btn-confirm-delete">
                            <?= $u['status']==='active' ? '<i class="bi bi-slash-circle"></i> Suspend' : '<i class="bi bi-check-circle"></i> Activate' ?>
                        </a>
                        <?php else: ?>
                        <span style="font-size:.8rem;color:var(--text-muted)">Admin</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/main.js"></script>
</body>
</html>
