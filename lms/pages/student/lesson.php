<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('student');
$db  = getDB();
$uid = $_SESSION['user_id'];
$lid = (int)($_GET['id'] ?? 0);

$lesson = $db->prepare("SELECT l.*,c.id AS course_id,c.title AS course_title FROM lessons l JOIN courses c ON l.course_id=c.id WHERE l.id=?");
$lesson->execute([$lid]); $lesson = $lesson->fetch();
if (!$lesson || !isEnrolled($uid,$lesson['course_id'])) {
    setFlash('error','You are not enrolled in this course.'); header('Location: /lms/pages/student/dashboard.php'); exit;
}

$allLessons = $db->prepare("SELECT * FROM lessons WHERE course_id=? ORDER BY lesson_order");
$allLessons->execute([$lesson['course_id']]); $allLessons = $allLessons->fetchAll();

$doneIds = $db->prepare("SELECT lesson_id FROM lesson_completions WHERE student_id=?");
$doneIds->execute([$uid]); $doneIds = array_column($doneIds->fetchAll(),'lesson_id');

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['mark_complete'])) {
    $db->prepare("INSERT IGNORE INTO lesson_completions (student_id,lesson_id) VALUES (?,?)")->execute([$uid,$lid]);
    setFlash('success','Lesson marked complete! ✓');
    $next = $db->prepare("SELECT id FROM lessons WHERE course_id=? AND lesson_order>? ORDER BY lesson_order LIMIT 1");
    $next->execute([$lesson['course_id'],$lesson['lesson_order']]); $nextId = $next->fetchColumn();
    header('Location: '.($nextId?"/lms/pages/student/lesson.php?id=$nextId":"/lms/pages/student/lesson.php?id=$lid")); exit;
}

$isComplete = in_array($lid,$doneIds);
$qCheck = $db->prepare("SELECT COUNT(*) FROM quizzes WHERE lesson_id=?"); $qCheck->execute([$lid]);
$hasQuiz = (int)$qCheck->fetchColumn() > 0;
$pct = getCourseProgress($uid,$lesson['course_id']);

$pageTitle = $lesson['title'];
include __DIR__ . '/../../includes/header.php';
?>
<div class="lesson-layout">
  <!-- SIDEBAR -->
  <aside class="lesson-sidebar">
    <div>
      <a href="/lms/pages/courses/view.php?id=<?= $lesson['course_id'] ?>" class="lesson-item" style="color:var(--ink-muted);font-size:.8rem;padding:.4rem .5rem">
        <i class="bi bi-arrow-left"></i> <?= e($lesson['course_title']) ?>
      </a>
      <div style="margin-top:.75rem">
        <div class="progress-wrap"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div>
        <div class="progress-label"><?= $pct ?>% complete</div>
      </div>
    </div>
    <h4 style="margin-top:.5rem"><i class="bi bi-list-ul"></i> Lessons</h4>
    <?php foreach ($allLessons as $l):
      $done = in_array($l['id'],$doneIds);
    ?>
      <a href="/lms/pages/student/lesson.php?id=<?= $l['id'] ?>"
         class="lesson-item <?= $l['id']==$lid?'active':'' ?> <?= $done?'done':'' ?>">
        <span class="lesson-check">
          <i class="bi <?= $done?'bi-check-circle-fill':'bi-circle' ?>"></i>
        </span>
        <span style="font-size:.85rem;line-height:1.35"><?= e($l['title']) ?></span>
      </a>
    <?php endforeach; ?>
  </aside>

  <!-- CONTENT -->
  <div class="lesson-content-wrap">
    <?= getFlash() ?>
    <div class="lesson-body">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap">
        <h2><?= e($lesson['title']) ?></h2>
        <?php if ($isComplete): ?>
          <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Completed</span>
        <?php endif; ?>
      </div>

      <div style="color:var(--ink);line-height:1.9;white-space:pre-wrap;font-size:.93rem"><?= e($lesson['content']) ?></div>

      <div class="lesson-actions">
        <?php if (!$isComplete): ?>
          <form method="POST">
            <button name="mark_complete" class="btn btn-sky">
              <i class="bi bi-check-circle"></i> Mark as Complete
            </button>
          </form>
        <?php else: ?>
          <span class="btn btn-sky" style="opacity:.55;cursor:default">
            <i class="bi bi-check-circle-fill"></i> Completed
          </span>
        <?php endif; ?>

        <?php if ($hasQuiz): ?>
          <a href="/lms/pages/student/quiz.php?lesson_id=<?= $lid ?>" class="btn btn-primary">
            <i class="bi bi-clipboard2-check"></i> Take Quiz
          </a>
        <?php endif; ?>

        <?php
          $next = $db->prepare("SELECT id FROM lessons WHERE course_id=? AND lesson_order>? ORDER BY lesson_order LIMIT 1");
          $next->execute([$lesson['course_id'],$lesson['lesson_order']]); $nextId = $next->fetchColumn();
          if ($nextId): ?>
          <a href="/lms/pages/student/lesson.php?id=<?= $nextId ?>" class="btn btn-outline">
            Next Lesson <i class="bi bi-arrow-right"></i>
          </a>
        <?php else: ?>
          <a href="/lms/pages/student/dashboard.php" class="btn btn-outline">
            <i class="bi bi-house-door"></i> Dashboard
          </a>
          <?php if ($pct===100): ?>
            <a href="/lms/pages/student/certificate.php?course_id=<?= $lesson['course_id'] ?>" class="btn btn-sky">
              <i class="bi bi-award"></i> Get Certificate
            </a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
