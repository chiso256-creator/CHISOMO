<?php
require_once __DIR__ . '/../../includes/helpers.php';
requireRole('student');
$db=getDB(); $uid=$_SESSION['user_id'];
$user=$db->prepare("SELECT * FROM users WHERE id=?"); $user->execute([$uid]); $user=$user->fetch();
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['full_name']??''); $bio=trim($_POST['bio']??'');
    $pass=$_POST['new_password']??''; $pass2=$_POST['new_password2']??'';
    if(!$name)$errors[]='Full name is required.';
    if($pass&&strlen($pass)<6)$errors[]='Password must be at least 6 characters.';
    if($pass&&$pass!==$pass2)$errors[]='Passwords do not match.';
    if(!$errors){
        if($pass) $db->prepare("UPDATE users SET full_name=?,bio=?,password=? WHERE id=?")->execute([$name,$bio,password_hash($pass,PASSWORD_DEFAULT),$uid]);
        else       $db->prepare("UPDATE users SET full_name=?,bio=? WHERE id=?")->execute([$name,$bio,$uid]);
        $_SESSION['full_name']=$name; setFlash('success','Profile updated.'); header('Location: /lms/pages/student/profile.php'); exit;
    }
}
$pageTitle='My Profile';
include __DIR__.'/../../includes/header.php';
?>
<div class="dash-layout">
  <aside class="sidebar">
    <div class="sidebar-user">
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'U',0,1)) ?></div>
      <div class="sidebar-name"><?= e($_SESSION['full_name'] ?? '') ?></div>
      <div class="sidebar-role">Student</div>
    </div>
    <div class="sidebar-nav">
      <a href="/lms/pages/student/dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
      <a href="/lms/pages/courses/browse.php"><i class="bi bi-grid-3x3-gap"></i> Browse Courses</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/student/quiz_history.php"><i class="bi bi-bar-chart"></i> Quiz Results</a>
      <a href="/lms/pages/student/profile.php" class="active"><i class="bi bi-person-gear"></i> My Profile</a>
      <div class="nav-divider"></div>
      <a href="/lms/pages/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </aside>
  <main class="dash-content">
    <?= getFlash() ?>
    <h1>My Profile</h1>
    <div style="max-width:540px">
      <div class="card">
        <div class="card-header"><i class="bi bi-person-gear"></i> Account Details</div>
        <div class="card-body">
          <?php foreach($errors as $err): ?><div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($err) ?></div><?php endforeach; ?>
          <form method="POST">
            <div class="form-group">
              <label class="form-label">Full Name</label>
              <div class="input-group"><i class="bi bi-person"></i><input class="form-control" name="full_name" value="<?= e($user['full_name']) ?>" required></div>
            </div>
            <div class="form-group">
              <label class="form-label">Email Address</label>
              <div class="input-group"><i class="bi bi-envelope"></i><input class="form-control" value="<?= e($user['email']) ?>" disabled style="opacity:.6"></div>
              <div class="form-hint">Email cannot be changed.</div>
            </div>
            <div class="form-group">
              <label class="form-label">Bio (optional)</label>
              <textarea class="form-control" name="bio" rows="3" placeholder="Tell us about yourself…"><?= e($user['bio']??'') ?></textarea>
            </div>
            <hr style="margin:1.25rem 0;border-color:var(--border)">
            <p style="font-size:.8rem;font-weight:700;color:var(--ink-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.75rem">
              <i class="bi bi-lock"></i> Change Password
            </p>
            <div class="form-group">
              <label class="form-label">New Password</label>
              <div class="input-group"><i class="bi bi-lock"></i><input class="form-control" type="password" name="new_password" placeholder="Leave blank to keep current"></div>
            </div>
            <div class="form-group">
              <label class="form-label">Confirm New Password</label>
              <div class="input-group"><i class="bi bi-lock-fill"></i><input class="form-control" type="password" name="new_password2" placeholder="Repeat new password"></div>
            </div>
            <button class="btn btn-primary" type="submit"><i class="bi bi-floppy"></i> Save Changes</button>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>
<?php include __DIR__.'/../../includes/footer.php'; ?>
