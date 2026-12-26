<?php
require_once __DIR__ . '/../includes/db.php';

if (is_admin()) {
    header('Location: ' . url('admin/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user === ADMIN_USERNAME && password_verify($pass, ADMIN_PASSWORD_HASH)) {
        $_SESSION['kzm_admin_logged_in'] = true;
        $_SESSION['kzm_admin_user'] = $user;
        header('Location: ' . url('admin/index.php'));
        exit;
    }
    $error = 'Username သို့မဟုတ် Password မမှန်ပါ။';
}

$pageTitle = 'Admin Login — ' . SITE_NAME;
$activePage = 'admin';
include __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <div class="login-card">
      <div style="text-align:center;margin-bottom:20px;">
        <picture>
          <source srcset="<?= h(url('assets/images/logo.webp')) ?>" type="image/webp">
          <img src="<?= h(url('assets/images/logo.png')) ?>" alt="<?= h(SITE_NAME) ?>" style="height:54px;width:auto;margin:0 auto 12px;display:block;">
        </picture>
        <h1 style="margin:0;font-size:1.35rem;">Admin Panel</h1>
        <p class="muted" style="margin:4px 0 0;font-size:0.86rem;"><?= h(SITE_NAME) ?> စီမံခန့်ခွဲမှု</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= h($error) ?></div>
      <?php endif; ?>

      <form method="post" style="display:grid;gap:14px;">
        <div class="field">
          <label for="username">Username</label>
          <input id="username" name="username" type="text" required autofocus placeholder="admin">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">ဝင်ရောက်ရန်</button>
      </form>
      <p class="muted text-center" style="font-size:0.78rem;margin:16px 0 0;">
        Default Login: <code>admin</code> / <code>kzm2026</code>
      </p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
