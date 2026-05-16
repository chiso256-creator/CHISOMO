<?php
require_once __DIR__ . '/../../includes/helpers.php';
if (isLoggedIn()) { header('Location: /lms/index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $db = getDB();
    $st = $db->prepare("SELECT * FROM users WHERE email = ?");
    $st->execute([$email]);
    $user = $st->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['email']     = $user['email'];
        setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
        if ($user['role']==='instructor') header('Location: /lms/pages/instructor/dashboard.php');
        elseif ($user['role']==='admin')  header('Location: /lms/pages/admin/dashboard.php');
        else                              header('Location: /lms/pages/student/dashboard.php');
        exit;
    } else { $error = 'Invalid email or password.'; }
}
$pageTitle = 'Login';
include __DIR__ . '/../../includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-left">
    <div class="auth-left-content">
      <div class="auth-icon"><i class="bi bi-mortarboard-fill"></i></div>
      <h2>Welcome Back</h2>
      <p>Continue your learning journey. Pick up right where you left off.</p>
      <div style="margin-top:2rem;display:flex;flex-direction:column;gap:.75rem">
        <?php foreach([['bi-clock-history','Learn at your own pace'],['bi-patch-check','Auto-graded quizzes'],['bi-award','Earn certificates']] as [$i,$t]): ?>
          <div style="display:flex;align-items:center;gap:.6rem;color:rgba(255,255,255,.5);font-size:.85rem">
            <i class="bi <?= $i ?>" style="color:var(--sky)"></i> <?= $t ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <div style="margin-bottom:1.75rem">
        <h2>Sign in</h2>
        <p class="auth-sub">Don't have an account? <a href="/lms/pages/auth/register.php" style="color:var(--sky-deeper);font-weight:600">Register free</a></p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($error) ?></div>
      <?php endif; ?>
      <?= getFlash() ?>

      <form method="POST">
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <div class="input-group">
            <i class="bi bi-envelope"></i>
            <input class="form-control" type="email" name="email" value="<?= e($_POST['email']??'') ?>" placeholder="you@example.com" required autofocus>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-group">
            <i class="bi bi-lock"></i>
            <input class="form-control" type="password" name="password" placeholder="Your password" required>
          </div>
        </div>
        <button class="btn btn-primary btn-block" type="submit" style="margin-top:.5rem">
          <i class="bi bi-box-arrow-in-right"></i> Sign In
        </button>
      </form>

      <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1.5px solid var(--border)">
        <p style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--ink-muted);margin-bottom:.6rem">Demo accounts</p>
        <div style="display:flex;flex-direction:column;gap:.3rem">
          <?php foreach([['shield-check','Admin','admin@lms.com','admin123'],['person-workspace','Instructor','chisomo@lms.com','password123'],['mortarboard','Student','grace@lms.com','password123']] as [$i,$r,$e,$p]): ?>
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.78rem;color:var(--ink-muted);font-family:'DM Mono',monospace;padding:.35rem .6rem;background:var(--off-white);border-radius:var(--radius-sm);border:1px solid var(--border)">
              <i class="bi bi-<?= $i ?>" style="color:var(--sky-dark)"></i>
              <span style="font-weight:700;color:var(--ink)"><?= $r ?>:</span>
              <?= $e ?> / <?= $p ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
