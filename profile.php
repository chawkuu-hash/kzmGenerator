<?php
require_once __DIR__ . '/includes/db.php';

$user = require_user();
$pdo = db();
$tab = $_GET['tab'] ?? 'info';
$flash = '';
$error = '';

if (!empty($_GET['welcome'])) {
    $flash = 'မင်္ဂလာပါ ' . $user['full_name'] . '! အကောင့်အသစ် ဖွင့်လှစ်ခြင်း အောင်မြင်ပါသည်။';
}

// Handle profile info update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'လုံခြုံရေး token မမှန်ကန်ပါ။';
    } elseif ($_POST['action'] === 'update_profile') {
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = preg_replace('/\s+/', '', trim($_POST['phone'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $avatarColor = trim($_POST['avatar_color'] ?? $user['avatar_color']);
        $allowedColors = ['#f59e0b', '#059669', '#2563eb', '#7c3aed', '#db2777', '#0891b2'];
        if (!in_array($avatarColor, $allowedColors, true)) {
            $avatarColor = '#f59e0b';
        }

        if ($fullName === '' || mb_strlen($fullName, 'UTF-8') < 2) {
            $error = 'အမည်အပြည့်အစုံ ထည့်သွင်းပါ။';
        } elseif ($phone === '' || !preg_match('/^[0-9+\-]{7,18}$/', $phone)) {
            $error = 'မှန်ကန်သော ဖုန်းနံပါတ် ထည့်သွင်းပါ။';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email လိပ်စာ ပုံစံ မမှန်ကန်ပါ။';
        } else {
            $chk = $pdo->prepare("SELECT id FROM users WHERE phone = ? AND id != ?");
            $chk->execute([$phone, (int)$user['id']]);
            if ($chk->fetch()) {
                $error = 'ဤဖုန်းနံပါတ်ကို အခြားအကောင့်တစ်ခုက အသုံးပြုနေပါသည်။';
            } else {
                $upd = $pdo->prepare("
                    UPDATE users
                    SET full_name = ?, phone = ?, email = ?, location = ?, bio = ?, avatar_color = ?
                    WHERE id = ?
                ");
                $upd->execute([
                    $fullName,
                    $phone,
                    $email !== '' ? $email : null,
                    $location !== '' ? $location : null,
                    $bio !== '' ? $bio : null,
                    $avatarColor,
                    (int)$user['id']
                ]);
                $user = current_user(true);
                $flash = 'ပရိုဖိုင် အချက်အလက်များကို သိမ်းဆည်းပြီးပါပြီ။';
            }
        }
        $tab = 'info';
    } elseif ($_POST['action'] === 'change_password') {
        $currentPw = $_POST['current_password'] ?? '';
        $newPw = $_POST['new_password'] ?? '';
        $confirmPw = $_POST['confirm_password'] ?? '';

        $pwStmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
        $pwStmt->execute([(int)$user['id']]);
        $hash = $pwStmt->fetchColumn();

        if (!$hash || !password_verify($currentPw, $hash)) {
            $error = 'လက်ရှိ လျှို့ဝှက်နံပါတ် မှားယွင်းနေပါသည်။';
        } elseif (strlen($newPw) < 6) {
            $error = 'လျှို့ဝှက်နံပါတ် အသစ်သည် အနည်းဆုံး ၆ လုံး ရှိရပါမည်။';
        } elseif ($newPw !== $confirmPw) {
            $error = 'လျှို့ဝှက်နံပါတ် အသစ် နှစ်ခု တူညီမှု မရှိပါ။';
        } else {
            $newHash = password_hash($newPw, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$newHash, (int)$user['id']]);
            $flash = 'လျှို့ဝှက်နံပါတ် အသစ် ပြောင်းလဲပြီးပါပြီ။';
        }
        $tab = 'security';
    }
}

// Fetch user's favorite generators
$favStmt = $pdo->prepare("
    SELECT g.*
    FROM user_favorites f
    JOIN generators g ON g.id = f.generator_id
    WHERE f.user_id = ?
    ORDER BY f.id DESC
");
$favStmt->execute([(int)$user['id']]);
$favorites = $favStmt->fetchAll();

// Fetch user's inquiries (matched by user_id or phone)
$inqStmt = $pdo->prepare("
    SELECT i.*, g.gen_brand, g.rated_kva
    FROM inquiries i
    LEFT JOIN generators g ON g.id = i.generator_id
    WHERE i.user_id = ? OR i.phone = ?
    ORDER BY i.id DESC
");
$inqStmt->execute([(int)$user['id'], $user['phone']]);
$myInquiries = $inqStmt->fetchAll();

$pageTitle = 'ကျွန်ုပ်၏ ပရိုဖိုင် — ' . SITE_NAME;
$activePage = 'profile';
include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="profile-hero">
      <div class="profile-avatar-lg" style="background:<?= h($user['avatar_color'] ?: '#f59e0b') ?>;">
        <?= h(user_initials($user['full_name'])) ?>
      </div>
      <div class="profile-hero-info">
        <h1><?= h($user['full_name']) ?></h1>
        <p>
          📞 <?= h($user['phone']) ?>
          <?php if (!empty($user['location'])): ?> • 📍 <?= h($user['location']) ?><?php endif; ?>
          <?php if (!empty($user['email'])): ?> • ✉️ <?= h($user['email']) ?><?php endif; ?>
        </p>
        <div class="profile-meta-pills">
          <span class="meta-pill">★ သိမ်းဆည်းထားသော မီးစက် <?= count($favorites) ?></span>
          <span class="meta-pill">📋 မေးမြန်းချက် <?= count($myInquiries) ?></span>
          <span class="meta-pill">🗓 အဖွဲ့ဝင်ဖြစ်သည့်ရက် <?= h(substr($user['created_at'], 0, 10)) ?></span>
        </div>
      </div>
      <div style="margin-left:auto;display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?= h(url('generators.php')) ?>" class="btn btn-primary btn-sm">မီးစက်များ ကြည့်ရန်</a>
        <a href="<?= h(url('logout.php')) ?>" class="btn btn-outline-light btn-sm">ထွက်ရန်</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($flash): ?>
      <div class="alert alert-success"><?= h($flash) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= h($error) ?></div>
    <?php endif; ?>

    <div class="profile-tabs">
      <a href="<?= h(url('profile.php?tab=info')) ?>" class="tab-pill <?= $tab === 'info' ? 'active' : '' ?>">👤 ပရိုဖိုင် အချက်အလက်</a>
      <a href="<?= h(url('profile.php?tab=favorites')) ?>" class="tab-pill <?= $tab === 'favorites' ? 'active' : '' ?>">★ သိမ်းဆည်းထားသော မီးစက်များ (<?= count($favorites) ?>)</a>
      <a href="<?= h(url('profile.php?tab=inquiries')) ?>" class="tab-pill <?= $tab === 'inquiries' ? 'active' : '' ?>">📋 မေးမြန်းချက် မှတ်တမ်း (<?= count($myInquiries) ?>)</a>
      <a href="<?= h(url('profile.php?tab=security')) ?>" class="tab-pill <?= $tab === 'security' ? 'active' : '' ?>">🔒 လျှို့ဝှက်နံပါတ်</a>
    </div>

    <?php if ($tab === 'favorites'): ?>
      <div class="panel">
        <h2>သိမ်းဆည်းထားသော မီးစက်များ (Saved Generators)</h2>
        <?php if (empty($favorites)): ?>
          <div class="empty-state">
            <div style="font-size:2.2rem;margin-bottom:8px;">☆</div>
            <p class="muted">သိမ်းဆည်းထားသော မီးစက် မရှိသေးပါ။</p>
            <a href="<?= h(url('generators.php')) ?>" class="btn btn-primary btn-sm">မီးစက်များ ရှာဖွေရန်</a>
          </div>
        <?php else: ?>
          <div class="gen-grid">
            <?php foreach ($favorites as $g): ?>
              <?php include __DIR__ . '/includes/gen_card.php'; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

    <?php elseif ($tab === 'inquiries'): ?>
      <div class="panel">
        <h2>ကျွန်ုပ်၏ မေးမြန်းချက် မှတ်တမ်းများ</h2>
        <?php if (empty($myInquiries)): ?>
          <div class="empty-state">
            <div style="font-size:2.2rem;margin-bottom:8px;">📋</div>
            <p class="muted">မေးမြန်းထားသော မှတ်တမ်း မရှိသေးပါ။</p>
            <a href="<?= h(url('contact.php')) ?>" class="btn btn-primary btn-sm">မေးမြန်းစာ ပေးပို့ရန်</a>
          </div>
        <?php else: ?>
          <div class="table-wrap">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>ရက်စွဲ</th>
                  <th>အမျိုးအစား</th>
                  <th>မီးစက် / KZM</th>
                  <th>မက်ဆေ့ချ်</th>
                  <th>အခြေအနေ</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($myInquiries as $inq): ?>
                  <tr>
                    <td><?= h($inq['created_at']) ?></td>
                    <td><?= h($inq['inquiry_type']) ?></td>
                    <td>
                      <?php if (!empty($inq['generator_id'])): ?>
                        <a href="<?= h(url('detail.php?id=' . (int)$inq['generator_id'])) ?>" style="color:var(--blue);font-weight:600;">
                          <?= h(trim(($inq['gen_brand'] ?? 'Generator') . ' ' . ($inq['rated_kva'] ?? ''))) ?>
                        </a>
                      <?php endif; ?>
                      <?php if (!empty($inq['kzm_no'])): ?>
                        <div class="muted" style="font-size:0.8rem;">KZM - <?= h($inq['kzm_no']) ?></div>
                      <?php endif; ?>
                      <?php if (!empty($inq['needed_kva']) && empty($inq['generator_id'])): ?>
                        <div class="small fw-semibold"><?= h($inq['needed_kva']) ?></div>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if (!empty($inq['rental_duration']) || !empty($inq['rental_start_date']) || !empty($inq['budget_or_price'])): ?>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:4px;">
                          <?php if (!empty($inq['rental_duration'])): ?>
                            <span class="badge badge-rented">⏱ <?= h($inq['rental_duration']) ?></span>
                          <?php endif; ?>
                          <?php if (!empty($inq['rental_start_date'])): ?>
                            <span class="badge" style="background:#e2e8f0;color:#1e293b;">📅 <?= h($inq['rental_start_date']) ?></span>
                          <?php endif; ?>
                          <?php if (!empty($inq['budget_or_price'])): ?>
                            <span class="badge badge-consign">💰 <?= h($inq['budget_or_price']) ?></span>
                          <?php endif; ?>
                        </div>
                      <?php endif; ?>
                      <?= h(val($inq['message'], '-')) ?>
                    </td>
                    <td>
                      <?php
                        $st = $inq['status'] ?? 'New';
                        $stCls = $st === 'Done' ? 'badge-instock' : ($st === 'In Progress' ? 'badge-rented' : 'badge-consign');
                      ?>
                      <span class="badge <?= $stCls ?>"><?= h($st) ?></span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

    <?php elseif ($tab === 'security'): ?>
      <div class="panel" style="max-width:560px;">
        <h2>လျှို့ဝှက်နံပါတ် ပြောင်းလဲရန်</h2>
        <form method="post" class="auth-form">
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="action" value="change_password">

          <div class="field">
            <label for="current_password">လက်ရှိ လျှို့ဝှက်နံပါတ်</label>
            <div class="pw-wrap">
              <input id="current_password" name="current_password" type="password" required>
              <button type="button" class="pw-toggle" data-target="current_password">👁</button>
            </div>
          </div>

          <div class="field">
            <label for="new_password">လျှို့ဝှက်နံပါတ် အသစ် (အနည်းဆုံး ၆ လုံး)</label>
            <div class="pw-wrap">
              <input id="new_password" name="new_password" type="password" required minlength="6">
              <button type="button" class="pw-toggle" data-target="new_password">👁</button>
            </div>
          </div>

          <div class="field">
            <label for="confirm_password">လျှို့ဝှက်နံပါတ် အသစ် အတည်ပြုပါ</label>
            <div class="pw-wrap">
              <input id="confirm_password" name="confirm_password" type="password" required minlength="6">
              <button type="button" class="pw-toggle" data-target="confirm_password">👁</button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">လျှို့ဝှက်နံပါတ် ပြောင်းမည်</button>
        </form>
      </div>

    <?php else: ?>
      <div class="panel" style="max-width:680px;">
        <h2>ပရိုဖိုင် အချက်အလက် ပြင်ဆင်ရန်</h2>
        <form method="post" class="auth-form">
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="action" value="update_profile">

          <div class="field">
            <label for="p_full_name">အမည်အပြည့်အစုံ *</label>
            <input id="p_full_name" name="full_name" type="text" required value="<?= h($user['full_name']) ?>">
          </div>

          <div class="field-row">
            <div class="field">
              <label for="p_phone">ဖုန်းနံပါတ် *</label>
              <input id="p_phone" name="phone" type="tel" required value="<?= h($user['phone']) ?>">
            </div>
            <div class="field">
              <label for="p_email">Email</label>
              <input id="p_email" name="email" type="email" value="<?= h($user['email'] ?? '') ?>">
            </div>
          </div>

          <div class="field">
            <label for="p_location">မြို့နယ် / လိပ်စာ</label>
            <input id="p_location" name="location" type="text" value="<?= h($user['location'] ?? '') ?>" placeholder="ဥပမာ: လှိုင်သာယာ / ရန်ကုန်">
          </div>

          <div class="field">
            <label for="p_bio">ကိုယ်ရေးအကျဉ်း / လုပ်ငန်းအမျိုးအစား</label>
            <textarea id="p_bio" name="bio" rows="3" placeholder="ဥပမာ: စားသောက်ဆိုင် / အိမ်သုံး / စက်ရုံ..."><?= h($user['bio'] ?? '') ?></textarea>
          </div>

          <div class="field">
            <label>Avatar အရောင် ရွေးချယ်ရန်</label>
            <div class="color-picker-row">
              <?php foreach (['#f59e0b', '#059669', '#2563eb', '#7c3aed', '#db2777', '#0891b2'] as $clr): ?>
                <label class="color-swatch">
                  <input type="radio" name="avatar_color" value="<?= h($clr) ?>" <?= ($user['avatar_color'] ?? '#f59e0b') === $clr ? 'checked' : '' ?>>
                  <span style="background:<?= h($clr) ?>;"></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">အချက်အလက် သိမ်းဆည်းမည်</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
