<?php
require_once __DIR__ . '/../../includes/helpers.php';
$pageTitle = 'Browse Courses';
$db = getDB();
$cats   = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$search = trim($_GET['q']  ?? '');
$catId  = (int)($_GET['cat'] ?? 0);

$sql = "SELECT c.*, u.full_name AS instructor, cat.name AS category,
               (SELECT COUNT(*) FROM lessons WHERE course_id=c.id) AS lesson_count,
               (SELECT COUNT(*) FROM enrollments WHERE course_id=c.id) AS enroll_count
        FROM courses c JOIN users u ON c.instructor_id=u.id JOIN categories cat ON c.category_id=cat.id
        WHERE c.status='published'";
$params = [];
if ($search) { $sql .= " AND (c.title LIKE ? OR c.description LIKE ?)"; $params[]='%'.$search.'%'; $params[]='%'.$search.'%'; }
if ($catId)  { $sql .= " AND c.category_id=?"; $params[]=$catId; }
$sql .= " ORDER BY c.created_at DESC";
$st = $db->prepare($sql); $st->execute($params);
$courses = $st->fetchAll();

$catIcons = ['Basic Computer Skills'=>'bi-laptop','Business Fundamentals'=>'bi-graph-up-arrow',
             'Personal Development'=>'bi-person-hearts','Technology'=>'bi-code-slash','Design'=>'bi-palette'];
include __DIR__ . '/../../includes/header.php';
?>
<div style="background:var(--black);padding:2.5rem 0">
  <div class="container">
    <h1 style="color:var(--white);margin-bottom:1.1rem;font-size:1.6rem">
      <i class="bi bi-grid-3x3-gap-fill" style="color:var(--sky)"></i> Browse Courses
    </h1>
    <form method="GET" class="d-flex gap-2 flex-wrap">
      <div class="input-group" style="flex:1;min-width:240px;max-width:380px">
        <i class="bi bi-search" style="color:var(--ink-muted)"></i>
        <input class="form-control" name="q" placeholder="Search courses…" value="<?= e($search) ?>" style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);color:#fff">
      </div>
      <select class="form-control" name="cat" style="max-width:220px;background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);color:#fff">
        <option value="">All Categories</option>
        <?php foreach ($cats as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= $catId==$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-sky" type="submit"><i class="bi bi-search"></i> Search</button>
      <?php if ($search||$catId): ?>
        <a href="/lms/pages/courses/browse.php" class="btn" style="background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.15)">
          <i class="bi bi-x-circle"></i> Clear
        </a>
      <?php endif; ?>
    </form>
  </div>
</div>

<div class="container page-wrap">
  <?= getFlash() ?>

  <!-- Category pills -->
  <div class="d-flex gap-2 flex-wrap mb-3">
    <a href="/lms/pages/courses/browse.php" class="badge <?= !$catId?'badge-dark':'badge-sky' ?>" style="font-size:.78rem;padding:.35rem .8rem;cursor:pointer;text-decoration:none">
      All
    </a>
    <?php foreach ($cats as $cat): ?>
      <a href="/lms/pages/courses/browse.php?cat=<?= $cat['id'] ?>"
         class="badge <?= $catId==$cat['id']?'badge-dark':'badge-sky' ?>" style="font-size:.78rem;padding:.35rem .8rem;cursor:pointer;text-decoration:none">
        <i class="bi <?= $catIcons[$cat['name']]??'bi-book' ?>"></i>
        <?= e($cat['name']) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="d-flex justify-between align-center mb-2">
    <p style="font-size:.85rem;color:var(--ink-muted)">
      <strong style="color:var(--black)"><?= count($courses) ?></strong> course<?= count($courses)!==1?'s':'' ?> found
    </p>
  </div>

  <?php if ($courses): ?>
    <div class="course-grid">
      <?php foreach ($courses as $c):
        $icon = $catIcons[$c['category']] ?? 'bi-book';
      ?>
        <div class="course-card">
          <div class="course-thumb">
            <i class="bi <?= $icon ?>"></i>
          </div>
          <div class="course-body">
            <div class="course-cat"><i class="bi <?= $icon ?>" style="font-size:.8rem"></i> <?= e($c['category']) ?></div>
            <div class="course-title"><?= e($c['title']) ?></div>
            <div class="course-instructor"><i class="bi bi-person-circle"></i> <?= e($c['instructor']) ?></div>
            <div class="d-flex gap-2 mt-1 mb-2" style="font-size:.78rem;color:var(--ink-muted)">
              <span><i class="bi bi-file-text"></i> <?= $c['lesson_count'] ?> lesson<?= $c['lesson_count']!=1?'s':'' ?></span>
              <span><i class="bi bi-people"></i> <?= $c['enroll_count'] ?> enrolled</span>
            </div>
            <div class="course-price <?= $c['price']==0?'free':'' ?>">
              <?= $c['price']==0 ? '<i class="bi bi-gift"></i> Free' : 'MWK '.number_format($c['price'],2) ?>
            </div>
          </div>
          <div class="course-footer">
            <a href="/lms/pages/courses/view.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm btn-block">
              <i class="bi bi-play-circle"></i> View Course
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <i class="bi bi-search"></i>
      <h3>No courses found</h3>
      <p>Try a different search term or category.</p>
      <a href="/lms/pages/courses/browse.php" class="btn btn-sky mt-2">Clear Filters</a>
    </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
