<?php
require_once __DIR__ . '/bootstrap.php';

$in = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? api_input() : $_GET;

$ac1   = max(0, (int)($in['ac_1'] ?? 0));
$ac15  = max(0, (int)($in['ac_15'] ?? 0));
$ac2   = max(0, (int)($in['ac_2'] ?? 0));
$ac25  = max(0, (int)($in['ac_25'] ?? 0));
$ac3   = max(0, (int)($in['ac_3'] ?? 0));

$mt1   = max(0, (int)($in['mt_1'] ?? 0));
$mt15  = max(0, (int)($in['mt_15'] ?? 0));
$mt2   = max(0, (int)($in['mt_2'] ?? 0));
$mt25  = max(0, (int)($in['mt_25'] ?? 0));
$mt3   = max(0, (int)($in['mt_3'] ?? 0));

$extraKw = max(0.0, (float)($in['extra_kw'] ?? 0.5));

$runningKw = ($ac1 * 0.9) + ($ac15 * 1.35) + ($ac2 * 1.8) + ($ac25 * 2.25) + ($ac3 * 2.7)
           + ($mt1 * 0.85) + ($mt15 * 1.25) + ($mt2 * 1.7) + ($mt25 * 2.1) + ($mt3 * 2.55)
           + $extraKw;

$startupKva = ($ac1 * 1.6) + ($ac15 * 2.3) + ($ac2 * 3.2) + ($ac25 * 4.0) + ($ac3 * 4.8)
            + ($mt1 * 2.0) + ($mt15 * 3.0) + ($mt2 * 4.0) + ($mt25 * 5.0) + ($mt3 * 6.0)
            + ($extraKw * 1.25);

$recommendedKva = $startupKva > 0 ? round($startupKva * 1.15, 1) : 0.0;

$user = api_auth_user(false);
$favMap = [];
if ($user) {
    $fStmt = db()->prepare("SELECT generator_id FROM user_favorites WHERE user_id = ?");
    $fStmt->execute([(int)$user['id']]);
    foreach ($fStmt->fetchAll(PDO::FETCH_COLUMN) as $gid) {
        $favMap[(int)$gid] = true;
    }
}

$matches = [];
if ($recommendedKva > 0) {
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
    $matches = array_map(fn($g) => api_format_generator($g, $favMap), array_slice($matches, 0, 10));
}

api_json([
    'ok'              => true,
    'running_kw'      => round($runningKw, 2),
    'recommended_kva' => $recommendedKva,
    'matches_count'   => count($matches),
    'matches'         => $matches,
]);
