<?php
require_once __DIR__ . '/bootstrap.php';

$user = api_auth_user(false);
$favMap = [];
if ($user) {
    $fStmt = db()->prepare("SELECT generator_id FROM user_favorites WHERE user_id = ?");
    $fStmt->execute([(int)$user['id']]);
    foreach ($fStmt->fetchAll(PDO::FETCH_COLUMN) as $gid) {
        $favMap[(int)$gid] = true;
    }
}

$stats = get_site_stats();
$pdo = db();
$saleCount = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE listing_type IN ('ရောင်းရန်', 'ရောင်း / ငှား') OR listing_type IS NULL OR listing_type = ''")->fetchColumn();
$rentCount = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE listing_type IN ('ငှားရန်', 'ရောင်း / ငှား') OR listing_type IS NULL OR listing_type = ''")->fetchColumn();
$sellCount = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE listing_type = 'ရောင်းချလိုသော' OR status = 'Consignment'")->fetchColumn();

$featuredRows = $pdo->query("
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

$featured = array_map(fn($g) => api_format_generator($g, $favMap), $featuredRows);

api_json([
    'ok' => true,
    'stats' => [
        'total_generators' => $stats['total'],
        'in_stock'         => $stats['in_stock'],
        'brands'           => $stats['brands'],
        'with_photo'       => $stats['with_photo'],
    ],
    'listing_categories' => [
        ['key' => 'sale',         'title' => 'ရောင်းရန်မီးစက်များ',      'count' => $saleCount],
        ['key' => 'rent',         'title' => 'ငှားရန်မီးစက်များ',       'count' => $rentCount],
        ['key' => 'want_to_sell', 'title' => 'ရောင်းချလိုသော မီးစက်များ', 'count' => $sellCount],
    ],
    'categories' => [
        ['key' => 'home', 'title' => 'အိမ်သုံး / ဆိုင်သုံး', 'range' => '3 - 16 kVA'],
        ['key' => 'biz',  'title' => 'လုပ်ငန်းသုံး / ရုံးသုံး', 'range' => '17 - 35 kVA'],
        ['key' => 'ind',  'title' => 'စက်ရုံသုံး / ဟိုတယ်သုံး', 'range' => '36 - 100+ kVA'],
    ],
    'featured' => $featured,
    'contact' => [
        'site_name'     => SITE_NAME,
        'tagline'       => SITE_TAGLINE,
        'logo_url'      => api_abs_url('assets/images/logo.png'),
        'logo_dark_url' => api_abs_url('assets/images/logo-dark.png'),
        'logo_mark_url' => api_abs_url('assets/images/logo-mark.png'),
        'app_icon_url'  => api_abs_url('assets/images/icon-512.png'),
        'phone'         => CONTACT_PHONE,
        'phone_2'       => CONTACT_PHONE_2,
        'viber'         => CONTACT_VIBER,
        'address'       => CONTACT_ADDRESS,
        'hours'         => CONTACT_HOURS,
    ],
]);
