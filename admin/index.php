<?php
require_once __DIR__ . '/../includes/db.php';
require_admin();

$pdo = db();
$flash = '';

// Handle generator delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delId = (int)$_POST['delete_id'];
    $pdo->prepare("DELETE FROM generators WHERE id = ?")->execute([$delId]);
    $flash = 'မီးစက်စာရင်းကို ဖျက်ပြီးပါပြီ။';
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

// Generators query with search & status filter
$q = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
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
$genSql = "SELECT * FROM generators" . ($genWhere ? " WHERE " . implode(" AND ", $genWhere) : "") . " ORDER BY id DESC";
$genStmt = $pdo->prepare($genSql);
$genStmt->execute($genParams);
$generators = $genStmt->fetchAll();

// Inquiries query
$inqFilter = trim($_GET['inq_status'] ?? '');
if ($inqFilter !== '' && in_array($inqFilter, ['New', 'In Progress', 'Done'], true)) {
    $inqStmt = $pdo->prepare("SELECT * FROM inquiries WHERE status = ? ORDER BY id DESC LIMIT 150");
    $inqStmt->execute([$inqFilter]);
    $inquiries = $inqStmt->fetchAll();
} else {
    $inquiries = $pdo->query("SELECT * FROM inquiries ORDER BY id DESC LIMIT 150")->fetchAll();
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
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="<?= h(url('admin/edit.php')) ?>" class="btn btn-primary">+ မီးစက်အသစ် ထည့်ရန်</a>
      <a href="<?= h(url('admin/backup.php?type=excel_photos')) ?>" class="btn btn-outline-light">📊 Excel + Photo Backup</a>
      <a href="<?= h(url('admin/backup.php?type=db')) ?>" class="btn btn-outline-light">💾 DB Backup</a>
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
        <span class="kpi-sub">ဓာတ်ပုံပါရှိမှု <?= $stats['with_photo'] ?></span>
      </div>
      <div class="kpi-card kpi-green">
        <span class="kpi-label">အဆင်သင့် (In Stock)</span>
        <strong class="kpi-val"><?= $stats['in_stock'] ?></strong>
        <span class="kpi-sub">ငှား: <?= $stats['rented'] ?> • ရောင်းပြီး: <?= $stats['sold'] ?></span>
      </div>
      <div class="kpi-card kpi-blue">
        <span class="kpi-label">မေးမြန်းချက် အသစ်</span>
        <strong class="kpi-val"><?= $stats['new_inq'] ?></strong>
        <span class="kpi-sub">စုစုပေါင်း <?= count($inquiries) ?> ခု</span>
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
          <h2 style="margin:0;border:none;padding:0;">ဖောက်သည် မေးမြန်းချက်များ</h2>
          <form method="get" style="display:flex;gap:8px;">
            <input type="hidden" name="tab" value="inquiries">
            <select name="inq_status" onchange="this.form.submit()" style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:8px;font-family:inherit;">
              <option value="">All Status</option>
              <?php foreach (['New', 'In Progress', 'Done'] as $ist): ?>
                <option value="<?= h($ist) ?>" <?= $inqFilter === $ist ? 'selected' : '' ?>><?= h($ist) ?></option>
              <?php endforeach; ?>
            </select>
          </form>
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
                    <td><?= h($inq['inquiry_type']) ?></td>
                    <td><strong><?= h($inq['customer_name']) ?></strong><br><span class="muted"><?= h($inq['phone']) ?></span></td>
                    <td><?= h(val($inq['kzm_no'], '-')) ?></td>
                    <td><?= h(val($inq['location'], '-')) ?></td>
                    <td><?= h(val($inq['message'], '-')) ?></td>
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
                <th>Engine</th>
                <th>ဈေးနှုန်း</th>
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
                  <td><?= h(val($g['eng_brand'], '-')) ?> <?= h(val($g['eng_model'], '') !== '-' ? $g['eng_model'] : '') ?></td>
                  <td><?= h(val($g['price'], '-')) ?></td>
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
