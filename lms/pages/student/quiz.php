<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('student');
$db=$db=getDB(); $uid=$_SESSION['user_id'];
$lid=(int)($_GET['lesson_id']??0);

$lesson=$db->prepare("SELECT l.*,c.id AS course_id,c.title AS course_title FROM lessons l JOIN courses c ON l.course_id=c.id WHERE l.id=?");
$lesson->execute([$lid]); $lesson=$lesson->fetch();
if(!$lesson||!isEnrolled($uid,$lesson['course_id'])){header('Location: /lms/pages/student/dashboard.php');exit;}

$questions=$db->prepare("SELECT * FROM quizzes WHERE lesson_id=? ORDER BY id");
$questions->execute([$lid]); $questions=$questions->fetchAll();

$attempt=$db->prepare("SELECT * FROM quiz_results WHERE student_id=? AND lesson_id=?");
$attempt->execute([$uid,$lid]); $attempt=$attempt->fetch();

$result=null;
if($_SERVER['REQUEST_METHOD']==='POST'&&!$attempt){
    $score=0; $details=[];
    foreach($questions as $q){
        $ans=strtolower(trim($_POST['q_'.$q['id']]??''));
        $correct=$ans===$q['correct_answer'];
        if($correct)$score++;
        $details[]=['q'=>$q,'given'=>$ans,'correct'=>$correct];
    }
    $total=count($questions);
    $db->prepare("INSERT INTO quiz_results (student_id,lesson_id,score,total) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE score=VALUES(score),total=VALUES(total),taken_at=NOW()")
       ->execute([$uid,$lid,$score,$total]);
    $result=['score'=>$score,'total'=>$total,'details'=>$details];
    $attempt=['score'=>$score,'total'=>$total];
}

$pageTitle='Quiz: '.$lesson['title'];
include __DIR__.'/../../includes/header.php';
?>
<div class="container page-wrap" style="max-width:720px">
  <?= getFlash() ?>
  <div class="mb-3">
    <a href="/lms/pages/student/lesson.php?id=<?= $lid ?>" style="font-size:.85rem;color:var(--ink-muted);display:flex;align-items:center;gap:.3rem">
      <i class="bi bi-arrow-left"></i> Back to Lesson
    </a>
  </div>

  <div style="margin-bottom:1.5rem">
    <h1 style="font-size:1.3rem;margin-bottom:.25rem"><i class="bi bi-clipboard2-check" style="color:var(--sky-dark)"></i> Quiz: <?= e($lesson['title']) ?></h1>
    <p style="font-size:.85rem;color:var(--ink-muted)"><?= count($questions) ?> question<?= count($questions)!=1?'s':'' ?> — choose the best answer for each</p>
  </div>

  <?php if($attempt&&!$result): ?>
    <!-- Already taken -->
    <div class="card card-elevated">
      <div class="card-body text-center" style="padding:2.5rem">
        <?php $pct2=$attempt['total']>0?round($attempt['score']/$attempt['total']*100):0; ?>
        <div style="font-size:3.5rem;margin-bottom:.5rem"><?= $pct2>=70?'🏆':'📊' ?></div>
        <div style="font-size:2.2rem;font-weight:900;color:var(--black);margin-bottom:.3rem"><?= $attempt['score'] ?> / <?= $attempt['total'] ?></div>
        <div style="margin-bottom:.5rem">
          <span class="badge <?= $pct2>=70?'badge-success':'badge-warning' ?>" style="font-size:.9rem;padding:.4rem 1rem">
            <?= $pct2 ?>% — <?= $pct2>=70?'Passed ✓':'Needs Review' ?>
          </span>
        </div>
        <p style="color:var(--ink-muted);font-size:.88rem;margin-bottom:1.5rem">You have already completed this quiz.</p>
        <div class="d-flex gap-2" style="justify-content:center;flex-wrap:wrap">
          <a href="/lms/pages/student/lesson.php?id=<?= $lid ?>" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Back to Lesson</a>
          <a href="/lms/pages/student/dashboard.php" class="btn btn-outline"><i class="bi bi-house-door"></i> Dashboard</a>
        </div>
      </div>
    </div>

  <?php elseif($result): ?>
    <!-- Just submitted -->
    <div class="card mb-3">
      <div class="card-body text-center" style="padding:2rem">
        <?php $pct2=round($result['score']/$result['total']*100); ?>
        <div style="font-size:3rem;margin-bottom:.5rem"><?= $pct2>=70?'🏆':'📊' ?></div>
        <div style="font-size:2rem;font-weight:900;color:var(--black)"><?= $result['score'] ?> / <?= $result['total'] ?></div>
        <div class="mt-1 mb-2">
          <span class="badge <?= $pct2>=70?'badge-success':'badge-warning' ?>" style="font-size:.88rem;padding:.35rem .9rem">
            <?= $pct2 ?>% — <?= $pct2>=70?'<span>Passed!</span>':'Better luck next time' ?>
          </span>
        </div>
      </div>
    </div>

    <div class="quiz-wrap">
    <?php foreach($result['details'] as $i=>$d): ?>
      <div class="question-block" style="border-left:4px solid <?= $d['correct']?'var(--success)':'var(--danger)' ?>">
        <p><?= $i+1 ?>. <?= e($d['q']['question']) ?></p>
        <?php foreach(['a','b','c','d'] as $opt):
          $isCorrect=$opt===$d['q']['correct_answer'];
          $isGiven=$opt===$d['given'];
        ?>
          <div class="option-label <?= $isCorrect?'option-correct':($isGiven&&!$isCorrect?'option-wrong':'') ?>">
            <i class="bi <?= $isCorrect?'bi-check-circle-fill':($isGiven&&!$isCorrect?'bi-x-circle-fill':'bi-circle') ?>" style="color:<?= $isCorrect?'var(--success)':($isGiven&&!$isCorrect?'var(--danger)':'var(--ink-muted)') ?>"></i>
            <strong><?= strtoupper($opt) ?>.</strong> <?= e($d['q']['option_'.$opt]) ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
    </div>
    <div class="d-flex gap-2 mt-2">
      <a href="/lms/pages/student/lesson.php?id=<?= $lid ?>" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Back to Lesson</a>
      <a href="/lms/pages/student/dashboard.php" class="btn btn-outline"><i class="bi bi-house-door"></i> Dashboard</a>
    </div>

  <?php elseif($questions): ?>
    <!-- Take quiz -->
    <form method="POST" class="quiz-wrap">
      <?php foreach($questions as $i=>$q): ?>
        <div class="question-block">
          <p><?= $i+1 ?>. <?= e($q['question']) ?></p>
          <?php foreach(['a','b','c','d'] as $opt): ?>
            <label class="option-label">
              <input type="radio" name="q_<?= $q['id'] ?>" value="<?= $opt ?>" required>
              <strong><?= strtoupper($opt) ?>.</strong> <?= e($q['option_'.$opt]) ?>
            </label>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
      <button class="btn btn-sky btn-lg" type="submit"><i class="bi bi-send"></i> Submit Quiz</button>
    </form>
  <?php else: ?>
    <div class="empty-state card"><i class="bi bi-clipboard2"></i><h3>No quiz yet</h3><p>The instructor hasn't added quiz questions for this lesson yet.</p></div>
  <?php endif; ?>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
