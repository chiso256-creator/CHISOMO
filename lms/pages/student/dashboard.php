<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('student');
$db  = getDB();
$uid = $_SESSION['user_id'];

$enrCourses = $db->prepare(
    "SELECT c.*,u.full_name AS instructor,cat.name AS category
     FROM enrollments e JOIN courses c ON e.course_id=c.id
     JOIN users u ON c.instructor_id=u.id JOIN categories cat ON c.category_id=cat.id
     WHERE e.student_id=? ORDER BY e.enrolled_at DESC"
);
$enrCourses->execute([$uid]);
$enrCourses = $enrCourses->fetchAll();

$quizCount = $db->prepare("SELECT COUNT(*) FROM quiz_results WHERE student_id=?");
$quizCount->execute([$uid]); $quizCount = $quizCount->fetchColumn();

$completed = 0;
foreach ($enrCourses as $c) if (getCourseProgress($uid,$c['id'])===100) $completed++;

$catIcons = ['Basic Computer Skills'=>'bi-laptop','Business Fundamentals'=>'bi-graph-up-arrow',
             'Personal Development'=>'bi-person-hearts','Technology'=>'bi-code-slash','Design'=>'bi-palette'];
$pageTitle = 'My Dashboard';
include __DIR__ . '/../../includes/header.php';
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-user">
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'U',0,1)) ?></div>
      <div class="sidebar-name"><?= e($_SESSION['full_name'] ?? '') ?></div>
      <div class="sidebar-role">Student</div>
    </div>
    <div class="sidebar-nav">
      <a href="/lms/pages/student/dashboard.php" class="active"><i class="bi bi-house-door"></i> Dashboard</a>
      <a href="/lms/pages/courses/browse.php"><i class="bi bi-grid-3x3-gap"></i> Browse Courses</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/student/quiz_history.php"><i class="bi bi-bar-chart"></i> Quiz Results</a>
      <a href="/lms/pages/student/profile.php"><i class="bi bi-person-gear"></i> My Profile</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>

  <main class="dash-content">
    <?= getFlash() ?>

    <div class="d-flex justify-between align-center" style="margin-bottom:1.5rem">
      <div>
        <h1 style="margin-bottom:.2rem">My Learning</h1>
        <p style="font-size:.85rem;color:var(--ink-muted)">Welcome back, <?= e($_SESSION['full_name'] ?? '') ?>!</p>
      </div>
      <a href="/lms/pages/courses/browse.php" class="btn btn-sky btn-sm">
        <i class="bi bi-plus-circle"></i> Find New Course
      </a>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
        <div><div class="stat-num"><?= count($enrCourses) ?></div><div class="stat-label">Enrolled Courses</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-patch-check-fill"></i></div>
        <div><div class="stat-num"><?= $completed ?></div><div class="stat-label">Completed</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-clipboard2-data"></i></div>
        <div><div class="stat-num"><?= $quizCount ?></div><div class="stat-label">Quizzes Taken</div></div>
      </div>
    </div>

    <!-- Courses -->
    <div class="section-header">
      <div class="section-title">My Courses</div>
      <div class="section-sub">Continue where you left off</div>
    </div>

    <?php if ($enrCourses): ?>
      <div class="course-grid" style="margin-top:1rem">
        <?php foreach ($enrCourses as $c):
          $pct = getCourseProgress($uid,$c['id']);
          $icon = $catIcons[$c['category']] ?? 'bi-book';
          $next = $db->prepare("SELECT id FROM lessons l WHERE course_id=? AND l.id NOT IN (SELECT lesson_id FROM lesson_completions WHERE student_id=?) ORDER BY lesson_order LIMIT 1");
          $next->execute([$c['id'],$uid]);
          $nextId = $next->fetchColumn();
        ?>
          <div class="course-card">
            <div class="course-thumb">
              <i class="bi <?= $icon ?>"></i>
            </div>
            <div class="course-body">
              <div class="course-cat"><i class="bi <?= $icon ?>" style="font-size:.8rem"></i> <?= e($c['category']) ?></div>
              <div class="course-title"><?= e($c['title']) ?></div>
              <div class="course-instructor"><i class="bi bi-person-circle"></i> <?= e($c['instructor']) ?></div>
              <div style="margin-top:.8rem">
                <div class="d-flex justify-between" style="font-size:.78rem;margin-bottom:.35rem">
                  <span style="color:var(--ink-muted)">Progress</span>
                  <strong style="color:<?= $pct==100?'var(--success)':'var(--sky-deeper)' ?>"><?= $pct ?>%</strong>
                </div>
                <div class="progress-wrap"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div>
              </div>
            </div>
            <div class="course-footer">
              <?php if ($pct===100): ?>
                <div style="display:flex;flex-direction:column;gap:.4rem">
                  <div class="badge badge-success" style="justify-content:center;padding:.4rem">
                    <i class="bi bi-trophy"></i> Course Complete!
                  </div>
                  <a href="/lms/pages/student/certificate.php?course_id=<?= $c['id'] ?>" class="btn btn-sky btn-sm btn-block">
                    <i class="bi bi-award"></i> Get Certificate
                  </a>
                </div>
              <?php elseif ($nextId): ?>
                <a href="/lms/pages/student/lesson.php?id=<?= $nextId ?>" class="btn btn-primary btn-sm btn-block">
                  <i class="bi bi-play-fill"></i> <?= $pct>0?'Continue Learning':'Start Learning' ?>
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state" style="background:var(--off-white);border:1.5px dashed var(--border);border-radius:var(--radius-lg)">
        <i class="bi bi-journal-bookmark"></i>
        <h3>No courses yet</h3>
        <p>Browse available courses and enroll to start learning.</p>
        <a href="/lms/pages/courses/browse.php" class="btn btn-sky mt-2">
          <i class="bi bi-grid-3x3-gap"></i> Browse Courses
        </a>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
