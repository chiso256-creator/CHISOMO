<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Report – OCRS Admin</title>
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

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: reports.php'); exit; }

$stmt = $conn->prepare("SELECT r.*, u.full_name AS reporter, u.email AS reporter_email FROM reports r LEFT JOIN users u ON r.user_id = u.id WHERE r.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();
if (!$report) { header('Location: reports.php'); exit; }

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus   = sanitize($_POST['status'] ?? '');
    $newPriority = sanitize($_POST['priority'] ?? '');
    $adminNotes  = sanitize($_POST['admin_notes'] ?? '');
    $assignedTo  = (int)($_POST['assigned_to'] ?? 0);

    $update = $conn->prepare("UPDATE reports SET status=?, priority=?, admin_notes=?, assigned_to=? WHERE id=?");
    $assignedTo = $assignedTo ?: null;
    $update->bind_param('sssii', $newStatus, $newPriority, $adminNotes, $assignedTo, $id);
    if ($update->execute()) {
        $success = 'Report updated successfully.';
        // Refresh
        $stmt->execute();
        $report = $stmt->get_result()->fetch_assoc();
    } else {
        $error = 'Update failed.';
    }
}

// Get admin users for assignment
$admins = $conn->query("SELECT id, full_name FROM users WHERE role = 'admin'");
$pending = $conn->query("SELECT COUNT(*) as c FROM reports WHERE status='pending'")->fetch_assoc()['c'];
?>

<nav class="ocrs-navbar">
    <button id="sidebarToggle" class="btn p-0 me-2 d-md-none" style="color:var(--text)"><i class="bi bi-list fs-4"></i></button>
    <a class="ocrs-brand" href="../index.php">
        <span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span>
        <span>OCRS <span class="sub">Admin</span></span>
    </a>
    <div class="ms-auto d-flex gap-2">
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
    <a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<main class="ocrs-main">
    <div class="page-header fade-up d-flex flex-wrap align-items-start justify-content-between gap-2">
        <div>
            <a href="reports.php" style="font-size:.82rem;color:var(--text-muted)"><i class="bi bi-arrow-left me-1"></i>All Reports</a>
            <h2 class="mt-1 mb-0"><?= htmlspecialchars($report['report_number']) ?></h2>
            <p><?= htmlspecialchars($report['crime_type']) ?></p>
        </div>
        <div class="d-flex gap-2">
            <span class="status-badge status-<?= str_replace('_','',$report['status']) ?>"><?= ucfirst(str_replace('_',' ',$report['status'])) ?></span>
            <span class="status-badge priority-<?= $report['priority'] ?>"><?= ucfirst($report['priority']) ?> Priority</span>
        </div>
    </div>

    <?php if ($success): ?>
    <div class="ocrs-alert alert-success mb-3 auto-dismiss fade-up"><i class="bi bi-check-circle-fill"></i> <?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="ocrs-alert alert-danger mb-3 auto-dismiss fade-up"><i class="bi bi-exclamation-circle-fill"></i> <?= $error ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Left: Report Details -->
        <div class="col-lg-7">
            <div class="ocrs-card fade-up mb-4">
                <h6 class="mb-3" style="color:var(--text-muted);font-size:.78rem;text-transform:uppercase;letter-spacing:.08em">Reporter Information</h6>
                <div class="row g-2 mb-4">
                    <div class="col-6"><div style="font-size:.75rem;color:var(--text-muted)">Full Name</div><div><?= htmlspecialchars($report['full_name']) ?></div></div>
                    <div class="col-6"><div style="font-size:.75rem;color:var(--text-muted)">Email</div><div><?= htmlspecialchars($report['email']) ?></div></div>
                    <?php if ($report['phone']): ?><div class="col-6"><div style="font-size:.75rem;color:var(--text-muted)">Phone</div><div><?= htmlspecialchars($report['phone']) ?></div></div><?php endif; ?>
                </div>

                <hr class="ocrs-divider">
                <h6 class="mb-3" style="color:var(--text-muted);font-size:.78rem;text-transform:uppercase;letter-spacing:.08em">Incident Details</h6>
                <div class="row g-2 mb-3">
                    <div class="col-6"><div style="font-size:.75rem;color:var(--text-muted)">Crime Type</div><div><?= htmlspecialchars($report['crime_type']) ?></div></div>
                    <div class="col-6"><div style="font-size:.75rem;color:var(--text-muted)">Date of Incident</div><div><?= date('M d, Y', strtotime($report['incident_date'])) ?><?= $report['incident_time'] ? ' · ' . $report['incident_time'] : '' ?></div></div>
                    <?php if ($report['location']): ?><div class="col-12"><div style="font-size:.75rem;color:var(--text-muted)">Location / Platform</div><div><?= htmlspecialchars($report['location']) ?></div></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Description</div>
                    <div style="background:var(--primary);border-radius:8px;padding:1rem;font-size:.88rem;line-height:1.7"><?= nl2br(htmlspecialchars($report['description'])) ?></div>
                </div>
                <?php if ($report['suspect_info']): ?>
                <div class="mb-3">
                    <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Suspect Information</div>
                    <div style="background:var(--primary);border-radius:8px;padding:1rem;font-size:.88rem"><?= nl2br(htmlspecialchars($report['suspect_info'])) ?></div>
                </div>
                <?php endif; ?>
                <?php if ($report['evidence_file']): ?>
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Evidence File</div>
                    <a href="../uploads/<?= htmlspecialchars($report['evidence_file']) ?>" target="_blank" class="btn-ocrs-outline btn btn-sm">
                        <i class="bi bi-paperclip me-1"></i><?= htmlspecialchars($report['evidence_file']) ?>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Admin Actions -->
        <div class="col-lg-5">
            <div class="ocrs-card fade-up fade-up-1">
                <h6 class="mb-3" style="color:var(--text-muted);font-size:.78rem;text-transform:uppercase;letter-spacing:.08em">Update Report</h6>
                <form method="POST" class="ocrs-form">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="pending"       <?= $report['status']==='pending'?'selected':'' ?>>Pending</option>
                            <option value="under_review"  <?= $report['status']==='under_review'?'selected':'' ?>>Under Review</option>
                            <option value="investigating" <?= $report['status']==='investigating'?'selected':'' ?>>Investigating</option>
                            <option value="resolved"      <?= $report['status']==='resolved'?'selected':'' ?>>Resolved</option>
                            <option value="closed"        <?= $report['status']==='closed'?'selected':'' ?>>Closed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="low"      <?= $report['priority']==='low'?'selected':'' ?>>Low</option>
                            <option value="medium"   <?= $report['priority']==='medium'?'selected':'' ?>>Medium</option>
                            <option value="high"     <?= $report['priority']==='high'?'selected':'' ?>>High</option>
                            <option value="critical" <?= $report['priority']==='critical'?'selected':'' ?>>Critical</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assign To Officer</label>
                        <select name="assigned_to" class="form-select">
                            <option value="">-- Unassigned --</option>
                            <?php while($a = $admins->fetch_assoc()): ?>
                            <option value="<?= $a['id'] ?>" <?= $report['assigned_to']==$a['id']?'selected':'' ?>><?= htmlspecialchars($a['full_name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Investigator Notes (visible to reporter)</label>
                        <textarea name="admin_notes" class="form-control" rows="4" placeholder="Add notes, updates, or findings..."><?= htmlspecialchars($report['admin_notes'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn-ocrs btn w-100"><i class="bi bi-check-lg me-1"></i> Update Report</button>
                </form>
            </div>

            <div class="ocrs-card mt-3 fade-up fade-up-2">
                <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Report Filed</div>
                <div class="mb-2"><?= date('F d, Y \a\t H:i', strtotime($report['created_at'])) ?></div>
                <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Last Updated</div>
                <div><?= date('F d, Y \a\t H:i', strtotime($report['updated_at'])) ?></div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/main.js"></script>
</body>
</html>
