<?php
require_once __DIR__ . '/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$in = $method === 'POST' ? api_input() : $_GET;
$action = trim($_GET['action'] ?? $in['action'] ?? 'dashboard');
$pdo = db();

// Admin Login (no token required)
if ($action === 'login') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $username = trim($in['username'] ?? '');
    $password = $in['password'] ?? '';
    $device = trim($in['device_name'] ?? 'Android Admin');

    if ($username === ADMIN_USERNAME && password_verify($password, ADMIN_PASSWORD_HASH)) {
        $token = api_create_token(0, true, $device);
        api_json([
            'ok'    => true,
            'token' => $token,
            'admin' => ['username' => ADMIN_USERNAME],
        ]);
    }
    api_error('Invalid admin credentials.', 401);
}

// All other admin actions require Admin Bearer token
$adminToken = api_require_admin();

if ($action === 'logout') {
    $pdo->prepare("DELETE FROM api_tokens WHERE token = ?")->execute([$adminToken['token']]);
    api_json(['ok' => true]);
}

if ($action === 'dashboard') {
    $stats = get_site_stats();
    $brandStats = $pdo->query("
        SELECT COALESCE(NULLIF(gen_brand, ''), 'Other') AS brand, COUNT(*) AS count
        FROM generators
        GROUP BY brand
        ORDER BY count DESC
        LIMIT 8
    ")->fetchAll();

    $listingCounts = ['ရောင်း / ငှား' => 0, 'ရောင်းရန်' => 0, 'ငှားရန်' => 0, 'ရောင်းချလိုသော' => 0];
    foreach ($pdo->query("SELECT COALESCE(NULLIF(listing_type, ''), 'ရောင်း / ငှား') AS lt, COUNT(*) AS cnt FROM generators GROUP BY lt") as $row) {
        $listingCounts[$row['lt']] = (int)$row['cnt'];
    }

    $inqTypeCounts = ['ဝယ်ယူရန်' => 0, 'ငှားရမ်းရန်' => 0, 'ရောင်းချရန်' => 0, 'လဲလှယ်ရန်' => 0];
    foreach ($pdo->query("SELECT inquiry_type, COUNT(*) AS cnt FROM inquiries GROUP BY inquiry_type") as $row) {
        $inqTypeCounts[$row['inquiry_type']] = (int)$row['cnt'];
    }

    api_json([
        'ok'                  => true,
        'stats'               => $stats,
        'listing_counts'      => $listingCounts,
        'inquiry_type_counts' => $inqTypeCounts,
        'brand_counts'        => $brandStats,
    ]);
}

if ($action === 'inquiries') {
    $status = trim($_GET['status'] ?? '');
    $inqType = trim($_GET['type'] ?? $_GET['inquiry_type'] ?? '');
    $where = [];
    $params = [];
    if ($status !== '' && in_array($status, ['New', 'In Progress', 'Done'], true)) {
        $where[] = "status = ?";
        $params[] = $status;
    }
    if ($inqType !== '' && in_array($inqType, ['ဝယ်ယူရန်', 'ငှားရမ်းရန်', 'ရောင်းချရန်', 'လဲလှယ်ရန်'], true)) {
        $where[] = "inquiry_type = ?";
        $params[] = $inqType;
    }
    $sql = "SELECT * FROM inquiries" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY id DESC LIMIT 150";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    api_json(['ok' => true, 'items' => $stmt->fetchAll()]);
}

if ($action === 'inquiry_status') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $id = (int)($in['id'] ?? 0);
    $st = trim($in['status'] ?? '');
    if ($id <= 0 || !in_array($st, ['New', 'In Progress', 'Done'], true)) {
        api_error('Invalid id or status.', 422);
    }
    $pdo->prepare("UPDATE inquiries SET status = ? WHERE id = ?")->execute([$st, $id]);
    api_json(['ok' => true, 'id' => $id, 'status' => $st]);
}

if ($action === 'inquiry_delete') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $id = (int)($in['id'] ?? 0);
    if ($id <= 0) api_error('Invalid id.', 422);
    $pdo->prepare("DELETE FROM inquiries WHERE id = ?")->execute([$id]);
    api_json(['ok' => true]);
}

if ($action === 'users') {
    $q = trim($_GET['q'] ?? '');
    $sql = "
        SELECT u.id, u.full_name, u.phone, u.email, u.location, u.status, u.avatar_color, u.created_at, u.last_login_at,
            (SELECT COUNT(*) FROM user_favorites f WHERE f.user_id = u.id) AS fav_count,
            (SELECT COUNT(*) FROM inquiries i WHERE i.user_id = u.id OR i.phone = u.phone) AS inq_count
        FROM users u
    ";
    $params = [];
    if ($q !== '') {
        $sql .= " WHERE u.full_name LIKE ? OR u.phone LIKE ? OR u.email LIKE ?";
        $like = '%' . $q . '%';
        $params = [$like, $like, $like];
    }
    $sql .= " ORDER BY u.id DESC LIMIT 200";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    api_json(['ok' => true, 'items' => $stmt->fetchAll()]);
}

if ($action === 'user_toggle') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $uid = (int)($in['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->execute([$uid]);
    $cur = $stmt->fetchColumn();
    if ($cur === false) api_error('User not found.', 404);
    $next = $cur === 'active' ? 'suspended' : 'active';
    $pdo->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$next, $uid]);
    api_json(['ok' => true, 'id' => $uid, 'status' => $next]);
}

if ($action === 'user_delete') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $uid = (int)($in['id'] ?? 0);
    if ($uid <= 0) api_error('Invalid user id.', 422);
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$uid]);
    api_json(['ok' => true]);
}

if ($action === 'generator_status') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $gid = (int)($in['id'] ?? 0);
    $st = trim($in['status'] ?? '');
    if ($gid <= 0 || !in_array($st, ['In Stock', 'Rented', 'Sold', 'Consignment'], true)) {
        api_error('Invalid id or status.', 422);
    }
    $pdo->prepare("UPDATE generators SET status = ? WHERE id = ?")->execute([$st, $gid]);
    api_json(['ok' => true, 'id' => $gid, 'status' => $st]);
}

if ($action === 'generator_listing_type') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $gid = (int)($in['id'] ?? 0);
    $lt = trim($in['listing_type'] ?? '');
    if ($gid <= 0 || !in_array($lt, ['ရောင်း / ငှား', 'ရောင်းရန်', 'ငှားရန်', 'ရောင်းချလိုသော'], true)) {
        api_error('Invalid id or listing_type.', 422);
    }
    $pdo->prepare("UPDATE generators SET listing_type = ? WHERE id = ?")->execute([$lt, $gid]);
    api_json(['ok' => true, 'id' => $gid, 'listing_type' => $lt]);
}

if ($action === 'gallery_delete') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $galId = (int)($in['id'] ?? 0);
    if ($galId <= 0) api_error('Invalid gallery id.', 422);
    $stmt = $pdo->prepare("SELECT image_path FROM generator_images WHERE id = ?");
    $stmt->execute([$galId]);
    $path = $stmt->fetchColumn();
    if ($path) {
        $pdo->prepare("DELETE FROM generator_images WHERE id = ?")->execute([$galId]);
        $full = __DIR__ . '/../' . $path;
        if (is_file($full)) @unlink($full);
    }
    api_json(['ok' => true]);
}

if ($action === 'generator_delete') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $gid = (int)($in['id'] ?? 0);
    if ($gid <= 0) api_error('Invalid id.', 422);
    delete_generator_with_files($pdo, $gid);
    api_json(['ok' => true]);
}

/**
 * Helper to save uploaded gallery photos (supports single or multi-file array).
 */
function api_save_gallery_uploads(PDO $pdo, int $genId): array
{
    $savedUrls = [];
    if (empty($_FILES['gallery_photos']['name'])) {
        return $savedUrls;
    }
    $uploadDir = __DIR__ . '/../assets/images/generators';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    $insGal = $pdo->prepare("INSERT INTO generator_images (generator_id, image_path) VALUES (?, ?)");

    $names = (array)$_FILES['gallery_photos']['name'];
    $tmps  = (array)$_FILES['gallery_photos']['tmp_name'];
    $errs  = (array)$_FILES['gallery_photos']['error'];
    $sizes = (array)$_FILES['gallery_photos']['size'];

    foreach ($names as $idx => $origName) {
        if (($errs[$idx] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
        if (($sizes[$idx] ?? 0) > 5 * 1024 * 1024) continue;
        $ext = strtolower(pathinfo((string)$origName, PATHINFO_EXTENSION));
        $tmp = $tmps[$idx] ?? '';
        $info = $tmp ? @getimagesize($tmp) : false;
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !$info || !in_array($info['mime'], $allowedMimes, true)) {
            continue;
        }
        $gname = 'gal_' . $genId . '_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
        if (move_uploaded_file($tmp, $uploadDir . '/' . $gname)) {
            $rel = 'assets/images/generators/' . $gname;
            $insGal->execute([$genId, $rel]);
            $savedUrls[] = ['id' => (int)$pdo->lastInsertId(), 'image_url' => api_abs_url($rel)];
        }
    }
    return $savedUrls;
}

if ($action === 'gallery_upload') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $gid = (int)($in['generator_id'] ?? $in['id'] ?? 0);
    if ($gid <= 0) api_error('Invalid generator_id.', 422);
    $chk = $pdo->prepare("SELECT id FROM generators WHERE id = ?");
    $chk->execute([$gid]);
    if (!$chk->fetch()) api_error('Generator not found.', 404);
    $uploaded = api_save_gallery_uploads($pdo, $gid);
    api_json(['ok' => true, 'generator_id' => $gid, 'uploaded' => $uploaded]);
}

if ($action === 'generator_save') {
    if ($method !== 'POST') api_error('POST required.', 405);
    $id = (int)($in['id'] ?? 0);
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
    $data = [];
    foreach ($fields as $f) {
        if (array_key_exists($f, $in)) {
            $data[$f] = trim((string)$in[$f]);
        }
    }
    if (empty($data['gen_brand']) && $id === 0) {
        api_error('gen_brand is required.', 422);
    }

    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $info = @getimagesize($_FILES['photo']['tmp_name']);
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (($_FILES['photo']['size'] ?? 0) > 5 * 1024 * 1024) {
            api_error('Photo size must not exceed 5MB.', 422);
        }
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !$info || !in_array($info['mime'], $allowedMimes, true)) {
            api_error('Only valid JPG, PNG, or WEBP images are allowed.', 422);
        }
        $uploadDir = __DIR__ . '/../assets/images/generators';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
        $fname = 'upload_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . '/' . $fname);
        $data['image_path'] = 'assets/images/generators/' . $fname;
        $data['has_photo'] = 1;
    }

    if ($id > 0) {
        if (empty($data) && empty($_FILES['gallery_photos']['name'])) {
            api_error('No fields to update.', 422);
        }
        if (!empty($data)) {
            $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
            $pdo->prepare("UPDATE generators SET {$sets} WHERE id = ?")->execute([...array_values($data), $id]);
        }
        $galleryUploaded = api_save_gallery_uploads($pdo, $id);
        api_json(['ok' => true, 'id' => $id, 'gallery_uploaded' => $galleryUploaded]);
    } else {
        $data['source_file'] = 'api_' . time() . '_' . mt_rand(100, 999) . '.xlsx';
        $data['status'] = $data['status'] ?? 'In Stock';
        $data['listing_type'] = $data['listing_type'] ?? 'ရောင်း / ငှား';
        $cols = implode(', ', array_keys($data));
        $phs = implode(', ', array_fill(0, count($data), '?'));
        $pdo->prepare("INSERT INTO generators ({$cols}) VALUES ({$phs})")->execute(array_values($data));
        $newId = (int)$pdo->lastInsertId();
        $galleryUploaded = api_save_gallery_uploads($pdo, $newId);
        api_json(['ok' => true, 'id' => $newId, 'gallery_uploaded' => $galleryUploaded], 201);
    }
}

api_error('Unknown admin action.', 400);
