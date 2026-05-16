<?php
// view-report.php - User view of their own report
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM reports WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();
if (!$report) { header('Location: my-reports.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report <?= htmlspecialchars($report['report_number']) ?> – OCRS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="ocrs-navbar">
    <button id="sidebarToggle" class="btn p-0 me-2 d-md-none" style="color:var(--text)"><i class="bi bi-list fs-4"></i></button>
    <a class="ocrs-brand" href="index.php"><span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span><span>OCRS</span></a>
    <div class="ms-auto d-flex gap-2">
        <button id="printReport" class="btn btn-sm btn-ocrs-outline"><i class="bi bi-printer me-1"></i>Print</button>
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
    <div class="page-header fade-up">
        <a href="my-reports.php" style="font-size:.82rem;color:var(--text-muted)"><i class="bi bi-arrow-left me-1"></i>My Reports</a>
        <h2 class="mt-1"><?= htmlspecialchars($report['report_number']) ?></h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="ocrs-card fade-up">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
                    <div>
                        <h5 class="mb-1"><?= htmlspecialchars($report['crime_type']) ?></h5>
                        <div style="font-size:.82rem;color:var(--text-muted)">Filed on <?= date('F d, Y', strtotime($report['created_at'])) ?></div>
                    </div>
                    <div class="d-flex gap-2 align-items-start">
                        <span class="status-badge status-<?= str_replace('_','',$report['status']) ?>"><?= ucfirst(str_replace('_',' ',$report['status'])) ?></span>
                        <span class="status-badge priority-<?= $report['priority'] ?>"><?= ucfirst($report['priority']) ?></span>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Incident Date</div><div><?= date('F d, Y', strtotime($report['incident_date'])) ?></div></div>
                    <?php if ($report['location']): ?><div class="col-md-6"><div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Platform / Location</div><div><?= htmlspecialchars($report['location']) ?></div></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Description</div>
                    <div style="background:var(--primary);border-radius:8px;padding:1rem;font-size:.88rem;line-height:1.7"><?= nl2br(htmlspecialchars($report['description'])) ?></div>
                </div>
                <?php if ($report['suspect_info']): ?>
                <div class="mb-3">
                    <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Suspect Info Provided</div>
                    <div style="background:var(--primary);border-radius:8px;padding:1rem;font-size:.88rem"><?= nl2br(htmlspecialchars($report['suspect_info'])) ?></div>
                </div>
                <?php endif; ?>
                <?php if ($report['evidence_file']): ?>
                <div>
                    <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Evidence Attached</div>
                    <span style="font-size:.85rem"><i class="bi bi-paperclip me-1"></i><?= htmlspecialchars($report['evidence_file']) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ocrs-card fade-up fade-up-1 mb-3">
                <h6 class="mb-3" style="color:var(--text-muted);font-size:.78rem;letter-spacing:.08em;text-transform:uppercase">Investigator Updates</h6>
                <?php if ($report['admin_notes']): ?>
                <div class="ocrs-alert alert-info">
                    <i class="bi bi-chat-dots-fill"></i>
                    <div><?= nl2br(htmlspecialchars($report['admin_notes'])) ?></div>
                </div>
                <?php else: ?>
                <div style="color:var(--text-muted);font-size:.85rem">No notes from investigators yet. Check back later.</div>
                <?php endif; ?>
            </div>
            <div class="ocrs-card fade-up fade-up-2">
                <div style="font-size:.75rem;color:var(--text-muted)" class="mb-1">Report Reference</div>
                <div class="report-number mb-3"><?= htmlspecialchars($report['report_number']) ?></div>
                <a href="track.php?ref=<?= urlencode($report['report_number']) ?>" class="btn-ocrs-outline btn w-100">
                    <i class="bi bi-search me-1"></i> Track Public Status
                </a>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
