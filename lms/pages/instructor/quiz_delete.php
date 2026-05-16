<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db  = getDB();
$uid = $_SESSION['user_id'];

$quizId  = (int)($_POST['quiz_id']  ?? 0);
$lessonId= (int)($_POST['lesson_id']?? 0);

// Verify ownership
$check = $db->prepare(
    "SELECT q.id FROM quizzes q
     JOIN lessons l ON q.lesson_id=l.id
     JOIN courses c ON l.course_id=c.id
     WHERE q.id=? AND c.instructor_id=?"
);
$check->execute([$quizId, $uid]);
if ($check->fetch()) {
    $db->prepare("DELETE FROM quizzes WHERE id=?")->execute([$quizId]);
    setFlash('success','Question deleted.');
} else {
    setFlash('error','Not authorised.');
}
header("Location: /lms/pages/instructor/quiz_add.php?lesson_id=$lessonId");
exit;
