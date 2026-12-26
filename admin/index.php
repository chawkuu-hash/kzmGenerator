<?php
require_once __DIR__ . '/../includes/db.php';
require_admin();

$pdo = db();
$flash = '';

// Handle generator delete (with disk image cleanup)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delId = (int)$_POST['delete_id'];
    delete_generator_with_files($pdo, $delId);
    $flash = 'မီးစက်စာရင်းနှင့် သက်ဆိုင်ရာ ပုံဖိုင်များကို ဖျက်ပြီးပါပြီ။';
}

// Handle quick generator status change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quick_status_id'], $_POST['quick_status_val'])) {
    $gid = (int)$_POST['quick_status_id'];
    $newSt = trim($_POST['quick_status_val']);
    if (in_array($newSt, ['In Stock', 'Rented', 'Sold', 'Consignment'], true)) {
        $pdo->prepare("UPDATE generators SET status = ? WHERE id = ?")->execute([$newSt, $gid]);
        $flash = 'မီးစက် Status ကို ' . $newSt . ' သို့ ပြောင်းလဲပြီးပါပြီ။';
    }
}

// Handle quick generator listing_type change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quick_listing_id'], $_POST['quick_listing_val'])) {
    $gid = (int)$_POST['quick_listing_id'];
    $newLt = trim($_POST['quick_listing_val']);
    if (in_array($newLt, ['ရောင်း / ငှား', 'ရောင်းရန်', 'ငှားရန်', 'ရောင်းချလိုသော'], true)) {
        $pdo->prepare("UPDATE generators SET listing_type = ? WHERE id = ?")->execute([$newLt, $gid]);
        $flash = 'မီးစက် အမျိုးအစားကို ' . $newLt . ' သို့ ပြောင်းလဲပြီးပါပြီ။';
    }
}

// Handle inquiry status update or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inq_status_id'], $_POST['inq_status_val'])) {
    $inqId = (int)$_POST['inq_status_id'];
    $valSt = trim($_POST['inq_status_val']);
    if (in_array($valSt, ['New', 'In Progress', 'Done'], true)) {
        $pdo->prepare("UPDATE inquiries SET status = ? WHERE id = ?")->execute([$valSt, $inqId]);
        $flash = 'မေးမြန်းချက် Status ကို ' . $valSt . ' မှတ်သားပြီးပါပြီ။';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inq_delete_id'])) {
    $pdo->prepare("DELETE FROM inquiries WHERE id = ?")->execute([(int)$_POST['inq_delete_id']]);
    $flash = 'မေးမြန်းချက်ကို ဖျက်ပြီးပါပြီ။';
}

// Handle user status toggle or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_user_id'])) {
    $uid = (int)$_POST['toggle_user_id'];
    $curSt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
    $curSt->execute([$uid]);
    $st = $curSt->fetchColumn();
    if ($st !== false) {
        $nextSt = $st === 'active' ? 'suspended' : 'active';
        $pdo->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$nextSt, $uid]);
        $flash = 'အသုံးပြုသူ Status ကို ' . $nextSt . ' သို့ ပြောင်းလဲပြီးပါပြီ။';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([(int)$_POST['delete_user_id']]);
    $flash = 'အသုံးပြုသူ အကောင့်ကို ဖျက်ပြီးပါပြီ။';
}

$tab = $_GET['tab'] ?? 'generators';
$stats = get_site_stats();

// Generators query with search, status & listing_type filter
$q = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$listingFilter = trim($_GET['listing_type'] ?? '');
$genWhere = [];
$genParams = [];
if ($q !== '') {
    $genWhere[] = "(kzm_no LIKE ? OR gen_brand LIKE ? OR eng_model LIKE ? OR rated_kva LIKE ?)";
    $like = '%' . $q . '%';
    array_push($genParams, $like, $like, $like, $like);
}
if ($statusFilter !== '' && in_array($statusFilter, ['In Stock', 'Rented', 'Sold', 'Consignment'], true)) {
    $genWhere[] = "status = ?";
    $genParams[] = $statusFilter;
}
if ($listingFilter !== '' && in_array($listingFilter, ['ရောင်း / ငှား', 'ရောင်းရန်', 'ငှားရန်', 'ရောင်းချလိုသော'], true)) {
    $genWhere[] = "listing_type = ?";
    $genParams[] = $listingFilter;
}
$genSql = "SELECT * FROM generators" . ($genWhere ? " WHERE " . implode(" AND ", $genWhere) : "") . " ORDER BY id DESC";
$genStmt = $pdo->prepare($genSql);
$genStmt->execute($genParams);
$generators = $genStmt->fetchAll();

// Inquiries query with status & inquiry_type filter
$inqFilter = trim($_GET['inq_status'] ?? '');
$inqTypeFilter = trim($_GET['inq_type'] ?? '');
$inqWhere = [];
$inqParams = [];
if ($inqFilter !== '' && in_array($inqFilter, ['New', 'In Progress', 'Done'], true)) {
    $inqWhere[] = "status = ?";
    $inqParams[] = $inqFilter;
}
if ($inqTypeFilter !== '' && in_array($inqTypeFilter, ['ဝယ်ယူရန်', 'ငှားရမ်းရန်', 'ရောင်းချရန်', 'လဲလှယ်ရန်'], true)) {
    $inqWhere[] = "inquiry_type = ?";
    $inqParams[] = $inqTypeFilter;
}
$inqSql = "SELECT * FROM inquiries" . ($inqWhere ? " WHERE " . implode(" AND ", $inqWhere) : "") . " ORDER BY id DESC LIMIT 150";
$inqStmt = $pdo->prepare($inqSql);
$inqStmt->execute($inqParams);
$inquiries = $inqStmt->fetchAll();

// Listing Type breakdown (Generators)
$listingCounts = ['ရောင်း / ငှား' => 0, 'ရောင်းရန်' => 0, 'ငှားရန်' => 0, 'ရောင်းချလိုသော' => 0];
foreach ($pdo->query("SELECT COALESCE(NULLIF(listing_type, ''), 'ရောင်း / ငှား') AS lt, COUNT(*) AS cnt FROM generators GROUP BY lt") as $row) {
    $listingCounts[$row['lt']] = (int)$row['cnt'];
}

// Inquiry Type breakdown (Buy / Rent / Sell / Trade-in)
$inqTypeCounts = ['ဝယ်ယူရန်' => 0, 'ငှားရမ်းရန်' => 0, 'ရောင်းချရန်' => 0, 'လဲလှယ်ရန်' => 0];
foreach ($pdo->query("SELECT inquiry_type, COUNT(*) AS cnt FROM inquiries GROUP BY inquiry_type") as $row) {
    $inqTypeCounts[$row['inquiry_type']] = (int)$row['cnt'];
}

// Users query
$uq = trim($_GET['uq'] ?? '');
$userSql = "
    SELECT u.*,
        (SELECT COUNT(*) FROM user_favorites f WHERE f.user_id = u.id) AS fav_count,
        (SELECT COUNT(*) FROM inquiries i WHERE i.user_id = u.id OR i.phone = u.phone) AS inq_count
    FROM users u
";
$userParams = [];
if ($uq !== '') {
    $userSql .= " WHERE u.full_name LIKE ? OR u.phone LIKE ? OR u.email LIKE ? OR u.location LIKE ?";
    $ulike = '%' . $uq . '%';
    $userParams = [$ulike, $ulike, $ulike, $ulike];
}
$userSql .= " ORDER BY u.id DESC LIMIT 200";
$uStmt = $pdo->prepare($userSql);
$uStmt->execute($userParams);
$usersList = $uStmt->fetchAll();

// Brand breakdown for Overview
$brandStats = $pdo->query("
    SELECT COALESCE(NULLIF(gen_brand, ''), 'Other') AS brand, COUNT(*) AS cnt
    FROM generators
    GROUP BY brand
    ORDER BY cnt DESC
    LIMIT 8
")->fetchAll();

$pageTitle = 'Admin Dashboard — ' . SITE_NAME;
$activePage = 'admin';
include __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container" style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;">
    <div>
      <h1>Admin Dashboard</h1>
      <p>မီးစက်စာရင်းများ၊ ဖောက်သည် မေးမြန်းချက်များနှင့် အသုံးပြုသူအကောင့်များ စီမံခန့်ခွဲမှု</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="<?= h(url('admin/edit.php?mode=sale')) ?>" class="btn btn-primary"><i class="bi bi-bag-check-fill"></i> + အရောင်း Form</a>
      <a href="<?= h(url('admin/edit.php?mode=rent')) ?>" class="btn btn-rent-submit"><i class="bi bi-calendar2-check-fill"></i> + အငှား Form</a>
      <a href="<?= h(url('admin/edit.php')) ?>" class="btn btn-outline-light">+ ရောင်း/ငှား</a>
      <a href="<?= h(url('admin/backup.php?type=excel_photos')) ?>" class="btn btn-outline-light">📊 Excel + Photo</a>
      <a href="<?= h(url('admin/backup.php?type=db')) ?>" class="btn btn-outline-light">💾 DB</a>
      <a href="<?= h(url('admin/logout.php')) ?>" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($flash): ?>
      <div class="alert alert-success"><?= h($flash) ?></div>
    <?php endif; ?>

    <div class="admin-kpi-grid">
      <div class="kpi-card kpi-accent">
        <span class="kpi-label">စုစုပေါင်း မီးစက်</span>
        <strong class="kpi-val"><?= $stats['total'] ?></strong>
        <span class="kpi-sub">ရောင်း/ငှား: <?= $listingCounts['ရောင်း / ငှား'] ?> • ရောင်းရန်: <?= $listingCounts['ရောင်းရန်'] ?> • ငှား: <?= $listingCounts['ငှားရန်'] ?> • ရောင်းချလို: <?= $listingCounts['ရောင်းချလိုသော'] ?></span>
      </div>
      <div class="kpi-card kpi-green">
        <span class="kpi-label">အဆင်သင့် (In Stock)</span>
        <strong class="kpi-val"><?= $stats['in_stock'] ?></strong>
        <span class="kpi-sub">ငှား: <?= $stats['rented'] ?> • ရောင်းပြီး: <?= $stats['sold'] ?></span>
      </div>
      <div class="kpi-card kpi-blue">
        <span class="kpi-label">ရောင်း/ဝယ်/ငှား တင်သွင်းမှု</span>
        <strong class="kpi-val"><?= array_sum($inqTypeCounts) ?></strong>
        <span class="kpi-sub">ဝယ်: <?= $inqTypeCounts['ဝယ်ယူရန်'] ?> • ငှား: <?= $inqTypeCounts['ငှားရမ်းရန်'] ?> • ရောင်းချလို: <?= $inqTypeCounts['ရောင်းချရန်'] ?> • အသစ်: <?= $stats['new_inq'] ?></span>
      </div>
      <div class="kpi-card">
        <span class="kpi-label">မှတ်ပုံတင် အသုံးပြုသူ</span>
        <strong class="kpi-val"><?= $stats['users_count'] ?></strong>
        <span class="kpi-sub">Registered Members</span>
      </div>
    </div>

    <div class="profile-tabs">
      <a href="<?= h(url('admin/index.php?tab=generators')) ?>" class="tab-pill <?= $tab === 'generators' ? 'active' : '' ?>">⚡ မီးစက်စာရင်း (<?= count($generators) ?>)</a>
      <a href="<?= h(url('admin/index.php?tab=inquiries')) ?>" class="tab-pill <?= $tab === 'inquiries' ? 'active' : '' ?>">📋 မေးမြန်းချက်များ (<?= count($inquiries) ?>)</a>
      <a href="<?= h(url('admin/index.php?tab=users')) ?>" class="tab-pill <?= $tab === 'users' ? 'active' : '' ?>">👥 အသုံးပြုသူများ (<?= $stats['users_count'] ?>)</a>
      <a href="<?= h(url('admin/index.php?tab=overview')) ?>" class="tab-pill <?= $tab === 'overview' ? 'active' : '' ?>">📊 Overview</a>
    </div>

    <?php if ($tab === 'overview'): ?>
      <div class="contact-grid" style="margin-bottom:20px;">
        <div class="panel">
          <h2>မီးစက်တင်သွင်းမှု (ရောင်း • ငှား • ရောင်းချလိုသော)</h2>
          <div class="admin-bars">
            <?php
              $maxLt = max(1, max($listingCounts));
              foreach ($listingCounts as $ltLabel => $ltCnt):
                $pct = round(($ltCnt / $maxLt) * 100);
            ?>
              <div class="bar-row">
                <strong><?= h($ltLabel) ?></strong>
                <div class="bar-track"><div class="bar-fill" style="width:<?= $pct ?>%;"></div></div>
                <span class="muted" style="text-align:right;"><?= $ltCnt ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="panel">
          <h2>ဖောက်သည် ရောင်း/ဝယ်/ငှား တင်သွင်းမှုများ</h2>
          <div class="admin-bars">
            <?php
              $maxIt = max(1, max($inqTypeCounts));
              foreach ($inqTypeCounts as $itLabel => $itCnt):
                $pct = round(($itCnt / $maxIt) * 100);
            ?>
              <div class="bar-row">
                <strong><?= h($itLabel) ?></strong>
                <div class="bar-track"><div class="bar-fill" style="width:<?= $pct ?>%;background:linear-gradient(90deg,var(--green),var(--blue));"></div></div>
                <span class="muted" style="text-align:right;"><?= $itCnt ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="contact-grid">
        <div class="panel">
          <h2>အမှတ်တံဆိပ်အလိုက် မီးစက်အရေအတွက်</h2>
          <div class="admin-bars">
            <?php
              $maxBrand = max(1, (int)($brandStats[0]['cnt'] ?? 1));
              foreach ($brandStats as $bs):
                $pct = round(((int)$bs['cnt'] / $maxBrand) * 100);
            ?>
              <div class="bar-row">
                <strong><?= h($bs['brand']) ?></strong>
                <div class="bar-track"><div class="bar-fill" style="width:<?= $pct ?>%;"></div></div>
                <span class="muted" style="text-align:right;"><?= (int)$bs['cnt'] ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="panel">
          <h2>နောက်ဆုံး ဝင်ရောက်ထားသော အသုံးပြုသူများ</h2>
          <?php if (empty($usersList)): ?>
            <p class="muted">မှတ်ပုံတင်ထားသော အသုံးပြုသူ မရှိသေးပါ။</p>
          <?php else: ?>
            <div style="display:grid;gap:10px;">
              <?php foreach (array_slice($usersList, 0, 5) as $u): ?>
                <div style="display:flex;align-items:center;gap:12px;padding:8px 0;border-bottom:1px solid var(--line);">
                  <span class="nav-avatar" style="width:34px;height:34px;background:<?= h($u['avatar_color'] ?: '#f59e0b') ?>;"><?= h(user_initials($u['full_name'])) ?></span>
                  <div style="flex:1;">
                    <strong><?= h($u['full_name']) ?></strong>
                    <div class="muted" style="font-size:0.8rem;"><?= h($u['phone']) ?> • <?= h(val($u['location'], '-')) ?></div>
                  </div>
                  <span class="badge <?= ($u['status'] ?? 'active') === 'active' ? 'badge-instock' : 'badge-sold' ?>"><?= h($u['status'] ?? 'active') ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

    <?php elseif ($tab === 'users'): ?>
      <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
          <h2 style="margin:0;border:none;padding:0;">မှတ်ပုံတင်ထားသော အသုံးပြုသူများ</h2>
          <form method="get" style="display:flex;gap:8px;">
            <input type="hidden" name="tab" value="users">
            <input type="text" name="uq" value="<?= h($uq) ?>" placeholder="အမည် / ဖုန်း ရှာရန်..." style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;">
            <button type="submit" class="btn btn-sm btn-dark">ရှာ</button>
          </form>
        </div>

        <?php if (empty($usersList)): ?>
          <p class="muted">အသုံးပြုသူ မတွေ့ပါ။</p>
        <?php else: ?>
          <div class="table-wrap">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>အမည်</th>
                  <th>ဖုန်း / Email</th>
                  <th>မြို့နယ်</th>
                  <th>Saved / Inquiries</th>
                  <th>စာရင်းသွင်းရက်</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($usersList as $u): ?>
                  <tr>
                    <td>
                      <div style="display:flex;align-items:center;gap:9px;">
                        <span class="nav-avatar" style="width:30px;height:30px;background:<?= h($u['avatar_color'] ?: '#f59e0b') ?>;"><?= h(user_initials($u['full_name'])) ?></span>
                        <strong><?= h($u['full_name']) ?></strong>
                      </div>
                    </td>
                    <td>
                      <strong><?= h($u['phone']) ?></strong>
                      <?php if (!empty($u['email'])): ?><br><span class="muted"><?= h($u['email']) ?></span><?php endif; ?>
                    </td>
                    <td><?= h(val($u['location'], '-')) ?></td>
                    <td>★ <?= (int)$u['fav_count'] ?> &nbsp;|&nbsp; 📋 <?= (int)$u['inq_count'] ?></td>
                    <td><?= h(substr($u['created_at'], 0, 10)) ?></td>
                    <td>
                      <span class="badge <?= ($u['status'] ?? 'active') === 'active' ? 'badge-instock' : 'badge-sold' ?>">
                        <?= h($u['status'] ?? 'active') ?>
                      </span>
                    </td>
                    <td style="white-space:nowrap;">
                      <form method="post" style="display:inline;">
                        <input type="hidden" name="toggle_user_id" value="<?= (int)$u['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline">
                          <?= ($u['status'] ?? 'active') === 'active' ? 'Suspend' : 'Activate' ?>
                        </button>
                      </form>
                      <form method="post" style="display:inline;" onsubmit="return confirm('ဤအသုံးပြုသူကို ဖျက်မှာ သေချာပါသလား?');">
                        <input type="hidden" name="delete_user_id" value="<?= (int)$u['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger">ဖျက်</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

    <?php elseif ($tab === 'inquiries'): ?>
      <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
          <h2 style="margin:0;border:none;padding:0;">ရောင်း / ဝယ် / ငှား တင်သွင်းချက်များ (<?= count($inquiries) ?>)</h2>
          <form method="get" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="hidden" name="tab" value="inquiries">
            <select name="inq_type" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;">
              <option value="">All Types (ရောင်း/ဝယ်/ငှား)</option>
              <?php foreach (['ဝယ်ယူရန်', 'ငှားရမ်းရန်', 'ရောင်းချရန်', 'လဲလှယ်ရန်'] as $it): ?>
                <option value="<?= h($it) ?>" <?= $inqTypeFilter === $it ? 'selected' : '' ?>><?= h($it) ?> (<?= $inqTypeCounts[$it] ?? 0 ?>)</option>
              <?php endforeach; ?>
            </select>
            <select name="inq_status" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;">
              <option value="">All Status</option>
              <?php foreach (['New', 'In Progress', 'Done'] as $ist): ?>
                <option value="<?= h($ist) ?>" <?= $inqFilter === $ist ? 'selected' : '' ?>><?= h($ist) ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>
        <div class="profile-tabs" style="margin-bottom:14px;">
          <a href="<?= h(url('admin/index.php?tab=inquiries')) ?>" class="tab-pill <?= $inqTypeFilter === '' ? 'active' : '' ?>">အားလုံး (<?= array_sum($inqTypeCounts) ?>)</a>
          <a href="<?= h(url('admin/index.php?tab=inquiries&inq_type=' . urlencode('ဝယ်ယူရန်'))) ?>" class="tab-pill <?= $inqTypeFilter === 'ဝယ်ယူရန်' ? 'active' : '' ?>">💰 ဝယ်ယူရန် (<?= $inqTypeCounts['ဝယ်ယူရန်'] ?>)</a>
          <a href="<?= h(url('admin/index.php?tab=inquiries&inq_type=' . urlencode('ငှားရမ်းရန်'))) ?>" class="tab-pill <?= $inqTypeFilter === 'ငှားရမ်းရန်' ? 'active' : '' ?>">📅 ငှားရမ်းရန် (<?= $inqTypeCounts['ငှားရမ်းရန်'] ?>)</a>
          <a href="<?= h(url('admin/index.php?tab=inquiries&inq_type=' . urlencode('ရောင်းချရန်'))) ?>" class="tab-pill <?= $inqTypeFilter === 'ရောင်းချရန်' ? 'active' : '' ?>">🔄 ရောင်းချရန် (<?= $inqTypeCounts['ရောင်းချရန်'] ?>)</a>
          <a href="<?= h(url('admin/index.php?tab=inquiries&inq_type=' . urlencode('လဲလှယ်ရန်'))) ?>" class="tab-pill <?= $inqTypeFilter === 'လဲလှယ်ရန်' ? 'active' : '' ?>">🔁 လဲလှယ်ရန် (<?= $inqTypeCounts['လဲလှယ်ရန်'] ?>)</a>
        </div>
        <?php if (empty($inquiries)): ?>
          <p class="muted">လောလောဆယ် မေးမြန်းချက် မရှိသေးပါ။</p>
        <?php else: ?>
          <div class="table-wrap">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>ရက်စွဲ</th>
                  <th>အမျိုးအစား</th>
                  <th>အမည် / ဖုန်း</th>
                  <th>KZM No</th>
                  <th>လိပ်စာ</th>
                  <th>မက်ဆေ့ချ်</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($inquiries as $inq): ?>
                  <tr>
                    <td><?= h($inq['created_at']) ?></td>
                    <td>
                      <span class="badge <?= $inq['inquiry_type'] === 'ငှားရမ်းရန်' ? 'badge-rented' : ($inq['inquiry_type'] === 'ရောင်းချရန်' ? 'badge-instock' : 'badge-consign') ?>">
                        <?= h($inq['inquiry_type']) ?>
                      </span>
                    </td>
                    <td><strong><?= h($inq['customer_name']) ?></strong><br><span class="muted"><?= h($inq['phone']) ?></span></td>
                    <td>
                      <?= h(val($inq['kzm_no'], '-')) ?>
                      <?php if (!empty($inq['needed_kva'])): ?>
                        <div class="muted" style="font-size:0.78rem;"><?= h($inq['needed_kva']) ?></div>
                      <?php endif; ?>
                    </td>
                    <td><?= h(val($inq['location'], '-')) ?></td>
                    <td>
                      <?php if (!empty($inq['rental_duration']) || !empty($inq['rental_start_date']) || !empty($inq['budget_or_price'])): ?>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:4px;">
                          <?php if (!empty($inq['rental_duration'])): ?>
                            <span class="badge badge-rented">⏱ <?= h($inq['rental_duration']) ?></span>
                          <?php endif; ?>
                          <?php if (!empty($inq['rental_start_date'])): ?>
                            <span class="badge" style="background:#e2e8f0;color:#1e293b;">📅 စတင်ရက်: <?= h($inq['rental_start_date']) ?></span>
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
                    <td style="white-space:nowrap;">
                      <?php if ($st !== 'Done'): ?>
                        <form method="post" style="display:inline;">
                          <input type="hidden" name="inq_status_id" value="<?= (int)$inq['id'] ?>">
                          <input type="hidden" name="inq_status_val" value="<?= $st === 'New' ? 'In Progress' : 'Done' ?>">
                          <button type="submit" class="btn btn-sm btn-dark"><?= $st === 'New' ? 'In Progress' : 'Done' ?></button>
                        </form>
                      <?php endif; ?>
                      <form method="post" style="display:inline;" onsubmit="return confirm('ဖျက်မှာ သေချာပါသလား?');">
                        <input type="hidden" name="inq_delete_id" value="<?= (int)$inq['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger">ဖျက်</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

    <?php else: ?>
      <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
          <h2 style="margin:0;border:none;padding:0;">မီးစက်များ စီမံခန့်ခွဲရန်</h2>
          <form method="get" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="hidden" name="tab" value="generators">
            <select name="listing_type" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;">
              <option value="">All Listing Types</option>
              <?php foreach (['ရောင်း / ငှား', 'ရောင်းရန်', 'ငှားရန်', 'ရောင်းချလိုသော'] as $lt): ?>
                <option value="<?= h($lt) ?>" <?= $listingFilter === $lt ? 'selected' : '' ?>><?= h($lt) ?> (<?= $listingCounts[$lt] ?? 0 ?>)</option>
              <?php endforeach; ?>
            </select>
            <select name="status" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;">
              <option value="">All Status</option>
              <?php foreach (['In Stock', 'Rented', 'Sold', 'Consignment'] as $gst): ?>
                <option value="<?= h($gst) ?>" <?= $statusFilter === $gst ? 'selected' : '' ?>><?= h($gst) ?></option>
              <?php endforeach; ?>
            </select>
            <input type="text" name="q" value="<?= h($q) ?>" placeholder="KZM / Brand ရှာရန်..." style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;">
            <button type="submit" class="btn btn-sm btn-dark">ရှာ</button>
          </form>
        </div>

        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>ပုံ</th>
                <th>KZM No</th>
                <th>Brand / Model</th>
                <th>KVA / Phase</th>
                <th>အမျိုးအစား (ရောင်း/ငှား)</th>
                <th>ဈေးနှုန်း / ငှားခ</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($generators as $g): ?>
                <?php $img = gen_img_url($g); ?>
                <tr>
                  <td>
                    <?php if ($img): ?>
                      <img src="<?= h($img) ?>" alt="" class="thumb-sm">
                    <?php else: ?>
                      <div class="thumb-sm" style="display:grid;place-items:center;background:#e2e8f0;color:#64748b;font-size:0.75rem;">—</div>
                    <?php endif; ?>
                  </td>
                  <td><strong><?= h(val($g['kzm_no'], '-')) ?></strong></td>
                  <td><?= h(val($g['gen_brand'], '-')) ?><br><span class="muted"><?= h(val($g['gen_model'], '-')) ?></span></td>
                  <td><?= h(val($g['rated_kva'], '-')) ?><br><span class="muted"><?= h(val($g['phase_type'], '-')) ?></span></td>
                  <td>
                    <form method="post" style="margin:0;">
                      <input type="hidden" name="quick_listing_id" value="<?= (int)$g['id'] ?>">
                      <select name="quick_listing_val" onchange="this.form.submit()" style="padding:4px 8px;border:1px solid #cbd5e1;border-radius:6px;font-size:0.8rem;font-family:inherit;">
                        <?php foreach (['ရောင်း / ငှား', 'ရောင်းရန်', 'ငှားရန်', 'ရောင်းချလိုသော'] as $lt): ?>
                          <option value="<?= h($lt) ?>" <?= ($g['listing_type'] ?? 'ရောင်း / ငှား') === $lt ? 'selected' : '' ?>><?= h($lt) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </form>
                  </td>
                  <td>
                    <strong><?= h(val($g['price'], '-')) ?></strong>
                    <?php if (!empty($g['rental_rate_day']) || !empty($g['rental_rate_month'])): ?>
                      <br><span class="muted" style="font-size:0.78rem;">ငှား: <?= h(val($g['rental_rate_day'], '-')) ?> / <?= h(val($g['rental_rate_month'], '-')) ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <form method="post" style="margin:0;">
                      <input type="hidden" name="quick_status_id" value="<?= (int)$g['id'] ?>">
                      <select name="quick_status_val" onchange="this.form.submit()" style="padding:4px 8px;border:1px solid #cbd5e1;border-radius:6px;font-size:0.8rem;font-family:inherit;">
                        <?php foreach (['In Stock', 'Rented', 'Sold', 'Consignment'] as $gst): ?>
                          <option value="<?= h($gst) ?>" <?= ($g['status'] ?? 'In Stock') === $gst ? 'selected' : '' ?>><?= h($gst) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </form>
                  </td>
                  <td style="white-space:nowrap;">
                    <a href="<?= h(url('detail.php?id=' . (int)$g['id'])) ?>" class="btn btn-sm btn-outline" target="_blank">ကြည့်</a>
                    <a href="<?= h(url('admin/edit.php?id=' . (int)$g['id'])) ?>" class="btn btn-sm btn-dark">ပြင်</a>
                    <form method="post" style="display:inline;" onsubmit="return confirm('ဤမီးစက်ကို ဖျက်မှာ သေချာပါသလား?');">
                      <input type="hidden" name="delete_id" value="<?= (int)$g['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">ဖျက်</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
