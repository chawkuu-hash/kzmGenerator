<?php
require_once __DIR__ . '/includes/db.php';

$id = (int)($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM generators WHERE id = ?");
$stmt->execute([$id]);
$g = $stmt->fetch();

if (!$g) {
    http_response_code(404);
    $pageTitle = 'မီးစက် မတွေ့ပါ — ' . SITE_NAME;
    include __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container panel text-center"><h2>မီးစက် အချက်အလက် မတွေ့ပါ</h2><a href="' . h(url('generators.php')) . '" class="btn btn-primary">မီးစက်စာရင်းသို့ ပြန်သွားရန်</a></div></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$listingType = trim($g['listing_type'] ?? '') ?: 'ရောင်း / ငှား';
$canSale = in_array($listingType, ['ရောင်းရန်', 'ရောင်း / ငှား', 'ရောင်းချလိုသော'], true);
$canRent = in_array($listingType, ['ငှားရန်', 'ရောင်း / ငှား'], true)
    || trim($g['rental_rate_day'] ?? '') !== ''
    || trim($g['rental_rate_month'] ?? '') !== '';

$defaultFormTab = ($canRent && !$canSale) ? 'rent' : 'sale';
if (isset($_GET['form']) && in_array($_GET['form'], ['sale', 'rent'], true)) {
    $defaultFormTab = $_GET['form'];
}

// Handle separate Sale Form & Rental Form on detail page
$authUser = current_user();
$inqSuccess = false;
$inqSuccessKind = '';
$inqError = '';
$activeDetailForm = $defaultFormTab;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_inquiry'])) {
    $postedKind = trim($_POST['form_kind'] ?? 'sale');
    $activeDetailForm = $postedKind === 'rent' ? 'rent' : 'sale';

    if (!empty($_POST['website_hp'])) {
        $inqSuccess = true;
        $inqSuccessKind = $activeDetailForm;
    } elseif (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $inqError = 'လုံခြုံရေး token သက်တမ်းကုန်သွားပါသည်။ ထပ်မံကြိုးစားပါ။';
    } else {
        $name = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $budgetOrPrice = trim($_POST['budget_or_price'] ?? '');
        $rentalStart = trim($_POST['rental_start_date'] ?? '');
        $rentalPlan = trim($_POST['rental_plan'] ?? '');
        $rentalQty = trim($_POST['rental_qty'] ?? '');

        $rentalDuration = '';
        if ($activeDetailForm === 'rent') {
            $type = 'ငှားရမ်းရန်';
            $rentalDuration = implode(' — ', array_filter([$rentalQty, $rentalPlan]));
        } else {
            $subType = trim($_POST['sale_subtype'] ?? 'ဝယ်ယူရန်');
            $type = in_array($subType, ['ဝယ်ယူရန်', 'လဲလှယ်ရန်'], true) ? $subType : 'ဝယ်ယူရန်';
        }

        if ($name === '' || $phone === '') {
            $inqError = 'ကျေးဇူးပြု၍ အမည်နှင့် ဖုန်းနံပါတ် ဖြည့်ပေးပါ။';
        } elseif ($activeDetailForm === 'rent' && $rentalDuration === '' && $rentalStart === '') {
            $inqError = 'ကျေးဇူးပြု၍ ငှားရမ်းမည့်ကာလ သို့မဟုတ် စတင်ရက်ကို ဖြည့်သွင်းပါ။';
        } else {
            $ins = $pdo->prepare("
                INSERT INTO inquiries (
                    generator_id, user_id, kzm_no, inquiry_type, customer_name, phone,
                    location, message, rental_start_date, rental_duration, needed_kva, budget_or_price
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $ins->execute([
                $g['id'],
                $authUser ? (int)$authUser['id'] : null,
                $g['kzm_no'],
                $type,
                $name,
                $phone,
                $location !== '' ? $location : null,
                $message !== '' ? $message : null,
                $rentalStart !== '' ? $rentalStart : null,
                $rentalDuration !== '' ? $rentalDuration : null,
                gen_title($g),
                $budgetOrPrice !== '' ? $budgetOrPrice : null,
            ]);
            $inqSuccess = true;
            $inqSuccessKind = $activeDetailForm;
        }
    }
}

$title = gen_title($g);
$pageTitle = $title . ($g['kzm_no'] ? ' (KZM - ' . $g['kzm_no'] . ')' : '') . ' — ' . SITE_NAME;
$activePage = match ($listingType) {
    'ရောင်းရန်'      => 'sale_gen',
    'ငှားရန်'       => 'rent_gen',
    'ရောင်းချလိုသော' => 'sell_gen',
    default         => 'generators',
};

$imgUrl = gen_img_url($g);
$galleryUrls = [];
if ($imgUrl) {
    $galleryUrls[] = $imgUrl;
}
$galStmt = $pdo->prepare("SELECT image_path FROM generator_images WHERE generator_id = ? ORDER BY id ASC");
$galStmt->execute([$g['id']]);
foreach ($galStmt->fetchAll(PDO::FETCH_COLUMN) as $gp) {
    if ($gp && file_exists(__DIR__ . '/' . $gp)) {
        $galleryUrls[] = url($gp);
    }
}
$galleryUrls = array_values(array_unique($galleryUrls));

if (!empty($g['image_path']) && file_exists(__DIR__ . '/' . $g['image_path'])) {
    $ogImage = full_url($g['image_path']);
}

// Related generators
$relStmt = $pdo->prepare("SELECT * FROM generators WHERE id != ? AND gen_brand = ? ORDER BY id DESC LIMIT 4");
$relStmt->execute([$g['id'], $g['gen_brand']]);
$related = $relStmt->fetchAll();

// Parse appliances list into tags
$appRaw = val($g['appliances'], '');
$appTags = [];
if ($appRaw !== '' && $appRaw !== '-') {
    $parts = preg_split('/[,၊]+/u', $appRaw);
    foreach ($parts as $p) {
        $t = trim($p);
        if ($t !== '') $appTags[] = $t;
    }
}

$notesText = trim($g['notes'] ?? '');
$salePriceText = val($g['price'], '');
$rentDayText = val($g['rental_rate_day'], '');
$rentMonthText = val($g['rental_rate_month'], '');

include __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top: 28px;">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= h(url('index.php')) ?>">ပင်မ</a> /
      <a href="<?= h(url('generators.php')) ?>">မီးစက်များ</a> /
      <strong><?= h($title) ?></strong>
    </div>

    <div class="detail-top">
      <div>
        <div class="detail-img-wrap">
          <?php if (!empty($galleryUrls)): ?>
            <img id="detailMainImg" src="<?= h($galleryUrls[0]) ?>" alt="<?= h($title) ?>">
          <?php else: ?>
            <div class="gen-placeholder">
              <img src="<?= h(url('assets/images/logo-mark.png')) ?>" alt="KZM" style="width:76px;height:76px;object-fit:contain;margin-bottom:8px;">
              <span><?= h($title) ?></span>
            </div>
          <?php endif; ?>
        </div>
        <?php if (count($galleryUrls) > 1): ?>
          <div class="detail-thumbs">
            <?php foreach ($galleryUrls as $idx => $gUrl): ?>
              <button type="button" class="detail-thumb-btn <?= $idx === 0 ? 'active' : '' ?>" data-src="<?= h($gUrl) ?>">
                <img src="<?= h($gUrl) ?>" alt="<?= h($title) ?> #<?= $idx + 1 ?>">
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="detail-meta">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
          <?php if (!empty($g['kzm_no'])): ?>
            <span class="badge badge-kzm">KZM No - <?= h($g['kzm_no']) ?></span>
          <?php endif; ?>
          <span class="badge <?= h(status_class($g['status'] ?? 'In Stock')) ?>"><?= h(status_label($g['status'] ?? 'In Stock')) ?></span>
          <span class="badge" style="background:#e2e8f0;color:#1e293b;"><?= h($listingType) ?></span>
        </div>

        <h1><?= h($title) ?></h1>
        <div class="muted">
          Model: <strong><?= h(val($g['gen_model'], '-')) ?></strong> •
          Country: <strong><?= h(val($g['gen_country_make'], '-')) ?></strong>
          <?php if (!empty($g['inspection_date'])): ?>
            • စစ်ဆေးရက်: <strong><?= h($g['inspection_date']) ?></strong>
          <?php endif; ?>
        </div>

        <!-- Separate Sale Price & Rental Rate Boxes -->
        <div class="detail-pricing-grid">
          <?php if ($canSale || (!$canRent && $salePriceText !== '-')): ?>
            <div class="detail-price-box price-box-sale">
              <span class="price-box-label"><i class="bi bi-tag-fill me-1"></i>ရောင်းဈေး (Sale Price)</span>
              <strong class="price-box-val"><?= h($salePriceText !== '-' ? $salePriceText : 'ဖုန်းဆက် မေးမြန်းရန်') ?></strong>
            </div>
          <?php endif; ?>

          <?php if ($canRent): ?>
            <div class="detail-price-box price-box-rent">
              <span class="price-box-label"><i class="bi bi-calendar2-week-fill me-1"></i>ငှားရမ်းခ (Rental Rates)</span>
              <div class="rent-rate-lines">
                <div><span>နေ့စဉ် (1 ရက်):</span> <strong><?= h($rentDayText !== '-' ? $rentDayText : 'ဖုန်းဆက် မေးမြန်းရန်') ?></strong></div>
                <div><span>လစဉ် (1 လ):</span> <strong><?= h($rentMonthText !== '-' ? $rentMonthText : 'ညှိနှိုင်း') ?></strong></div>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <div class="kpi-strip">
          <div class="kpi"><span>Rated Output</span><strong><?= h(val($g['rated_kva'], '-')) ?> / <?= h(val($g['rated_kw'], '-')) ?></strong></div>
          <div class="kpi"><span>Phase / Current</span><strong><?= h(val($g['phase_type'], '-')) ?> • <?= h(val($g['rated_current'], '-')) ?></strong></div>
          <div class="kpi"><span>Engine</span><strong><?= h(val($g['eng_brand'], '-')) ?> <?= h(val($g['eng_model'], '') !== '-' ? $g['eng_model'] : '') ?></strong></div>
          <div class="kpi"><span>Fuel Tank / Usage</span><strong><?= h(val($g['fuel_tank_capacity'], '-')) ?> • <?= h(val($g['fuel_consumption'], '-')) ?></strong></div>
          <div class="kpi"><span>Dimension</span><strong><?= h(val($g['dimension'], '-')) ?></strong></div>
          <div class="kpi"><span>Weight / Sound</span><strong><?= h(val($g['weight'], '-')) ?> • <?= h(val($g['sound_level'], '-')) ?></strong></div>
        </div>

        <?php
          $viberDigits = preg_replace('/[^0-9+]/', '', CONTACT_VIBER);
          if (str_starts_with($viberDigits, '09')) {
              $viberDigits = '+959' . substr($viberDigits, 2);
          }
          $copyMsg = 'မင်္ဂလာပါ ' . SITE_NAME . ' — ' . ($g['kzm_no'] ? 'KZM-' . $g['kzm_no'] . ' ' : '') . $title . ' အကြောင်း မေးမြန်းချင်ပါတယ်။';
          $isFavDetail = is_favorite((int)$g['id']);
        ?>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <?php if ($canSale): ?>
            <a href="#inquiryBox" class="btn btn-primary jump-inquiry-tab" data-open-form="detailSaleForm"><i class="bi bi-bag-check-fill"></i> ဝယ်ယူရန် Form</a>
          <?php endif; ?>
          <?php if ($canRent): ?>
            <a href="#inquiryBox" class="btn btn-rent-submit jump-inquiry-tab" data-open-form="detailRentForm"><i class="bi bi-calendar2-check-fill"></i> ငှားရမ်းရန် Form</a>
          <?php endif; ?>
          <a href="tel:<?= h(CONTACT_PHONE) ?>" class="btn btn-dark">📞 ဖုန်းခေါ်ရန်</a>
          <a href="viber://chat?number=<?= h(urlencode($viberDigits)) ?>" class="btn btn-viber">💬 Viber</a>
          <button type="button" class="btn btn-outline fav-btn-inline <?= $isFavDetail ? 'is-fav' : '' ?>" data-gen-id="<?= (int)$g['id'] ?>"><?= $isFavDetail ? '★ သိမ်းဆည်းပြီး' : '☆ သိမ်းဆည်းရန်' ?></button>
          <button type="button" class="btn btn-outline copy-kzm-btn" data-copy="<?= h($copyMsg) ?>">📋 KZM Copy</button>
        </div>
      </div>
    </div>

    <div class="detail-grid">
      <div>
        <div class="panel">
          <h2>အပြည့်အစုံ စစ်ဆေးချက် အချက်အလက်များ (Full Specifications)</h2>
          <table class="spec-table">
            <tr class="spec-group-row"><th colspan="2">Generator Information</th></tr>
            <tr><th>Brand / Country</th><td><?= h(val($g['gen_brand'], '-')) ?> (<?= h(val($g['gen_country_make'], '-')) ?>)</td></tr>
            <tr><th>Model / Serial No</th><td><?= h(val($g['gen_model'], '-')) ?> | S/N: <?= h(val($g['gen_serial_no'], '-')) ?></td></tr>
            <tr><th>Running Hours</th><td><?= h(val($g['running_hours'], '-')) ?></td></tr>
            <tr><th>Fuel Tank / Consumption</th><td><?= h(val($g['fuel_tank_capacity'], '-')) ?> | <?= h(val($g['fuel_consumption'], '-')) ?></td></tr>
            <tr><th>Dimension (L x W x H)</th><td><?= h(val($g['dimension'], '-')) ?></td></tr>
            <tr><th>Weight / Sound Level</th><td><?= h(val($g['weight'], '-')) ?> | <?= h(val($g['sound_level'], '-')) ?></td></tr>

            <tr class="spec-group-row"><th colspan="2">Engine</th></tr>
            <tr><th>Brand / Country</th><td><?= h(val($g['eng_brand'], '-')) ?> (<?= h(val($g['eng_country_make'], '-')) ?>)</td></tr>
            <tr><th>Model / Serial No</th><td><?= h(val($g['eng_model'], '-')) ?> | S/N: <?= h(val($g['eng_serial_no'], '-')) ?></td></tr>
            <tr><th>Cylinder / Governor</th><td><?= h(val($g['eng_cylinder'], '-')) ?> | <?= h(val($g['eng_governor_type'], '-')) ?></td></tr>
            <tr><th>Horse Power / RPM</th><td><?= h(val($g['eng_horse_power'], '-')) ?> | <?= h(val($g['eng_rpm'], '-')) ?></td></tr>
            <tr><th>Aspiration / Cooling</th><td><?= h(val($g['eng_aspiration'], '-')) ?> | <?= h(val($g['eng_cooling_system'], '-')) ?></td></tr>

            <tr class="spec-group-row"><th colspan="2">Alternator</th></tr>
            <tr><th>Brand / Country</th><td><?= h(val($g['alt_brand'], '-')) ?> (<?= h(val($g['alt_country_make'], '-')) ?>)</td></tr>
            <tr><th>Model / Serial No</th><td><?= h(val($g['alt_model'], '-')) ?> | S/N: <?= h(val($g['alt_serial_no'], '-')) ?></td></tr>
            <tr><th>Type / Phase</th><td><?= h(val($g['alt_type'], '-')) ?> | <?= h(val($g['phase_type'], '-')) ?></td></tr>
            <tr><th>Rated KVA / KW</th><td><?= h(val($g['rated_kva'], '-')) ?> / <?= h(val($g['rated_kw'], '-')) ?></td></tr>
            <tr><th>Current / Freq / P.F</th><td><?= h(val($g['rated_current'], '-')) ?> | <?= h(val($g['frequency'], '-')) ?> | <?= h(val($g['power_factor'], '-')) ?></td></tr>

            <tr class="spec-group-row"><th colspan="2">Control Panel / Power Supply</th></tr>
            <tr><th>Start - Up Type</th><td><?= h(val($g['ctrl_start_up_type'], '-')) ?></td></tr>
            <tr><th>Brand / Country</th><td><?= h(val($g['ctrl_brand'], '-')) ?> (<?= h(val($g['ctrl_country_make'], '-')) ?>)</td></tr>
            <tr><th>Model / Supply Voltage</th><td><?= h(val($g['ctrl_model'], '-')) ?> | <?= h(val($g['ctrl_supply_voltage'], '-')) ?></td></tr>
          </table>

          <?php if ($notesText !== '' && $notesText !== '-'): ?>
            <div class="mt-3 p-3 rounded-3" style="background:#f8fafc;border-left:4px solid var(--amber);">
              <strong class="d-block mb-1 text-dark"><i class="bi bi-journal-text text-warning me-1"></i>မှတ်ချက် / အပိုအချက်အလက်</strong>
              <div class="small text-secondary" style="white-space:pre-line;"><?= h($notesText) ?></div>
            </div>
          <?php endif; ?>
        </div>

        <div class="panel">
          <h2>မီးစက် အသုံးပြုနိုင်သည့် ဝန်အားပမာဏ (Load Capacities)</h2>
          <div class="load-grid">
            <div class="load-box">
              <h3>❄️ Aircon အရေအတွက်</h3>
              <div class="load-item"><span>1. 1 ကောင်အား</span><strong><?= h(val($g['aircon_1hp'], '-')) ?></strong></div>
              <div class="load-item"><span>2. 1 ကောင်ခွဲအား</span><strong><?= h(val($g['aircon_1_5hp'], '-')) ?></strong></div>
              <div class="load-item"><span>3. 2 ကောင်အား</span><strong><?= h(val($g['aircon_2hp'], '-')) ?></strong></div>
              <div class="load-item"><span>4. 2 ကောင်ခွဲအား</span><strong><?= h(val($g['aircon_2_5hp'], '-')) ?></strong></div>
              <div class="load-item"><span>5. 3 ကောင်အား</span><strong><?= h(val($g['aircon_3hp'], '-')) ?></strong></div>
            </div>
            <div class="load-box">
              <h3>⚙️ Motor အရေအတွက်</h3>
              <div class="load-item"><span>1. 1 ကောင်အား</span><strong><?= h(val($g['motor_1hp'], '-')) ?></strong></div>
              <div class="load-item"><span>2. 1 ကောင်ခွဲအား</span><strong><?= h(val($g['motor_1_5hp'], '-')) ?></strong></div>
              <div class="load-item"><span>3. 2 ကောင်အား</span><strong><?= h(val($g['motor_2hp'], '-')) ?></strong></div>
              <div class="load-item"><span>4. 2 ကောင်ခွဲအား</span><strong><?= h(val($g['motor_2_5hp'], '-')) ?></strong></div>
              <div class="load-item"><span>5. 3 ကောင်အား</span><strong><?= h(val($g['motor_3hp'], '-')) ?></strong></div>
            </div>
          </div>

          <?php if ($appTags): ?>
            <h3 style="margin:18px 0 6px;font-size:0.95rem;">အသုံးပြုရန် သင့်လျော်သော ပစ္စည်းနှင့် နေရာများ</h3>
            <div class="tag-cloud">
              <?php foreach ($appTags as $t): ?>
                <span class="tag"><?= h($t) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <aside id="inquiryBox">
        <div class="panel">
          <?php if ($canSale && $canRent): ?>
            <h2 class="mb-3">ဤမီးစက်အတွက် အရောင်း / အငှား Form</h2>
            <div class="kzm-form-switcher kzm-switcher-compact mb-3" role="tablist">
              <button type="button" class="kzm-form-tab tab-sale <?= $activeDetailForm === 'sale' ? 'active' : '' ?>" data-form-target="detailSaleForm">
                <i class="bi bi-bag-check-fill"></i><span>အရောင်း / ဝယ်ရန်</span>
              </button>
              <button type="button" class="kzm-form-tab tab-rent <?= $activeDetailForm === 'rent' ? 'active' : '' ?>" data-form-target="detailRentForm">
                <i class="bi bi-calendar2-check-fill"></i><span>အငှား Form</span>
              </button>
            </div>
          <?php elseif ($canRent): ?>
            <h2><i class="bi bi-calendar2-check-fill text-primary me-1"></i>ဤမီးစက် ငှားရမ်းရန် Form</h2>
          <?php else: ?>
            <h2><i class="bi bi-bag-check-fill text-warning me-1"></i>ဤမီးစက် ဝယ်ယူရန် Form</h2>
          <?php endif; ?>

          <?php if ($inqSuccess): ?>
            <div class="alert alert-success">
              <?php if ($inqSuccessKind === 'rent'): ?>
                ကျေးဇူးတင်ပါသည်။ <strong>အငှားလျှောက်ထားချက်</strong> ကို လက်ခံရရှိပါပြီ။ မကြာမီ ပြန်လည်ဆက်သွယ်ပေးပါမည်။
              <?php else: ?>
                ကျေးဇူးတင်ပါသည်။ <strong>ဝယ်ယူရန် မေးမြန်းချက်</strong> ကို လက်ခံရရှိပါပြီ။ မကြာမီ ပြန်လည်ဆက်သွယ်ပေးပါမည်။
              <?php endif; ?>
            </div>
          <?php elseif ($inqError): ?>
            <div class="alert alert-error"><?= h($inqError) ?></div>
          <?php endif; ?>

          <?php if ($canSale): ?>
            <!-- Dedicated Sale / Buy Form -->
            <div id="detailSaleForm" class="kzm-form-pane <?= ($activeDetailForm === 'sale' || !$canRent) ? 'active' : '' ?>">
              <form method="post" style="display:grid;gap:12px;">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="submit_inquiry" value="1">
                <input type="hidden" name="form_kind" value="sale">
                <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="display:none;">

                <div class="field">
                  <label>ဝယ်ယူမှု ပုံစံ</label>
                  <select name="sale_subtype">
                    <option value="ဝယ်ယူရန်">တိုက်ရိုက် ဝယ်ယူရန် (Buy)</option>
                    <option value="လဲလှယ်ရန်">စက်အဟောင်းဖြင့် လဲလှယ်ရန် (Trade-in)</option>
                  </select>
                </div>
                <div class="field">
                  <label>အမည် *</label>
                  <input type="text" name="customer_name" required value="<?= h($authUser['full_name'] ?? '') ?>" placeholder="သင့်အမည် ထည့်ပါ">
                </div>
                <div class="field">
                  <label>ဖုန်းနံပါတ် *</label>
                  <input type="tel" name="phone" required value="<?= h($authUser['phone'] ?? '') ?>" placeholder="09-...">
                </div>
                <div class="field">
                  <label>ပို့ဆောင်ရမည့် မြို့နယ် / လိပ်စာ</label>
                  <input type="text" name="location" value="<?= h($authUser['location'] ?? '') ?>" placeholder="ဥပမာ: လှိုင်သာယာ / မရမ်းကုန်း">
                </div>
                <div class="field">
                  <label>ကမ်းလှမ်းလိုသော ဈေးနှုန်း / ဘတ်ဂျက် (ရှိလျှင်)</label>
                  <input type="text" name="budget_or_price" placeholder="ဥပမာ: ဈေးနှုန်းညှိနှိုင်းလိုပါသည်">
                </div>
                <div class="field">
                  <label>မေးမြန်းလိုသော အချက်</label>
                  <textarea name="message" rows="3" placeholder="ဈေးနှုန်း၊ ပို့ဆောင်ခ၊ စက်အာမခံ စသည်..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;"><i class="bi bi-bag-check-fill"></i> ဝယ်ယူရန် စာရင်းပေးပို့မည်</button>
              </form>
            </div>
          <?php endif; ?>

          <?php if ($canRent): ?>
            <!-- Dedicated Rental Form -->
            <div id="detailRentForm" class="kzm-form-pane <?= ($activeDetailForm === 'rent' || !$canSale) ? 'active' : '' ?>">
              <form method="post" style="display:grid;gap:12px;">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="submit_inquiry" value="1">
                <input type="hidden" name="form_kind" value="rent">
                <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="display:none;">

                <div class="field">
                  <label>ငှားရမ်းမည့် စနစ် *</label>
                  <select name="rental_plan">
                    <option value="နေ့စဉ်ငှား">နေ့စဉ်ငှား (Daily)</option>
                    <option value="အပတ်စဉ်ငှား">အပတ်စဉ်ငှား (Weekly)</option>
                    <option value="လစဉ်ငှား" selected>လစဉ်ငှား (Monthly)</option>
                  </select>
                </div>
                <div class="field">
                  <label>ငှားရမ်းမည့် ကြာချိန် (ရက် / လ) *</label>
                  <input type="text" name="rental_qty" required placeholder="ဥပမာ: ၅ ရက် / ၁ လ / ၃ လ">
                </div>
                <div class="field">
                  <label>စတင်သုံးမည့် ရက်စွဲ</label>
                  <input type="date" name="rental_start_date">
                </div>
                <div class="field">
                  <label>ငှားရမ်းသူ / လုပ်ငန်း အမည် *</label>
                  <input type="text" name="customer_name" required value="<?= h($authUser['full_name'] ?? '') ?>" placeholder="သင့်အမည် သို့မဟုတ် ကုမ္ပဏီအမည်">
                </div>
                <div class="field">
                  <label>ဖုန်းနံပါတ် *</label>
                  <input type="tel" name="phone" required value="<?= h($authUser['phone'] ?? '') ?>" placeholder="09-...">
                </div>
                <div class="field">
                  <label>အသုံးပြုမည့် မြို့နယ် / လုပ်ငန်းနေရာ *</label>
                  <input type="text" name="location" required value="<?= h($authUser['location'] ?? '') ?>" placeholder="ဥပမာ: လှိုင်သာယာ စက်မှုဇုန်">
                </div>
                <div class="field">
                  <label>အပိုလိုအပ်ချက် (ကြိုး၊ စက်မောင်း၊ သယ်ယူရေး)</label>
                  <textarea name="message" rows="2" placeholder="မီးကြိုးအရှည်၊ ပို့ဆောင်ရမည့်အချိန် စသည်..."></textarea>
                </div>
                <button type="submit" class="btn btn-rent-submit" style="width:100%;"><i class="bi bi-calendar2-check-fill"></i> အငှား Form ပေးပို့မည်</button>
              </form>
            </div>
          <?php endif; ?>
        </div>

        <div class="panel">
          <h2>တိုက်ရိုက် ဆက်သွယ်ရန်</h2>
          <p class="muted" style="margin:0 0 8px;font-size:0.88rem;">KZM နံပါတ် <strong><?= h(val($g['kzm_no'], '-')) ?></strong> လို့ ပြောပြပြီး မေးမြန်းနိုင်ပါသည်။</p>
          <div style="display:grid;gap:6px;font-size:0.9rem;">
            <div>📞 ဖုန်း: <strong><?= h(CONTACT_PHONE) ?></strong></div>
            <div>💬 Viber: <strong><?= h(CONTACT_VIBER) ?></strong></div>
            <div>📍 လိပ်စာ: <strong><?= h(CONTACT_ADDRESS) ?></strong></div>
          </div>
        </div>
      </aside>
    </div>

    <?php if ($related): ?>
      <div style="margin-top: 24px;">
        <div class="section-head">
          <h2><?= h(val($g['gen_brand'], 'အခြား')) ?> အမှတ်တံဆိပ် မီးစက်များ</h2>
        </div>
        <div class="gen-grid">
          <?php foreach ($related as $rel): ?>
            <?php $g = $rel; include __DIR__ . '/includes/gen_card.php'; ?>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
