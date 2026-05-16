<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard – OCRS</title>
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

// Stats
$total     = $conn->query("SELECT COUNT(*) as c FROM reports")->fetch_assoc()['c'];
$pending   = $conn->query("SELECT COUNT(*) as c FROM reports WHERE status='pending'")->fetch_assoc()['c'];
$resolved  = $conn->query("SELECT COUNT(*) as c FROM reports WHERE status='resolved'")->fetch_assoc()['c'];
$users     = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$critical  = $conn->query("SELECT COUNT(*) as c FROM reports WHERE priority='critical' AND status NOT IN ('resolved','closed')")->fetch_assoc()['c'];

// Recent reports
$recent = $conn->query("SELECT r.*, u.full_name AS reporter FROM reports r LEFT JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 10");
?>

<nav class="ocrs-navbar">
    <button id="sidebarToggle" class="btn p-0 me-2 d-md-none" style="color:var(--text)"><i class="bi bi-list fs-4"></i></button>
    <a class="ocrs-brand" href="../index.php">
        <span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span>
        <span>OCRS <span class="sub d-none d-sm-inline">Admin</span></span>
    </a>
    <?php if ($critical > 0): ?>
    <span class="ms-3 status-badge priority-critical"><i class="bi bi-exclamation-triangle-fill me-1"></i><?= $critical ?> Critical</span>
    <?php endif; ?>
    <div class="ms-auto d-flex align-items-center gap-2">
        <span style="font-size:.83rem;color:var(--text-muted)"><i class="bi bi-person-badge me-1"></i><?= htmlspecialchars($_SESSION['full_name']) ?></span>
        <a href="../logout.php" class="btn btn-sm" style="color:var(--text-muted)"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>

<aside class="ocrs-sidebar">
    <div class="nav-section">Admin Panel</div>
    <a href="dashboard.php" class="nav-link active"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="reports.php" class="nav-link"><i class="bi bi-file-text"></i> All Reports
        <?php if ($pending > 0): ?><span class="badge-count"><?= $pending ?></span><?php endif; ?>
    </a>
    <a href="users.php" class="nav-link"><i class="bi bi-people"></i> Users</a>
    <a href="analytics.php" class="nav-link"><i class="bi bi-bar-chart"></i> Analytics</a>
    <div class="nav-section mt-3">System</div>
    <a href="../index.php" class="nav-link" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
    <a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<main class="ocrs-main">
    <div class="page-header fade-up">
        <h2>Admin Dashboard</h2>
        <p>System overview and recent activity.</p>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3 fade-up fade-up-1">
            <div class="stat-card"><span class="stat-icon cyan"><i class="bi bi-files"></i></span>
                <div><div class="stat-num"><?= $total ?></div><div class="stat-label">Total Reports</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3 fade-up fade-up-2">
            <div class="stat-card"><span class="stat-icon yellow"><i class="bi bi-hourglass-split"></i></span>
                <div><div class="stat-num"><?= $pending ?></div><div class="stat-label">Pending</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3 fade-up fade-up-3">
            <div class="stat-card"><span class="stat-icon green"><i class="bi bi-check-circle"></i></span>
                <div><div class="stat-num"><?= $resolved ?></div><div class="stat-label">Resolved</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3 fade-up fade-up-4">
            <div class="stat-card"><span class="stat-icon red"><i class="bi bi-people"></i></span>
                <div><div class="stat-num"><?= $users ?></div><div class="stat-label">Registered Users</div></div>
            </div>
        </div>
    </div>

    <!-- Recent Reports -->
    <div class="ocrs-card fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2" style="color:var(--accent)"></i>Recent Reports</h5>
            <a href="reports.php" style="font-size:.83rem">View All Reports</a>
        </div>
        <div class="table-responsive">
            <table class="ocrs-table">
                <thead>
                    <tr>
                        <th>Report #</th>
                        <th>Reporter</th>
                        <th>Crime Type</th>
                        <th>Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($r = $recent->fetch_assoc()): ?>
                <tr>
                    <td><span class="report-number"><?= htmlspecialchars($r['report_number']) ?></span></td>
                    <td><?= htmlspecialchars($r['reporter'] ?? $r['full_name']) ?></td>
                    <td><?= htmlspecialchars($r['crime_type']) ?></td>
                    <td style="font-size:.82rem;color:var(--text-muted)"><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                    <td><span class="status-badge priority-<?= $r['priority'] ?>"><?= ucfirst($r['priority']) ?></span></td>
                    <td><span class="status-badge status-<?= str_replace('_','',$r['status']) ?>"><?= ucfirst(str_replace('_',' ',$r['status'])) ?></span></td>
                    <td>
                        <a href="view-report.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ocrs-outline">Manage</a>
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
