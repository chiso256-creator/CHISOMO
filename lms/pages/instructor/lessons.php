<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db=getDB(); $uid=$_SESSION['user_id']; $cid=(int)($_GET['course_id']??0);
$course=$db->prepare("SELECT * FROM courses WHERE id=? AND instructor_id=?"); $course->execute([$cid,$uid]); $course=$course->fetch();
if(!$course){setFlash('error','Course not found.');header('Location: /lms/pages/instructor/dashboard.php');exit;}
$lessons=$db->prepare("SELECT l.*,(SELECT COUNT(*) FROM quizzes WHERE lesson_id=l.id) AS quiz_count FROM lessons l WHERE course_id=? ORDER BY lesson_order");
$lessons->execute([$cid]); $lessons=$lessons->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['toggle_publish'])){
    $new=$course['status']==='published'?'draft':'published';
    $db->prepare("UPDATE courses SET status=? WHERE id=?")->execute([$new,$cid]);
    setFlash('success','Course is now '.$new.'.'); header("Location: /lms/pages/instructor/lessons.php?course_id=$cid"); exit;
}
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['delete_lesson'])){
    $db->prepare("DELETE FROM lessons WHERE id=? AND course_id=?")->execute([(int)$_POST['delete_lesson'],$cid]);
    setFlash('success','Lesson deleted.'); header("Location: /lms/pages/instructor/lessons.php?course_id=$cid"); exit;
}
$pageTitle='Lessons: '.$course['title'];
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
      <a href="/lms/pages/instructor/quiz_stats.php"><i class="bi bi-bar-chart-line"></i> Quiz Stats</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/instructor/profile.php"><i class="bi bi-person-gear"></i> Profile</a>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>
  <main class="dash-content">
    <?= getFlash() ?>
    <div class="d-flex justify-between align-center mb-3" style="flex-wrap:wrap;gap:1rem">
      <div>
        <a href="/lms/pages/instructor/dashboard.php" style="font-size:.82rem;color:var(--ink-muted)"><i class="bi bi-arrow-left"></i> My Courses</a>
        <h1 style="margin:.25rem 0"><?= e($course['title']) ?></h1>
        <span class="badge <?= $course['status']==='published'?'badge-success':'badge-warning' ?>">
          <i class="bi <?= $course['status']==='published'?'bi-broadcast':'bi-clock' ?>"></i> <?= ucfirst($course['status']) ?>
        </span>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="/lms/pages/instructor/course_edit.php?id=<?= $cid ?>" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i> Edit</a>
        <a href="/lms/pages/instructor/lesson_add.php?course_id=<?= $cid ?>" class="btn btn-sky btn-sm"><i class="bi bi-plus-circle"></i> Add Lesson</a>
        <form method="POST" style="display:inline">
          <input type="hidden" name="toggle_publish">
          <button class="btn btn-sm <?= $course['status']==='published'?'btn-danger':'btn-primary' ?>">
            <i class="bi <?= $course['status']==='published'?'bi-eye-slash':'bi-broadcast' ?>"></i>
            <?= $course['status']==='published'?'Unpublish':'Publish' ?>
          </button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><i class="bi bi-list-ol"></i> Lessons (<?= count($lessons) ?>)</div>
      <?php if($lessons): ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>Lesson Title</th><th>Quizzes</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach($lessons as $l): ?>
              <tr>
                <td style="color:var(--ink-muted);font-weight:700"><?= $l['lesson_order'] ?></td>
                <td><strong style="color:var(--black)"><?= e($l['title']) ?></strong></td>
                <td>
                  <?php if($l['quiz_count']>0): ?>
                    <span class="badge badge-sky"><i class="bi bi-patch-question"></i> <?= $l['quiz_count'] ?> Q<?= $l['quiz_count']!=1?'s':'' ?></span>
                  <?php else: ?>
                    <span style="color:var(--ink-muted);font-size:.8rem">No quiz</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="d-flex gap-1">
                    <a href="/lms/pages/instructor/lesson_edit.php?id=<?= $l['id'] ?>" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="/lms/pages/instructor/quiz_add.php?lesson_id=<?= $l['id'] ?>" class="btn btn-sky btn-sm"><i class="bi bi-plus"></i> Quiz</a>
                    <?php if($l['quiz_count']>0): ?>
                      <a href="/lms/pages/instructor/quiz_stats.php?lesson_id=<?= $l['id'] ?>" class="btn btn-outline btn-sm"><i class="bi bi-bar-chart"></i></a>
                    <?php endif; ?>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Delete this lesson?')">
                      <input type="hidden" name="delete_lesson" value="<?= $l['id'] ?>">
                      <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <i class="bi bi-file-earmark-plus"></i>
          <h3>No lessons yet</h3>
          <p>Add your first lesson to get started.</p>
          <a href="/lms/pages/instructor/lesson_add.php?course_id=<?= $cid ?>" class="btn btn-sky mt-2"><i class="bi bi-plus-circle"></i> Add First Lesson</a>
        </div>
      <?php endif; ?>
    </div>
    <div class="mt-2">
      <a href="/lms/pages/courses/view.php?id=<?= $cid ?>" class="btn btn-outline btn-sm" target="_blank"><i class="bi bi-eye"></i> Preview as Student</a>
    </div>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
