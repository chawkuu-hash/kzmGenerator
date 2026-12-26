<?php
require_once __DIR__ . '/../includes/db.php';
require_admin();

$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$editing = $id > 0;

$modeParam = trim($_GET['mode'] ?? '');
$initialListingType = match ($modeParam) {
    'sale'    => 'ရောင်းရန်',
    'rent'    => 'ငှားရန်',
    'consign' => 'ရောင်းချလိုသော',
    default   => 'ရောင်း / ငှား',
};
$initialStatus = $modeParam === 'consign' ? 'Consignment' : 'In Stock';

$g = [
    'source_file' => 'manual_' . time() . '.xlsx',
    'kzm_no' => '', 'gen_brand' => '', 'gen_country_make' => '', 'gen_model' => '', 'gen_serial_no' => '',
    'eng_brand' => '', 'eng_country_make' => '', 'eng_model' => '', 'eng_serial_no' => '',
    'eng_cylinder' => '', 'eng_governor_type' => '', 'eng_horse_power' => '', 'eng_rpm' => '',
    'eng_aspiration' => '', 'eng_cooling_system' => '',
    'alt_brand' => '', 'alt_country_make' => '', 'alt_model' => '', 'alt_serial_no' => '',
    'alt_type' => '', 'phase_type' => '', 'rated_kva' => '', 'rated_kw' => '', 'rated_current' => '',
    'frequency' => '', 'power_factor' => '',
    'fuel_tank_capacity' => '', 'fuel_consumption' => '', 'running_hours' => '', 'price' => '',
    'dimension' => '', 'weight' => '', 'sound_level' => '',
    'ctrl_start_up_type' => '', 'ctrl_brand' => '', 'ctrl_country_make' => '', 'ctrl_model' => '', 'ctrl_supply_voltage' => '',
    'aircon_1hp' => '', 'aircon_1_5hp' => '', 'aircon_2hp' => '', 'aircon_2_5hp' => '', 'aircon_3hp' => '',
    'motor_1hp' => '', 'motor_1_5hp' => '', 'motor_2hp' => '', 'motor_2_5hp' => '', 'motor_3hp' => '',
    'appliances' => '', 'notes' => '',
    'status' => $initialStatus,
    'listing_type' => $initialListingType,
    'rental_rate_day' => '', 'rental_rate_month' => '', 'image_path' => '',
];

if ($editing) {
    $stmt = $pdo->prepare("SELECT * FROM generators WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        header('Location: ' . url('admin/index.php'));
        exit;
    }
    $g = array_merge($g, $found);
    if ($modeParam !== '') {
        $g['listing_type'] = $initialListingType;
    }
}

$fields = [
    'kzm_no', 'gen_brand', 'gen_country_make', 'gen_model', 'gen_serial_no',
    'eng_brand', 'eng_country_make', 'eng_model', 'eng_serial_no',
    'eng_cylinder', 'eng_governor_type', 'eng_horse_power', 'eng_rpm',
    'eng_aspiration', 'eng_cooling_system',
    'alt_brand', 'alt_country_make', 'alt_model', 'alt_serial_no',
    'alt_type', 'phase_type', 'rated_kva', 'rated_kw', 'rated_current',
    'frequency', 'power_factor',
    'fuel_tank_capacity', 'fuel_consumption', 'running_hours', 'price',
    'dimension', 'weight', 'sound_level',
    'ctrl_start_up_type', 'ctrl_brand', 'ctrl_country_make', 'ctrl_model', 'ctrl_supply_voltage',
    'aircon_1hp', 'aircon_1_5hp', 'aircon_2hp', 'aircon_2_5hp', 'aircon_3hp',
    'motor_1hp', 'motor_1_5hp', 'motor_2hp', 'motor_2_5hp', 'motor_3hp',
    'appliances', 'notes', 'status', 'listing_type', 'rental_rate_day', 'rental_rate_month',
];

$error = '';
$saved = false;

// Handle deleting a gallery image
if ($editing && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_gallery_id'])) {
    $galId = (int)$_POST['delete_gallery_id'];
    $imgRow = $pdo->prepare("SELECT image_path FROM generator_images WHERE id = ? AND generator_id = ?");
    $imgRow->execute([$galId, $id]);
    $galPath = $imgRow->fetchColumn();
    if ($galPath) {
        $pdo->prepare("DELETE FROM generator_images WHERE id = ?")->execute([$galId]);
        $full = __DIR__ . '/../' . $galPath;
        if (is_file($full)) @unlink($full);
    }
    header('Location: ' . url('admin/edit.php?id=' . $id . '&saved=1'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_gallery_id'])) {
    $data = [];
    foreach ($fields as $f) {
        $data[$f] = trim($_POST[$f] ?? '');
    }

    if ($data['listing_type'] === 'ရောင်းရန်' || $data['listing_type'] === 'ရောင်းချလိုသော') {
        $data['rental_rate_day'] = '';
        $data['rental_rate_month'] = '';
    } elseif ($data['listing_type'] === 'ငှားရန်') {
        $data['price'] = '';
    }

    if ($data['gen_brand'] === '') {
        $error = 'Generator Brand ထည့်ရန် လိုအပ်ပါသည်။';
    } else {
        // Optional photo upload (extension + MIME + 5MB size check)
        $newImgPath = $g['image_path'] ?? '';
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $imgInfo = @getimagesize($_FILES['photo']['tmp_name']);
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
            if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
                $error = 'ပုံဖိုင်အရွယ်အစား 5MB ထက် မကျော်ရပါ။';
            } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !$imgInfo || !in_array($imgInfo['mime'], $allowedMimes, true)) {
                $error = 'JPG, PNG, WEBP ပုံဖိုင်စစ်စစ်များသာ တင်ခွင့်ရှိပါသည်။';
            } else {
                $uploadDir = __DIR__ . '/../assets/images/generators';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
                $fname = 'upload_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
                move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . '/' . $fname);
                $newImgPath = 'assets/images/generators/' . $fname;
            }
        }

        if ($error === '') {
            $data['image_path'] = $newImgPath;
            $data['has_photo'] = $newImgPath !== '' ? 1 : 0;

            if ($editing) {
                $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
                $stmt = $pdo->prepare("UPDATE generators SET {$sets} WHERE id = ?");
                $stmt->execute([...array_values($data), $id]);
                $g = array_merge($g, $data);
                $targetGenId = $id;
                $saved = true;
            } else {
                $data['source_file'] = 'manual_' . time() . '_' . mt_rand(100, 999) . '.xlsx';
                $cols = implode(', ', array_keys($data));
                $phs = implode(', ', array_fill(0, count($data), '?'));
                $stmt = $pdo->prepare("INSERT INTO generators ({$cols}) VALUES ({$phs})");
                $stmt->execute(array_values($data));
                $targetGenId = (int)$pdo->lastInsertId();
            }

            // Handle multiple gallery photos upload
            if (!empty($_FILES['gallery_photos']['name'][0])) {
                $uploadDir = __DIR__ . '/../assets/images/generators';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
                $insGal = $pdo->prepare("INSERT INTO generator_images (generator_id, image_path) VALUES (?, ?)");
                foreach ($_FILES['gallery_photos']['name'] as $idx => $origName) {
                    if (($_FILES['gallery_photos']['error'][$idx] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
                    if (($_FILES['gallery_photos']['size'][$idx] ?? 0) > 5 * 1024 * 1024) continue;
                    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                    $tmp = $_FILES['gallery_photos']['tmp_name'][$idx];
                    $info = @getimagesize($tmp);
                    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !$info || !in_array($info['mime'], $allowedMimes, true)) continue;
                    $gname = 'gal_' . $targetGenId . '_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
                    if (move_uploaded_file($tmp, $uploadDir . '/' . $gname)) {
                        $insGal->execute([$targetGenId, 'assets/images/generators/' . $gname]);
                    }
                }
            }

            if (!$editing) {
                header('Location: ' . url('admin/edit.php?id=' . $targetGenId . '&saved=1'));
                exit;
            }
        }
    }
}

if (!empty($_GET['saved'])) {
    $saved = true;
}

$curListingType = $g['listing_type'] ?: 'ရောင်း / ငှား';
$pageTitle = ($editing ? 'မီးစက် ပြင်ဆင်ရန်' : 'မီးစက်အသစ် ထည့်ရန်') . ' — ' . SITE_NAME;
$activePage = 'admin';
$previewImg = gen_img_url($g);
$galleryImages = [];
if ($editing) {
    $galStmt = $pdo->prepare("SELECT * FROM generator_images WHERE generator_id = ? ORDER BY id ASC");
    $galStmt->execute([$id]);
    $galleryImages = $galStmt->fetchAll();
}
include __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
  <div class="container" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
    <div>
      <h1><?= $editing ? 'မီးစက် ပြင်ဆင်ရန်' : 'မီးစက်အသစ် ထည့်ရန် (အရောင်း / အငှား Form)' ?></h1>
      <p><?= $editing ? h(gen_title($g) . ($g['kzm_no'] ? ' (KZM - ' . $g['kzm_no'] . ')' : '')) : 'အရောင်း Form သို့မဟုတ် အငှား Form အမျိုးအစား ရွေးချယ်ပြီး သိမ်းဆည်းပါ' ?></p>
    </div>
    <a href="<?= h(url('admin/index.php')) ?>" class="btn btn-outline-light">← Dashboard သို့</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($saved): ?>
      <div class="alert alert-success">အချက်အလက်များကို အောင်မြင်စွာ သိမ်းဆည်းပြီးပါပြီ။</div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="panel" id="adminGeneratorForm">
      <!-- Dedicated Admin Sale Form vs Rent Form Mode Selector -->
      <div class="mb-4">
        <label class="form-label fw-bold text-dark mb-2">Form အမျိုးအစား ရွေးချယ်ရန် (အရောင်း သီးသန့် / အငှား သီးသန့်)</label>
        <div class="kzm-form-switcher" id="adminListingSwitcher">
          <button type="button" class="kzm-form-tab tab-sale <?= $curListingType === 'ရောင်းရန်' ? 'active' : '' ?>" data-listing-val="ရောင်းရန်">
            <i class="bi bi-bag-check-fill"></i><span>အရောင်းသီးသန့် Form</span>
          </button>
          <button type="button" class="kzm-form-tab tab-rent <?= $curListingType === 'ငှားရန်' ? 'active' : '' ?>" data-listing-val="ငှားရန်">
            <i class="bi bi-calendar2-check-fill"></i><span>အငှားသီးသန့် Form</span>
          </button>
          <button type="button" class="kzm-form-tab <?= $curListingType === 'ရောင်း / ငှား' ? 'active' : '' ?>" data-listing-val="ရောင်း / ငှား">
            <i class="bi bi-lightning-charge-fill"></i><span>ရောင်း / ငှား နှစ်မျိုးလုံး</span>
          </button>
          <button type="button" class="kzm-form-tab tab-sell <?= $curListingType === 'ရောင်းချလိုသော' ? 'active' : '' ?>" data-listing-val="ရောင်းချလိုသော">
            <i class="bi bi-arrow-repeat"></i><span>ရောင်းချလိုသော (Consignment)</span>
          </button>
        </div>
        <input type="hidden" name="listing_type" id="listingTypeInput" value="<?= h($curListingType) ?>">
      </div>

      <h2>အခြေခံ အချက်အလက် & ဈေးနှုန်း</h2>
      <div class="form-grid">
        <div class="field"><label>KZM No</label><input name="kzm_no" value="<?= h($g['kzm_no'] ?? '') ?>" placeholder="ဥပမာ: 638"></div>
        <div class="field">
          <label>Status</label>
          <select name="status" id="statusSelect">
            <?php foreach (['In Stock', 'Rented', 'Sold', 'Consignment'] as $st): ?>
              <option value="<?= h($st) ?>" <?= ($g['status'] ?? 'In Stock') === $st ? 'selected' : '' ?>><?= h($st) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>လက်ရှိ Form ကဏ္ဍ</label>
          <input type="text" id="listingTypeBadge" value="<?= h($curListingType) ?>" readonly style="background:#f8fafc;font-weight:700;color:var(--navy);">
        </div>

        <!-- Dedicated Sale Price Section -->
        <div class="span-3 admin-pricing-section section-sale" id="adminSaleSection" style="<?= $curListingType === 'ငှားရန်' ? 'display:none;' : '' ?>">
          <div class="fw-bold mb-2" style="color:#92400e;"><i class="bi bi-bag-check-fill me-1"></i>အရောင်း ဈေးနှုန်း သတ်မှတ်ချက် (Sale Pricing)</div>
          <div class="form-grid">
            <div class="field span-2">
              <label>ရောင်းဈေး (Sale Price)</label>
              <input name="price" value="<?= h($g['price'] ?? '') ?>" placeholder="ဥပမာ: 450 သိန်း (ညှိနှိုင်း)">
            </div>
            <div class="field">
              <label class="muted">ဈေးနှုန်း မှတ်သားချက်</label>
              <div class="small muted pt-2">ဗလာထားပါက "ဖုန်းဆက် မေးမြန်းရန်" ဟု ပြသပေးပါမည်။</div>
            </div>
          </div>
        </div>

        <!-- Dedicated Rental Pricing Section -->
        <div class="span-3 admin-pricing-section section-rent" id="adminRentSection" style="<?= in_array($curListingType, ['ရောင်းရန်', 'ရောင်းချလိုသော'], true) ? 'display:none;' : '' ?>">
          <div class="fw-bold mb-2" style="color:#1e40af;"><i class="bi bi-calendar2-check-fill me-1"></i>အငှား နှုန်းထား သတ်မှတ်ချက် (Rental Pricing)</div>
          <div class="form-grid">
            <div class="field">
              <label>နေ့စဉ် ငှားရမ်းခ (Rental Rate / Day)</label>
              <input name="rental_rate_day" value="<?= h($g['rental_rate_day'] ?? '') ?>" placeholder="ဥပမာ: 150,000 ကျပ် / ရက်">
            </div>
            <div class="field">
              <label>လစဉ် ငှားရမ်းခ (Rental Rate / Month)</label>
              <input name="rental_rate_month" value="<?= h($g['rental_rate_month'] ?? '') ?>" placeholder="ဥပမာ: 25 သိန်း / လ">
            </div>
            <div class="field">
              <label class="muted">အငှား ဖော်ပြမှု</label>
              <div class="small muted pt-2">Detail စာမျက်နှာတွင် နေ့စဉ်/လစဉ် သီးသန့် ပြသပေးပါမည်။</div>
            </div>
          </div>
        </div>

        <div class="field span-2">
          <label>မီးစက် ဓာတ်ပုံ တင်ရန် (Cover Photo - JPG / PNG / WEBP)</label>
          <input id="photoInput" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="field">
          <img id="photoPreview" src="<?= h($previewImg ?? '') ?>" alt="" style="width:140px;height:105px;object-fit:cover;border-radius:8px;border:1px solid #cbd5e1;<?= $previewImg ? '' : 'display:none;' ?>">
        </div>

        <div class="field span-3">
          <label>အပိုဓာတ်ပုံများ ထပ်တင်ရန် (Gallery Multi-Photo - ရွေးချယ်စရာပုံများစွာ တင်နိုင်ပါသည်)</label>
          <input type="file" name="gallery_photos[]" accept=".jpg,.jpeg,.png,.webp" multiple>
          <?php if (!empty($galleryImages)): ?>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px;">
              <?php foreach ($galleryImages as $gi): ?>
                <div style="position:relative;border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;">
                  <img src="<?= h(url($gi['image_path'])) ?>" alt="" style="width:96px;height:72px;object-fit:cover;">
                  <button type="submit" name="delete_gallery_id" value="<?= (int)$gi['id'] ?>" onclick="return confirm('ဤပုံကို ဖျက်မှာလား?');" style="position:absolute;top:4px;right:4px;background:rgba(220,38,38,0.9);color:#fff;border:none;border-radius:4px;width:22px;height:22px;cursor:pointer;font-size:12px;">✕</button>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <h2 style="margin-top:24px;">Generator & Fuel Specs</h2>
      <div class="form-grid">
        <div class="field"><label>Generator Brand *</label><input name="gen_brand" required value="<?= h($g['gen_brand'] ?? '') ?>"></div>
        <div class="field"><label>Country Make</label><input name="gen_country_make" value="<?= h($g['gen_country_make'] ?? '') ?>"></div>
        <div class="field"><label>Model</label><input name="gen_model" value="<?= h($g['gen_model'] ?? '') ?>"></div>
        <div class="field"><label>Serial No</label><input name="gen_serial_no" value="<?= h($g['gen_serial_no'] ?? '') ?>"></div>
        <div class="field"><label>Fuel Tank Capacity</label><input name="fuel_tank_capacity" value="<?= h($g['fuel_tank_capacity'] ?? '') ?>"></div>
        <div class="field"><label>Fuel Consumption</label><input name="fuel_consumption" value="<?= h($g['fuel_consumption'] ?? '') ?>"></div>
        <div class="field"><label>Dimension</label><input name="dimension" value="<?= h($g['dimension'] ?? '') ?>"></div>
        <div class="field"><label>Weight</label><input name="weight" value="<?= h($g['weight'] ?? '') ?>"></div>
        <div class="field"><label>Sound Level</label><input name="sound_level" value="<?= h($g['sound_level'] ?? '') ?>"></div>
        <div class="field"><label>Running Hours</label><input name="running_hours" value="<?= h($g['running_hours'] ?? '') ?>"></div>
      </div>

      <h2 style="margin-top:24px;">Engine & Alternator</h2>
      <div class="form-grid">
        <div class="field"><label>Engine Brand</label><input name="eng_brand" value="<?= h($g['eng_brand'] ?? '') ?>"></div>
        <div class="field"><label>Engine Country</label><input name="eng_country_make" value="<?= h($g['eng_country_make'] ?? '') ?>"></div>
        <div class="field"><label>Engine Model</label><input name="eng_model" value="<?= h($g['eng_model'] ?? '') ?>"></div>
        <div class="field"><label>Engine Serial No</label><input name="eng_serial_no" value="<?= h($g['eng_serial_no'] ?? '') ?>"></div>
        <div class="field"><label>Cylinder</label><input name="eng_cylinder" value="<?= h($g['eng_cylinder'] ?? '') ?>"></div>
        <div class="field"><label>Horse Power</label><input name="eng_horse_power" value="<?= h($g['eng_horse_power'] ?? '') ?>"></div>
        <div class="field"><label>Governor Type</label><input name="eng_governor_type" value="<?= h($g['eng_governor_type'] ?? '') ?>"></div>
        <div class="field"><label>RPM</label><input name="eng_rpm" value="<?= h($g['eng_rpm'] ?? '') ?>"></div>
        <div class="field"><label>Aspiration</label><input name="eng_aspiration" value="<?= h($g['eng_aspiration'] ?? '') ?>"></div>
        <div class="field"><label>Cooling System</label><input name="eng_cooling_system" value="<?= h($g['eng_cooling_system'] ?? '') ?>"></div>
        <div class="field"><label>Alternator Brand</label><input name="alt_brand" value="<?= h($g['alt_brand'] ?? '') ?>"></div>
        <div class="field"><label>Alternator Country</label><input name="alt_country_make" value="<?= h($g['alt_country_make'] ?? '') ?>"></div>
        <div class="field"><label>Alternator Model</label><input name="alt_model" value="<?= h($g['alt_model'] ?? '') ?>"></div>
        <div class="field"><label>Alternator Serial No</label><input name="alt_serial_no" value="<?= h($g['alt_serial_no'] ?? '') ?>"></div>
        <div class="field"><label>Alternator Type</label><input name="alt_type" value="<?= h($g['alt_type'] ?? '') ?>"></div>
        <div class="field"><label>Phase Type</label><input name="phase_type" value="<?= h($g['phase_type'] ?? '') ?>"></div>
        <div class="field"><label>Rated KVA</label><input name="rated_kva" value="<?= h($g['rated_kva'] ?? '') ?>"></div>
        <div class="field"><label>Rated KW</label><input name="rated_kw" value="<?= h($g['rated_kw'] ?? '') ?>"></div>
        <div class="field"><label>Rated Current</label><input name="rated_current" value="<?= h($g['rated_current'] ?? '') ?>"></div>
        <div class="field"><label>Frequency</label><input name="frequency" value="<?= h($g['frequency'] ?? '') ?>"></div>
        <div class="field"><label>Power Factor</label><input name="power_factor" value="<?= h($g['power_factor'] ?? '') ?>"></div>
      </div>

      <h2 style="margin-top:24px;">Control Panel & Load Capacities</h2>
      <div class="form-grid">
        <div class="field"><label>Start-Up Type</label><input name="ctrl_start_up_type" value="<?= h($g['ctrl_start_up_type'] ?? '') ?>"></div>
        <div class="field"><label>Controller Brand</label><input name="ctrl_brand" value="<?= h($g['ctrl_brand'] ?? '') ?>"></div>
        <div class="field"><label>Controller Country</label><input name="ctrl_country_make" value="<?= h($g['ctrl_country_make'] ?? '') ?>"></div>
        <div class="field"><label>Controller Model</label><input name="ctrl_model" value="<?= h($g['ctrl_model'] ?? '') ?>"></div>
        <div class="field"><label>Supply Voltage</label><input name="ctrl_supply_voltage" value="<?= h($g['ctrl_supply_voltage'] ?? '') ?>"></div>
        <div></div>
        <div class="field"><label>Aircon 1HP</label><input name="aircon_1hp" value="<?= h($g['aircon_1hp'] ?? '') ?>"></div>
        <div class="field"><label>Aircon 1.5HP</label><input name="aircon_1_5hp" value="<?= h($g['aircon_1_5hp'] ?? '') ?>"></div>
        <div class="field"><label>Aircon 2HP</label><input name="aircon_2hp" value="<?= h($g['aircon_2hp'] ?? '') ?>"></div>
        <div class="field"><label>Aircon 2.5HP</label><input name="aircon_2_5hp" value="<?= h($g['aircon_2_5hp'] ?? '') ?>"></div>
        <div class="field"><label>Aircon 3HP</label><input name="aircon_3hp" value="<?= h($g['aircon_3hp'] ?? '') ?>"></div>
        <div></div>
        <div class="field"><label>Motor 1HP</label><input name="motor_1hp" value="<?= h($g['motor_1hp'] ?? '') ?>"></div>
        <div class="field"><label>Motor 1.5HP</label><input name="motor_1_5hp" value="<?= h($g['motor_1_5hp'] ?? '') ?>"></div>
        <div class="field"><label>Motor 2HP</label><input name="motor_2hp" value="<?= h($g['motor_2hp'] ?? '') ?>"></div>
        <div class="field"><label>Motor 2.5HP</label><input name="motor_2_5hp" value="<?= h($g['motor_2_5hp'] ?? '') ?>"></div>
        <div class="field"><label>Motor 3HP</label><input name="motor_3hp" value="<?= h($g['motor_3hp'] ?? '') ?>"></div>
        <div class="field span-3"><label>အသုံးပြုနိုင်သည့် ပစ္စည်းအမျိုးအစားများ</label><textarea name="appliances" rows="2"><?= h($g['appliances'] ?? '') ?></textarea></div>
        <div class="field span-3"><label>အပိုမှတ်ချက် / စစ်ဆေးချက် သို့မဟုတ် အငှားစည်းကမ်းချက် (Notes)</label><textarea name="notes" rows="2" placeholder="ဥပမာ: အင်ဂျင်အသစ်နီးပါး၊ ရန်ကုန်မြို့တွင်း အခမဲ့ပို့ဆောင်ပေးသည်..."><?= h($g['notes'] ?? '') ?></textarea></div>
      </div>

      <div style="margin-top:22px;display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">သိမ်းဆည်းရန်</button>
        <a href="<?= h(url('admin/index.php')) ?>" class="btn btn-outline">ပယ်ဖျက်ရန်</a>
      </div>
    </form>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
