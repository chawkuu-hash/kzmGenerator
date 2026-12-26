<?php
require_once __DIR__ . '/includes/db.php';

if (is_logged_in()) {
    header('Location: ' . url('profile.php'));
    exit;
}

$errors = [];
$fullName = '';
$phone = '';
$email = '';
$location = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'လုံခြုံရေး token မမှန်ကန်ပါ။ စာမျက်နှာကို reload လုပ်ပြီး ထပ်မံကြိုးစားပါ။';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = preg_replace('/\s+/', '', trim($_POST['phone'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || mb_strlen($fullName, 'UTF-8') < 2) {
            $errors[] = 'အမည်အပြည့်အစုံကို အနည်းဆုံး စာလုံး ၂ လုံး ထည့်သွင်းပါ။';
        }
        if ($phone === '' || !preg_match('/^[0-9+\-]{7,18}$/', $phone)) {
            $errors[] = 'မှန်ကန်သော ဖုန်းနံပါတ် ထည့်သွင်းပါ (ဥပမာ: 09791234567)။';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email လိပ်စာ ပုံစံ မမှန်ကန်ပါ။';
        }
        if (strlen($password) < 6) {
            $errors[] = 'လျှို့ဝှက်နံပါတ်သည် အနည်းဆုံး ၆ လုံး ရှိရပါမည်။';
        }
        if ($password !== $confirm) {
            $errors[] = 'လျှို့ဝှက်နံပါတ် နှစ်ခု တူညီမှု မရှိပါ။';
        }

        if (empty($errors)) {
            $pdo = db();
            $chk = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
            $chk->execute([$phone]);
            if ($chk->fetch()) {
                $errors[] = 'ဤဖုန်းနံပါတ်ဖြင့် အကောင့်ဖွင့်ပြီးသား ဖြစ်နေပါသည်။ ဝင်ရောက်ရန် (Login) ကို အသုံးပြုပါ။';
            } elseif ($email !== '') {
                $chkEmail = $pdo->prepare("SELECT id FROM users WHERE lower(email) = lower(?)");
                $chkEmail->execute([$email]);
                if ($chkEmail->fetch()) {
                    $errors[] = 'ဤ Email ဖြင့် အကောင့်ဖွင့်ပြီးသား ဖြစ်နေပါသည်။';
                }
            }
        }

        if (empty($errors)) {
            $palette = ['#f59e0b', '#059669', '#2563eb', '#7c3aed', '#db2777', '#0891b2'];
            $avatarColor = $palette[array_rand($palette)];
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $ins = db()->prepare("
                INSERT INTO users (full_name, phone, email, password_hash, location, avatar_color)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $ins->execute([$fullName, $phone, $email !== '' ? $email : null, $hash, $location !== '' ? $location : null, $avatarColor]);
            $newId = (int)db()->lastInsertId();

            $userStmt = db()->prepare("SELECT * FROM users WHERE id = ?");
            $userStmt->execute([$newId]);
            $newUser = $userStmt->fetch();
            if ($newUser) {
                login_user_session($newUser);
            }

            $next = trim($_GET['next'] ?? '');
            if ($next !== '' && str_starts_with($next, '/')) {
                header('Location: ' . $next);
            } else {
                header('Location: ' . url('profile.php?welcome=1'));
            }
            exit;
        }
    }
}

$pageTitle = 'အကောင့်ဖွင့်ရန် (Sign Up) — ' . SITE_NAME;
$activePage = 'signup';
include __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
  <div class="container">
    <div class="auth-shell">
      <div class="auth-aside">
        <div class="mb-3">
          <picture>
            <source srcset="<?= h(url('assets/images/logo-dark.webp')) ?>" type="image/webp">
            <img src="<?= h(url('assets/images/logo-dark.png')) ?>" alt="<?= h(SITE_NAME) ?>" style="height:48px;width:auto;">
          </picture>
        </div>
        <span class="hero-pill" style="width:fit-content;">⚡ အဖွဲ့ဝင် အကောင့်အသစ်</span>
        <h1><?= h(SITE_NAME) ?> တွင် အကောင့်ဖွင့်ပါ</h1>
        <p>အကောင့်ဖွင့်ထားခြင်းဖြင့် မီးစက်များကို သိမ်းဆည်းထားနိုင်ခြင်း၊ မေးမြန်းထားသော စာရင်းများကို ပြန်လည်စစ်ဆေးနိုင်ခြင်းနှင့် ပိုမိုမြန်ဆန်စွာ ဝန်ဆောင်မှုရယူနိုင်ပါသည်။</p>
        <ul class="auth-perks">
          <li><span>★</span> စိတ်ကြိုက်မီးစက်များကို Favorite သိမ်းဆည်းနိုင်ခြင်း</li>
          <li><span>📋</span> မေးမြန်းချက် (Inquiry) Status များကို တိုက်ရိုက်ကြည့်ရှုနိုင်ခြင်း</li>
          <li><span>⚡</span> ဖုန်းနံပါတ်၊ လိပ်စာ ထပ်မံဖြည့်စွက်ရန်မလိုဘဲ အမြန်ဆက်သွယ်နိုင်ခြင်း</li>
        </ul>
      </div>

      <div class="auth-card">
        <div class="auth-card-head">
          <h2>အကောင့်အသစ် ဖွင့်ရန်</h2>
          <p class="muted">အောက်ပါအချက်အလက်များကို ဖြည့်သွင်းပါ</p>
        </div>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-error">
            <?php foreach ($errors as $err): ?>
              <div>• <?= h($err) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <form method="post" class="auth-form">
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

          <div class="field">
            <label for="full_name">အမည်အပြည့်အစုံ *</label>
            <input id="full_name" name="full_name" type="text" required value="<?= h($fullName) ?>" placeholder="ဥပမာ: ဦးကျော်ဇင်">
          </div>

          <div class="field-row">
            <div class="field">
              <label for="phone">ဖုန်းနံပါတ် *</label>
              <input id="phone" name="phone" type="tel" required value="<?= h($phone) ?>" placeholder="09xxxxxxxxx">
            </div>
            <div class="field">
              <label for="email">Email (မထည့်လည်းရ)</label>
              <input id="email" name="email" type="email" value="<?= h($email) ?>" placeholder="name@example.com">
            </div>
          </div>

          <div class="field">
            <label for="location">မြို့နယ် / တိုင်းဒေသကြီး</label>
            <input id="location" name="location" type="text" value="<?= h($location) ?>" placeholder="ဥပမာ: ရန်ကုန် / မန္တလေး">
          </div>

          <div class="field-row">
            <div class="field">
              <label for="password">လျှို့ဝှက်နံပါတ် * (အနည်းဆုံး ၆ လုံး)</label>
              <div class="pw-wrap">
                <input id="password" name="password" type="password" required minlength="6" placeholder="••••••••">
                <button type="button" class="pw-toggle" data-target="password" aria-label="Show password">👁</button>
              </div>
            </div>
            <div class="field">
              <label for="confirm_password">လျှို့ဝှက်နံပါတ် အတည်ပြုပါ *</label>
              <div class="pw-wrap">
                <input id="confirm_password" name="confirm_password" type="password" required minlength="6" placeholder="••••••••">
                <button type="button" class="pw-toggle" data-target="confirm_password" aria-label="Show password">👁</button>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-block">အကောင့်ဖွင့်မည်</button>
        </form>

        <div class="auth-foot">
          အကောင့်ရှိပြီးသားလား? <a href="<?= h(url('login.php')) ?>"><strong>ဝင်ရောက်ရန် (Login)</strong></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
