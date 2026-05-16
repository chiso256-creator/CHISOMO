<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | CyberShield Malawi' : 'CyberShield Malawi - Cybercrime Reporting Portal'; ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>assets/css/style.css" rel="stylesheet">
    <?php if(isset($extraHead)) echo $extraHead; ?>
</head>
<body>

<!-- Top bar -->
<div class="topbar">
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-telephone-fill me-1"></i> Emergency: +265 01 788 888</span>
                <span class="d-none d-md-inline"><i class="bi bi-envelope-fill me-1"></i> report@cybershield.mw</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-md-inline"><i class="bi bi-clock me-1"></i> 24/7 Active Monitoring</span>
                <span class="status-dot"></span>
                <span class="text-success small">SYSTEM ONLINE</span>
            </div>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg main-navbar sticky-top">
    <div class="container-fluid px-4">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>index.php">
            <div class="brand-icon">
                <i class="bi bi-shield-shaded"></i>
            </div>
            <div>
                <div class="brand-name">CyberShield</div>
                <div class="brand-tld">Malawi<span>.mw</span></div>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <i class="bi bi-list text-white fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>index.php">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'report.php') ? 'active' : ''; ?>" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>report.php">
                        <i class="bi bi-exclamation-triangle me-1"></i>Report Crime
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'track.php') ? 'active' : ''; ?>" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>track.php">
                        <i class="bi bi-search me-1"></i>Track Complaint
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'upload_evidence.php') ? 'active' : ''; ?>" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>upload_evidence.php">
                        <i class="bi bi-upload me-1"></i>Upload Evidence
                    </a>
                </li>
                <?php if(isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>dashboard.php">
                        <i class="bi bi-grid me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle user-nav" href="#" data-bs-toggle="dropdown">
                        <div class="user-avatar-sm"><?php echo strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)); ?></div>
                        <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end glass-dropdown">
                        <li><a class="dropdown-item" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>dashboard.php"><i class="bi bi-grid me-2"></i>My Dashboard</a></li>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li><a class="dropdown-item text-danger" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'login.php') ? 'active' : ''; ?>" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>login.php">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                </li>
                <li class="nav-item ms-1">
                    <a class="btn btn-cyber-primary btn-sm px-3" href="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>register.php">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
