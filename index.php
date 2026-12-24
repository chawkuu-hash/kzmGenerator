<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = SITE_NAME . ' — ' . SITE_TAGLINE;
$activePage = 'home';

$stats = get_site_stats();
$pdo = db();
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
  <div class="container hero-grid">
    <div>
      <span class="hero-pill">⚡ ယုံကြည်စိတ်ချရသော မီးစက်အရောင်းဝယ်ငှား</span>
      <h1><span>Ko Zaw Mg</span> မီးစက်<br>Second ရောင်း • ဝယ် • ငှား</h1>
      <p>
        ဂျပန်၊ UK နှင့် တရုတ် အမှတ်တံဆိပ် စစ်မှန်သော မီးစက် Second များကို (3 kW မှ 100 kVA အထိ)
        အင်ဂျင်၊ ဒိုင်နမို၊ Aircon/Motor ဝန်အား စစ်ဆေးမှုအပြည့်အစုံဖြင့် ရောင်းချခြင်း၊ ပြန်လည်ဝယ်ယူခြင်းနှင့် ငှားရမ်းခြင်း။
      </p>
      <div class="hero-actions">
        <a href="<?= h(url('generators.php')) ?>" class="btn btn-primary">မီးစက်အားလုံး ကြည့်ရန် (<?= $stats['total'] ?>)</a>
        <a href="<?= h(url('contact.php?type=ငှားရမ်းရန်')) ?>" class="btn btn-outline-light">မီးစက်ငှားရမ်းရန် ဆက်သွယ်ပါ</a>
      </div>
    </div>
    <div class="hero-stats">
      <div class="stat-card">
        <strong><?= $stats['total'] ?>+</strong>
        <span>စာရင်းသွင်းပြီး မီးစက်</span>
      </div>
      <div class="stat-card">
        <strong><?= $stats['brands'] ?>+</strong>
        <span>အမှတ်တံဆိပ်မျိုးစုံ</span>
      </div>
      <div class="stat-card">
        <strong>3–100</strong>
        <span>kVA စွမ်းအားအမျိုးမျိုး</span>
      </div>
      <div class="stat-card">
        <strong><?= $stats['with_photo'] ?></strong>
        <span>ဓာတ်ပုံအစုံပါ မီးစက်</span>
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
    <div class="cat-grid" style="margin-bottom:24px;">
      <a href="<?= h(url('generators.php?type=sale')) ?>" class="cat-card">
        <div class="cat-icon">💰</div>
        <h3>ရောင်းရန်မီးစက်များ</h3>
        <p>စစ်ဆေးမှုအပြည့်အစုံဖြင့် အဆင်သင့် ဝယ်ယူနိုင်သော Second မီးစက်များ</p>
      </a>
      <a href="<?= h(url('generators.php?type=rent')) ?>" class="cat-card">
        <div class="cat-icon">📅</div>
        <h3>ငှားရန်မီးစက်များ</h3>
        <p>ပွဲတော်၊ ဆောက်လုပ်ရေး၊ ရုံးနှင့် စက်ရုံများအတွက် နေ့စဉ်/လစဉ် ငှားရမ်းနိုင်သော မီးစက်များ</p>
      </a>
      <a href="<?= h(url('generators.php?type=want_to_sell')) ?>" class="cat-card">
        <div class="cat-icon">🔄</div>
        <h3>ရောင်းချလိုသော မီးစက်များ</h3>
        <p>ပိုင်ရှင်များမှ ရောင်းချလိုသော မီးစက်များ နှင့် Consignment စာရင်းများ</p>
      </a>
    </div>

    <div class="section-head">
      <div>
        <h2>အသုံးပြုမည့် နေရာအလိုက် ရွေးချယ်ရန်</h2>
        <p>အိမ်သုံး၊ ဆိုင်သုံးမှ စက်ရုံသုံးအထိ သင့်တော်သည့် kVA အမျိုးအစားများ</p>
      </div>
    </div>
    <div class="cat-grid">
      <a href="<?= h(url('generators.php?range=home')) ?>" class="cat-card">
        <div class="cat-icon">🏠</div>
        <h3>အိမ်သုံး / ဆိုင်သုံး (3 – 15 kVA)</h3>
        <p>Honda, Yanmar, Shindaiwa, Perkins 13kVA စသည့် ဆီစားသက်သာပြီး အသံတိတ် မီးစက်များ</p>
      </a>
      <a href="<?= h(url('generators.php?range=biz')) ?>" class="cat-card">
        <div class="cat-icon">🏢</div>
        <h3>လုပ်ငန်းသုံး / ရုံးသုံး (20 – 30 kVA)</h3>
        <p>Cummins, Denyo, Airman, ISUZU, Perkins စသည့် Aircon နှင့် Motor များစွာ ဆွဲနိုင်သည့် မီးစက်များ</p>
      </a>
      <a href="<?= h(url('generators.php?range=ind')) ?>" class="cat-card">
        <div class="cat-icon">🏭</div>
        <h3>စက်ရုံသုံး / ဟိုတယ်သုံး (40 – 100 kVA)</h3>
        <p>Cummins 100kVA, Kohler 60kVA, PowerLink 60kVA, Denyo 45LS, Nippon Sharyo 45kVA</p>
      </a>
    </div>
  </div>
</section>

<section class="section" style="padding-top: 8px;">
  <div class="container">
    <div class="section-head">
      <div>
        <h2>လက်ရှိ အဆင်သင့်ရှိသော မီးစက်များ</h2>
        <p>KZM စစ်ဆေးချက်အပြည့်အစုံနှင့် တကွ ဓာတ်ပုံများ ကြည့်ရှုနိုင်ပါသည်</p>
      </div>
      <a href="<?= h(url('generators.php')) ?>" class="btn btn-outline">အားလုံးကြည့်ရန် →</a>
    </div>
    <div class="gen-grid">
      <?php foreach ($featured as $g): ?>
        <?php include __DIR__ . '/includes/gen_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top: 8px;">
  <div class="container">
    <div class="section-head">
      <div>
        <h2>ကျွန်ုပ်တို့၏ ဝန်ဆောင်မှုများ</h2>
        <p>ရောင်း • ဝယ် • ငှား • စစ်ဆေးပြုပြင်မှု အားလုံး တစ်နေရာတည်းတွင်</p>
      </div>
    </div>
    <div class="service-grid">
      <div class="service-card">
        <div style="font-size:1.5rem">💰</div>
        <h3>Second မီးစက် အရောင်း</h3>
        <p>အင်ဂျင်၊ ဒိုင်နမို၊ ဆီစားနှုန်းနှင့် Load စမ်းသပ်ပြီးမှ ရောင်းချပေးပါသည်။</p>
      </div>
      <div class="service-card">
        <div style="font-size:1.5rem">🔄</div>
        <h3>မီးစက် အဝယ် / လဲလှယ်</h3>
        <p>မိမိအသုံးပြုပြီးသား မီးစက်များကို ကာလပေါက်ဈေးအတိုင်း ဝယ်ယူ/လဲလှယ်ပေးပါသည်။</p>
      </div>
      <div class="service-card">
        <div style="font-size:1.5rem">📅</div>
        <h3>မီးစက် အငှား</h3>
        <p>ပွဲတော်၊ ဆောက်လုပ်ရေး၊ ရုံးနှင့် စက်ရုံများအတွက် နေ့စဉ်/လစဉ် ငှားရမ်းပေးပါသည်။</p>
      </div>
      <div class="service-card">
        <div style="font-size:1.5rem">🛠️</div>
        <h3>စစ်ဆေးချက် Report</h3>
        <p>KZM မီးစက်တိုင်းတွင် Spec, Aircon/Motor ဝန်အား စာရင်းအပြည့်အစုံ ပါရှိပါသည်။</p>
      </div>
    </div>
  </div>
</section>

<section class="section" style="padding-top: 8px;">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>မိမိလိုအပ်တဲ့ kVA မီးစက်ကို တိုင်ပင်ရွေးချယ်ချင်ပါသလား?</h2>
        <p>Aircon အရေအတွက်၊ Motor အရေအတွက် ပြောပြလိုက်ရုံနဲ့ သင့်တော်ဆုံး မီးစက်ကို အကြံပြုပေးပါမယ်။</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?= h(url('contact.php')) ?>" class="btn btn-primary">အခုပဲ ဆက်သွယ်မေးမြန်းပါ</a>
        <a href="<?= h(url('generators.php')) ?>" class="btn btn-outline-light">စာရင်းကြည့်ရန်</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
