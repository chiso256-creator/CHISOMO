<?php
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'Home';
$db = getDB();

$courses = $db->query(
    "SELECT c.*, u.full_name AS instructor, cat.name AS category
     FROM courses c JOIN users u ON c.instructor_id=u.id JOIN categories cat ON c.category_id=cat.id
     WHERE c.status='published' ORDER BY c.created_at DESC LIMIT 6"
)->fetchAll();

$totalCourses  = $db->query("SELECT COUNT(*) FROM courses WHERE status='published'")->fetchColumn();
$totalStudents = $db->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$totalLessons  = $db->query("SELECT COUNT(*) FROM lessons")->fetchColumn();

$catIcons = ['Basic Computer Skills'=>'bi-laptop','Business Fundamentals'=>'bi-graph-up-arrow',
             'Personal Development'=>'bi-person-hearts','Technology'=>'bi-code-slash','Design'=>'bi-palette'];

include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="hero-eyebrow"><i class="bi bi-stars"></i> Online Learning Platform</div>
    <h1>Learn New Skills,<br><span class="accent">Grow Your Future</span></h1>
    <p>Explore courses in Computer Skills, Business, Personal Development and more. Learn at your own pace — anywhere, anytime.</p>
    <div class="hero-actions">
      <a href="/lms/pages/courses/browse.php" class="btn btn-sky btn-lg">
        <i class="bi bi-grid-3x3-gap-fill"></i> Browse All Courses
      </a>
      <?php if (!isLoggedIn()): ?>
        <a href="/lms/pages/auth/register.php" class="btn btn-lg" style="background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.15)">
          <i class="bi bi-person-plus"></i> Join Free
        </a>
      <?php endif; ?>
    </div>
    <div class="hero-stats">
      <div>
        <div class="hero-stat-num"><?= $totalCourses ?>+</div>
        <div class="hero-stat-label">Published Courses</div>
      </div>
      <div>
        <div class="hero-stat-num"><?= $totalStudents ?>+</div>
        <div class="hero-stat-label">Enrolled Students</div>
      </div>
      <div>
        <div class="hero-stat-num"><?= $totalLessons ?>+</div>
        <div class="hero-stat-label">Lessons Available</div>
      </div>
      <div>
        <div class="hero-stat-num">5</div>
        <div class="hero-stat-label">Course Categories</div>
      </div>
    </div>
  </div>
</section>

<!-- CATEGORIES STRIP -->
<div class="sky-banner">
  <div class="container">
    <div class="d-flex gap-3 flex-wrap align-center" style="padding:.25rem 0">
      <?php foreach ($catIcons as $name => $icon): ?>
        <a href="/lms/pages/courses/browse.php?q=<?= urlencode($name) ?>" style="display:flex;align-items:center;gap:.4rem;font-size:.82rem;font-weight:600;color:var(--sky-deeper)">
          <i class="bi <?= $icon ?>"></i> <?= $name ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- FEATURED COURSES -->
<div class="container page-wrap">
  <?= getFlash() ?>

  <div class="d-flex justify-between align-center mb-2">
    <div class="section-header" style="margin-bottom:0">
      <div class="section-title">Featured Courses</div>
      <div class="section-sub">Hand-picked to get you started today</div>
    </div>
    <a href="/lms/pages/courses/browse.php" class="btn btn-outline btn-sm">
      View All <i class="bi bi-arrow-right"></i>
    </a>
  </div>

  <?php if ($courses): ?>
    <div class="course-grid">
      <?php foreach ($courses as $c):
        $icon = $catIcons[$c['category']] ?? 'bi-book';
      ?>
        <div class="course-card">
          <div class="course-thumb">
            <i class="bi <?= $icon ?>"></i>
          </div>
          <div class="course-body">
            <div class="course-cat"><i class="bi <?= $icon ?>" style="font-size:.8rem"></i> <?= e($c['category']) ?></div>
            <div class="course-title"><?= e($c['title']) ?></div>
            <div class="course-instructor"><i class="bi bi-person-circle"></i> <?= e($c['instructor']) ?></div>
            <?php if ($c['description']): ?>
              <p style="font-size:.82rem;color:var(--ink-muted);margin-bottom:.75rem;line-height:1.55">
                <?= e(mb_substr($c['description'],0,90)) ?>…
              </p>
            <?php endif; ?>
            <div class="course-price <?= $c['price']==0?'free':'' ?>">
              <?= $c['price']==0 ? '<i class="bi bi-gift"></i> Free' : 'MWK '.number_format($c['price'],2) ?>
            </div>
          </div>
          <div class="course-footer">
            <a href="/lms/pages/courses/view.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm btn-block">
              <i class="bi bi-play-circle"></i> View Course
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <i class="bi bi-inbox"></i>
      <h3>No courses yet</h3>
      <p>Check back soon — instructors are creating content!</p>
    </div>
  <?php endif; ?>
</div>

<!-- WHY LEARNHUB -->
<div style="background:var(--off-white);border-top:1.5px solid var(--border);border-bottom:1.5px solid var(--border);padding:3.5rem 0">
  <div class="container">
    <div class="text-center mb-3">
      <div class="section-title">Why LearnHub?</div>
      <div class="section-sub">Everything you need to learn and grow</div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;margin-top:1.5rem">
      <?php foreach ([
        ['bi-clock-history','Self-Paced','Study on your schedule — no fixed timetable'],
        ['bi-patch-check','Quizzes','Test your knowledge after every lesson'],
        ['bi-award','Certificates','Earn a certificate when you complete a course'],
        ['bi-people','Instructors','Learn from experienced Malawian professionals'],
      ] as [$icon,$title,$desc]): ?>
        <div style="text-align:center;padding:1.5rem 1rem">
          <div style="width:52px;height:52px;background:var(--sky-faint);border:1.5px solid var(--border-sky);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto .9rem">
            <i class="bi <?= $icon ?>" style="font-size:1.3rem;color:var(--sky-dark)"></i>
          </div>
          <div style="font-weight:700;font-size:.95rem;color:var(--black);margin-bottom:.3rem"><?= $title ?></div>
          <div style="font-size:.83rem;color:var(--ink-muted)"><?= $desc ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
