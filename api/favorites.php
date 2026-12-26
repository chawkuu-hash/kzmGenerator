<?php
require_once __DIR__ . '/bootstrap.php';

$user = api_auth_user(true);
$uid = (int)$user['id'];
$pdo = db();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $stmt = $pdo->prepare("
        SELECT g.*
        FROM user_favorites f
        JOIN generators g ON g.id = f.generator_id
        WHERE f.user_id = ?
        ORDER BY f.id DESC
    ");
    $stmt->execute([$uid]);
    $rows = $stmt->fetchAll();
    $favMap = [];
    foreach ($rows as $r) {
        $favMap[(int)$r['id']] = true;
    }
    $items = array_map(fn($g) => api_format_generator($g, $favMap), $rows);

    api_json([
        'ok'    => true,
        'total' => count($items),
        'items' => $items,
    ]);
}

if ($method === 'POST') {
    $in = api_input();
    $genId = (int)($in['generator_id'] ?? 0);
    if ($genId <= 0) {
        api_error('Invalid generator_id.', 422);
    }

    $gChk = $pdo->prepare("SELECT id FROM generators WHERE id = ?");
    $gChk->execute([$genId]);
    if (!$gChk->fetchColumn()) {
        api_error('Generator not found.', 404);
    }

    $chk = $pdo->prepare("SELECT id FROM user_favorites WHERE user_id = ? AND generator_id = ?");
    $chk->execute([$uid, $genId]);
    $existing = $chk->fetchColumn();

    if ($existing) {
        $pdo->prepare("DELETE FROM user_favorites WHERE id = ?")->execute([(int)$existing]);
        $saved = false;
    } else {
        $pdo->prepare("INSERT INTO user_favorites (user_id, generator_id) VALUES (?, ?)")->execute([$uid, $genId]);
        $saved = true;
    }

    api_json([
        'ok'           => true,
        'generator_id' => $genId,
        'saved'        => $saved,
    ]);
}

api_error('Method not allowed.', 405);
