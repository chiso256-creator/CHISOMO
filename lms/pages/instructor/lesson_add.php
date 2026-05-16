<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db=getDB(); $uid=$_SESSION['user_id'];
$courseId=(int)($_GET['course_id']??$_POST['course_id']??0);
$course=$db->prepare("SELECT * FROM courses WHERE id=? AND instructor_id=?"); $course->execute([$courseId,$uid]); $course=$course->fetch();
if(!$course){setFlash('error','Course not found.');header('Location: /lms/pages/instructor/dashboard.php');exit;}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=trim($_POST['title']??''); $content=trim($_POST['content']??'');
    if(!$title)$errors[]='Lesson title is required.';
    if(!$content)$errors[]='Lesson content is required.';
    if(!$errors){
        $maxOrder=$db->prepare("SELECT MAX(lesson_order) FROM lessons WHERE course_id=?"); $maxOrder->execute([$courseId]);
        $order=((int)$maxOrder->fetchColumn())+1;
        $db->prepare("INSERT INTO lessons (course_id,title,content,lesson_order) VALUES (?,?,?,?)")->execute([$courseId,$title,$content,$order]);
        $newId=$db->lastInsertId();
        setFlash('success','Lesson added!'); header("Location: /lms/pages/instructor/quiz_add.php?lesson_id=$newId"); exit;
    }
}
$pageTitle='Add Lesson';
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
      <a href="/lms/pages/instructor/profile.php"><i class="bi bi-person-gear"></i> Profile</a>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>
  <main class="dash-content">
    <?= getFlash() ?>
    <div class="d-flex justify-between align-center mb-3">
      <div>
        <a href="/lms/pages/instructor/lessons.php?course_id=<?= $courseId ?>" style="font-size:.82rem;color:var(--ink-muted)"><i class="bi bi-arrow-left"></i> Back to Lessons</a>
        <h1 style="margin-top:.25rem">Add Lesson</h1>
        <p style="font-size:.85rem;color:var(--ink-muted)">Course: <strong><?= e($course['title']) ?></strong></p>
      </div>
    </div>
    <?php foreach($errors as $e): ?><div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($e) ?></div><?php endforeach; ?>
    <div class="card" style="max-width:820px">
      <div class="card-header"><i class="bi bi-file-earmark-plus"></i> Lesson Content</div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="course_id" value="<?= $courseId ?>">
          <div class="form-group">
            <label class="form-label">Lesson Title *</label>
            <input class="form-control" name="title" value="<?= e($_POST['title']??'') ?>" placeholder="e.g. Introduction to Spreadsheets" required>
          </div>
          <div class="form-group">
            <label class="form-label">Lesson Content *</label>
            <p class="form-hint" style="margin-bottom:.5rem">Write the full lesson content. Students will read this before taking the quiz.</p>
            <textarea class="form-control" name="content" rows="18" placeholder="Write your lesson here..." required><?= e($_POST['content']??'') ?></textarea>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-sky" type="submit"><i class="bi bi-floppy"></i> Save &amp; Add Quiz</button>
            <a href="/lms/pages/instructor/lessons.php?course_id=<?= $courseId ?>" class="btn btn-outline">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
