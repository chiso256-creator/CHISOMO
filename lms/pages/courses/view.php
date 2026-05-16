<?php
require_once __DIR__ . '/../../includes/helpers.php';
$db = getDB();
$id = (int)($_GET['id'] ?? 0);

$course = $db->prepare(
    "SELECT c.*,u.full_name AS instructor,u.bio AS instructor_bio,cat.name AS category
     FROM courses c JOIN users u ON c.instructor_id=u.id JOIN categories cat ON c.category_id=cat.id
     WHERE c.id=? AND c.status='published'"
);
$course->execute([$id]); $course = $course->fetch();
if (!$course) { header('Location: /lms/pages/courses/browse.php'); exit; }

$lessons = $db->prepare("SELECT * FROM lessons WHERE course_id=? ORDER BY lesson_order");
$lessons->execute([$id]); $lessons = $lessons->fetchAll();

$enrolled = isLoggedIn() && isStudent() && isEnrolled($_SESSION['user_id'], $id);

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['enroll'])) {
    requireRole('student');
    if (!$enrolled) {
        $db->prepare("INSERT IGNORE INTO enrollments (student_id,course_id) VALUES (?,?)")->execute([$_SESSION['user_id'],$id]);
        setFlash('success','Enrolled successfully! Start learning now.');
        header("Location: /lms/pages/courses/view.php?id=$id"); exit;
    }
}

$catIcons = ['Basic Computer Skills'=>'bi-laptop','Business Fundamentals'=>'bi-graph-up-arrow',
             'Personal Development'=>'bi-person-hearts','Technology'=>'bi-code-slash','Design'=>'bi-palette'];
$icon = $catIcons[$course['category']] ?? 'bi-book';
$pageTitle = $course['title'];
include __DIR__ . '/../../includes/header.php';
?>

<div style="background:var(--black);padding:2.5rem 0">
  <div class="container">
    <p style="font-size:.82rem;color:rgba(255,255,255,.4);margin-bottom:.6rem">
      <a href="/lms/pages/courses/browse.php" style="color:rgba(255,255,255,.4)">
        <i class="bi bi-arrow-left"></i> Browse Courses
      </a>
      &nbsp;/ <?= e($course['category']) ?>
    </p>
    <span class="badge badge-sky mb-2"><i class="bi <?= $icon ?>"></i> <?= e($course['category']) ?></span>
    <h1 style="color:var(--white);font-size:1.7rem;margin:.5rem 0 .6rem"><?= e($course['title']) ?></h1>
    <p style="color:rgba(255,255,255,.5);font-size:.9rem">
      <i class="bi bi-person-circle" style="color:var(--sky)"></i> by <?= e($course['instructor']) ?>
      &nbsp;&nbsp;<i class="bi bi-file-text" style="color:var(--sky)"></i> <?= count($lessons) ?> lessons
    </p>
  </div>
</div>

<div class="container page-wrap">
  <?= getFlash() ?>

  <div style="display:grid;grid-template-columns:1fr 320px;gap:2rem;align-items:start">

    <!-- LEFT -->
    <div>
      <?php if ($course['description']): ?>
        <div class="card mb-3">
          <div class="card-header"><i class="bi bi-info-circle"></i> About This Course</div>
          <div class="card-body">
            <p style="line-height:1.8;color:var(--ink-mid)"><?= nl2br(e($course['description'])) ?></p>
          </div>
        </div>
      <?php endif; ?>

      <div class="card mb-3">
        <div class="card-header"><i class="bi bi-list-ol"></i> Course Content (<?= count($lessons) ?> lesson<?= count($lessons)!=1?'s':'' ?>)</div>
        <?php if ($lessons): ?>
          <div>
          <?php foreach ($lessons as $i=>$l): ?>
            <div style="display:flex;align-items:center;gap:1rem;padding:.85rem 1.4rem;border-bottom:1px solid var(--border)">
              <div style="width:28px;height:28px;border-radius:50%;background:var(--sky-faint);border:1.5px solid var(--border-sky);display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;color:var(--sky-darker);flex-shrink:0">
                <?= $i+1 ?>
              </div>
              <span style="flex:1;font-size:.9rem;color:var(--ink)"><?= e($l['title']) ?></span>
              <?php if ($enrolled): ?>
                <a href="/lms/pages/student/lesson.php?id=<?= $l['id'] ?>" class="btn btn-outline-sky btn-sm">
                  <i class="bi bi-play-circle"></i> Study
                </a>
              <?php else: ?>
                <span style="color:var(--ink-muted);font-size:.8rem"><i class="bi bi-lock"></i> Enroll to access</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="card-body"><p style="color:var(--ink-muted)">No lessons added yet.</p></div>
        <?php endif; ?>
      </div>

      <div class="card">
        <div class="card-header"><i class="bi bi-person-workspace"></i> About the Instructor</div>
        <div class="card-body">
          <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.6rem">
            <div style="width:42px;height:42px;border-radius:10px;background:var(--black);color:var(--sky);display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:800">
              <?= strtoupper(substr($course['instructor'],0,1)) ?>
            </div>
            <strong style="color:var(--black)"><?= e($course['instructor']) ?></strong>
          </div>
          <p style="color:var(--ink-muted);font-size:.9rem"><?= $course['instructor_bio'] ? e($course['instructor_bio']) : 'No bio provided.' ?></p>
        </div>
      </div>
    </div>

    <!-- RIGHT: Enroll box -->
    <div class="card card-elevated" style="position:sticky;top:80px">
      <div class="course-thumb" style="height:160px">
        <i class="bi <?= $icon ?>" style="font-size:4rem"></i>
      </div>
      <div class="card-body">
        <div style="font-size:1.75rem;font-weight:900;color:var(--black);margin-bottom:.25rem">
          <?= $course['price']==0 ? '<span style="color:var(--success)"><i class="bi bi-gift"></i> Free</span>' : 'MWK '.number_format($course['price'],2) ?>
        </div>
        <div style="margin:1rem 0">
          <?php if ($enrolled): ?>
            <div class="alert alert-success" style="margin-bottom:.75rem">
              <i class="bi bi-check-circle-fill"></i> You are enrolled!
            </div>
            <a href="/lms/pages/student/dashboard.php" class="btn btn-outline btn-block mb-2">
              <i class="bi bi-house-door"></i> Go to Dashboard
            </a>
            <?php if ($lessons): ?>
              <a href="/lms/pages/student/lesson.php?id=<?= $lessons[0]['id'] ?>" class="btn btn-sky btn-block">
                <i class="bi bi-play-fill"></i> Start First Lesson
              </a>
            <?php endif; ?>
          <?php elseif (isLoggedIn() && isStudent()): ?>
            <form method="POST">
              <button name="enroll" class="btn btn-primary btn-block btn-lg">
                <i class="bi bi-rocket-takeoff"></i>
                Enroll Now — <?= $course['price']==0?'Free':'MWK '.number_format($course['price'],2) ?>
              </button>
            </form>
          <?php elseif (!isLoggedIn()): ?>
            <a href="/lms/pages/auth/register.php" class="btn btn-sky btn-block btn-lg mb-2">
              <i class="bi bi-person-plus"></i> Register to Enroll
            </a>
            <a href="/lms/pages/auth/login.php" class="btn btn-outline btn-block">
              <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
          <?php else: ?>
            <p style="color:var(--ink-muted);font-size:.88rem;text-align:center">Log in as a student to enroll.</p>
          <?php endif; ?>
        </div>
        <div style="border-top:1.5px solid var(--border);padding-top:1rem">
          <?php foreach ([
            ['bi-file-text', count($lessons).' lesson'.(count($lessons)!=1?'s':'')],
            ['bi-clock', 'Self-paced learning'],
            ['bi-patch-check', 'Quiz after each lesson'],
            ['bi-award', 'Certificate on completion'],
          ] as [$i,$t]): ?>
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.83rem;color:var(--ink-mid);margin-bottom:.4rem">
              <i class="bi <?= $i ?>" style="color:var(--sky-dark);width:18px"></i> <?= $t ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
@media(max-width:768px){
  .container>[style*="grid-template-columns:1fr 320px"]{grid-template-columns:1fr!important}
}
</style>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
