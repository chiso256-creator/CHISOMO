<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db=getDB(); $uid=$_SESSION['user_id'];
$students=$db->prepare("SELECT u.full_name,u.email,c.title AS course,e.enrolled_at,c.id AS course_id FROM enrollments e JOIN users u ON e.student_id=u.id JOIN courses c ON e.course_id=c.id WHERE c.instructor_id=? ORDER BY e.enrolled_at DESC");
$students->execute([$uid]); $students=$students->fetchAll();
$pageTitle='My Students';
include __DIR__.'/../../includes/header.php';
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-user">
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'U',0,1)) ?></div>
      <div class="sidebar-name"><?= e($_SESSION['full_name'] ?? '') ?></div>
      <div class="sidebar-role">Instructor</div>
    </div>
    <div class="sidebar-nav">
      <a href="/lms/pages/instructor/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="/lms/pages/instructor/course_create.php"><i class="bi bi-plus-circle"></i> New Course</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/instructor/students.php" class="active"><i class="bi bi-people"></i> My Students</a>
      <a href="/lms/pages/instructor/quiz_stats.php"><i class="bi bi-bar-chart-line"></i> Quiz Stats</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/instructor/profile.php"><i class="bi bi-person-gear"></i> Profile</a>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>
  <main class="dash-content">
    <h1><i class="bi bi-people-fill" style="color:var(--sky-dark)"></i> My Students</h1>
    <?php if($students): ?>
      <div class="card">
        <div class="card-header"><i class="bi bi-table"></i> <?= count($students) ?> Enrollment<?= count($students)!=1?'s':'' ?></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Student</th><th>Email</th><th>Enrolled In</th><th>Enrolled On</th></tr></thead>
            <tbody>
            <?php foreach($students as $s): ?>
              <tr>
                <td><strong><?= e($s['full_name']) ?></strong></td>
                <td style="color:var(--ink-muted);font-size:.85rem"><?= e($s['email']) ?></td>
                <td><a href="/lms/pages/courses/view.php?id=<?= $s['course_id'] ?>" style="color:var(--sky-deeper)"><?= e($s['course']) ?></a></td>
                <td style="color:var(--ink-muted);font-size:.83rem"><?= date('d M Y',strtotime($s['enrolled_at'])) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php else: ?>
      <div class="empty-state" style="background:var(--off-white);border:1.5px dashed var(--border);border-radius:var(--radius-lg)">
        <i class="bi bi-people"></i><h3>No students yet</h3><p>Publish a course to start getting enrollments.</p>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
