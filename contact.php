<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'ဆက်သွယ်ရန် / မေးမြန်းရန် — ' . SITE_NAME;
$activePage = 'contact';

$defaultType = trim($_GET['type'] ?? 'ဝယ်ယူရန်');
$authUser = current_user();
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $type = trim($_POST['inquiry_type'] ?? 'ဝယ်ယူရန်');
    $location = trim($_POST['location'] ?? '');
    $kzm = trim($_POST['kzm_no'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $phone === '') {
        $error = 'ကျေးဇူးပြု၍ အမည်နှင့် ဖုန်းနံပါတ် ဖြည့်ပေးပါ။';
    } else {
        $stmt = db()->prepare("
            INSERT INTO inquiries (user_id, kzm_no, inquiry_type, customer_name, phone, location, message)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$authUser ? (int)$authUser['id'] : null, $kzm ?: null, $type, $name, $phone, $location, $message]);
        $success = true;
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1>ဆက်သွယ်ရန် & မီးစက် ရောင်းဝယ်ငှား မေးမြန်းရန်</h1>
    <p>Ko Zaw Mg မီးစက် — ဝယ်ယူခြင်း၊ ပြန်လည်ရောင်းချခြင်းနှင့် ငှားရမ်းခြင်းများအတွက် ဆက်သွယ်နိုင်ပါသည်</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="panel">
      <h2>ဆိုင်တည်နေရာနှင့် ဆက်သွယ်ရန်</h2>
      <div style="display:grid;gap:14px;font-size:0.95rem;">
        <div><strong>ဆိုင်အမည်</strong><br><span class="muted"><?= h(SITE_NAME) ?> (<?= h(SITE_TAGLINE) ?>)</span></div>
        <div><strong>ဖုန်းနံပါတ်</strong><br><span class="muted"><?= h(CONTACT_PHONE) ?> / <?= h(CONTACT_PHONE_2) ?></span></div>
        <div><strong>Viber</strong><br><span class="muted"><?= h(CONTACT_VIBER) ?></span></div>
        <div><strong>လိပ်စာ</strong><br><span class="muted"><?= h(CONTACT_ADDRESS) ?></span></div>
        <div><strong>ဖွင့်ချိန်</strong><br><span class="muted"><?= h(CONTACT_HOURS) ?></span></div>
      </div>
    </div>

    <div class="panel">
      <h2>အွန်လိုင်းမှ မေးမြန်းစာ ပေးပို့ရန်</h2>
      <?php if ($success): ?>
        <div class="alert alert-success">ကျေးဇူးတင်ပါသည်။ သင့်မေးမြန်းချက်ကို အောင်မြင်စွာ သိမ်းဆည်းပြီးပါပြီ။ မကြာမီ ပြန်လည်ဆက်သွယ်ပေးပါမည်။</div>
      <?php elseif ($error): ?>
        <div class="alert alert-error"><?= h($error) ?></div>
      <?php endif; ?>

      <form method="post" style="display:grid;gap:14px;">
        <div class="field">
          <label>ဝန်ဆောင်မှု အမျိုးအစား</label>
          <select name="inquiry_type">
            <?php foreach (['ဝယ်ယူရန်', 'ငှားရမ်းရန်', 'ရောင်းချရန်', 'လဲလှယ်ရန်'] as $opt): ?>
              <option value="<?= h($opt) ?>" <?= $defaultType === $opt ? 'selected' : '' ?>><?= h($opt) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>အမည် *</label>
          <input type="text" name="customer_name" required value="<?= h($authUser['full_name'] ?? '') ?>" placeholder="သင့်အမည် ထည့်ပါ">
        </div>
        <div class="field">
          <label>ဖုန်းနံပါတ် *</label>
          <input type="text" name="phone" required value="<?= h($authUser['phone'] ?? '') ?>" placeholder="09-...">
        </div>
        <div class="field">
          <label>စိတ်ဝင်စားသော KZM နံပါတ် (ရှိလျှင်)</label>
          <input type="text" name="kzm_no" placeholder="ဥပမာ: 638, 958, 498...">
        </div>
        <div class="field">
          <label>မြို့နယ် / လိပ်စာ</label>
          <input type="text" name="location" value="<?= h($authUser['location'] ?? '') ?>" placeholder="ဥပမာ: ရန်ကုန် / မန္တလေး">
        </div>
        <div class="field">
          <label>အသေးစိတ် အချက်အလက်</label>
          <textarea name="message" rows="4" placeholder="လိုအပ်သော kVA၊ Aircon အရေအတွက်၊ ငှားရမ်းမည့်ရက် စသည်..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">ပေးပို့ရန်</button>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
