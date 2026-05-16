<?php
// ── includes/header.php ───────────────────────────────────────
$pageTitle = $pageTitle ?? 'LearnHub';

// Build mobile bottom nav items based on role
$mobileNavItems = [];
if (isLoggedIn()) {
    $mobileNavItems[] = ['href'=>'/lms/index.php',                          'icon'=>'bi-house-door',      'label'=>'Home'];
    $mobileNavItems[] = ['href'=>'/lms/pages/courses/browse.php',           'icon'=>'bi-grid-3x3-gap',    'label'=>'Courses'];
    if (isStudent()) {
        $mobileNavItems[] = ['href'=>'/lms/pages/student/dashboard.php',    'icon'=>'bi-journal-bookmark','label'=>'Learning'];
        $mobileNavItems[] = ['href'=>'/lms/pages/student/quiz_history.php', 'icon'=>'bi-bar-chart',       'label'=>'Results'];
        $mobileNavItems[] = ['href'=>'/lms/pages/student/profile.php',      'icon'=>'bi-person-circle',   'label'=>'Profile'];
    } elseif (isInstructor()) {
        $mobileNavItems[] = ['href'=>'/lms/pages/instructor/dashboard.php', 'icon'=>'bi-speedometer2',    'label'=>'Dashboard'];
        $mobileNavItems[] = ['href'=>'/lms/pages/instructor/students.php',  'icon'=>'bi-people',          'label'=>'Students'];
        $mobileNavItems[] = ['href'=>'/lms/pages/instructor/profile.php',   'icon'=>'bi-person-circle',   'label'=>'Profile'];
    } elseif (isAdmin()) {
        $mobileNavItems[] = ['href'=>'/lms/pages/admin/dashboard.php',      'icon'=>'bi-shield-check',    'label'=>'Admin'];
    }
} else {
    $mobileNavItems[] = ['href'=>'/lms/index.php',                          'icon'=>'bi-house-door',      'label'=>'Home'];
    $mobileNavItems[] = ['href'=>'/lms/pages/courses/browse.php',           'icon'=>'bi-grid-3x3-gap',    'label'=>'Courses'];
    $mobileNavItems[] = ['href'=>'/lms/pages/auth/login.php',               'icon'=>'bi-box-arrow-in-right','label'=>'Login'];
    $mobileNavItems[] = ['href'=>'/lms/pages/auth/register.php',            'icon'=>'bi-person-plus',     'label'=>'Join'];
}

$currentPath = $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#0A0A0A">
<title><?= e($pageTitle) ?> — LearnHub</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="/lms/assets/css/style.css">
</head>
<body<?= isLoggedIn() ? ' class="has-bottom-nav"' : '' ?>>

<!-- ── NAVBAR ─────────────────────────────────────────────────── -->
<nav class="navbar">
  <a href="/lms/index.php" class="brand">
    <i class="bi bi-mortarboard-fill"></i>
    <span>Learn<span class="brand-accent">Hub</span></span>
  </a>

  <!-- Desktop links -->
  <div class="nav-center">
    <a href="/lms/pages/courses/browse.php"><i class="bi bi-grid-3x3-gap"></i> Browse Courses</a>
    <?php if (isLoggedIn()): ?>
      <?php if (isStudent()): ?>
        <a href="/lms/pages/student/dashboard.php"><i class="bi bi-journal-bookmark"></i> My Learning</a>
      <?php elseif (isInstructor()): ?>
        <a href="/lms/pages/instructor/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="/lms/pages/instructor/course_create.php"><i class="bi bi-plus-circle"></i> New Course</a>
      <?php elseif (isAdmin()): ?>
        <a href="/lms/pages/admin/dashboard.php"><i class="bi bi-shield-check"></i> Admin Panel</a>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <!-- Desktop right -->
  <div class="nav-right">
    <?php if (isLoggedIn()): ?>
      <span style="color:rgba(255,255,255,.42);font-size:.8rem;display:flex;align-items:center;gap:.3rem">
        <i class="bi bi-person-circle" style="color:var(--sky)"></i>
        <?= e($_SESSION['full_name'] ?? 'User') ?>
      </span>
      <a href="/lms/pages/auth/logout.php" class="btn-nav-cta">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    <?php else: ?>
      <a href="/lms/pages/auth/login.php" style="color:rgba(255,255,255,.62)">Login</a>
      <a href="/lms/pages/auth/register.php" class="btn-nav-cta">
        <i class="bi bi-rocket-takeoff"></i> Get Started
      </a>
    <?php endif; ?>
  </div>

  <!-- Hamburger (mobile only) -->
  <button class="hamburger" id="hamburgerBtn" aria-label="Open menu" aria-expanded="false">
    <i class="bi bi-list"></i>
  </button>
</nav>

<!-- ── MOBILE DRAWER ───────────────────────────────────────────── -->
<div class="mobile-drawer" id="mobileDrawer" role="dialog" aria-modal="true" aria-label="Navigation menu">
  <div class="drawer-overlay" id="drawerOverlay"></div>
  <div class="drawer-panel">

    <div class="drawer-header">
      <div class="brand">
        <i class="bi bi-mortarboard-fill"></i>
        <span>Learn<span>Hub</span></span>
      </div>
      <button class="drawer-close" id="drawerClose" aria-label="Close menu">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <?php if (isLoggedIn()): ?>
      <div class="drawer-user">
        <div class="drawer-avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'U',0,1)) ?></div>
        <div>
          <div class="drawer-name"><?= e($_SESSION['full_name'] ?? '') ?></div>
          <div class="drawer-role"><?= ucfirst($_SESSION['role']) ?></div>
        </div>
      </div>
    <?php endif; ?>

    <div class="drawer-nav">
      <!-- Common -->
      <a href="/lms/index.php"><i class="bi bi-house-door"></i> Home</a>
      <a href="/lms/pages/courses/browse.php"><i class="bi bi-grid-3x3-gap"></i> Browse Courses</a>

      <?php if (isLoggedIn()): ?>
        <div class="drawer-divider"></div>
        <div class="drawer-section-label">My Account</div>

        <?php if (isStudent()): ?>
          <a href="/lms/pages/student/dashboard.php"><i class="bi bi-journal-bookmark"></i> My Learning</a>
          <a href="/lms/pages/student/quiz_history.php"><i class="bi bi-bar-chart"></i> Quiz Results</a>
          <a href="/lms/pages/student/profile.php"><i class="bi bi-person-gear"></i> My Profile</a>
        <?php elseif (isInstructor()): ?>
          <a href="/lms/pages/instructor/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
          <a href="/lms/pages/instructor/course_create.php"><i class="bi bi-plus-circle"></i> New Course</a>
          <a href="/lms/pages/instructor/students.php"><i class="bi bi-people"></i> My Students</a>
          <a href="/lms/pages/instructor/quiz_stats.php"><i class="bi bi-bar-chart-line"></i> Quiz Stats</a>
          <a href="/lms/pages/instructor/profile.php"><i class="bi bi-person-gear"></i> Profile</a>
        <?php elseif (isAdmin()): ?>
          <a href="/lms/pages/admin/dashboard.php"><i class="bi bi-shield-check"></i> Admin Panel</a>
        <?php endif; ?>

      <?php else: ?>
        <div class="drawer-divider"></div>
        <a href="/lms/pages/auth/login.php" style="background:rgba(56,189,248,.1);color:var(--sky);margin-bottom:.35rem">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
        <a href="/lms/pages/auth/register.php" style="background:var(--sky);color:var(--black);font-weight:700">
          <i class="bi bi-rocket-takeoff"></i> Get Started — Free
        </a>
      <?php endif; ?>
    </div>

    <?php if (isLoggedIn()): ?>
      <div class="drawer-footer">
        <a href="/lms/pages/auth/logout.php">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- ── MOBILE BOTTOM NAV ────────────────────────────────────────── -->
<?php if (count($mobileNavItems) > 0): ?>
  <nav class="mobile-bottom-nav" aria-label="Mobile navigation">
    <?php foreach ($mobileNavItems as $item):
      $isActive = strpos($currentPath, $item['href']) !== false && $item['href'] !== '/lms/index.php';
      if ($item['href'] === '/lms/index.php') $isActive = ($currentPath === '/lms/index.php' || $currentPath === '/lms/');
    ?>
      <a href="<?= $item['href'] ?>" class="<?= $isActive ? 'active' : '' ?>">
        <i class="bi <?= $item['icon'] ?>"></i>
        <span><?= $item['label'] ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
<?php endif; ?>

<!-- ── HAMBURGER SCRIPT ─────────────────────────────────────────── -->
<script>
(function() {
  var btn     = document.getElementById('hamburgerBtn');
  var drawer  = document.getElementById('mobileDrawer');
  var overlay = document.getElementById('drawerOverlay');
  var closeBtn= document.getElementById('drawerClose');
  var body    = document.body;

  function openDrawer() {
    drawer.classList.add('open');
    btn.setAttribute('aria-expanded', 'true');
    body.style.overflow = 'hidden';
    // Mark active drawer link
    var path = window.location.href;
    drawer.querySelectorAll('.drawer-nav a').forEach(function(a) {
      a.classList.remove('active');
      if (a.href && path.includes(a.getAttribute('href').split('?')[0].split('/').pop())) {
        a.classList.add('active');
      }
    });
  }
  function closeDrawer() {
    drawer.classList.remove('open');
    btn.setAttribute('aria-expanded', 'false');
    body.style.overflow = '';
  }

  if (btn)     btn.addEventListener('click', openDrawer);
  if (closeBtn)closeBtn.addEventListener('click', closeDrawer);
  if (overlay) overlay.addEventListener('click', closeDrawer);

  // Close on Escape
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDrawer();
  });

  // Swipe-to-close on drawer panel
  var panel = drawer ? drawer.querySelector('.drawer-panel') : null;
  if (panel) {
    var startX = 0;
    panel.addEventListener('touchstart', function(e) { startX = e.touches[0].clientX; }, {passive: true});
    panel.addEventListener('touchend', function(e) {
      var diff = e.changedTouches[0].clientX - startX;
      if (diff > 60) closeDrawer(); // swipe right to close
    }, {passive: true});
  }
})();
</script>
