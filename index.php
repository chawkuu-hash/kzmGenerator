<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = SITE_NAME . ' — ' . SITE_TAGLINE;
$activePage = 'home';

$stats = get_site_stats();
$pdo = db();

$saleCount = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE listing_type IN ('ရောင်းရန်', 'ရောင်း / ငှား') OR listing_type IS NULL OR listing_type = ''")->fetchColumn();
$rentCount = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE listing_type IN ('ငှားရန်', 'ရောင်း / ငှား') OR listing_type IS NULL OR listing_type = ''")->fetchColumn();
$sellCount = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE listing_type = 'ရောင်းချလိုသော' OR status = 'Consignment'")->fetchColumn();

$featured = $pdo->query("
    SELECT * FROM generators
    WHERE image_path IS NOT NULL AND image_path != ''
    ORDER BY
        CASE gen_brand
            WHEN 'Denyo' THEN 1
            WHEN 'Cummins' THEN 2
            WHEN 'Airman' THEN 3
            WHEN 'Kohler' THEN 4
            WHEN 'Perkins' THEN 5
            WHEN 'Yanmar' THEN 6
            ELSE 7
        END,
        id DESC
    LIMIT 8
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-7">
        <span class="hero-pill"><i class="bi bi-patch-check-fill"></i> ယုံကြည်စိတ်ချရသော မီးစက်အရောင်းဝယ်ငှား</span>
        <h1><span>Ko Zaw Mg</span> မီးစက်<br>Second ရောင်း • ဝယ် • ငှား</h1>
        <p class="hero-lead mb-4">
          ဂျပန်၊ UK နှင့် တရုတ် အမှတ်တံဆိပ် စစ်မှန်သော မီးစက် Second များကို (3 kW မှ 100 kVA အထိ)
          အင်ဂျင်၊ ဒိုင်နမို၊ Aircon/Motor ဝန်အား စစ်ဆေးမှုအပြည့်အစုံဖြင့် ရောင်းချခြင်း၊ ပြန်လည်ဝယ်ယူခြင်းနှင့် ငှားရမ်းခြင်း။
        </p>

        <!-- Quick Hero Search Bar -->
        <form action="<?= h(url('generators.php')) ?>" method="get" class="hero-search-box mb-4">
          <div class="input-group">
            <span class="input-group-text bg-transparent border-0 text-warning"><i class="bi bi-search"></i></span>
            <input type="text" name="q" class="form-control" placeholder="KZM No, Denyo, Cummins, 25 KVA ရှာဖွေပါ...">
            <button type="submit" class="btn btn-primary rounded-3 px-4">ရှာရန်</button>
          </div>
        </form>

        <div class="d-flex gap-2 flex-wrap">
          <a href="<?= h(url('generators.php?type=sale')) ?>" class="btn btn-primary">
            <i class="bi bi-bag-check"></i> ရောင်းရန်မီးစက်များ (<?= $saleCount ?>)
          </a>
          <a href="<?= h(url('calculator.php')) ?>" class="btn btn-outline-light">
            <i class="bi bi-calculator"></i> kVA ဝန်အား တွက်ချက်ရန်
          </a>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="row g-3">
          <div class="col-6">
            <div class="stat-card">
              <i class="bi bi-lightning-charge text-warning fs-4 mb-2 d-block"></i>
              <strong><?= $stats['total'] ?>+</strong>
              <span>စာရင်းသွင်းပြီး မီးစက်</span>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-card">
              <i class="bi bi-award text-warning fs-4 mb-2 d-block"></i>
              <strong><?= $stats['brands'] ?>+</strong>
              <span>အမှတ်တံဆိပ်မျိုးစုံ</span>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-card">
              <i class="bi bi-speedometer2 text-warning fs-4 mb-2 d-block"></i>
              <strong>3–100</strong>
              <span>kVA စွမ်းအားအမျိုးမျိုး</span>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-card">
              <i class="bi bi-camera text-warning fs-4 mb-2 d-block"></i>
              <strong><?= $stats['with_photo'] ?></strong>
              <span>ဓာတ်ပုံအစုံပါ မီးစက်</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h2>မီးစက် အမျိုးအစားအလိုက် ရွေးချယ်ရန်</h2>
        <p>ရောင်းရန်၊ ငှားရန် နှင့် ရောင်းချလိုသော မီးစက်များကို ကဏ္ဍအလိုက် ကြည့်ရှုနိုင်ပါသည်</p>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <a href="<?= h(url('generators.php?type=sale')) ?>" class="cat-card accent-sale">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="cat-icon mb-0"><i class="bi bi-bag-check-fill"></i></div>
            <span class="badge badge-consign"><?= $saleCount ?> ခု</span>
          </div>
          <h3 class="mt-3">ရောင်းရန်မီးစက်များ</h3>
          <p>စစ်ဆေးမှုအပြည့်အစုံဖြင့် အဆင်သင့် ဝယ်ယူနိုင်သော Second မီးစက်များ</p>
          <div class="mt-3 small fw-bold text-primary">ကြည့်ရှုရန် <i class="bi bi-arrow-right ms-1"></i></div>
        </a>
      </div>
      <div class="col-md-4">
        <a href="<?= h(url('generators.php?type=rent')) ?>" class="cat-card accent-rent">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="cat-icon mb-0" style="background:var(--blue-soft);color:var(--blue);"><i class="bi bi-calendar2-check-fill"></i></div>
            <span class="badge badge-rented"><?= $rentCount ?> ခု</span>
          </div>
          <h3 class="mt-3">ငှားရန်မီးစက်များ</h3>
          <p>ပွဲတော်၊ ဆောက်လုပ်ရေး၊ ရုံးနှင့် စက်ရုံများအတွက် နေ့စဉ်/လစဉ် ငှားရမ်းနိုင်သော မီးစက်များ</p>
          <div class="mt-3 small fw-bold" style="color:var(--blue);">ကြည့်ရှုရန် <i class="bi bi-arrow-right ms-1"></i></div>
        </a>
      </div>
      <div class="col-md-4">
        <a href="<?= h(url('generators.php?type=want_to_sell')) ?>" class="cat-card accent-sell">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="cat-icon mb-0" style="background:var(--green-soft);color:var(--green);"><i class="bi bi-arrow-repeat"></i></div>
            <span class="badge badge-instock"><?= $sellCount ?> ခု</span>
          </div>
          <h3 class="mt-3">ရောင်းချလိုသော မီးစက်များ</h3>
          <p>ပိုင်ရှင်များမှ ရောင်းချလိုသော မီးစက်များ နှင့် Consignment စာရင်းများ</p>
          <div class="mt-3 small fw-bold" style="color:var(--green);">ကြည့်ရှုရန် / တင်သွင်းရန် <i class="bi bi-arrow-right ms-1"></i></div>
        </a>
      </div>
    </div>

    <div class="section-head">
      <div>
        <h2>အသုံးပြုမည့် နေရာအလိုက် ရွေးချယ်ရန်</h2>
        <p>အိမ်သုံး၊ ဆိုင်သုံးမှ စက်ရုံသုံးအထိ သင့်တော်သည့် kVA အမျိုးအစားများ</p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <a href="<?= h(url('generators.php?range=home')) ?>" class="cat-card">
          <div class="cat-icon"><i class="bi bi-house-door-fill"></i></div>
          <h3>အိမ်သုံး / ဆိုင်သုံး (3 – 16 kVA)</h3>
          <p>Honda, Yanmar, Shindaiwa, Perkins 13kVA စသည့် ဆီစားသက်သာပြီး အသံတိတ် မီးစက်များ</p>
        </a>
      </div>
      <div class="col-md-4">
        <a href="<?= h(url('generators.php?range=biz')) ?>" class="cat-card">
          <div class="cat-icon"><i class="bi bi-building-fill"></i></div>
          <h3>လုပ်ငန်းသုံး / ရုံးသုံး (17 – 35 kVA)</h3>
          <p>Cummins, Denyo, Airman, ISUZU, Perkins စသည့် Aircon နှင့် Motor များစွာ ဆွဲနိုင်သည့် မီးစက်များ</p>
        </a>
      </div>
      <div class="col-md-4">
        <a href="<?= h(url('generators.php?range=ind')) ?>" class="cat-card">
          <div class="cat-icon"><i class="bi bi-buildings-fill"></i></div>
          <h3>စက်ရုံသုံး / ဟိုတယ်သုံး (36 – 100+ kVA)</h3>
          <p>Cummins 100kVA, Kohler 60kVA, PowerLink 60kVA, Denyo 45LS, Nippon Sharyo 45kVA</p>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="section pt-2">
  <div class="container">
    <div class="section-head">
      <div>
        <h2>လက်ရှိ အဆင်သင့်ရှိသော မီးစက်များ</h2>
        <p>KZM စစ်ဆေးချက်အပြည့်အစုံနှင့် တကွ ဓာတ်ပုံများ ကြည့်ရှုနိုင်ပါသည်</p>
      </div>
      <a href="<?= h(url('generators.php')) ?>" class="btn btn-outline">အားလုံးကြည့်ရန် <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="gen-grid">
      <?php foreach ($featured as $g): ?>
        <?php include __DIR__ . '/includes/gen_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section pt-2">
  <div class="container">
    <div class="section-head">
      <div>
        <h2>ကျွန်ုပ်တို့၏ ဝန်ဆောင်မှုများ</h2>
        <p>ရောင်း • ဝယ် • ငှား • စစ်ဆေးပြုပြင်မှု အားလုံး တစ်နေရာတည်းတွင်</p>
      </div>
    </div>
    <div class="row g-3 g-lg-4">
      <div class="col-sm-6 col-lg-3">
        <div class="service-card">
          <div class="cat-icon mb-2"><i class="bi bi-cash-coin"></i></div>
          <h3>Second မီးစက် အရောင်း</h3>
          <p>အင်ဂျင်၊ ဒိုင်နမို၊ ဆီစားနှုန်းနှင့် Load စမ်းသပ်ပြီးမှ ရောင်းချပေးပါသည်။</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="service-card">
          <div class="cat-icon mb-2" style="background:var(--green-soft);color:var(--green);"><i class="bi bi-arrow-left-right"></i></div>
          <h3>မီးစက် အဝယ် / လဲလှယ်</h3>
          <p>မိမိအသုံးပြုပြီးသား မီးစက်များကို ကာလပေါက်ဈေးအတိုင်း ဝယ်ယူ/လဲလှယ်ပေးပါသည်။</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="service-card">
          <div class="cat-icon mb-2" style="background:var(--blue-soft);color:var(--blue);"><i class="bi bi-calendar-range"></i></div>
          <h3>မီးစက် အငှား</h3>
          <p>ပွဲတော်၊ ဆောက်လုပ်ရေး၊ ရုံးနှင့် စက်ရုံများအတွက် နေ့စဉ်/လစဉ် ငှားရမ်းပေးပါသည်။</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="service-card">
          <div class="cat-icon mb-2" style="background:#f3e8ff;color:#7c3aed;"><i class="bi bi-clipboard2-check"></i></div>
          <h3>စစ်ဆေးချက် Report</h3>
          <p>KZM မီးစက်တိုင်းတွင် Spec, Aircon/Motor ဝန်အား စာရင်းအပြည့်အစုံ ပါရှိပါသည်။</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section pt-2">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>မိမိလိုအပ်တဲ့ kVA မီးစက်ကို တိုင်ပင်ရွေးချယ်ချင်ပါသလား?</h2>
        <p>Aircon အရေအတွက်၊ Motor အရေအတွက် ပြောပြလိုက်ရုံနဲ့ သင့်တော်ဆုံး မီးစက်ကို အကြံပြုပေးပါမယ်။</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="<?= h(url('calculator.php')) ?>" class="btn btn-primary"><i class="bi bi-calculator"></i> kVA တွက်ချက်မည်</a>
        <a href="<?= h(url('contact.php?form=sale')) ?>" class="btn btn-outline-light"><i class="bi bi-bag-check"></i> အရောင်း Form</a>
        <a href="<?= h(url('contact.php?form=rent')) ?>" class="btn btn-outline-light"><i class="bi bi-calendar2-check"></i> အငှား Form</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
