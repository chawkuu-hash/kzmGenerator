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

$q      = trim($_GET['q'] ?? '');
$brand  = trim($_GET['brand'] ?? '');
$range  = trim($_GET['range'] ?? '');
$status = trim($_GET['status'] ?? '');
$phase  = trim($_GET['phase'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = min(50, max(1, (int)($_GET['limit'] ?? 20)));

$where = [];
$params = [];

if ($q !== '') {
    $where[] = "(kzm_no LIKE ? OR gen_brand LIKE ? OR gen_model LIKE ? OR eng_brand LIKE ? OR eng_model LIKE ? OR rated_kva LIKE ? OR appliances LIKE ?)";
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like, $like, $like, $like);
}
if ($brand !== '') {
    $where[] = "gen_brand = ?";
    $params[] = $brand;
}
if ($status !== '') {
    $where[] = "status = ?";
    $params[] = $status;
}
if ($phase !== '') {
    $where[] = "phase_type LIKE ?";
    $params[] = '%' . $phase . '%';
}

$sql = "SELECT * FROM generators" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY id DESC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Apply kVA range filter in PHP (matches web generators.php behavior)
if ($range !== '') {
    $rows = array_values(array_filter($rows, function ($g) use ($range) {
        $kva = parse_kva($g['rated_kva'] ?? '');
        return match ($range) {
            'home'  => $kva > 0 && $kva <= 15,
            'biz'   => $kva > 15 && $kva <= 35,
            'ind'   => $kva > 35,
            default => true,
        };
    }));
}

$total = count($rows);
$offset = ($page - 1) * $limit;
$paged = array_slice($rows, $offset, $limit);
$items = array_map(fn($g) => api_format_generator($g, $favMap), $paged);

api_json([
    'ok'         => true,
    'total'      => $total,
    'page'       => $page,
    'limit'      => $limit,
    'total_pages'=> (int)ceil($total / $limit),
    'brands'     => get_brands(),
    'items'      => $items,
]);
