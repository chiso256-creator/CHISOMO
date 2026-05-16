<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' — Admin | CyberShield Malawi' : 'Admin Panel | CyberShield Malawi'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <?php if(isset($extraHead)) echo $extraHead; ?>
</head>
<body>

<!-- Admin Top Navbar -->
<nav class="admin-topnav">
    <div class="d-flex align-items-center gap-3">
        <button class="admin-menu-toggle d-lg-none" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <div class="d-flex align-items-center gap-2">
            <div class="brand-icon" style="width:32px;height:32px;font-size:1rem">
                <i class="bi bi-shield-shaded"></i>
            </div>
            <div>
                <span style="font-family:var(--font-heading);font-size:0.95rem;font-weight:700;color:#fff;letter-spacing:1px">CyberShield</span>
                <span style="font-size:10px;color:#6e8aad;letter-spacing:1px;margin-left:4px">ADMIN</span>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <!-- System status -->
        <div class="d-none d-md-flex align-items-center gap-2 px-3 py-1 rounded-2" style="background:rgba(0,255,136,0.05);border:1px solid rgba(0,255,136,0.15)">
            <span class="status-dot"></span>
            <span style="font-size:11px;color:#00ff88;letter-spacing:1px">ONLINE</span>
        </div>

        <a href="../index.php" class="btn btn-sm" style="background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);color:#00d4ff;font-size:12px;border-radius:8px">
            <i class="bi bi-box-arrow-up-right me-1"></i>Public Portal
        </a>

        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 p-2" style="background:rgba(0,212,255,0.06);border:1px solid rgba(0,212,255,0.15);border-radius:10px" data-bs-toggle="dropdown">
                <div style="width:28px;height:28px;background:var(--cs-gradient-1);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:white;font-family:var(--font-heading)">
                    <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
                </div>
                <div class="d-none d-md-block text-start">
                    <div style="font-size:12px;font-weight:600;color:#e8f0f8"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></div>
                    <div style="font-size:10px;color:#6e8aad;text-transform:capitalize"><?php echo str_replace('_',' ',$_SESSION['admin_role'] ?? 'Admin'); ?></div>
                </div>
                <i class="bi bi-chevron-down" style="color:#6e8aad;font-size:10px"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end glass-dropdown mt-1">
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Layout wrapper -->
<div class="admin-layout">

<!-- Sidebar -->
<aside class="admin-sidebar-nav" id="adminSidebar">
    <div class="admin-nav-section">Overview</div>
    <a href="dashboard.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':''; ?>">
        <i class="bi bi-speedometer2 nav-icon"></i> Dashboard
    </a>

    <div class="admin-nav-section">Complaints</div>
    <a href="complaints.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF'])=='complaints.php'?'active':''; ?>">
        <i class="bi bi-folder2-open nav-icon"></i> All Complaints
    </a>
    <a href="complaints.php?status=pending" class="admin-nav-link">
        <i class="bi bi-clock nav-icon"></i> Pending
        <?php
        $pcount = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='pending'")->fetch_assoc()['c'];
        if($pcount > 0): ?>
        <span style="margin-left:auto;background:#f5a623;color:#000;border-radius:10px;padding:1px 8px;font-size:10px;font-weight:700"><?php echo $pcount; ?></span>
        <?php endif; ?>
    </a>
    <a href="complaints.php?status=investigating" class="admin-nav-link">
        <i class="bi bi-search nav-icon"></i> Investigating
    </a>
    <a href="complaints.php?status=resolved" class="admin-nav-link">
        <i class="bi bi-check2-circle nav-icon"></i> Resolved
    </a>

    <div class="admin-nav-section">Management</div>
    <a href="users.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF'])=='users.php'?'active':''; ?>">
        <i class="bi bi-people nav-icon"></i> Users
    </a>
    <a href="evidence.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF'])=='evidence.php'?'active':''; ?>">
        <i class="bi bi-paperclip nav-icon"></i> Evidence Files
    </a>

    <div class="admin-nav-section" style="margin-top:auto">Links</div>
    <a href="../index.php" class="admin-nav-link" target="_blank">
        <i class="bi bi-box-arrow-up-right nav-icon"></i> Public Site
    </a>
    <a href="logout.php" class="admin-nav-link" style="color:rgba(255,77,109,0.6)">
        <i class="bi bi-box-arrow-right nav-icon"></i> Logout
    </a>
</aside>

<!-- Main content area -->
<main class="admin-main">
