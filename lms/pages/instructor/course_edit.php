<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db=getDB(); $uid=$_SESSION['user_id']; $id=(int)($_GET['id']??0);
$course=$db->prepare("SELECT * FROM courses WHERE id=? AND instructor_id=?"); $course->execute([$id,$uid]); $course=$course->fetch();
if(!$course){setFlash('error','Course not found.');header('Location: /lms/pages/instructor/dashboard.php');exit;}
$cats=$db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$errors=[];
if(isset($_POST['delete_course'])){
    $db->prepare("DELETE FROM courses WHERE id=? AND instructor_id=?")->execute([$id,$uid]);
    setFlash('success','Course deleted.'); header('Location: /lms/pages/instructor/dashboard.php'); exit;
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=trim($_POST['title']??''); $desc=trim($_POST['description']??'');
    $catId=(int)($_POST['category_id']??0); $price=max(0,(float)($_POST['price']??0));
    $status=in_array($_POST['status']??'',['draft','published'])?$_POST['status']:'draft';
    if(!$title)$errors[]='Title is required.'; if(!$catId)$errors[]='Category is required.';
    if(!$errors){
        $db->prepare("UPDATE courses SET title=?,description=?,category_id=?,price=?,status=? WHERE id=? AND instructor_id=?")->execute([$title,$desc,$catId,$price,$status,$id,$uid]);
        setFlash('success','Course updated.'); header('Location: /lms/pages/instructor/dashboard.php'); exit;
    }
}
$lessons=$db->prepare("SELECT * FROM lessons WHERE course_id=? ORDER BY lesson_order"); $lessons->execute([$id]); $lessons=$lessons->fetchAll();
$pageTitle='Edit Course';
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
        <a href="/lms/pages/instructor/dashboard.php" style="font-size:.82rem;color:var(--ink-muted)"><i class="bi bi-arrow-left"></i> Dashboard</a>
        <h1 style="margin-top:.25rem">Edit Course</h1>
      </div>
    </div>
    <?php foreach($errors as $e): ?><div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($e) ?></div><?php endforeach; ?>

    <div style="display:grid;grid-template-columns:1fr 300px;gap:2rem;align-items:start;max-width:1000px">
      <div class="card">
        <div class="card-header"><i class="bi bi-pencil-square"></i> Course Details</div>
        <div class="card-body">
          <form method="POST">
            <div class="form-group"><label class="form-label">Course Title *</label><input class="form-control" name="title" value="<?= e($course['title']) ?>" required></div>
            <div class="form-group"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="5"><?= e($course['description']) ?></textarea></div>
            <div class="form-group"><label class="form-label">Category *</label>
              <select class="form-control" name="category_id" required>
                <option value="">Select…</option>
                <?php foreach($cats as $cat): ?><option value="<?= $cat['id'] ?>" <?= $course['category_id']==$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label class="form-label">Price (MWK)</label><div class="input-group"><i class="bi bi-currency-exchange"></i><input class="form-control" type="number" min="0" step="0.01" name="price" value="<?= $course['price'] ?>"></div></div>
            <div class="form-group"><label class="form-label">Status</label>
              <select class="form-control" name="status">
                <option value="draft" <?= $course['status']==='draft'?'selected':'' ?>>Draft — not visible</option>
                <option value="published" <?= $course['status']==='published'?'selected':'' ?>>Published — live</option>
              </select>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-sky" type="submit"><i class="bi bi-floppy"></i> Save Changes</button>
              <a href="/lms/pages/instructor/dashboard.php" class="btn btn-outline">Cancel</a>
            </div>
          </form>
        </div>
      </div>

      <div>
        <div class="card mb-2">
          <div class="card-header"><i class="bi bi-list-ul"></i> Lessons (<?= count($lessons) ?>)</div>
          <?php if($lessons): foreach($lessons as $l): ?>
            <div style="display:flex;align-items:center;gap:.6rem;padding:.75rem 1rem;border-bottom:1px solid var(--border)">
              <span style="color:var(--ink-muted);font-size:.8rem;width:20px"><?= $l['lesson_order'] ?>.</span>
              <span style="flex:1;font-size:.88rem"><?= e($l['title']) ?></span>
              <a href="/lms/pages/instructor/lesson_edit.php?id=<?= $l['id'] ?>" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i></a>
            </div>
          <?php endforeach; else: ?>
            <div style="padding:1rem;color:var(--ink-muted);font-size:.88rem">No lessons yet.</div>
          <?php endif; ?>
          <div style="padding:.75rem 1rem;border-top:1px solid var(--border)">
            <a href="/lms/pages/instructor/lesson_add.php?course_id=<?= $id ?>" class="btn btn-sky btn-sm btn-block"><i class="bi bi-plus-circle"></i> Add Lesson</a>
          </div>
        </div>
        <div class="card card-danger">
          <div class="card-header"><i class="bi bi-exclamation-triangle"></i> Danger Zone</div>
          <div class="card-body">
            <p style="font-size:.85rem;color:var(--ink-muted);margin-bottom:.8rem">Permanently deletes course, all lessons, quizzes, and enrollments.</p>
            <form method="POST" onsubmit="return confirm('Delete this course permanently?')">
              <button name="delete_course" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Delete Course</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>
<style>@media(max-width:768px){.dash-content>[style*="grid-template-columns"]{grid-template-columns:1fr!important}}</style>
<?php include __DIR__.'/../../includes/footer.php'; ?>
