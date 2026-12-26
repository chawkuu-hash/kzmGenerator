<?php
require_once __DIR__ . '/includes/db.php';

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
$wantsJson = $isAjax || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

$user = current_user();
if (!$user) {
    if ($wantsJson) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'auth_required' => true, 'login_url' => url('login.php')]);
        exit;
    }
    header('Location: ' . url('login.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('generators.php'));
    exit;
}

$genId = (int)($_POST['generator_id'] ?? 0);
if ($genId <= 0) {
    if ($wantsJson) {
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'Invalid generator']);
        exit;
    }
    header('Location: ' . url('generators.php'));
    exit;
}

$pdo = db();
$gChk = $pdo->prepare("SELECT id FROM generators WHERE id = ?");
$gChk->execute([$genId]);
if (!$gChk->fetchColumn()) {
    if ($wantsJson) {
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'Generator not found']);
        exit;
    }
    header('Location: ' . url('generators.php'));
    exit;
}

$chk = $pdo->prepare("SELECT id FROM user_favorites WHERE user_id = ? AND generator_id = ?");
$chk->execute([(int)$user['id'], $genId]);
$existing = $chk->fetchColumn();

if ($existing) {
    $pdo->prepare("DELETE FROM user_favorites WHERE id = ?")->execute([(int)$existing]);
    $saved = false;
} else {
    $pdo->prepare("INSERT INTO user_favorites (user_id, generator_id) VALUES (?, ?)")->execute([(int)$user['id'], $genId]);
    $saved = true;
}

if ($wantsJson) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'saved' => $saved]);
    exit;
}

$back = $_SERVER['HTTP_REFERER'] ?? url('detail.php?id=' . $genId);
header('Location: ' . $back);
exit;
