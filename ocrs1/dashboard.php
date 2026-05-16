<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard – OCRS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$userId = $_SESSION['user_id'];

// Stats
$stats = [];
foreach (['pending','under_review','investigating','resolved'] as $s) {
    $q = $conn->prepare("SELECT COUNT(*) as c FROM reports WHERE user_id = ? AND status = ?");
    $q->bind_param('is', $userId, $s);
    $q->execute();
    $stats[$s] = $q->get_result()->fetch_assoc()['c'];
}

// Recent reports
$recent = $conn->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$recent->bind_param('i', $userId);
$recent->execute();
$reports = $recent->get_result();
?>

<!-- Navbar -->
<nav class="ocrs-navbar">
    <button id="sidebarToggle" class="btn p-0 me-2 d-md-none" style="color:var(--text)"><i class="bi bi-list fs-4"></i></button>
    <a class="ocrs-brand" href="index.php">
        <span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span>
        <span>OCRS</span>
    </a>
    <div class="ms-auto d-flex align-items-center gap-3">
        <span style="font-size:.85rem;color:var(--text-muted)">
            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['full_name']) ?>
        </span>
        <a href="logout.php" class="btn btn-sm" style="color:var(--text-muted)"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>

<!-- Sidebar -->
<aside class="ocrs-sidebar">
    <div class="nav-section">Main Menu</div>
    <a href="dashboard.php" class="nav-link active"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="report.php" class="nav-link"><i class="bi bi-plus-circle"></i> File New Report</a>
    <a href="my-reports.php" class="nav-link"><i class="bi bi-file-text"></i> My Reports</a>
    <a href="track.php" class="nav-link"><i class="bi bi-search"></i> Track Report</a>
    <div class="nav-section mt-3">Account</div>
    <a href="profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
    <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<!-- Main -->
<main class="ocrs-main">
    <div class="page-header fade-up">
        <h2>Welcome back, <?= htmlspecialchars(explode(' ', $_SESSION['full_name'])[0]) ?></h2>
        <p>Here's an overview of your cybercrime reports.</p>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3 fade-up fade-up-1">
            <div class="stat-card">
                <span class="stat-icon yellow"><i class="bi bi-hourglass-split"></i></span>
                <div><div class="stat-num"><?= $stats['pending'] ?></div><div class="stat-label">Pending</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3 fade-up fade-up-2">
            <div class="stat-card">
                <span class="stat-icon cyan"><i class="bi bi-eye"></i></span>
                <div><div class="stat-num"><?= $stats['under_review'] ?></div><div class="stat-label">Under Review</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3 fade-up fade-up-3">
            <div class="stat-card">
                <span class="stat-icon red"><i class="bi bi-search"></i></span>
                <div><div class="stat-num"><?= $stats['investigating'] ?></div><div class="stat-label">Investigating</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3 fade-up fade-up-4">
            <div class="stat-card">
                <span class="stat-icon green"><i class="bi bi-check-circle"></i></span>
                <div><div class="stat-num"><?= $stats['resolved'] ?></div><div class="stat-label">Resolved</div></div>
            </div>
        </div>
    </div>

    <!-- Quick actions -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 fade-up">
            <div class="ocrs-card d-flex align-items-center gap-3">
                <span class="stat-icon cyan"><i class="bi bi-plus-circle"></i></span>
                <div class="flex-grow-1">
                    <h6 class="mb-1">File a New Report</h6>
                    <p class="mb-0" style="font-size:.82rem;color:var(--text-muted)">Report a cybercrime incident</p>
                </div>
                <a href="report.php" class="btn-ocrs btn">Start</a>
            </div>
        </div>
        <div class="col-md-6 fade-up fade-up-1">
            <div class="ocrs-card d-flex align-items-center gap-3">
                <span class="stat-icon green"><i class="bi bi-search"></i></span>
                <div class="flex-grow-1">
                    <h6 class="mb-1">Track a Report</h6>
                    <p class="mb-0" style="font-size:.82rem;color:var(--text-muted)">Check status by report number</p>
                </div>
                <a href="track.php" class="btn-ocrs-outline btn">Track</a>
            </div>
        </div>
    </div>

    <!-- Recent Reports -->
    <div class="ocrs-card fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2" style="color:var(--accent)"></i>Recent Reports</h5>
            <a href="my-reports.php" style="font-size:.83rem">View All</a>
        </div>

        <?php if ($reports->num_rows === 0): ?>
        <div class="text-center py-5" style="color:var(--text-muted)">
            <i class="bi bi-inbox fs-1 mb-2 d-block" style="color:var(--border)"></i>
            No reports filed yet. <a href="report.php">File your first report</a>.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="ocrs-table">
                <thead>
                    <tr>
                        <th>Report #</th>
                        <th>Crime Type</th>
                        <th>Date Filed</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php while($r = $reports->fetch_assoc()): ?>
                    <tr>
                        <td><span class="report-number"><?= htmlspecialchars($r['report_number']) ?></span></td>
                        <td><?= htmlspecialchars($r['crime_type']) ?></td>
                        <td><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                        <td><span class="status-badge priority-<?= $r['priority'] ?>"><?= ucfirst($r['priority']) ?></span></td>
                        <td><span class="status-badge status-<?= str_replace('_', '', $r['status']) ?>"><?= ucfirst(str_replace('_', ' ', $r['status'])) ?></span></td>
                        <td><a href="view-report.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ocrs-outline">View</a></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
