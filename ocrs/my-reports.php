<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Reports – OCRS</title>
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
$status = sanitize($_GET['status'] ?? '');

$where = 'user_id = ?';
$params = [$userId]; $types = 'i';
if ($status) { $where .= ' AND status = ?'; $params[] = $status; $types .= 's'; }

$stmt = $conn->prepare("SELECT * FROM reports WHERE $where ORDER BY created_at DESC");
$stmt->bind_param($types, ...$params);
$stmt->execute();
$reports = $stmt->get_result();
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
    <a href="my-reports.php" class="nav-link active"><i class="bi bi-file-text"></i> My Reports</a>
    <a href="track.php" class="nav-link"><i class="bi bi-search"></i> Track Report</a>
    <div class="nav-section mt-3">Account</div>
    <a href="profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
    <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<main class="ocrs-main">
    <div class="page-header fade-up d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div><h2>My Reports</h2><p>All cybercrime reports you have filed.</p></div>
        <a href="report.php" class="btn-ocrs btn"><i class="bi bi-plus-circle me-1"></i> New Report</a>
    </div>

    <!-- Filter -->
    <div class="mb-3 d-flex flex-wrap gap-2 fade-up">
        <a href="my-reports.php" class="btn btn-sm <?= !$status ? 'btn-ocrs' : 'btn-ocrs-outline' ?>">All</a>
        <a href="my-reports.php?status=pending" class="btn btn-sm <?= $status==='pending' ? 'btn-ocrs' : 'btn-ocrs-outline' ?>">Pending</a>
        <a href="my-reports.php?status=under_review" class="btn btn-sm <?= $status==='under_review' ? 'btn-ocrs' : 'btn-ocrs-outline' ?>">Under Review</a>
        <a href="my-reports.php?status=investigating" class="btn btn-sm <?= $status==='investigating' ? 'btn-ocrs' : 'btn-ocrs-outline' ?>">Investigating</a>
        <a href="my-reports.php?status=resolved" class="btn btn-sm <?= $status==='resolved' ? 'btn-ocrs' : 'btn-ocrs-outline' ?>">Resolved</a>
    </div>

    <div class="ocrs-card fade-up">
        <?php if ($reports->num_rows === 0): ?>
        <div class="text-center py-5" style="color:var(--text-muted)">
            <i class="bi bi-inbox fs-1 mb-2 d-block" style="color:var(--border)"></i>
            No reports <?= $status ? "with status \"$status\"" : "filed yet" ?>. <a href="report.php">File one now</a>.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="ocrs-table">
                <thead><tr><th>Report #</th><th>Crime Type</th><th>Incident Date</th><th>Filed On</th><th>Priority</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php while($r = $reports->fetch_assoc()): ?>
                <tr>
                    <td><span class="report-number"><?= htmlspecialchars($r['report_number']) ?></span></td>
                    <td><?= htmlspecialchars($r['crime_type']) ?></td>
                    <td><?= date('M d, Y', strtotime($r['incident_date'])) ?></td>
                    <td style="font-size:.82rem;color:var(--text-muted)"><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                    <td><span class="status-badge priority-<?= $r['priority'] ?>"><?= ucfirst($r['priority']) ?></span></td>
                    <td><span class="status-badge status-<?= str_replace('_','',$r['status']) ?>"><?= ucfirst(str_replace('_',' ',$r['status'])) ?></span></td>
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
