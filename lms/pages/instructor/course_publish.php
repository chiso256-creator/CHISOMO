<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('instructor');
$db  = getDB();
$uid = $_SESSION['user_id'];
$id  = (int)($_GET['id'] ?? 0);

// Verify ownership
$course = $db->prepare("SELECT * FROM courses WHERE id=? AND instructor_id=?");
$course->execute([$id, $uid]);
$course = $course->fetch();

if (!$course) {
    setFlash('error', 'Course not found.');
    header('Location: /lms/pages/instructor/dashboard.php'); exit;
}

// Check course has at least one lesson before publishing
if ($course['status'] === 'draft') {
    $lessonCount = $db->prepare("SELECT COUNT(*) FROM lessons WHERE course_id=?");
    $lessonCount->execute([$id]);
    if ((int)$lessonCount->fetchColumn() === 0) {
        setFlash('error', 'Add at least one lesson before publishing.');
        header('Location: /lms/pages/instructor/lessons.php?course_id='.$id); exit;
    }
    $db->prepare("UPDATE courses SET status='published' WHERE id=?")->execute([$id]);
    setFlash('success', '"'.htmlspecialchars($course['title']).'" is now published and visible to students!');
} else {
    $db->prepare("UPDATE courses SET status='draft' WHERE id=?")->execute([$id]);
    setFlash('success', '"'.htmlspecialchars($course['title']).'" has been set back to draft.');
}

header('Location: /lms/pages/instructor/dashboard.php'); exit;
