<?php
// ── includes/helpers.php ──────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../config/db.php';

// ── Auth helpers ──────────────────────────────────────────────
function isLoggedIn()   { return isset($_SESSION['user_id']); }
function isStudent()    { return ($_SESSION['role'] ?? '') === 'student'; }
function isInstructor() { return ($_SESSION['role'] ?? '') === 'instructor'; }
function isAdmin()      { return ($_SESSION['role'] ?? '') === 'admin'; }

function requireLogin() {
    if (!isLoggedIn()) { header('Location: /lms/pages/auth/login.php'); exit; }
}
function requireRole(string $role) {
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) { header('Location: /lms/index.php'); exit; }
}

// ── Sanitise output ───────────────────────────────────────────
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// ── Flash messages ────────────────────────────────────────────
function setFlash(string $type, string $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function getFlash(): string {
    if (!isset($_SESSION['flash'])) return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $cls = $f['type'] === 'success' ? 'alert-success' : ($f['type'] === 'error' ? 'alert-error' : 'alert-info');
    return "<div class='alert {$cls}'>" . e($f['msg']) . "</div>";
}

// ── Slug generator ────────────────────────────────────────────
function makeSlug(string $text): string {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
    return $slug . '-' . substr(uniqid(), -5);
}

// ── Progress calculation ──────────────────────────────────────
function getCourseProgress(int $studentId, int $courseId): int {
    $db = getDB();
    $total = $db->prepare("SELECT COUNT(*) FROM lessons WHERE course_id = ?");
    $total->execute([$courseId]);
    $totalCount = (int) $total->fetchColumn();
    if ($totalCount === 0) return 0;

    $done = $db->prepare(
        "SELECT COUNT(*) FROM lesson_completions lc
         JOIN lessons l ON lc.lesson_id = l.id
         WHERE lc.student_id = ? AND l.course_id = ?"
    );
    $done->execute([$studentId, $courseId]);
    $doneCount = (int) $done->fetchColumn();
    return (int) round(($doneCount / $totalCount) * 100);
}

// ── Enrollment check ─────────────────────────────────────────
function isEnrolled(int $studentId, int $courseId): bool {
    $db = getDB();
    $st = $db->prepare("SELECT id FROM enrollments WHERE student_id=? AND course_id=?");
    $st->execute([$studentId, $courseId]);
    return (bool) $st->fetch();
}
