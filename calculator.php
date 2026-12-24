<?php
require_once __DIR__ . '/includes/db.php';

$ac1   = max(0, (int)($_GET['ac_1'] ?? 0));
$ac15  = max(0, (int)($_GET['ac_15'] ?? 0));
$ac2   = max(0, (int)($_GET['ac_2'] ?? 0));
$ac25  = max(0, (int)($_GET['ac_25'] ?? 0));
$ac3   = max(0, (int)($_GET['ac_3'] ?? 0));

$mt1   = max(0, (int)($_GET['mt_1'] ?? 0));
$mt15  = max(0, (int)($_GET['mt_15'] ?? 0));
$mt2   = max(0, (int)($_GET['mt_2'] ?? 0));
$mt25  = max(0, (int)($_GET['mt_25'] ?? 0));
$mt3   = max(0, (int)($_GET['mt_3'] ?? 0));

$extraKw = max(0.0, (float)($_GET['extra_kw'] ?? 0.5));
$submitted = isset($_GET['calc']);

// Running kW & Startup-adjusted kVA calculation
$runningKw = ($ac1 * 0.9) + ($ac15 * 1.35) + ($ac2 * 1.8) + ($ac25 * 2.25) + ($ac3 * 2.7)
           + ($mt1 * 0.85) + ($mt15 * 1.25) + ($mt2 * 1.7) + ($mt25 * 2.1) + ($mt3 * 2.55)
           + $extraKw;

$startupKva = ($ac1 * 1.6) + ($ac15 * 2.3) + ($ac2 * 3.2) + ($ac25 * 4.0) + ($ac3 * 4.8)
            + ($mt1 * 2.0) + ($mt15 * 3.0) + ($mt2 * 4.0) + ($mt25 * 5.0) + ($mt3 * 6.0)
            + ($extraKw * 1.25);

$recommendedKva = $startupKva > 0 ? round($startupKva * 1.15, 1) : 0.0;

$matches = [];
if ($submitted && $recommendedKva > 0) {
    $all = db()->query("SELECT * FROM generators ORDER BY CASE WHEN status = 'In Stock' THEN 0 ELSE 1 END, id DESC")->fetchAll();
    foreach ($all as $g) {
        $kva = parse_kva($g['rated_kva'] ?? '');
        if ($kva >= $recommendedKva * 0.95) {
            $g['_kva'] = $kva;
            $matches[] = $g;
        }
    }
    usort($matches, function ($a, $b) {
        $aStock = ($a['status'] ?? '') === 'In Stock' ? 0 : 1;
        $bStock = ($b['status'] ?? '') === 'In Stock' ? 0 : 1;
        if ($aStock !== $bStock) return $aStock <=> $bStock;
        return $a['_kva'] <=> $b['_kva'];
    });
    $matches = array_slice($matches, 0, 8);
}

$pageTitle = 'မီးစက် kVA တွက်ချက်ရန် — ' . SITE_NAME;
$activePage = 'calculator';
include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1>⚡ မီးစက် ဝန်အား (kVA) တွက်ချက်စက်</h1>
    <p>အသုံးပြုမည့် Aircon နှင့် Motor အရေအတွက်ကို ထည့်သွင်းပြီး သင့်တော်သော မီးစက် kVA ကို တွက်ချက်ရှာဖွေပါ</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="calc-grid">
      <form method="get" class="panel">
        <input type="hidden" name="calc" value="1">
        <h2>အသုံးပြုမည့် ဝန်အားများ ရွေးချယ်ပါ</h2>

        <h3 class="calc-subhead">❄️ Aircon (အဲကွန်း) အရေအတွက်</h3>
        <div class="calc-inputs">
          <div class="field"><label>1 HP</label><input type="number" min="0" max="50" name="ac_1" value="<?= $ac1 ?>"></div>
          <div class="field"><label>1.5 HP</label><input type="number" min="0" max="50" name="ac_15" value="<?= $ac15 ?>"></div>
          <div class="field"><label>2 HP</label><input type="number" min="0" max="50" name="ac_2" value="<?= $ac2 ?>"></div>
          <div class="field"><label>2.5 HP</label><input type="number" min="0" max="50" name="ac_25" value="<?= $ac25 ?>"></div>
          <div class="field"><label>3 HP</label><input type="number" min="0" max="50" name="ac_3" value="<?= $ac3 ?>"></div>
        </div>

        <h3 class="calc-subhead" style="margin-top:18px;">⚙️ Motor (မော်တာ / ရေစုပ်စက်) အရေအတွက်</h3>
        <div class="calc-inputs">
          <div class="field"><label>1 HP</label><input type="number" min="0" max="50" name="mt_1" value="<?= $mt1 ?>"></div>
          <div class="field"><label>1.5 HP</label><input type="number" min="0" max="50" name="mt_15" value="<?= $mt15 ?>"></div>
          <div class="field"><label>2 HP</label><input type="number" min="0" max="50" name="mt_2" value="<?= $mt2 ?>"></div>
          <div class="field"><label>2.5 HP</label><input type="number" min="0" max="50" name="mt_25" value="<?= $mt25 ?>"></div>
          <div class="field"><label>3 HP</label><input type="number" min="0" max="50" name="mt_3" value="<?= $mt3 ?>"></div>
        </div>

        <div class="field" style="margin-top:16px;max-width:260px;">
          <label>💡 မီးချောင်း / ပန်ကာ / အခြား (kW)</label>
          <input type="number" step="0.5" min="0" max="50" name="extra_kw" value="<?= h((string)$extraKw) ?>">
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap;">
          <button type="submit" class="btn btn-primary">kVA တွက်ချက်မည်</button>
          <a href="<?= h(url('calculator.php')) ?>" class="btn btn-outline">Reset</a>
        </div>
      </form>

      <aside class="panel calc-result-card">
        <h2>တွက်ချက်မှု ရလဒ်</h2>
        <?php if ($submitted && $recommendedKva > 0): ?>
          <div class="calc-kpi">
            <span>အကြံပြု မီးစက်အရွယ်အစား</span>
            <strong><?= number_format($recommendedKva, 1) ?> kVA+</strong>
            <small class="muted">ခန့်မှန်း Running Load: <?= number_format($runningKw, 1) ?> kW (Startup Surge ပါဝင်တွက်ချက်ပြီး)</small>
          </div>
          <p class="muted" style="font-size:0.88rem;margin:12px 0;">
            မော်တာနှင့် အဲကွန်းများ စတင်မောင်းနှင်ချိန် (Starting Current) အတွက် ဘေးကင်းသော ဝန်အားပမာဏဖြင့် တွက်ချက်ထားပါသည်။
          </p>
          <a href="<?= h(url('contact.php?type=ဝယ်ယူရန်')) ?>" class="btn btn-dark btn-block">ကျွမ်းကျင်သူနှင့် တိုင်ပင်မေးမြန်းရန်</a>
        <?php else: ?>
          <div class="empty-state" style="padding:24px 8px;">
            <div style="font-size:2.4rem;margin-bottom:8px;">🧮</div>
            <p class="muted">ဘယ်ဘက်တွင် Aircon နှင့် Motor အရေအတွက် ထည့်သွင်းပြီး <strong>"kVA တွက်ချက်မည်"</strong> ကို နှိပ်ပါ။</p>
          </div>
        <?php endif; ?>
      </aside>
    </div>

    <?php if ($submitted): ?>
      <div style="margin-top:28px;">
        <div class="section-head">
          <div>
            <h2>သင့်တော်သော မီးစက်များ (<?= count($matches) ?>)</h2>
            <p><?= number_format($recommendedKva, 1) ?> kVA နှင့်အထက် ဆွဲနိုင်သည့် မီးစက်များ</p>
          </div>
          <a href="<?= h(url('generators.php')) ?>" class="btn btn-outline">မီးစက်အားလုံး ကြည့်ရန် →</a>
        </div>
        <?php if (empty($matches)): ?>
          <div class="panel text-center">
            <p class="muted">ဤဝန်အားနှင့် ကိုက်ညီသော မီးစက်စာရင်း မတွေ့သေးပါ။ ဆိုင်သို့ တိုက်ရိုက်ဆက်သွယ် မေးမြန်းနိုင်ပါသည်။</p>
            <a href="<?= h(url('contact.php')) ?>" class="btn btn-primary">ဆက်သွယ်ရန်</a>
          </div>
        <?php else: ?>
          <div class="gen-grid">
            <?php foreach ($matches as $g): ?>
              <?php include __DIR__ . '/includes/gen_card.php'; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
