<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db=getDB(); $uid=$_SESSION['user_id'];
$cats=$db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=trim($_POST['title']??''); $desc=trim($_POST['description']??'');
    $catId=(int)($_POST['category_id']??0); $price=max(0,(float)($_POST['price']??0));
    if(!$title)$errors[]='Course title is required.';
    if(!$catId)$errors[]='Please select a category.';
    if(!$errors){
        $slug=makeSlug($title);
        $db->prepare("INSERT INTO courses (instructor_id,category_id,title,slug,description,price) VALUES (?,?,?,?,?,?)")
           ->execute([$uid,$catId,$title,$slug,$desc,$price]);
        $cid=$db->lastInsertId();
        setFlash('success','Course created! Now add lessons.');
        header("Location: /lms/pages/instructor/lessons.php?course_id=$cid"); exit;
    }
}
$pageTitle='Create New Course';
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
      <a href="/lms/pages/instructor/course_create.php" class="active"><i class="bi bi-plus-circle"></i> New Course</a>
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
    <h1><i class="bi bi-plus-circle" style="color:var(--sky-dark)"></i> Create New Course</h1>
    <?php foreach($errors as $e): ?><div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($e) ?></div><?php endforeach; ?>
    <div class="card" style="max-width:680px">
      <div class="card-header"><i class="bi bi-journal-plus"></i> Course Details</div>
      <div class="card-body">
        <form method="POST">
          <div class="form-group">
            <label class="form-label">Course Title *</label>
            <input class="form-control" name="title" value="<?= e($_POST['title']??'') ?>" placeholder="e.g. Introduction to Microsoft Word" required>
          </div>
          <div class="form-group">
            <label class="form-label">Category *</label>
            <select class="form-control" name="category_id" required>
              <option value="">— Select a category —</option>
              <?php foreach($cats as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($_POST['category_id']??'')==$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="5" placeholder="What will students learn?"><?= e($_POST['description']??'') ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Price (MWK) — enter 0 for Free</label>
            <div class="input-group"><i class="bi bi-currency-exchange"></i><input class="form-control" type="number" name="price" min="0" step="100" value="<?= e($_POST['price']??'0') ?>"></div>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-sky" type="submit"><i class="bi bi-arrow-right-circle"></i> Create Course &amp; Add Lessons</button>
            <a href="/lms/pages/instructor/dashboard.php" class="btn btn-outline">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
