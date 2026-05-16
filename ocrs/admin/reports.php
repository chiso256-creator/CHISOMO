<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Reports – OCRS Admin</title>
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

// Filters
$status   = sanitize($_GET['status'] ?? '');
$priority = sanitize($_GET['priority'] ?? '');
$search   = sanitize($_GET['search'] ?? '');

$where = '1=1';
$params = [];
$types  = '';

if ($status)   { $where .= " AND r.status = ?";   $params[] = $status;   $types .= 's'; }
if ($priority) { $where .= " AND r.priority = ?";  $params[] = $priority; $types .= 's'; }
if ($search)   { $where .= " AND (r.report_number LIKE ? OR r.full_name LIKE ? OR r.crime_type LIKE ?)";
                 $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]); $types .= 'sss'; }

$sql = "SELECT r.*, u.full_name AS reporter FROM reports r LEFT JOIN users u ON r.user_id = u.id WHERE $where ORDER BY r.created_at DESC";
$stmt = $conn->prepare($sql);
if ($params) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$reports = $stmt->get_result();
?>

<nav class="ocrs-navbar">
    <button id="sidebarToggle" class="btn p-0 me-2 d-md-none" style="color:var(--text)"><i class="bi bi-list fs-4"></i></button>
    <a class="ocrs-brand" href="../index.php">
        <span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span>
        <span>OCRS <span class="sub d-none d-sm-inline">Admin</span></span>
    </a>
    <div class="ms-auto d-flex gap-2">
        <span style="font-size:.83rem;color:var(--text-muted)"><i class="bi bi-person-badge me-1"></i><?= htmlspecialchars($_SESSION['full_name']) ?></span>
        <a href="../logout.php" class="btn btn-sm" style="color:var(--text-muted)"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>

<aside class="ocrs-sidebar">
    <div class="nav-section">Admin Panel</div>
    <a href="dashboard.php" class="nav-link"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="reports.php" class="nav-link active"><i class="bi bi-file-text"></i> All Reports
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
        <h2>All Reports</h2>
        <p>Review, manage and update cybercrime reports.</p>
    </div>

    <!-- Filters -->
    <div class="ocrs-card mb-4 fade-up">
        <form method="GET" class="ocrs-form">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Report #, name, crime type..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option>
                        <option value="under_review" <?= $status==='under_review'?'selected':'' ?>>Under Review</option>
                        <option value="investigating" <?= $status==='investigating'?'selected':'' ?>>Investigating</option>
                        <option value="resolved" <?= $status==='resolved'?'selected':'' ?>>Resolved</option>
                        <option value="closed" <?= $status==='closed'?'selected':'' ?>>Closed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        <option value="">All Priorities</option>
                        <option value="low" <?= $priority==='low'?'selected':'' ?>>Low</option>
                        <option value="medium" <?= $priority==='medium'?'selected':'' ?>>Medium</option>
                        <option value="high" <?= $priority==='high'?'selected':'' ?>>High</option>
                        <option value="critical" <?= $priority==='critical'?'selected':'' ?>>Critical</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-ocrs btn w-100"><i class="bi bi-search me-1"></i>Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Reports Table -->
    <div class="ocrs-card fade-up">
        <div class="table-responsive">
            <table class="ocrs-table">
                <thead>
                    <tr>
                        <th>Report #</th>
                        <th>Reporter</th>
                        <th>Crime Type</th>
                        <th>Incident Date</th>
                        <th>Filed</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($reports->num_rows === 0): ?>
                <tr><td colspan="8" class="text-center py-5" style="color:var(--text-muted)">No reports found.</td></tr>
                <?php else: ?>
                <?php while($r = $reports->fetch_assoc()): ?>
                <tr>
                    <td><span class="report-number"><?= htmlspecialchars($r['report_number']) ?></span></td>
                    <td><?= htmlspecialchars($r['reporter'] ?? $r['full_name']) ?></td>
                    <td><?= htmlspecialchars($r['crime_type']) ?></td>
                    <td style="font-size:.82rem"><?= date('M d, Y', strtotime($r['incident_date'])) ?></td>
                    <td style="font-size:.82rem;color:var(--text-muted)"><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                    <td><span class="status-badge priority-<?= $r['priority'] ?>"><?= ucfirst($r['priority']) ?></span></td>
                    <td><span class="status-badge status-<?= str_replace('_','',$r['status']) ?>"><?= ucfirst(str_replace('_',' ',$r['status'])) ?></span></td>
                    <td><a href="view-report.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ocrs-outline">Manage</a></td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/main.js"></script>
</body>
</html>
