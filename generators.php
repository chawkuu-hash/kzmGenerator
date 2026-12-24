<?php
require_once __DIR__ . '/includes/db.php';

$q = trim($_GET['q'] ?? '');
$brand = trim($_GET['brand'] ?? '');
$phase = trim($_GET['phase'] ?? '');
$range = trim($_GET['range'] ?? '');
$type = trim($_GET['type'] ?? '');
$photoOnly = !empty($_GET['photo']);

$activePage = match ($type) {
    'sale'         => 'sale_gen',
    'rent'         => 'rent_gen',
    'want_to_sell' => 'sell_gen',
    default        => match ($range) {
        'home' => 'home_gen',
        'biz'  => 'biz_gen',
        default => 'generators',
    },
};
$typeLabels = [
    'sale'         => 'ရောင်းရန်မီးစက်များ',
    'rent'         => 'ငှားရန်မီးစက်များ',
    'want_to_sell' => 'ရောင်းချလိုသော မီးစက်များ',
];
$pageTitle = ($typeLabels[$type] ?? 'မီးစက်စာရင်းများ') . ' — ' . SITE_NAME;

$pdo = db();
$brands = get_brands();

$where = [];
$params = [];

if ($type === 'sale') {
    $where[] = "(listing_type IN ('ရောင်းရန်', 'ရောင်း / ငှား') OR listing_type IS NULL OR listing_type = '')";
} elseif ($type === 'rent') {
    $where[] = "(listing_type IN ('ငှားရန်', 'ရောင်း / ငှား') OR listing_type IS NULL OR listing_type = '')";
} elseif ($type === 'want_to_sell') {
    $where[] = "(listing_type = 'ရောင်းချလိုသော' OR status = 'Consignment')";
}

if ($q !== '') {
    $where[] = "(kzm_no LIKE ? OR gen_brand LIKE ? OR gen_model LIKE ? OR eng_brand LIKE ? OR eng_model LIKE ? OR alt_brand LIKE ? OR rated_kva LIKE ?)";
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like, $like, $like, $like);
}
if ($brand !== '') {
    $where[] = "gen_brand = ?";
    $params[] = $brand;
}
if ($phase === 'single') {
    $where[] = "LOWER(COALESCE(phase_type,'')) LIKE '%single%'";
} elseif ($phase === '3phase') {
    $where[] = "LOWER(COALESCE(phase_type,'')) LIKE '%3%'";
}
if ($photoOnly) {
    $where[] = "image_path IS NOT NULL AND image_path != ''";
}

$sql = "SELECT * FROM generators";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY (CASE WHEN image_path IS NOT NULL AND image_path != '' THEN 0 ELSE 1 END), gen_brand ASC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

if ($range !== '') {
    $rows = array_values(array_filter($rows, function ($g) use ($range) {
        $kva = parse_kva($g['rated_kva']);
        return match ($range) {
            'home' => $kva > 0 && $kva <= 16,
            'biz'  => $kva > 16 && $kva <= 35,
            'ind'  => $kva > 35,
            default => true,
        };
    }));
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1><?= h($typeLabels[$type] ?? 'မီးစက်စာရင်းများ') ?> <span class="badge bg-warning text-dark align-middle fs-6 ms-1"><?= count($rows) ?> ခု</span></h1>
    <p>KZM နံပါတ်၊ Brand၊ kVA၊ Phase နှင့် အမျိုးအစားအလိုက် အလွယ်တကူ ရှာဖွေနိုင်ပါသည်</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="profile-tabs mb-3">
      <a href="<?= h(url('generators.php')) ?>" class="tab-pill <?= $type === '' ? 'active' : '' ?>"><i class="bi bi-grid-fill me-1"></i>အားလုံး</a>
      <a href="<?= h(url('generators.php?type=sale')) ?>" class="tab-pill <?= $type === 'sale' ? 'active' : '' ?>"><i class="bi bi-bag-check-fill me-1"></i>ရောင်းရန်မီးစက်များ</a>
      <a href="<?= h(url('generators.php?type=rent')) ?>" class="tab-pill <?= $type === 'rent' ? 'active' : '' ?>"><i class="bi bi-calendar2-check-fill me-1"></i>ငှားရန်မီးစက်များ</a>
      <a href="<?= h(url('generators.php?type=want_to_sell')) ?>" class="tab-pill <?= $type === 'want_to_sell' ? 'active' : '' ?>"><i class="bi bi-arrow-repeat me-1"></i>ရောင်းချလိုသော မီးစက်များ</a>
    </div>

    <?php if ($type === 'want_to_sell'): ?>
      <div class="cta-band mb-4 p-4">
        <div>
          <h3 class="h5 fw-bold mb-1">သင့်မီးစက်ကို ပြန်လည်ရောင်းချလိုပါသလား?</h3>
          <p class="small mb-0">Ko Zaw Mg မီးစက်သို့ ကာလပေါက်ဈေးအတိုင်း ရောင်းချရန် သို့မဟုတ် အရောင်းတင်ရန် ဆက်သွယ်နိုင်ပါသည်။</p>
        </div>
        <a href="<?= h(url('contact.php?type=ရောင်းချရန်')) ?>" class="btn btn-primary"><i class="bi bi-plus-circle"></i> မီးစက်ရောင်းချရန် တင်မည်</a>
      </div>
    <?php endif; ?>

    <form method="get" action="<?= h(url('generators.php')) ?>" class="filter-bar">
      <input type="hidden" name="type" value="<?= h($type) ?>">
      <div class="row g-3 align-items-end">
        <div class="col-lg-4">
          <label for="q" class="form-label small fw-semibold text-secondary mb-1">ရှာဖွေရန် (KZM No, Brand, Engine, Model)</label>
          <input id="q" name="q" type="text" class="form-control" value="<?= h($q) ?>" placeholder="ဥပမာ: 638, Cummins, Denyo, 20 KVA...">
        </div>
        <div class="col-sm-6 col-lg-2">
          <label for="brand" class="form-label small fw-semibold text-secondary mb-1">အမှတ်တံဆိပ်</label>
          <select id="brand" name="brand" class="form-select">
            <option value="">အားလုံး</option>
            <?php foreach ($brands as $b): ?>
              <option value="<?= h($b) ?>" <?= $brand === $b ? 'selected' : '' ?>><?= h($b) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-sm-6 col-lg-2">
          <label for="range" class="form-label small fw-semibold text-secondary mb-1">စွမ်းအား (kVA)</label>
          <select id="range" name="range" class="form-select">
            <option value="">အားလုံး</option>
            <option value="home" <?= $range === 'home' ? 'selected' : '' ?>>အိမ်သုံး (3 – 16 kVA)</option>
            <option value="biz" <?= $range === 'biz' ? 'selected' : '' ?>>လုပ်ငန်းသုံး (20 – 35 kVA)</option>
            <option value="ind" <?= $range === 'ind' ? 'selected' : '' ?>>စက်ရုံသုံး (40 – 100+ kVA)</option>
          </select>
        </div>
        <div class="col-sm-6 col-lg-2">
          <label for="phase" class="form-label small fw-semibold text-secondary mb-1">Phase</label>
          <select id="phase" name="phase" class="form-select">
            <option value="">အားလုံး</option>
            <option value="single" <?= $phase === 'single' ? 'selected' : '' ?>>Single Phase</option>
            <option value="3phase" <?= $phase === '3phase' ? 'selected' : '' ?>>3 Phase</option>
          </select>
        </div>
        <div class="col-sm-6 col-lg-2 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search"></i> ရှာ</button>
          <a href="<?= h(url('generators.php')) ?>" class="btn btn-outline">Reset</a>
        </div>
      </div>
    </form>

    <?php if (empty($rows)): ?>
      <div class="panel text-center py-5">
        <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
        <h3 class="h5 fw-bold">ရှာဖွေမှုနှင့် ကိုက်ညီသော မီးစက် မတွေ့ပါ</h3>
        <p class="muted mb-3">တခြား Brand သို့မဟုတ် kVA ဖြင့် ပြန်လည်ရှာဖွေကြည့်ပါ။</p>
        <a href="<?= h(url('generators.php')) ?>" class="btn btn-dark">မီးစက်အားလုံး ပြန်ကြည့်ရန်</a>
      </div>
    <?php else: ?>
      <div class="gen-grid">
        <?php foreach ($rows as $g): ?>
          <?php include __DIR__ . '/includes/gen_card.php'; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
