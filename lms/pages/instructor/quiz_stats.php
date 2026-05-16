<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db=getDB(); $uid=$_SESSION['user_id'];
$results=$db->prepare("SELECT qr.score,qr.total,qr.taken_at,u.full_name AS student,l.title AS lesson,c.title AS course FROM quiz_results qr JOIN users u ON qr.student_id=u.id JOIN lessons l ON qr.lesson_id=l.id JOIN courses c ON l.course_id=c.id WHERE c.instructor_id=? ORDER BY qr.taken_at DESC");
$results->execute([$uid]); $results=$results->fetchAll();
$total=count($results);
$passed=$total?count(array_filter($results,fn($r)=>$r['total']>0&&($r['score']/$r['total'])>=.7)):0;
$avg=$total?round(array_sum(array_map(fn($r)=>$r['total']>0?$r['score']/$r['total']*100:0,$results))/$total):0;
$pageTitle='Quiz Statistics';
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
      <a href="/lms/pages/instructor/students.php"><i class="bi bi-people"></i> My Students</a>
      <a href="/lms/pages/instructor/quiz_stats.php" class="active"><i class="bi bi-bar-chart-line"></i> Quiz Stats</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/instructor/profile.php"><i class="bi bi-person-gear"></i> Profile</a>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>
  <main class="dash-content">
    <h1><i class="bi bi-bar-chart-line" style="color:var(--sky-dark)"></i> Quiz Statistics</h1>
    <div class="stats-grid mb-3">
      <div class="stat-card"><div class="stat-icon"><i class="bi bi-clipboard2-data"></i></div><div><div class="stat-num"><?= $total ?></div><div class="stat-label">Total Attempts</div></div></div>
      <div class="stat-card"><div class="stat-icon"><i class="bi bi-check-circle"></i></div><div><div class="stat-num"><?= $passed ?></div><div class="stat-label">Passed (≥70%)</div></div></div>
      <div class="stat-card"><div class="stat-icon"><i class="bi bi-graph-up"></i></div><div><div class="stat-num"><?= $avg ?>%</div><div class="stat-label">Avg Score</div></div></div>
    </div>
    <?php if($results): ?>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead><tr><th>Student</th><th>Course</th><th>Lesson</th><th>Score</th><th>%</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach($results as $r): $pct=$r['total']>0?round($r['score']/$r['total']*100):0; ?>
              <tr>
                <td><strong><?= e($r['student']) ?></strong></td>
                <td style="font-size:.85rem;color:var(--ink-muted)"><?= e($r['course']) ?></td>
                <td style="font-size:.85rem"><?= e($r['lesson']) ?></td>
                <td><strong><?= $r['score'] ?>/<?= $r['total'] ?></strong></td>
                <td><?= $pct ?>%</td>
                <td><span class="badge <?= $pct>=70?'badge-success':'badge-warning' ?>"><i class="bi <?= $pct>=70?'bi-check-circle':'bi-exclamation-circle' ?>"></i> <?= $pct>=70?'Passed':'Failed' ?></span></td>
                <td style="font-size:.83rem;color:var(--ink-muted)"><?= date('d M Y',strtotime($r['taken_at'])) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php else: ?>
      <div class="empty-state" style="background:var(--off-white);border:1.5px dashed var(--border);border-radius:var(--radius-lg)">
        <i class="bi bi-bar-chart"></i><h3>No quiz attempts yet</h3><p>Students haven't taken any quizzes for your courses yet.</p>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
