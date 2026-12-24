<?php
require_once __DIR__ . '/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    api_error('POST method required.', 405);
}

$in = api_input();
$action = trim($_GET['action'] ?? $in['action'] ?? 'login');
$deviceName = trim($in['device_name'] ?? 'Android App');
$pdo = db();

if ($action === 'signup') {
    $fullName = trim($in['full_name'] ?? '');
    $phone = preg_replace('/\s+/', '', trim($in['phone'] ?? ''));
    $email = trim($in['email'] ?? '');
    $location = trim($in['location'] ?? '');
    $password = $in['password'] ?? '';

    if ($fullName === '' || mb_strlen($fullName, 'UTF-8') < 2) {
        api_error('အမည်အပြည့်အစုံ ထည့်သွင်းပါ။', 422);
    }
    if ($phone === '' || !preg_match('/^[0-9+\-]{7,18}$/', $phone)) {
        api_error('မှန်ကန်သော ဖုန်းနံပါတ် ထည့်သွင်းပါ။', 422);
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        api_error('Email လိပ်စာ ပုံစံ မမှန်ကန်ပါ။', 422);
    }
    if (strlen($password) < 6) {
        api_error('လျှို့ဝှက်နံပါတ်သည် အနည်းဆုံး ၆ လုံး ရှိရပါမည်။', 422);
    }

    $chk = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
    $chk->execute([$phone]);
    if ($chk->fetch()) {
        api_error('ဤဖုန်းနံပါတ်ဖြင့် အကောင့်ဖွင့်ပြီးသား ဖြစ်နေပါသည်။', 409);
    }
    if ($email !== '') {
        $chkE = $pdo->prepare("SELECT id FROM users WHERE lower(email) = lower(?)");
        $chkE->execute([$email]);
        if ($chkE->fetch()) {
            api_error('ဤ Email ဖြင့် အကောင့်ဖွင့်ပြီးသား ဖြစ်နေပါသည်။', 409);
        }
    }

    $palette = ['#f59e0b', '#059669', '#2563eb', '#7c3aed', '#db2777', '#0891b2'];
    $avatarColor = $palette[array_rand($palette)];
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $ins = $pdo->prepare("
        INSERT INTO users (full_name, phone, email, password_hash, location, avatar_color, last_login_at)
        VALUES (?, ?, ?, ?, ?, ?, datetime('now', 'localtime'))
    ");
    $ins->execute([$fullName, $phone, $email !== '' ? $email : null, $hash, $location !== '' ? $location : null, $avatarColor]);
    $userId = (int)$pdo->lastInsertId();

    $uStmt = $pdo->prepare("SELECT id, full_name, phone, email, location, bio, avatar_color, role, status, created_at, last_login_at FROM users WHERE id = ?");
    $uStmt->execute([$userId]);
    $user = $uStmt->fetch();

    $token = api_create_token($userId, false, $deviceName);

    api_json([
        'ok'    => true,
        'token' => $token,
        'user'  => $user,
    ], 201);
}

if ($action === 'login') {
    $identifier = trim($in['identifier'] ?? $in['phone'] ?? $in['email'] ?? '');
    $password = $in['password'] ?? '';

    if ($identifier === '' || $password === '') {
        api_error('ဖုန်းနံပါတ် (သို့) Email နှင့် လျှို့ဝှက်နံပါတ် ထည့်သွင်းပါ။', 422);
    }

    $cleanPhone = preg_replace('/\s+/', '', $identifier);
    $stmt = $pdo->prepare("SELECT * FROM users WHERE phone = ? OR lower(email) = lower(?) LIMIT 1");
    $stmt->execute([$cleanPhone, $identifier]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        api_error('အကောင့် သို့မဟုတ် လျှို့ဝှက်နံပါတ် မှားယွင်းနေပါသည်။', 401);
    }
    if (($user['status'] ?? 'active') !== 'active') {
        api_error('သင့်အကောင့်ကို ယာယီပိတ်ထားပါသည်။', 403);
    }

    $pdo->prepare("UPDATE users SET last_login_at = datetime('now', 'localtime') WHERE id = ?")->execute([(int)$user['id']]);
    unset($user['password_hash']);
    $token = api_create_token((int)$user['id'], false, $deviceName);

    api_json([
        'ok'    => true,
        'token' => $token,
        'user'  => $user,
    ]);
}

if ($action === 'logout') {
    $token = api_bearer_token();
    if ($token) {
        $pdo->prepare("DELETE FROM api_tokens WHERE token = ?")->execute([$token]);
    }
    api_json(['ok' => true, 'message' => 'Logged out successfully.']);
}

api_error('Unknown auth action.', 400);
