<?php
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Page Not Found';
http_response_code(404);
include __DIR__ . '/includes/header.php';
?>
<div class="container page-wrap text-center" style="padding:5rem 1rem">
  <i class="bi bi-search" style="font-size:4rem;color:var(--border)"></i>
  <h1 style="font-size:2rem;margin:1rem 0 .5rem">Page Not Found</h1>
  <p style="color:var(--ink-muted);margin-bottom:2rem">The page you're looking for doesn't exist or has been moved.</p>
  <div class="d-flex gap-2" style="justify-content:center;flex-wrap:wrap">
    <a href="/lms/index.php" class="btn btn-primary"><i class="bi bi-house-door"></i> Go to Homepage</a>
    <?php if (isLoggedIn()): ?>
      <?php if (isStudent()): ?>
        <a href="/lms/pages/student/dashboard.php" class="btn btn-outline"><i class="bi bi-journal-bookmark"></i> My Dashboard</a>
      <?php elseif (isInstructor()): ?>
        <a href="/lms/pages/instructor/dashboard.php" class="btn btn-outline"><i class="bi bi-speedometer2"></i> My Dashboard</a>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
