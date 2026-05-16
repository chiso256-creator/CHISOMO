<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db  = getDB();
$uid = $_SESSION['user_id'];

$courses = $db->prepare(
    "SELECT c.*,cat.name AS category,
            (SELECT COUNT(*) FROM enrollments WHERE course_id=c.id) AS student_count,
            (SELECT COUNT(*) FROM lessons WHERE course_id=c.id) AS lesson_count
     FROM courses c JOIN categories cat ON c.category_id=cat.id
     WHERE c.instructor_id=? ORDER BY c.created_at DESC"
);
$courses->execute([$uid]); $courses = $courses->fetchAll();

$totalStudents = $db->prepare("SELECT COUNT(DISTINCT e.student_id) FROM enrollments e JOIN courses c ON e.course_id=c.id WHERE c.instructor_id=?");
$totalStudents->execute([$uid]); $totalStudents = $totalStudents->fetchColumn();
$published = count(array_filter($courses,fn($c)=>$c['status']==='published'));

$catIcons = ['Basic Computer Skills'=>'bi-laptop','Business Fundamentals'=>'bi-graph-up-arrow',
             'Personal Development'=>'bi-person-hearts','Technology'=>'bi-code-slash','Design'=>'bi-palette'];
$pageTitle = 'Instructor Dashboard';
include __DIR__ . '/../../includes/header.php';
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-user">
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'U',0,1)) ?></div>
      <div class="sidebar-name"><?= e($_SESSION['full_name'] ?? '') ?></div>
      <div class="sidebar-role">Instructor</div>
    </div>
    <div class="sidebar-nav">
      <a href="/lms/pages/instructor/dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="/lms/pages/instructor/course_create.php"><i class="bi bi-plus-circle"></i> New Course</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/instructor/students.php"><i class="bi bi-people"></i> My Students</a>
      <a href="/lms/pages/instructor/quiz_stats.php"><i class="bi bi-bar-chart-line"></i> Quiz Stats</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/instructor/profile.php"><i class="bi bi-person-gear"></i> Profile</a>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>

  <main class="dash-content">
    <?= getFlash() ?>
    <div class="d-flex justify-between align-center" style="margin-bottom:1.5rem">
      <div>
        <h1 style="margin-bottom:.2rem">Dashboard</h1>
        <p style="font-size:.85rem;color:var(--ink-muted)">Manage your courses and track student progress</p>
      </div>
      <a href="/lms/pages/instructor/course_create.php" class="btn btn-sky btn-sm">
        <i class="bi bi-plus-circle"></i> New Course
      </a>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-journal-richtext"></i></div>
        <div><div class="stat-num"><?= count($courses) ?></div><div class="stat-label">Total Courses</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
        <div><div class="stat-num"><?= $published ?></div><div class="stat-label">Published</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div><div class="stat-num"><?= $totalStudents ?></div><div class="stat-label">Total Students</div></div>
      </div>
    </div>

    <!-- Courses Table -->
    <div class="section-header mb-2">
      <div class="section-title">My Courses</div>
    </div>

    <?php if ($courses): ?>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Course</th>
                <th>Category</th>
                <th><i class="bi bi-file-text"></i> Lessons</th>
                <th><i class="bi bi-people"></i> Students</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($courses as $c):
              $icon = $catIcons[$c['category']] ?? 'bi-book';
            ?>
              <tr>
                <td>
                  <div style="font-weight:600;color:var(--black)"><?= e($c['title']) ?></div>
                </td>
                <td>
                  <span class="badge badge-sky"><i class="bi <?= $icon ?>"></i> <?= e($c['category']) ?></span>
                </td>
                <td style="font-weight:600"><?= $c['lesson_count'] ?></td>
                <td style="font-weight:600"><?= $c['student_count'] ?></td>
                <td>
                  <span class="badge <?= $c['status']==='published'?'badge-success':'badge-warning' ?>">
                    <i class="bi <?= $c['status']==='published'?'bi-check-circle':'bi-clock' ?>"></i>
                    <?= ucfirst($c['status']) ?>
                  </span>
                </td>
                <td>
                  <div class="d-flex gap-1" style="flex-wrap:wrap">
                    <a href="/lms/pages/instructor/lessons.php?course_id=<?= $c['id'] ?>" class="btn btn-sky btn-sm">
                      <i class="bi bi-list-ul"></i> Lessons
                    </a>
                    <a href="/lms/pages/instructor/course_edit.php?id=<?= $c['id'] ?>" class="btn btn-outline btn-sm">
                      <i class="bi bi-pencil"></i> Edit
                    </a>
                    <?php if ($c['status']==='draft'): ?>
                      <a href="/lms/pages/instructor/course_publish.php?id=<?= $c['id'] ?>" class="btn btn-outline btn-sm" style="color:var(--success);border-color:#86EFAC">
                        <i class="bi bi-broadcast"></i> Publish
                      </a>
                    <?php else: ?>
                      <a href="/lms/pages/courses/view.php?id=<?= $c['id'] ?>" class="btn btn-outline btn-sm" target="_blank">
                        <i class="bi bi-eye"></i> View
                      </a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php else: ?>
      <div class="empty-state" style="background:var(--off-white);border:1.5px dashed var(--border);border-radius:var(--radius-lg)">
        <i class="bi bi-journal-plus"></i>
        <h3>No courses yet</h3>
        <p>Create your first course to start teaching.</p>
        <a href="/lms/pages/instructor/course_create.php" class="btn btn-sky mt-2">
          <i class="bi bi-plus-circle"></i> Create First Course
        </a>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
