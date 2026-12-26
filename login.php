<?php
require_once __DIR__ . '/includes/db.php';

if (is_logged_in()) {
    header('Location: ' . url('profile.php'));
    exit;
}

$error = '';
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'လုံခြုံရေး token မမှန်ကန်ပါ။ ထပ်မံကြိုးစားပါ။';
    } else {
        $identifier = trim($_POST['identifier'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($identifier === '' || $password === '') {
            $error = 'ဖုန်းနံပါတ် (သို့) Email နှင့် လျှို့ဝှက်နံပါတ် ထည့်သွင်းပါ။';
        } else {
            $cleanPhone = preg_replace('/\s+/', '', $identifier);
            $stmt = db()->prepare("SELECT * FROM users WHERE phone = ? OR lower(email) = lower(?) LIMIT 1");
            $stmt->execute([$cleanPhone, $identifier]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'ဖုန်းနံပါတ်/Email သို့မဟုတ် လျှို့ဝှက်နံပါတ် မှားယွင်းနေပါသည်။';
            } elseif (($user['status'] ?? 'active') !== 'active') {
                $error = 'သင့်အကောင့်ကို ယာယီပိတ်ထားပါသည်။ ဆိုင်သို့ ဆက်သွယ်ပေးပါ။';
            } else {
                login_user_session($user);
                $next = trim($_GET['next'] ?? '');
                if ($next !== '' && str_starts_with($next, '/')) {
                    header('Location: ' . $next);
                } else {
                    header('Location: ' . url('profile.php'));
                }
                exit;
            }
        }
    }
}

$pageTitle = 'ဝင်ရောက်ရန် (Login) — ' . SITE_NAME;
$activePage = 'login';
include __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
  <div class="container">
    <div class="login-card" style="max-width:440px;">
      <div style="text-align:center;margin-bottom:22px;">
        <picture>
          <source srcset="<?= h(url('assets/images/logo.webp')) ?>" type="image/webp">
          <img src="<?= h(url('assets/images/logo.png')) ?>" alt="<?= h(SITE_NAME) ?>" style="height:56px;width:auto;margin:0 auto 14px;display:block;">
        </picture>
        <h1 style="margin:0;font-size:1.4rem;">အကောင့်သို့ ဝင်ရောက်ရန်</h1>
        <p class="muted" style="margin:5px 0 0;font-size:0.88rem;"><?= h(SITE_NAME) ?> အသုံးပြုသူအကောင့်</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= h($error) ?></div>
      <?php endif; ?>

      <form method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

        <div class="field">
          <label for="identifier">ဖုန်းနံပါတ် သို့မဟုတ် Email</label>
          <input id="identifier" name="identifier" type="text" required autofocus value="<?= h($identifier) ?>" placeholder="09xxxxxxxxx / email">
        </div>

        <div class="field">
          <label for="login_password">လျှို့ဝှက်နံပါတ်</label>
          <div class="pw-wrap">
            <input id="login_password" name="password" type="password" required placeholder="••••••••">
            <button type="button" class="pw-toggle" data-target="login_password" aria-label="Show password">👁</button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">ဝင်ရောက်မည်</button>
      </form>

      <div class="auth-foot">
        အကောင့်မရှိသေးဘူးလား? <a href="<?= h(url('signup.php')) ?>"><strong>အကောင့်အသစ် ဖွင့်ရန်</strong></a>
      </div>
      <div class="auth-foot" style="margin-top:8px;font-size:0.8rem;">
        <a href="<?= h(url('admin/login.php')) ?>" class="muted">Admin Panel ဝင်ရောက်ရန် →</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
