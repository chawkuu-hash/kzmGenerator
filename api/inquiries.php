<?php
require_once __DIR__ . '/bootstrap.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $user = api_auth_user(true);
    $stmt = $pdo->prepare("
        SELECT i.*, g.gen_brand, g.rated_kva
        FROM inquiries i
        LEFT JOIN generators g ON g.id = i.generator_id
        WHERE i.user_id = ? OR i.phone = ?
        ORDER BY i.id DESC
    ");
    $stmt->execute([(int)$user['id'], $user['phone']]);
    api_json([
        'ok'    => true,
        'items' => $stmt->fetchAll(),
    ]);
}

if ($method === 'POST') {
    $user = api_auth_user(false);
    $in = api_input();

    $name = trim($in['customer_name'] ?? ($user['full_name'] ?? ''));
    $phone = trim($in['phone'] ?? ($user['phone'] ?? ''));
    $type = trim($in['inquiry_type'] ?? 'ဝယ်ယူရန်');
    $location = trim($in['location'] ?? ($user['location'] ?? ''));
    $genId = isset($in['generator_id']) && (int)$in['generator_id'] > 0 ? (int)$in['generator_id'] : null;
    $kzmNo = trim($in['kzm_no'] ?? '');
    $message = trim($in['message'] ?? '');

    if ($name === '' || $phone === '') {
        api_error('အမည်နှင့် ဖုန်းနံပါတ် ထည့်သွင်းပါ။', 422);
    }

    if ($genId !== null && $kzmNo === '') {
        $kStmt = $pdo->prepare("SELECT kzm_no FROM generators WHERE id = ?");
        $kStmt->execute([$genId]);
        $foundKzm = $kStmt->fetchColumn();
        if ($foundKzm) $kzmNo = (string)$foundKzm;
    }

    $stmt = $pdo->prepare("
        INSERT INTO inquiries (generator_id, user_id, kzm_no, inquiry_type, customer_name, phone, location, message)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $genId,
        $user ? (int)$user['id'] : null,
        $kzmNo !== '' ? $kzmNo : null,
        $type,
        $name,
        $phone,
        $location !== '' ? $location : null,
        $message !== '' ? $message : null,
    ]);

    api_json([
        'ok'         => true,
        'inquiry_id' => (int)$pdo->lastInsertId(),
        'message'    => 'မေးမြန်းချက်ကို အောင်မြင်စွာ ပေးပို့ပြီးပါပြီ။',
    ], 201);
}

api_error('Method not allowed.', 405);
