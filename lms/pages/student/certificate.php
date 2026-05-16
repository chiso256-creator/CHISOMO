<?php
// ── pages/student/certificate.php ────────────────────────────
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('student');
$db  = getDB();
$uid = $_SESSION['user_id'];
$cid = (int)($_GET['course_id'] ?? 0);

// Verify enrollment and 100% completion
$course = $db->prepare(
    "SELECT c.*, u.full_name AS instructor
     FROM courses c JOIN users u ON c.instructor_id=u.id
     WHERE c.id=? AND c.status='published'"
);
$course->execute([$cid]);
$course = $course->fetch();

if (!$course || !isEnrolled($uid, $cid)) {
    setFlash('error', 'You are not enrolled in this course.');
    header('Location: /lms/pages/student/dashboard.php'); exit;
}

$pct = getCourseProgress($uid, $cid);
if ($pct < 100) {
    setFlash('error', 'Complete all lessons first to get your certificate.');
    header('Location: /lms/pages/student/dashboard.php'); exit;
}

$student = $_SESSION['full_name'] ?? '';
$courseTitle = $course['title'];
$instructor  = $course['instructor'];
$date        = date('d F Y');

// For print — no navbar needed, just a clean certificate page
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Certificate — <?= htmlspecialchars($courseTitle) ?></title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Georgia', serif; background: #f5f5f5; min-height: 100vh;
         display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem; }

  .cert-card {
    background: #fff;
    width: 100%; max-width: 820px;
    padding: 60px 70px;
    border: 3px solid #028090;
    outline: 6px solid #E8F6F8;
    outline-offset: -14px;
    text-align: center;
    box-shadow: 0 8px 40px rgba(2,128,144,.18);
    position: relative;
  }
  .cert-logo { font-size: 2.8rem; margin-bottom: .4rem; }
  .cert-site { font-size: 1.3rem; font-weight: 700; color: #028090; letter-spacing: .08em;
               margin-bottom: 1.5rem; font-family: 'Segoe UI', sans-serif; }

  .cert-label { font-size: .9rem; color: #6B8FA3; letter-spacing: .14em; text-transform: uppercase;
                margin-bottom: .6rem; font-family: 'Segoe UI', sans-serif; }
  .cert-name  { font-size: 2.6rem; color: #028090; margin-bottom: .6rem; font-style: italic; }
  .cert-body  { font-size: 1rem; color: #3D5A80; margin-bottom: .3rem; font-family: 'Segoe UI', sans-serif; }
  .cert-course{ font-size: 1.5rem; font-weight: 700; color: #1A2E35;
                margin: .8rem 0 1.8rem; line-height: 1.3; }

  .cert-line  { border: none; border-top: 1px solid #E8F6F8; margin: 1.8rem 0; }

  .cert-footer { display: grid; grid-template-columns: 1fr auto 1fr; align-items: end; gap: 1rem;
                 font-family: 'Segoe UI', sans-serif; }
  .cert-sig   { font-size: .85rem; color: #6B8FA3; }
  .cert-sig strong { display: block; color: #1A2E35; font-size: .95rem; margin-bottom: .2rem; }
  .cert-seal  { font-size: 3.5rem; }
  .cert-date  { text-align: right; font-size: .85rem; color: #6B8FA3; }
  .cert-date strong { display: block; color: #1A2E35; font-size: .95rem; }

  .cert-badge { display: inline-block; background: #028090; color: #fff; font-family: 'Segoe UI', sans-serif;
                font-size: .78rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
                padding: .35rem 1.2rem; border-radius: 20px; margin-bottom: 1.2rem; }

  /* Decorative corners */
  .corner { position: absolute; width: 40px; height: 40px; border-color: #02C39A; border-style: solid; }
  .corner-tl { top: 18px; left: 18px; border-width: 3px 0 0 3px; }
  .corner-tr { top: 18px; right: 18px; border-width: 3px 3px 0 0; }
  .corner-bl { bottom: 18px; left: 18px; border-width: 0 0 3px 3px; }
  .corner-br { bottom: 18px; right: 18px; border-width: 0 3px 3px 0; }

  .actions { margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
  .btn { display: inline-block; padding: .6rem 1.5rem; border-radius: 6px; font-size: .92rem;
         font-weight: 600; cursor: pointer; text-decoration: none; border: none; font-family: 'Segoe UI', sans-serif; }
  .btn-primary { background: #028090; color: #fff; }
  .btn-outline { background: transparent; border: 2px solid #028090; color: #028090; }

  @media print {
    body { background: #fff; padding: 0; }
    .actions { display: none; }
    .cert-card { box-shadow: none; outline: 6px solid #E8F6F8; }
  }
</style>
</head>
<body>

<div class="cert-card">
  <div class="corner corner-tl"></div>
  <div class="corner corner-tr"></div>
  <div class="corner corner-bl"></div>
  <div class="corner corner-br"></div>

  <div class="cert-logo">🎓</div>
  <div class="cert-site">LEARNHUB</div>

  <div class="cert-badge">Certificate of Completion</div>

  <div class="cert-label">This is to certify that</div>
  <div class="cert-name"><?= htmlspecialchars($student) ?></div>

  <div class="cert-body">has successfully completed the course</div>
  <div class="cert-course"><?= htmlspecialchars($courseTitle) ?></div>
  <div class="cert-body" style="font-size:.88rem;color:#6B8FA3">
    with full lesson completion and all assessments
  </div>

  <hr class="cert-line">

  <div class="cert-footer">
    <div class="cert-sig">
      <strong><?= htmlspecialchars($instructor) ?></strong>
      Course Instructor
    </div>
    <div class="cert-seal">🏅</div>
    <div class="cert-date">
      <strong><?= $date ?></strong>
      Date of Completion
    </div>
  </div>
</div>

<div class="actions">
  <button class="btn btn-primary" onclick="window.print()">🖨 Print Certificate</button>
  <a href="/lms/pages/student/dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
</div>

</body>
</html>
