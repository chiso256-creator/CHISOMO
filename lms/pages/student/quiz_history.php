<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('student');
$db=$db=getDB(); $uid=$_SESSION['user_id'];
$results=$db->prepare(
    "SELECT qr.*,l.title AS lesson_title,c.title AS course_title,c.id AS course_id
     FROM quiz_results qr JOIN lessons l ON qr.lesson_id=l.id JOIN courses c ON l.course_id=c.id
     WHERE qr.student_id=? ORDER BY qr.taken_at DESC"
);
$results->execute([$uid]); $results=$results->fetchAll();
$pageTitle='Quiz Results';
include __DIR__.'/../../includes/header.php';
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-user">
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'U',0,1)) ?></div>
      <div class="sidebar-name"><?= e($_SESSION['full_name'] ?? '') ?></div>
      <div class="sidebar-role">Student</div>
    </div>
    <div class="sidebar-nav">
      <a href="/lms/pages/student/dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
      <a href="/lms/pages/courses/browse.php"><i class="bi bi-grid-3x3-gap"></i> Browse Courses</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/student/quiz_history.php" class="active"><i class="bi bi-bar-chart"></i> Quiz Results</a>
      <a href="/lms/pages/student/profile.php"><i class="bi bi-person-gear"></i> My Profile</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>
  <main class="dash-content">
    <h1><i class="bi bi-bar-chart" style="color:var(--sky-dark)"></i> Quiz Results</h1>
    <?php if($results): ?>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead><tr><th>Lesson</th><th>Course</th><th>Score</th><th>Progress</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach($results as $r):
              $pct=$r['total']>0?round($r['score']/$r['total']*100):0;
            ?>
              <tr>
                <td><strong><?= e($r['lesson_title']) ?></strong></td>
                <td style="color:var(--ink-muted);font-size:.85rem"><?= e($r['course_title']) ?></td>
                <td><strong><?= $r['score'] ?> / <?= $r['total'] ?></strong></td>
                <td>
                  <div class="progress-wrap" style="width:120px">
                    <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $pct>=70?'var(--success)':'var(--warning)' ?>"></div>
                  </div>
                  <small style="color:var(--ink-muted)"><?= $pct ?>%</small>
                </td>
                <td>
                  <span class="badge <?= $pct>=70?'badge-success':'badge-warning' ?>">
                    <i class="bi <?= $pct>=70?'bi-check-circle':'bi-exclamation-circle' ?>"></i>
                    <?= $pct>=70?'Passed':'Review' ?>
                  </span>
                </td>
                <td style="color:var(--ink-muted);font-size:.83rem"><?= date('d M Y',strtotime($r['taken_at'])) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php else: ?>
      <div class="empty-state" style="background:var(--off-white);border:1.5px dashed var(--border);border-radius:var(--radius-lg)">
        <i class="bi bi-clipboard2-check"></i>
        <h3>No quizzes taken yet</h3>
        <p>Study a lesson and complete its quiz to see results here.</p>
        <a href="/lms/pages/courses/browse.php" class="btn btn-sky mt-2"><i class="bi bi-grid-3x3-gap"></i> Find a Course</a>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
