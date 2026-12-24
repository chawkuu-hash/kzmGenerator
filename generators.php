<?php
require_once __DIR__ . '/includes/db.php';

$q = trim($_GET['q'] ?? '');
$brand = trim($_GET['brand'] ?? '');
$phase = trim($_GET['phase'] ?? '');
$range = trim($_GET['range'] ?? '');
$photoOnly = !empty($_GET['photo']);

$activePage = match ($range) {
    'home' => 'home_gen',
    'biz'  => 'biz_gen',
    default => 'generators',
};
$pageTitle = 'မီးစက်စာရင်းများ — ' . SITE_NAME;

$pdo = db();
$brands = get_brands();

$where = [];
$params = [];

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

// Filter by numeric KVA range in PHP for accuracy across "3.5 KVA", "100 KVA", "3 KW"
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
    <h1>မီးစက်စာရင်းများ (<?= count($rows) ?> ခု)</h1>
    <p>KZM နံပါတ်၊ Brand၊ kVA၊ Phase အလိုက် အလွယ်တကူ ရှာဖွေနိုင်ပါသည်</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <form method="get" action="<?= h(url('generators.php')) ?>" class="filter-bar">
      <div class="field">
        <label for="q">ရှာဖွေရန် (KZM No, Brand, Engine, Model)</label>
        <input id="q" name="q" type="text" value="<?= h($q) ?>" placeholder="ဥပမာ: 638, Cummins, Denyo, 20 KVA...">
      </div>
      <div class="field">
        <label for="brand">အမှတ်တံဆိပ် (Brand)</label>
        <select id="brand" name="brand">
          <option value="">အားလုံး</option>
          <?php foreach ($brands as $b): ?>
            <option value="<?= h($b) ?>" <?= $brand === $b ? 'selected' : '' ?>><?= h($b) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="range">စွမ်းအား (kVA အုပ်စု)</label>
        <select id="range" name="range">
          <option value="">အားလုံး</option>
          <option value="home" <?= $range === 'home' ? 'selected' : '' ?>>အိမ်သုံး (3 – 16 kVA)</option>
          <option value="biz" <?= $range === 'biz' ? 'selected' : '' ?>>လုပ်ငန်းသုံး (20 – 35 kVA)</option>
          <option value="ind" <?= $range === 'ind' ? 'selected' : '' ?>>စက်ရုံသုံး (40 – 100+ kVA)</option>
        </select>
      </div>
      <div class="field">
        <label for="phase">Phase အမျိုးအစား</label>
        <select id="phase" name="phase">
          <option value="">အားလုံး</option>
          <option value="single" <?= $phase === 'single' ? 'selected' : '' ?>>Single Phase</option>
          <option value="3phase" <?= $phase === '3phase' ? 'selected' : '' ?>>3 Phase</option>
        </select>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="btn btn-primary">ရှာရန်</button>
        <a href="<?= h(url('generators.php')) ?>" class="btn btn-outline">Reset</a>
      </div>
    </form>

    <?php if (empty($rows)): ?>
      <div class="panel text-center" style="padding: 48px 20px;">
        <h3>ရှာဖွေမှုနှင့် ကိုက်ညီသော မီးစက် မတွေ့ပါ</h3>
        <p class="muted">တခြား Brand သို့မဟုတ် kVA ဖြင့် ပြန်လည်ရှာဖွေကြည့်ပါ။</p>
        <a href="<?= h(url('generators.php')) ?>" class="btn btn-dark" style="margin-top:10px;">မီးစက်အားလုံး ပြန်ကြည့်ရန်</a>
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
