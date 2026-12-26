<?php
require_once __DIR__ . '/includes/db.php';

$q = trim($_GET['q'] ?? '');
$brand = trim($_GET['brand'] ?? '');
$phase = trim($_GET['phase'] ?? '');
$range = trim($_GET['range'] ?? '');
$type = trim($_GET['type'] ?? '');
$photoOnly = !empty($_GET['photo']);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;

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

$totalRows = count($rows);
$totalPages = max(1, (int)ceil($totalRows / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;
$pagedRows = array_slice($rows, $offset, $perPage);

/** Build pagination URL preserving current filters */
function gen_page_url(int $targetPage): string
{
    $query = $_GET;
    if ($targetPage <= 1) {
        unset($query['page']);
    } else {
        $query['page'] = $targetPage;
    }
    $qs = http_build_query($query);
    return url('generators.php') . ($qs !== '' ? '?' . $qs : '');
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1><?= h($typeLabels[$type] ?? 'မီးစက်စာရင်းများ') ?> <span class="badge bg-warning text-dark align-middle fs-6 ms-1"><?= $totalRows ?> ခု</span></h1>
    <p>KZM နံပါတ်၊ Brand၊ kVA၊ Phase နှင့် ဓာတ်ပုံပါရှိမှုအလိုက် အလွယ်တကူ ရှာဖွေနိုင်ပါသည်</p>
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

    <?php if ($type === 'sale'): ?>
      <div class="cta-band mb-4 p-4">
        <div>
          <h3 class="h5 fw-bold mb-1">မီးစက် ဝယ်ယူရန် သို့မဟုတ် စက်အဟောင်းဖြင့် လဲလှယ်လိုပါသလား?</h3>
          <p class="small mb-0">သီးသန့် အရောင်း / ဝယ်ယူရန် Form ဖြင့် လိုအပ်သော kVA နှင့် ဘတ်ဂျက်ကို ပေးပို့တိုင်ပင်နိုင်ပါသည်။</p>
        </div>
        <a href="<?= h(url('contact.php?form=sale')) ?>" class="btn btn-primary"><i class="bi bi-bag-check-fill"></i> အရောင်း / ဝယ်ယူရန် Form</a>
      </div>
    <?php elseif ($type === 'rent'): ?>
      <div class="cta-band mb-4 p-4" style="background:linear-gradient(135deg,#0b1f3a,#1d4ed8);">
        <div>
          <h3 class="h5 fw-bold mb-1">ပွဲတော်၊ ဆောက်လုပ်ရေးနှင့် စက်ရုံအတွက် မီးစက် ငှားရမ်းလိုပါသလား?</h3>
          <p class="small mb-0">နေ့စဉ် / အပတ်စဉ် / လစဉ် အငှားသီးသန့် Form ဖြင့် စတင်သုံးမည့်ရက်နှင့် လိုအပ်သော kVA ကို ပေးပို့နိုင်ပါသည်။</p>
        </div>
        <a href="<?= h(url('contact.php?form=rent')) ?>" class="btn btn-primary"><i class="bi bi-calendar2-check-fill"></i> အငှား Form ဖြည့်ရန်</a>
      </div>
    <?php elseif ($type === 'want_to_sell'): ?>
      <div class="cta-band mb-4 p-4">
        <div>
          <h3 class="h5 fw-bold mb-1">သင့်မီးစက်ကို ပြန်လည်ရောင်းချလိုပါသလား?</h3>
          <p class="small mb-0">Ko Zaw Mg မီးစက်သို့ ကာလပေါက်ဈေးအတိုင်း ရောင်းချရန် သို့မဟုတ် အရောင်းတင်ရန် ဆက်သွယ်နိုင်ပါသည်။</p>
        </div>
        <a href="<?= h(url('contact.php?form=sell')) ?>" class="btn btn-primary"><i class="bi bi-plus-circle"></i> မီးစက်ရောင်းချရန် Form</a>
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
            <option value="biz" <?= $range === 'biz' ? 'selected' : '' ?>>လုပ်ငန်းသုံး (17 – 35 kVA)</option>
            <option value="ind" <?= $range === 'ind' ? 'selected' : '' ?>>စက်ရုံသုံး (36 – 100+ kVA)</option>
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
          <a href="<?= h(url('generators.php' . ($type !== '' ? '?type=' . urlencode($type) : ''))) ?>" class="btn btn-outline">Reset</a>
        </div>
        <div class="col-12 pt-1 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" role="switch" id="photoOnlyCheck" name="photo" value="1" <?= $photoOnly ? 'checked' : '' ?> onchange="this.form.submit()">
            <label class="form-check-label small fw-semibold text-secondary" for="photoOnlyCheck">
              <i class="bi bi-camera-fill text-warning me-1"></i>ဓာတ်ပုံပါရှိသော မီးစက်များသာ ပြရန်
            </label>
          </div>
          <?php if ($totalRows > 0): ?>
            <div class="small text-secondary">
              စုစုပေါင်း <strong><?= $totalRows ?></strong> ခု အနက် <strong><?= $offset + 1 ?> – <?= min($totalRows, $offset + count($pagedRows)) ?></strong> ပြသနေပါသည် (စာမျက်နှာ <?= $page ?> / <?= $totalPages ?>)
            </div>
          <?php endif; ?>
        </div>
      </div>
    </form>

    <?php if (empty($pagedRows)): ?>
      <div class="panel text-center py-5">
        <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
        <h3 class="h5 fw-bold">ရှာဖွေမှုနှင့် ကိုက်ညီသော မီးစက် မတွေ့ပါ</h3>
        <p class="muted mb-3">တခြား Brand သို့မဟုတ် kVA ဖြင့် ပြန်လည်ရှာဖွေကြည့်ပါ။</p>
        <a href="<?= h(url('generators.php')) ?>" class="btn btn-dark">မီးစက်အားလုံး ပြန်ကြည့်ရန်</a>
      </div>
    <?php else: ?>
      <div class="gen-grid">
        <?php foreach ($pagedRows as $g): ?>
          <?php include __DIR__ . '/includes/gen_card.php'; ?>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav class="kzm-pagination mt-4" aria-label="စာမျက်နှာ ရွေးချယ်ရန်">
          <a href="<?= h(gen_page_url(max(1, $page - 1))) ?>" class="page-btn <?= $page <= 1 ? 'disabled' : '' ?>" aria-disabled="<?= $page <= 1 ? 'true' : 'false' ?>">
            <i class="bi bi-chevron-left"></i> ရှေ့သို့
          </a>
          <div class="page-numbers">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
              <a href="<?= h(gen_page_url($p)) ?>" class="page-num <?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>
          </div>
          <a href="<?= h(gen_page_url(min($totalPages, $page + 1))) ?>" class="page-btn <?= $page >= $totalPages ? 'disabled' : '' ?>" aria-disabled="<?= $page >= $totalPages ? 'true' : 'false' ?>">
            နောက်သို့ <i class="bi bi-chevron-right"></i>
          </a>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
