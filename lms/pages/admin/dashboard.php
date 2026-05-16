<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('admin');
$db = getDB();

$totalUsers       = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalStudents    = $db->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$totalInstructors = $db->query("SELECT COUNT(*) FROM users WHERE role='instructor'")->fetchColumn();
$totalCourses     = $db->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$publishedCourses = $db->query("SELECT COUNT(*) FROM courses WHERE status='published'")->fetchColumn();
$totalEnrollments = $db->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
$totalQuizResults = $db->query("SELECT COUNT(*) FROM quiz_results")->fetchColumn();

$recentUsers = $db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 10")->fetchAll();
$allCourses  = $db->query(
    "SELECT c.*,u.full_name AS instructor,cat.name AS category,
            (SELECT COUNT(*) FROM enrollments WHERE course_id=c.id) AS enroll_count
     FROM courses c JOIN users u ON c.instructor_id=u.id JOIN categories cat ON c.category_id=cat.id
     ORDER BY c.created_at DESC"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (isset($_POST['toggle_course'])) {
        $cid=(int)$_POST['toggle_course'];
        $cur=$db->prepare("SELECT status FROM courses WHERE id=?"); $cur->execute([$cid]); $cur=$cur->fetchColumn();
        $db->prepare("UPDATE courses SET status=? WHERE id=?")->execute([$cur==='published'?'draft':'published',$cid]);
        setFlash('success','Course status updated.'); header('Location: /lms/pages/admin/dashboard.php'); exit;
    }
    if (isset($_POST['delete_user'])) {
        $uid2=(int)$_POST['delete_user'];
        if ($uid2!==(int)$_SESSION['user_id']) { $db->prepare("DELETE FROM users WHERE id=?")->execute([$uid2]); setFlash('success','User deleted.'); }
        else setFlash('error','Cannot delete your own account.');
        header('Location: /lms/pages/admin/dashboard.php'); exit;
    }
}
$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../../includes/header.php';
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-user">
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'U',0,1)) ?></div>
      <div class="sidebar-name"><?= e($_SESSION['full_name'] ?? '') ?></div>
      <div class="sidebar-role">Admin</div>
    </div>
    <div class="sidebar-nav">
      <a href="/lms/pages/admin/dashboard.php" class="active"><i class="bi bi-shield-check"></i> Admin Panel</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/courses/browse.php"><i class="bi bi-grid-3x3-gap"></i> Browse Courses</a>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>

  <main class="dash-content">
    <?= getFlash() ?>
    <h1>Admin Panel</h1>

    <!-- Stats -->
    <div class="stats-grid">
      <?php foreach ([
        ['bi-people-fill',  $totalUsers,       'Total Users'],
        ['bi-mortarboard',  $totalStudents,     'Students'],
        ['bi-person-workspace', $totalInstructors, 'Instructors'],
        ['bi-journal-richtext', $totalCourses,  'Total Courses'],
        ['bi-broadcast',    $publishedCourses,  'Published'],
        ['bi-people',       $totalEnrollments,  'Enrollments'],
        ['bi-clipboard2-check', $totalQuizResults, 'Quiz Attempts'],
      ] as [$icon,$val,$label]): ?>
        <div class="stat-card">
          <div class="stat-icon"><i class="bi <?= $icon ?>"></i></div>
          <div><div class="stat-num"><?= $val ?></div><div class="stat-label"><?= $label ?></div></div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Users -->
    <div class="section-header mb-2">
      <div class="section-title"><i class="bi bi-people" style="color:var(--sky-dark)"></i> All Users</div>
    </div>
    <div class="card mb-4">
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr>
          </thead>
          <tbody>
          <?php foreach ($recentUsers as $u): ?>
            <tr>
              <td><strong><?= e($u['full_name']) ?></strong></td>
              <td style="color:var(--ink-muted);font-size:.83rem"><?= e($u['email']) ?></td>
              <td>
                <?php
                  $roleBadge = $u['role']==='admin' ? 'badge-dark' : ($u['role']==='instructor' ? 'badge-sky' : 'badge-success');
                  $roleIcon  = $u['role']==='admin' ? 'bi-shield-check' : ($u['role']==='instructor' ? 'bi-person-workspace' : 'bi-mortarboard');
                ?>
                <span class="badge <?= $roleBadge ?>">
                  <i class="bi <?= $roleIcon ?>"></i>
                  <?= ucfirst($u['role']) ?>
                </span>
              </td>
              <td style="color:var(--ink-muted);font-size:.83rem"><?= date('d M Y',strtotime($u['created_at'])) ?></td>
              <td>
                <?php if ($u['id']!==(int)$_SESSION['user_id']): ?>
                  <form method="POST" onsubmit="return confirm('Delete this user?')">
                    <input type="hidden" name="delete_user" value="<?= $u['id'] ?>">
                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                <?php else: ?>
                  <span style="font-size:.78rem;color:var(--ink-muted)">You</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Courses -->
    <div class="section-header mb-2">
      <div class="section-title"><i class="bi bi-journal-richtext" style="color:var(--sky-dark)"></i> All Courses</div>
    </div>
    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Title</th><th>Instructor</th><th>Category</th><th>Students</th><th>Status</th><th>Action</th></tr>
          </thead>
          <tbody>
          <?php foreach ($allCourses as $c): ?>
            <tr>
              <td><strong><?= e($c['title']) ?></strong></td>
              <td style="font-size:.85rem;color:var(--ink-muted)"><?= e($c['instructor']) ?></td>
              <td style="font-size:.83rem"><?= e($c['category']) ?></td>
              <td style="font-weight:600"><?= $c['enroll_count'] ?></td>
              <td>
                <span class="badge <?= $c['status']==='published'?'badge-success':'badge-warning' ?>">
                  <?= ucfirst($c['status']) ?>
                </span>
              </td>
              <td>
                <form method="POST" style="display:inline">
                  <input type="hidden" name="toggle_course" value="<?= $c['id'] ?>">
                  <button class="btn btn-outline btn-sm">
                    <i class="bi <?= $c['status']==='published'?'bi-eye-slash':'bi-broadcast' ?>"></i>
                    <?= $c['status']==='published'?'Unpublish':'Publish' ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
