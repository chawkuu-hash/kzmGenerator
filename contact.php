<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'အရောင်း / အငှား ဆက်သွယ်မေးမြန်းရန် — ' . SITE_NAME;
$activePage = 'contact';

$authUser = current_user();
$reqType = trim($_GET['type'] ?? '');
$activeForm = trim($_GET['form'] ?? '');
if (!in_array($activeForm, ['sale', 'rent', 'sell'], true)) {
    $activeForm = match ($reqType) {
        'ငှားရမ်းရန်' => 'rent',
        'ရောင်းချရန်' => 'sell',
        default       => 'sale',
    };
}

$success = false;
$successForm = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedForm = trim($_POST['form_kind'] ?? 'sale');
    if (in_array($postedForm, ['sale', 'rent', 'sell'], true)) {
        $activeForm = $postedForm;
    }

    // Honeypot & CSRF check
    if (!empty($_POST['website_hp'])) {
        $success = true;
        $successForm = $activeForm;
    } elseif (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'လုံခြုံရေး token သက်တမ်းကုန်သွားပါသည်။ ကျေးဇူးပြု၍ ထပ်မံပေးပို့ပါ။';
    } else {
        $name = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $kzm = trim($_POST['kzm_no'] ?? '');
        $neededKva = trim($_POST['needed_kva'] ?? '');
        $budgetOrPrice = trim($_POST['budget_or_price'] ?? '');
        $rentalStart = trim($_POST['rental_start_date'] ?? '');
        $rentalPlan = trim($_POST['rental_plan'] ?? '');
        $rentalQty = trim($_POST['rental_qty'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $rentalDuration = '';
        if ($activeForm === 'rent') {
            $inqType = 'ငှားရမ်းရန်';
            $parts = array_filter([$rentalQty, $rentalPlan]);
            $rentalDuration = implode(' — ', $parts);
        } elseif ($activeForm === 'sell') {
            $inqType = 'ရောင်းချရန်';
        } else {
            $subType = trim($_POST['sale_subtype'] ?? 'ဝယ်ယူရန်');
            $inqType = in_array($subType, ['ဝယ်ယူရန်', 'လဲလှယ်ရန်'], true) ? $subType : 'ဝယ်ယူရန်';
        }

        if ($name === '' || $phone === '') {
            $error = 'ကျေးဇူးပြု၍ အမည်နှင့် ဖုန်းနံပါတ် ဖြည့်သွင်းပေးပါ။';
        } elseif ($activeForm === 'rent' && $rentalDuration === '' && $rentalStart === '') {
            $error = 'ကျေးဇူးပြု၍ ငှားရမ်းလိုသည့် ကာလ သို့မဟုတ် စတင်သုံးမည့်ရက်ကို ရွေးချယ်ပေးပါ။';
        } elseif ($activeForm === 'sell' && $neededKva === '') {
            $error = 'ကျေးဇူးပြု၍ ရောင်းချလိုသော မီးစက် Brand / kVA ကို ဖြည့်သွင်းပေးပါ။';
        } else {
            $stmt = db()->prepare("
                INSERT INTO inquiries (
                    user_id, kzm_no, inquiry_type, customer_name, phone, location, message,
                    rental_start_date, rental_duration, needed_kva, budget_or_price
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $authUser ? (int)$authUser['id'] : null,
                $kzm !== '' ? $kzm : null,
                $inqType,
                $name,
                $phone,
                $location !== '' ? $location : null,
                $message !== '' ? $message : null,
                $rentalStart !== '' ? $rentalStart : null,
                $rentalDuration !== '' ? $rentalDuration : null,
                $neededKva !== '' ? $neededKva : null,
                $budgetOrPrice !== '' ? $budgetOrPrice : null,
            ]);
            $success = true;
            $successForm = $activeForm;
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1>ဆက်သွယ်ရန် — အရောင်း Form & အငှား Form</h1>
    <p>မီးစက် ဝယ်ယူရန်၊ နေ့စဉ်/လစဉ် ငှားရမ်းရန် နှင့် မိမိမီးစက် ပြန်လည်ရောင်းချရန် သီးသန့် Form များဖြင့် ပေးပို့နိုင်ပါသည်</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div>
      <div class="panel mb-4">
        <h2><i class="bi bi-shop text-warning me-2"></i>ဆိုင်တည်နေရာနှင့် ဆက်သွယ်ရန်</h2>
        <div style="display:grid;gap:14px;font-size:0.95rem;">
          <div><strong>ဆိုင်အမည်</strong><br><span class="muted"><?= h(SITE_NAME) ?> (<?= h(SITE_TAGLINE) ?>)</span></div>
          <div><strong>ဖုန်းနံပါတ်</strong><br><span class="muted"><?= h(CONTACT_PHONE) ?> / <?= h(CONTACT_PHONE_2) ?></span></div>
          <div><strong>Viber</strong><br><span class="muted"><?= h(CONTACT_VIBER) ?></span></div>
          <div><strong>လိပ်စာ</strong><br><span class="muted"><?= h(CONTACT_ADDRESS) ?></span></div>
          <div><strong>ဖွင့်ချိန်</strong><br><span class="muted"><?= h(CONTACT_HOURS) ?></span></div>
        </div>
      </div>

      <div class="panel">
        <h3 class="h6 fw-bold mb-3"><i class="bi bi-info-circle-fill text-primary me-1"></i>Form ရွေးချယ်ရန် လမ်းညွှန်</h3>
        <div class="d-grid gap-2 small">
          <div class="p-2 rounded-3" style="background:var(--amber-soft);color:#92400e;">
            <strong>🛒 အရောင်း / ဝယ်ယူရန် Form:</strong> ဆိုင်ရှိ မီးစက်များကို ဝယ်ယူရန် သို့မဟုတ် စက်အဟောင်းဖြင့် လဲလှယ်ရန်။
          </div>
          <div class="p-2 rounded-3" style="background:var(--blue-soft);color:#1e40af;">
            <strong>📅 အငှား Form:</strong> ပွဲတော်၊ ဆောက်လုပ်ရေး၊ ရုံး/စက်ရုံများအတွက် နေ့စဉ်・အပတ်စဉ်・လစဉ် မီးစက်ငှားရမ်းရန်။
          </div>
          <div class="p-2 rounded-3" style="background:var(--green-soft);color:#065f46;">
            <strong>🔄 ပြန်ရောင်းချရန် Form:</strong> လူကြီးမင်း၏ မီးစက်ကို ဆိုင်သို့ ပြန်သွင်းရန် သို့မဟုတ် Consignment တင်ရန်။
          </div>
        </div>
      </div>
    </div>

    <div class="panel">
      <!-- Dedicated Form Mode Switcher -->
      <div class="kzm-form-switcher mb-4" role="tablist" aria-label="အရောင်း နှင့် အငှား Form ရွေးချယ်ရန်">
        <button type="button" class="kzm-form-tab tab-sale <?= $activeForm === 'sale' ? 'active' : '' ?>" data-form-target="saleFormBox">
          <i class="bi bi-bag-check-fill"></i>
          <span>အရောင်း / ဝယ်ယူရန် Form</span>
        </button>
        <button type="button" class="kzm-form-tab tab-rent <?= $activeForm === 'rent' ? 'active' : '' ?>" data-form-target="rentFormBox">
          <i class="bi bi-calendar2-check-fill"></i>
          <span>အငှား Form</span>
        </button>
        <button type="button" class="kzm-form-tab tab-sell <?= $activeForm === 'sell' ? 'active' : '' ?>" data-form-target="sellFormBox">
          <i class="bi bi-arrow-repeat"></i>
          <span>မီးစက် ပြန်ရောင်းရန် Form</span>
        </button>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success">
          <i class="bi bi-check-circle-fill me-1"></i>
          <?php if ($successForm === 'rent'): ?>
            သင့် <strong>မီးစက် အငှားလျှောက်လွှာ</strong> ကို လက်ခံရရှိပါပြီ။ ငှားရမ်းခနှင့် ပို့ဆောင်ရေးအတွက် အမြန်ဆုံး ပြန်လည်ဆက်သွယ်ပေးပါမည်။
          <?php elseif ($successForm === 'sell'): ?>
            သင့် <strong>မီးစက် ရောင်းချလိုမှု စာရင်း</strong> ကို လက်ခံရရှိပါပြီ။ စက်စစ်ဆေးမှုနှင့် ဈေးနှုန်းညှိနှိုင်းရန် ပြန်လည်ဆက်သွယ်ပေးပါမည်။
          <?php else: ?>
            သင့် <strong>မီးစက် ဝယ်ယူရန် မေးမြန်းချက်</strong> ကို လက်ခံရရှိပါပြီ။ မကြာမီ ပြန်လည်ဆက်သွယ်ပေးပါမည်။
          <?php endif; ?>
        </div>
      <?php elseif ($error): ?>
        <div class="alert alert-error"><i class="bi bi-exclamation-triangle-fill me-1"></i><?= h($error) ?></div>
      <?php endif; ?>

      <!-- 1. SALE / BUY FORM (အရောင်း / ဝယ်ယူရန် သီးသန့် Form) -->
      <div id="saleFormBox" class="kzm-form-pane <?= $activeForm === 'sale' ? 'active' : '' ?>">
        <div class="form-pane-banner banner-sale">
          <div>
            <strong><i class="bi bi-bag-check-fill me-1"></i>မီးစက် အရောင်း / ဝယ်ယူရန် Form</strong>
            <div class="small opacity-75">အဆင်သင့်ရှိသော မီးစက်များ ဝယ်ယူရန် သို့မဟုတ် စက်အဟောင်းဖြင့် အလိုက်ပေး လဲလှယ်ရန်</div>
          </div>
        </div>

        <form method="post" action="<?= h(url('contact.php?form=sale')) ?>" class="d-grid gap-3">
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="form_kind" value="sale">
          <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="display:none;">

          <div class="field-row">
            <div class="field">
              <label>ဝယ်ယူမှု အမျိုးအစား</label>
              <select name="sale_subtype">
                <option value="ဝယ်ယူရန်">တိုက်ရိုက် ဝယ်ယူရန် (Buy)</option>
                <option value="လဲလှယ်ရန်" <?= $reqType === 'လဲလှယ်ရန်' ? 'selected' : '' ?>>စက်အဟောင်းနှင့် လဲလှယ်ရန် (Trade-in)</option>
              </select>
            </div>
            <div class="field">
              <label>စိတ်ဝင်စားသော KZM နံပါတ် (ရှိလျှင်)</label>
              <input type="text" name="kzm_no" value="<?= h($_GET['kzm'] ?? '') ?>" placeholder="ဥပမာ: 638, 598, 275...">
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label>ဝယ်ယူသူ အမည် *</label>
              <input type="text" name="customer_name" required value="<?= h($authUser['full_name'] ?? '') ?>" placeholder="သင့်အမည် ထည့်ပါ">
            </div>
            <div class="field">
              <label>ဆက်သွယ်ရန် ဖုန်းနံပါတ် *</label>
              <input type="tel" name="phone" required value="<?= h($authUser['phone'] ?? '') ?>" placeholder="09-xxxxxxxxx">
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label>လိုအပ်သော kVA / အမှတ်တံဆိပ်</label>
              <input type="text" name="needed_kva" placeholder="ဥပမာ: Denyo 25 kVA / Single Phase">
            </div>
            <div class="field">
              <label>ခန့်မှန်းဘတ်ဂျက် (သို့) ငွေပေးချေမှု</label>
              <input type="text" name="budget_or_price" placeholder="ဥပမာ: သိန်း ၁၅၀ ဝန်းကျင် / ညှိနှိုင်း">
            </div>
          </div>

          <div class="field">
            <label>ပို့ဆောင်ရမည့် မြို့နယ် / လိပ်စာ</label>
            <input type="text" name="location" value="<?= h($authUser['location'] ?? '') ?>" placeholder="ဥပမာ: လှိုင်သာယာ၊ ရန်ကုန် / မန္တလေး">
          </div>

          <div class="field">
            <label>အသုံးပြုမည့် Aircon / Motor အရေအတွက် နှင့် အခြားမေးမြန်းလိုသည်များ</label>
            <textarea name="message" rows="3" placeholder="ဥပမာ: 1.5HP Aircon ၄ လုံး၊ ရေမော်တာ ၁ လုံး ဆွဲလိုပါသည်..."></textarea>
          </div>

          <button type="submit" class="btn btn-primary"><i class="bi bi-send-fill me-1"></i>အရောင်း / ဝယ်ယူရန် Form ပေးပို့မည်</button>
        </form>
      </div>

      <!-- 2. RENTAL FORM (အငှား သီးသန့် Form) -->
      <div id="rentFormBox" class="kzm-form-pane <?= $activeForm === 'rent' ? 'active' : '' ?>">
        <div class="form-pane-banner banner-rent">
          <div>
            <strong><i class="bi bi-calendar2-check-fill me-1"></i>မီးစက် အငှား လျှောက်ထားရန် Form</strong>
            <div class="small opacity-75">ပွဲတော်၊ ဆောက်လုပ်ရေး၊ စက်ရုံနှင့် ရုံးလုပ်ငန်းများအတွက် နေ့စဉ် / အပတ်စဉ် / လစဉ် အငှားစနစ်</div>
          </div>
        </div>

        <form method="post" action="<?= h(url('contact.php?form=rent')) ?>" class="d-grid gap-3">
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="form_kind" value="rent">
          <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="display:none;">

          <div class="field-row">
            <div class="field">
              <label>ငှားရမ်းသူ / ကုမ္ပဏီ အမည် *</label>
              <input type="text" name="customer_name" required value="<?= h($authUser['full_name'] ?? '') ?>" placeholder="အမည် သို့မဟုတ် လုပ်ငန်းအမည်">
            </div>
            <div class="field">
              <label>ဆက်သွယ်ရန် ဖုန်းနံပါတ် *</label>
              <input type="tel" name="phone" required value="<?= h($authUser['phone'] ?? '') ?>" placeholder="09-xxxxxxxxx">
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label>လိုအပ်သော kVA စွမ်းအား *</label>
              <select name="needed_kva">
                <option value="5 – 15 kVA (အိမ်သုံး / ဆိုင်သုံး)">5 – 15 kVA (အိမ်သုံး / ဆိုင်သုံး)</option>
                <option value="20 – 35 kVA (ရုံး / လုပ်ငန်းသုံး)" selected>20 – 35 kVA (ရုံး / လုပ်ငန်းသုံး)</option>
                <option value="45 – 60 kVA (ပွဲတော် / ဆောက်လုပ်ရေး)">45 – 60 kVA (ပွဲတော် / ဆောက်လုပ်ရေး)</option>
                <option value="75 – 100+ kVA (စက်ရုံ / ဟိုတယ်)">75 – 100+ kVA (စက်ရုံ / ဟိုတယ်)</option>
              </select>
            </div>
            <div class="field">
              <label>ရွေးချယ်ထားသော KZM နံပါတ် (ရှိလျှင်)</label>
              <input type="text" name="kzm_no" value="<?= h($_GET['kzm'] ?? '') ?>" placeholder="ဥပမာ: 611, 598...">
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label>ငှားရမ်းမည့် စနစ် *</label>
              <select name="rental_plan">
                <option value="နေ့စဉ်ငှား (Daily)">နေ့စဉ်ငှား (Daily Rental)</option>
                <option value="အပတ်စဉ်ငှား (Weekly)">အပတ်စဉ်ငှား (Weekly Rental)</option>
                <option value="လစဉ်ငှား (Monthly)" selected>လစဉ်ငှား (Monthly Rental)</option>
              </select>
            </div>
            <div class="field">
              <label>ငှားရမ်းမည့် ကြာချိန် (ရက် / လ) *</label>
              <input type="text" name="rental_qty" required placeholder="ဥပမာ: ၃ ရက် / ၂ လ / ၆ လ">
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label>စတင်အသုံးပြုမည့် ရက်စွဲ</label>
              <input type="date" name="rental_start_date">
            </div>
            <div class="field">
              <label>အသုံးပြုမည့် မြို့နယ် / လုပ်ငန်းနေရာ *</label>
              <input type="text" name="location" required value="<?= h($authUser['location'] ?? '') ?>" placeholder="ဥပမာ: မရမ်းကုန်း (ဆောက်လုပ်ရေးဆိုဒ်)">
            </div>
          </div>

          <div class="field">
            <label>အပိုလိုအပ်ချက်များ (Cable ကြိုးအရှည်၊ စက်မောင်းဝန်ထမ်း၊ သယ်ယူပို့ဆောင်ရေး စသည်)</label>
            <textarea name="message" rows="3" placeholder="ဥပမာ: မီးကြိုး ပေ ၁၀၀ လိုအပ်ပါသည်၊ ကရိန်းကားဖြင့် ချပေးရန်..."></textarea>
          </div>

          <button type="submit" class="btn btn-rent-submit"><i class="bi bi-calendar2-check me-1"></i>အငှား Form ပေးပို့မည်</button>
        </form>
      </div>

      <!-- 3. WANT-TO-SELL FORM (မီးစက် ပြန်ရောင်းချရန် Form) -->
      <div id="sellFormBox" class="kzm-form-pane <?= $activeForm === 'sell' ? 'active' : '' ?>">
        <div class="form-pane-banner banner-sell">
          <div>
            <strong><i class="bi bi-arrow-repeat me-1"></i>မိမိမီးစက် ပြန်လည်ရောင်းချရန် Form</strong>
            <div class="small opacity-75">အသုံးပြုပြီးသား မီးစက်များကို ကာလပေါက်ဈေးဖြင့် ရောင်းချရန် သို့မဟုတ် ဆိုင်တွင် Consignment တင်ရန်</div>
          </div>
        </div>

        <form method="post" action="<?= h(url('contact.php?form=sell')) ?>" class="d-grid gap-3">
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="form_kind" value="sell">
          <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="display:none;">

          <div class="field-row">
            <div class="field">
              <label>ပိုင်ရှင် အမည် *</label>
              <input type="text" name="customer_name" required value="<?= h($authUser['full_name'] ?? '') ?>" placeholder="သင့်အမည် ထည့်ပါ">
            </div>
            <div class="field">
              <label>ဆက်သွယ်ရန် ဖုန်းနံပါတ် *</label>
              <input type="tel" name="phone" required value="<?= h($authUser['phone'] ?? '') ?>" placeholder="09-xxxxxxxxx">
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label>ရောင်းချလိုသော မီးစက် Brand / Model / kVA *</label>
              <input type="text" name="needed_kva" required placeholder="ဥပမာ: Denyo 25 kVA (Isuzu Engine)">
            </div>
            <div class="field">
              <label>ရောင်းချလိုသော ဈေးနှုန်း (ခေါ်ဈေး)</label>
              <input type="text" name="budget_or_price" placeholder="ဥပမာ: သိန်း ၁၈၀ (ညှိနှိုင်း)">
            </div>
          </div>

          <div class="field">
            <label>မီးစက်ရှိသော မြို့နယ် / လိပ်စာ *</label>
            <input type="text" name="location" required value="<?= h($authUser['location'] ?? '') ?>" placeholder="ဥပမာ: တောင်ဒဂုံ စက်မှုဇုန်၊ ရန်ကုန်">
          </div>

          <div class="field">
            <label>စက်အခြေအနေ အသေးစိတ် (Running Hours, Single/3-Phase, ပြုပြင်ထားမှု ရှိ/မရှိ)</label>
            <textarea name="message" rows="3" placeholder="ဥပမာ: Running hours 3200 နာရီ၊ အင်ဂျင်/ဒိုင်နမို အော်ရီဂျင်နယ်..."></textarea>
          </div>

          <button type="submit" class="btn btn-sell-submit"><i class="bi bi-check2-circle me-1"></i>မီးစက် ရောင်းချရန် စာရင်းပေးပို့မည်</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
