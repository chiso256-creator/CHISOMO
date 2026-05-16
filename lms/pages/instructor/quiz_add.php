<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db=getDB(); $uid=$_SESSION['user_id'];
$lid=(int)($_GET['lesson_id']??$_POST['lesson_id']??0);
$lesson=$db->prepare("SELECT l.*,c.title AS course_title,c.id AS course_id,c.instructor_id FROM lessons l JOIN courses c ON l.course_id=c.id WHERE l.id=?");
$lesson->execute([$lid]); $lesson=$lesson->fetch();
if(!$lesson||$lesson['instructor_id']!=$uid){setFlash('error','Not found.');header('Location: /lms/pages/instructor/dashboard.php');exit;}
$existing=$db->prepare("SELECT * FROM quizzes WHERE lesson_id=? ORDER BY id"); $existing->execute([$lid]); $existing=$existing->fetchAll();
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['question'])){
    $q=trim($_POST['question']??''); $a=trim($_POST['option_a']??''); $b=trim($_POST['option_b']??'');
    $c=trim($_POST['option_c']??''); $d=trim($_POST['option_d']??''); $ans=strtolower(trim($_POST['correct_answer']??''));
    if(!$q)$errors[]='Question is required.';
    if(!$a||!$b||!$c||!$d)$errors[]='All four options are required.';
    if(!in_array($ans,['a','b','c','d']))$errors[]='Select a valid correct answer.';
    if(!$errors){
        $db->prepare("INSERT INTO quizzes (lesson_id,question,option_a,option_b,option_c,option_d,correct_answer) VALUES (?,?,?,?,?,?,?)")->execute([$lid,$q,$a,$b,$c,$d,$ans]);
        setFlash('success','Question added!'); header("Location: /lms/pages/instructor/quiz_add.php?lesson_id=$lid"); exit;
    }
}
$pageTitle='Add Quiz Questions';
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
      <a href="/lms/pages/instructor/lessons.php?course_id=<?= $lesson['course_id'] ?>"><i class="bi bi-list-ul"></i> Back to Lessons</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>
  <main class="dash-content">
    <?= getFlash() ?>
    <div class="mb-3">
      <a href="/lms/pages/instructor/lessons.php?course_id=<?= $lesson['course_id'] ?>" style="font-size:.82rem;color:var(--ink-muted)"><i class="bi bi-arrow-left"></i> Back to Lessons</a>
      <h1 style="margin:.25rem 0"><i class="bi bi-patch-question" style="color:var(--sky-dark)"></i> Quiz Questions</h1>
      <p style="font-size:.85rem;color:var(--ink-muted)">Lesson: <strong><?= e($lesson['title']) ?></strong> &mdash; <?= e($lesson['course_title']) ?></p>
    </div>

    <!-- Existing questions -->
    <?php if($existing): ?>
      <div class="card mb-3" style="max-width:820px">
        <div class="card-header"><i class="bi bi-list-check"></i> Existing Questions (<?= count($existing) ?>)</div>
        <?php foreach($existing as $i=>$q): ?>
          <div style="padding:.85rem 1.2rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:flex-start;gap:1rem">
            <div style="flex:1">
              <div style="font-weight:600;font-size:.9rem;margin-bottom:.3rem;color:var(--black)">Q<?= $i+1 ?>: <?= e($q['question']) ?></div>
              <div style="font-size:.8rem;color:var(--ink-muted)">
                A: <?= e($q['option_a']) ?> &nbsp;·&nbsp; B: <?= e($q['option_b']) ?> &nbsp;·&nbsp; C: <?= e($q['option_c']) ?> &nbsp;·&nbsp; D: <?= e($q['option_d']) ?>
              </div>
              <span class="badge badge-success mt-1"><i class="bi bi-check-circle"></i> Answer: <?= strtoupper($q['correct_answer']) ?></span>
            </div>
            <form method="POST" action="/lms/pages/instructor/quiz_delete.php">
              <input type="hidden" name="quiz_id" value="<?= $q['id'] ?>"><input type="hidden" name="lesson_id" value="<?= $lid ?>">
              <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Add question -->
    <div class="card" style="max-width:820px">
      <div class="card-header"><i class="bi bi-plus-circle"></i> Add New Question</div>
      <div class="card-body">
        <?php foreach($errors as $e): ?><div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($e) ?></div><?php endforeach; ?>
        <form method="POST">
          <input type="hidden" name="lesson_id" value="<?= $lid ?>">
          <div class="form-group">
            <label class="form-label">Question *</label>
            <textarea class="form-control" name="question" rows="2" placeholder="e.g. Which of the following is a spreadsheet application?" required><?= e($_POST['question']??'') ?></textarea>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <?php foreach(['a'=>'Option A','b'=>'Option B','c'=>'Option C','d'=>'Option D'] as $k=>$label): ?>
              <div class="form-group">
                <label class="form-label"><?= $label ?> *</label>
                <input class="form-control" name="option_<?= $k ?>" value="<?= e($_POST['option_'.$k]??'') ?>" placeholder="<?= $label ?>" required>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="form-group">
            <label class="form-label">Correct Answer *</label>
            <select class="form-control" name="correct_answer" required>
              <option value="">— Select correct option —</option>
              <?php foreach(['a'=>'A','b'=>'B','c'=>'C','d'=>'D'] as $v=>$l): ?>
                <option value="<?= $v ?>" <?= ($_POST['correct_answer']??'')===$v?'selected':'' ?>>Option <?= $l ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-plus-circle"></i> Add Question</button>
            <a href="/lms/pages/instructor/lessons.php?course_id=<?= $lesson['course_id'] ?>" class="btn btn-sky"><i class="bi bi-check-circle"></i> Done</a>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
