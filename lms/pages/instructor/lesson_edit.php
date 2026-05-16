<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db=getDB(); $uid=$_SESSION['user_id']; $id=(int)($_GET['id']??0);
$lesson=$db->prepare("SELECT l.*,c.instructor_id,c.id AS course_id,c.title AS course_title FROM lessons l JOIN courses c ON l.course_id=c.id WHERE l.id=?");
$lesson->execute([$id]); $lesson=$lesson->fetch();
if(!$lesson||$lesson['instructor_id']!=$uid){setFlash('error','Not found.');header('Location: /lms/pages/instructor/dashboard.php');exit;}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=trim($_POST['title']??''); $content=trim($_POST['content']??'');
    if(!$title)$errors[]='Title is required.';
    if(!$content)$errors[]='Content is required.';
    if(!$errors){
        $db->prepare("UPDATE lessons SET title=?,content=? WHERE id=?")->execute([$title,$content,$id]);
        setFlash('success','Lesson updated.'); header("Location: /lms/pages/instructor/lessons.php?course_id={$lesson['course_id']}"); exit;
    }
}
$pageTitle='Edit Lesson';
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
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>
  <main class="dash-content">
    <?= getFlash() ?>
    <div class="d-flex justify-between align-center mb-3">
      <div>
        <a href="/lms/pages/instructor/lessons.php?course_id=<?= $lesson['course_id'] ?>" style="font-size:.82rem;color:var(--ink-muted)"><i class="bi bi-arrow-left"></i> Back to Lessons</a>
        <h1 style="margin-top:.25rem">Edit Lesson</h1>
      </div>
    </div>
    <?php foreach($errors as $e): ?><div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($e) ?></div><?php endforeach; ?>
    <div class="card" style="max-width:820px">
      <div class="card-header"><i class="bi bi-pencil-square"></i> Edit: <?= e($lesson['title']) ?></div>
      <div class="card-body">
        <form method="POST">
          <div class="form-group">
            <label class="form-label">Lesson Title *</label>
            <input class="form-control" name="title" value="<?= e($_POST['title']??$lesson['title']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Lesson Content *</label>
            <textarea class="form-control" name="content" rows="18" required><?= e($_POST['content']??$lesson['content']) ?></textarea>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-sky" type="submit"><i class="bi bi-floppy"></i> Save Changes</button>
            <a href="/lms/pages/instructor/lessons.php?course_id=<?= $lesson['course_id'] ?>" class="btn btn-outline">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
