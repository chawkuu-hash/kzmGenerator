<?php
require_once __DIR__ . '/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    api_error('Missing generator id.', 400);
}

$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM generators WHERE id = ?");
$stmt->execute([$id]);
$g = $stmt->fetch();

if (!$g) {
    api_error('Generator not found.', 404);
}

$user = api_auth_user(false);
$favMap = [];
if ($user) {
    $fStmt = $pdo->prepare("SELECT generator_id FROM user_favorites WHERE user_id = ?");
    $fStmt->execute([(int)$user['id']]);
    foreach ($fStmt->fetchAll(PDO::FETCH_COLUMN) as $gid) {
        $favMap[(int)$gid] = true;
    }
}

// Gallery URLs & structured items
$gallery = [];
$galleryItems = [];
$coverUrl = api_abs_url($g['image_path'] ?? null);
if ($coverUrl) {
    $gallery[] = $coverUrl;
}
$galStmt = $pdo->prepare("SELECT id, image_path FROM generator_images WHERE generator_id = ? ORDER BY id ASC");
$galStmt->execute([$id]);
foreach ($galStmt->fetchAll() as $gr) {
    $u = api_abs_url($gr['image_path'] ?? null);
    if ($u) {
        $galleryItems[] = ['id' => (int)$gr['id'], 'image_url' => $u];
        if (!in_array($u, $gallery, true)) {
            $gallery[] = $u;
        }
    }
}

// Appliances tags
$appTags = [];
$appRaw = trim($g['appliances'] ?? '');
if ($appRaw !== '' && $appRaw !== '-') {
    foreach (preg_split('/[,၊]+/u', $appRaw) as $p) {
        $t = trim($p);
        if ($t !== '') $appTags[] = $t;
    }
}

// Related generators
$relStmt = $pdo->prepare("SELECT * FROM generators WHERE id != ? AND gen_brand = ? ORDER BY id DESC LIMIT 4");
$relStmt->execute([$id, $g['gen_brand'] ?? '']);
$related = array_map(fn($r) => api_format_generator($r, $favMap), $relStmt->fetchAll());

$base = api_format_generator($g, $favMap);
$detail = array_merge($base, [
    'gen_serial_no'       => $g['gen_serial_no'] ?? null,
    'running_hours'       => $g['running_hours'] ?? null,
    'dimension'           => $g['dimension'] ?? null,
    'weight'              => $g['weight'] ?? null,
    'sound_level'         => $g['sound_level'] ?? null,
    'inspection_date'     => $g['inspection_date'] ?? null,
    'eng_country_make'    => $g['eng_country_make'] ?? null,
    'eng_serial_no'       => $g['eng_serial_no'] ?? null,
    'eng_cylinder'        => $g['eng_cylinder'] ?? null,
    'eng_governor_type'   => $g['eng_governor_type'] ?? null,
    'eng_horse_power'     => $g['eng_horse_power'] ?? null,
    'eng_rpm'             => $g['eng_rpm'] ?? null,
    'eng_aspiration'      => $g['eng_aspiration'] ?? null,
    'eng_cooling_system'  => $g['eng_cooling_system'] ?? null,
    'alt_brand'           => $g['alt_brand'] ?? null,
    'alt_country_make'    => $g['alt_country_make'] ?? null,
    'alt_model'           => $g['alt_model'] ?? null,
    'alt_serial_no'       => $g['alt_serial_no'] ?? null,
    'alt_type'            => $g['alt_type'] ?? null,
    'rated_current'       => $g['rated_current'] ?? null,
    'frequency'           => $g['frequency'] ?? null,
    'power_factor'        => $g['power_factor'] ?? null,
    'ctrl_brand'          => $g['ctrl_brand'] ?? null,
    'ctrl_country_make'   => $g['ctrl_country_make'] ?? null,
    'ctrl_model'          => $g['ctrl_model'] ?? null,
    'ctrl_supply_voltage' => $g['ctrl_supply_voltage'] ?? null,
    'load_capacities'     => [
        'aircon' => [
            '1hp'   => $g['aircon_1hp'] ?? null,
            '1_5hp' => $g['aircon_1_5hp'] ?? null,
            '2hp'   => $g['aircon_2hp'] ?? null,
            '2_5hp' => $g['aircon_2_5hp'] ?? null,
            '3hp'   => $g['aircon_3hp'] ?? null,
        ],
        'motor' => [
            '1hp'   => $g['motor_1hp'] ?? null,
            '1_5hp' => $g['motor_1_5hp'] ?? null,
            '2hp'   => $g['motor_2hp'] ?? null,
            '2_5hp' => $g['motor_2_5hp'] ?? null,
            '3hp'   => $g['motor_3hp'] ?? null,
        ],
    ],
    'appliances'          => $appTags,
    'notes'               => $g['notes'] ?? null,
    'gallery'             => $gallery,
    'gallery_items'       => $galleryItems,
]);

api_json([
    'ok'        => true,
    'generator' => $detail,
    'related'   => $related,
]);
