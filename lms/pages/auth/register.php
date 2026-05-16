<?php
require_once __DIR__ . '/../../includes/helpers.php';
if (isLoggedIn()) { header('Location: /lms/index.php'); exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';
    $role  = in_array($_POST['role']??'',['student','instructor']) ? $_POST['role'] : 'student';
    if (!$name)            $errors[] = 'Full name is required.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($pass)<6)   $errors[] = 'Password must be at least 6 characters.';
    if ($pass!==$pass2)    $errors[] = 'Passwords do not match.';
    if (!$errors) {
        $db = getDB();
        $ex = $db->prepare("SELECT id FROM users WHERE email=?"); $ex->execute([$email]);
        if ($ex->fetch()) { $errors[] = 'Email already registered.'; }
        else {
            $db->prepare("INSERT INTO users (full_name,email,password,role) VALUES (?,?,?,?)")
               ->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);
            setFlash('success','Account created! Please log in.'); header('Location: /lms/pages/auth/login.php'); exit;
        }
    }
}
$pageTitle = 'Create Account';
include __DIR__ . '/../../includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-left">
    <div class="auth-left-content">
      <div class="auth-icon"><i class="bi bi-person-plus-fill"></i></div>
      <h2>Join LearnHub</h2>
      <p>Create your free account and start learning from Malawian professionals today.</p>
      <div style="margin-top:2rem">
        <div style="display:inline-flex;align-items:center;gap:.4rem;color:var(--sky);font-size:.82rem;font-weight:600;background:rgba(56,189,248,.1);border:1px solid rgba(56,189,248,.2);padding:.4rem .9rem;border-radius:20px">
          <i class="bi bi-shield-check"></i> Free to join. No credit card needed.
        </div>
      </div>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <div style="margin-bottom:1.5rem">
        <h2>Create Account</h2>
        <p class="auth-sub">Already have an account? <a href="/lms/pages/auth/login.php" style="color:var(--sky-deeper);font-weight:600">Sign in</a></p>
      </div>
      <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($err) ?></div>
      <?php endforeach; ?>
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <div class="input-group">
            <i class="bi bi-person"></i>
            <input class="form-control" name="full_name" value="<?= e($_POST['full_name']??'') ?>" placeholder="Your full name" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <div class="input-group">
            <i class="bi bi-envelope"></i>
            <input class="form-control" type="email" name="email" value="<?= e($_POST['email']??'') ?>" placeholder="you@example.com" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">I want to join as</label>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
            <?php foreach ([['student','Student','Learn from courses','bi-mortarboard'],['instructor','Instructor','Create & teach','bi-person-workspace']] as [$v,$l,$d,$i]): ?>
              <label style="border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:.75rem;cursor:pointer;transition:all .15s;<?= ($_POST['role']??'student')===$v?'border-color:var(--sky-dark);background:var(--sky-faint)':'' ?>">
                <input type="radio" name="role" value="<?= $v ?>" <?= ($_POST['role']??'student')===$v?'checked':'' ?> style="display:none">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.2rem">
                  <i class="bi <?= $i ?>" style="color:var(--sky-dark)"></i>
                  <strong style="font-size:.88rem"><?= $l ?></strong>
                </div>
                <div style="font-size:.76rem;color:var(--ink-muted)"><?= $d ?></div>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-group">
            <i class="bi bi-lock"></i>
            <input class="form-control" type="password" name="password" placeholder="At least 6 characters" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password</label>
          <div class="input-group">
            <i class="bi bi-lock-fill"></i>
            <input class="form-control" type="password" name="password2" placeholder="Repeat password" required>
          </div>
        </div>
        <button class="btn btn-primary btn-block" type="submit">
          <i class="bi bi-rocket-takeoff"></i> Create Account
        </button>
      </form>
    </div>
  </div>
</div>
<script>
document.querySelectorAll('input[name="role"]').forEach(r=>{
  r.addEventListener('change',()=>{
    document.querySelectorAll('input[name="role"]').forEach(x=>{
      x.closest('label').style.borderColor = x.checked?'var(--sky-dark)':'var(--border)';
      x.closest('label').style.background = x.checked?'var(--sky-faint)':'';
    });
  });
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
