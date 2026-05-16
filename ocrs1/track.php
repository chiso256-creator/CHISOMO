<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Track Report – OCRS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$report = null;
$error  = '';
$ref    = sanitize($_GET['ref'] ?? '');

if ($ref) {
    $stmt = $conn->prepare("SELECT r.*, u.full_name AS officer FROM reports r LEFT JOIN users u ON r.assigned_to = u.id WHERE r.report_number = ?");
    $stmt->bind_param('s', $ref);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $report = $result->fetch_assoc();
    } else {
        $error = 'No report found with that reference number.';
    }
}

$statusSteps = ['pending', 'under_review', 'investigating', 'resolved'];
$statusLabels = ['Pending', 'Under Review', 'Investigating', 'Resolved'];
$currentStep  = array_search($report['status'] ?? 'pending', $statusSteps);
?>

<nav class="ocrs-navbar">
    <a class="ocrs-brand" href="index.php">
        <span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span>
        <span>OCRS</span>
    </a>
    <div class="ms-auto d-flex gap-2">
        <?php if (isLoggedIn()): ?>
        <a href="dashboard.php" class="btn-ocrs-outline btn">Dashboard</a>
        <?php else: ?>
        <a href="login.php" class="btn-ocrs-outline btn">Login</a>
        <a href="report.php" class="btn-ocrs btn">File Report</a>
        <?php endif; ?>
    </div>
</nav>

<div class="ocrs-main" style="margin-left:0;max-width:760px;margin:0 auto;padding:2rem 1.5rem">
    <div class="page-header fade-up">
        <h2><i class="bi bi-search me-2" style="color:var(--accent)"></i>Track Your Report</h2>
        <p>Enter your report number to view its current status.</p>
    </div>

    <div class="ocrs-card mb-4 fade-up">
        <form method="GET" class="ocrs-form">
            <div class="row g-3 align-items-end">
                <div class="col">
                    <label class="form-label">Report Reference Number</label>
                    <input type="text" name="ref" class="form-control mono" placeholder="OCRS-2024-00001" value="<?= htmlspecialchars($ref) ?>" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn-ocrs btn"><i class="bi bi-search me-1"></i> Search</button>
                </div>
            </div>
        </form>
    </div>

    <?php if ($error): ?>
    <div class="ocrs-alert alert-danger fade-up"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($report): ?>
    <div class="ocrs-card fade-up">
        <!-- Header -->
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-4">
            <div>
                <div class="report-number mb-1"><?= htmlspecialchars($report['report_number']) ?></div>
                <h5 class="mb-0"><?= htmlspecialchars($report['crime_type']) ?></h5>
                <div style="font-size:.82rem;color:var(--text-muted)">Filed on <?= date('F d, Y', strtotime($report['created_at'])) ?></div>
            </div>
            <div class="d-flex flex-column align-items-end gap-1">
                <span class="status-badge status-<?= str_replace('_', '', $report['status']) ?>"><?= ucfirst(str_replace('_',' ',$report['status'])) ?></span>
                <span class="status-badge priority-<?= $report['priority'] ?>"><?= ucfirst($report['priority']) ?> Priority</span>
            </div>
        </div>

        <!-- Progress Bar -->
        <?php if ($report['status'] !== 'closed'): ?>
        <div class="mb-4">
            <div class="d-flex justify-content-between mb-2">
                <?php foreach ($statusLabels as $i => $label): ?>
                <div class="text-center" style="flex:1; font-size:.72rem; font-weight:<?= $i <= $currentStep ? '700' : '400' ?>; color:<?= $i <= $currentStep ? 'var(--accent)' : 'var(--muted)' ?>">
                    <div style="width:28px;height:28px;border-radius:50%;background:<?= $i <= $currentStep ? 'var(--accent)' : 'var(--border)' ?>;color:<?= $i <= $currentStep ? 'var(--primary)' : 'var(--muted)' ?>;display:flex;align-items:center;justify-content:center;margin:0 auto .3rem;font-size:.8rem;font-weight:700">
                        <?= $i < $currentStep ? '<i class="bi bi-check"></i>' : ($i + 1) ?>
                    </div>
                    <?= $label ?>
                </div>
                <?php if ($i < count($statusLabels)-1): ?>
                <div style="flex:1;height:2px;background:<?= $i < $currentStep ? 'var(--accent)' : 'var(--border)' ?>;margin-top:14px;"></div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <hr class="ocrs-divider">

        <!-- Details -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div style="font-size:.78rem;color:var(--text-muted)" class="mb-1">Incident Date</div>
                <div><?= date('F d, Y', strtotime($report['incident_date'])) ?><?= $report['incident_time'] ? ' at ' . $report['incident_time'] : '' ?></div>
            </div>
            <?php if ($report['location']): ?>
            <div class="col-md-6">
                <div style="font-size:.78rem;color:var(--text-muted)" class="mb-1">Location / Platform</div>
                <div><?= htmlspecialchars($report['location']) ?></div>
            </div>
            <?php endif; ?>
            <?php if ($report['officer']): ?>
            <div class="col-md-6">
                <div style="font-size:.78rem;color:var(--text-muted)" class="mb-1">Assigned Officer</div>
                <div><?= htmlspecialchars($report['officer']) ?></div>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($report['admin_notes']): ?>
        <div class="ocrs-alert alert-info mt-2">
            <i class="bi bi-chat-dots-fill"></i>
            <div><strong>Note from investigators:</strong><br><?= nl2br(htmlspecialchars($report['admin_notes'])) ?></div>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="text-center mt-4" style="font-size:.83rem;color:var(--text-muted)">
        <a href="index.php"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
