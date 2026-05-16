<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Analytics – OCRS Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body>
<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
requireLogin();
requireAdmin();

$pending = $conn->query("SELECT COUNT(*) as c FROM reports WHERE status='pending'")->fetch_assoc()['c'];

// Crime type breakdown
$crimeData = $conn->query("SELECT crime_type, COUNT(*) as c FROM reports GROUP BY crime_type ORDER BY c DESC");
$crimeTypes = []; $crimeCounts = [];
while ($row = $crimeData->fetch_assoc()) { $crimeTypes[] = $row['crime_type']; $crimeCounts[] = $row['c']; }

// Status breakdown
$statusData = $conn->query("SELECT status, COUNT(*) as c FROM reports GROUP BY status");
$statusLabels = []; $statusCounts = [];
while ($row = $statusData->fetch_assoc()) { $statusLabels[] = ucfirst(str_replace('_', ' ', $row['status'])); $statusCounts[] = $row['c']; }

// Monthly trend (last 6 months)
$monthData = $conn->query("SELECT DATE_FORMAT(created_at, '%b %Y') as month, COUNT(*) as c FROM reports WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY YEAR(created_at), MONTH(created_at) ORDER BY created_at");
$months = []; $monthCounts = [];
while ($row = $monthData->fetch_assoc()) { $months[] = $row['month']; $monthCounts[] = $row['c']; }

// Priority breakdown
$priorityData = $conn->query("SELECT priority, COUNT(*) as c FROM reports GROUP BY priority");
$priorityLabels = []; $priorityCounts = [];
while ($row = $priorityData->fetch_assoc()) { $priorityLabels[] = ucfirst($row['priority']); $priorityCounts[] = $row['c']; }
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
    <a href="users.php" class="nav-link"><i class="bi bi-people"></i> Users</a>
    <a href="analytics.php" class="nav-link active"><i class="bi bi-bar-chart"></i> Analytics</a>
    <div class="nav-section mt-3">System</div>
    <a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<main class="ocrs-main">
    <div class="page-header fade-up"><h2>Analytics</h2><p>Cybercrime reporting statistics and trends.</p></div>

    <div class="row g-4">
        <!-- Monthly Trend -->
        <div class="col-12 fade-up">
            <div class="ocrs-card">
                <h5 class="mb-3"><i class="bi bi-graph-up me-2" style="color:var(--accent)"></i>Monthly Reports – Last 6 Months</h5>
                <canvas id="monthChart" height="80"></canvas>
            </div>
        </div>

        <!-- Crime Types -->
        <div class="col-lg-6 fade-up fade-up-1">
            <div class="ocrs-card">
                <h5 class="mb-3"><i class="bi bi-pie-chart me-2" style="color:var(--accent)"></i>Reports by Crime Type</h5>
                <canvas id="crimeChart"></canvas>
            </div>
        </div>

        <!-- Status -->
        <div class="col-lg-3 fade-up fade-up-2">
            <div class="ocrs-card">
                <h5 class="mb-3"><i class="bi bi-circle-half me-2" style="color:var(--accent)"></i>By Status</h5>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Priority -->
        <div class="col-lg-3 fade-up fade-up-3">
            <div class="ocrs-card">
                <h5 class="mb-3"><i class="bi bi-exclamation-diamond me-2" style="color:var(--accent)"></i>By Priority</h5>
                <canvas id="priorityChart"></canvas>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/main.js"></script>
<script>
const chartDefaults = {
    color: '#8395b8',
    borderColor: '#1e2d4a',
    font: { family: 'Space Grotesk' }
};
Chart.defaults.color = chartDefaults.color;
Chart.defaults.font.family = 'Space Grotesk';

// Monthly
new Chart(document.getElementById('monthChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Reports',
            data: <?= json_encode($monthCounts) ?>,
            backgroundColor: 'rgba(0,212,255,.25)',
            borderColor: '#00d4ff',
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { x: { grid: { color: '#1e2d4a' } }, y: { grid: { color: '#1e2d4a' }, beginAtZero: true } } }
});

// Crime types
new Chart(document.getElementById('crimeChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($crimeTypes) ?>,
        datasets: [{ data: <?= json_encode($crimeCounts) ?>, backgroundColor: ['#00d4ff','#00e5a0','#ffb700','#ff3b5c','#0099bb','#6c7a95','#ff8c42','#a8dadc','#4a90d9','#c9c9ff'], borderWidth: 0 }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { padding: 12 } } } }
});

// Status
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($statusLabels) ?>,
        datasets: [{ data: <?= json_encode($statusCounts) ?>, backgroundColor: ['#ffb700','#00d4ff','#ff8c42','#00e5a0','#6c7a95'], borderWidth: 0 }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { padding: 10 } } } }
});

// Priority
new Chart(document.getElementById('priorityChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($priorityLabels) ?>,
        datasets: [{ data: <?= json_encode($priorityCounts) ?>, backgroundColor: ['#00e5a0','#00d4ff','#ffb700','#ff3b5c'], borderWidth: 0 }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { padding: 10 } } } }
});
</script>
</body>
</html>
