<?php
require_once __DIR__ . '/bootstrap.php';

$user = api_auth_user(true);
$pdo = db();
$uid = (int)$user['id'];
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $favStmt = $pdo->prepare("SELECT COUNT(*) FROM user_favorites WHERE user_id = ?");
    $favStmt->execute([$uid]);
    $inqStmt = $pdo->prepare("SELECT COUNT(*) FROM inquiries WHERE user_id = ? OR phone = ?");
    $inqStmt->execute([$uid, $user['phone']]);

    api_json([
        'ok'   => true,
        'user' => $user,
        'stats' => [
            'favorites_count' => (int)$favStmt->fetchColumn(),
            'inquiries_count' => (int)$inqStmt->fetchColumn(),
        ],
    ]);
}

if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
    $in = api_input();
    $action = trim($_GET['action'] ?? $in['action'] ?? 'update');

    if ($action === 'change_password') {
        $cur = $in['current_password'] ?? '';
        $new = $in['new_password'] ?? '';
        $pwStmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
        $pwStmt->execute([$uid]);
        $hash = $pwStmt->fetchColumn();

        if (!$hash || !password_verify($cur, $hash)) {
            api_error('လက်ရှိ လျှို့ဝှက်နံပါတ် မှားယွင်းနေပါသည်။', 422);
        }
        if (strlen($new) < 6) {
            api_error('လျှို့ဝှက်နံပါတ် အသစ်သည် အနည်းဆုံး ၆ လုံး ရှိရပါမည်။', 422);
        }
        $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([password_hash($new, PASSWORD_DEFAULT), $uid]);
        api_json(['ok' => true, 'message' => 'Password updated successfully.']);
    }

    $fullName = trim($in['full_name'] ?? $user['full_name']);
    $phone = preg_replace('/\s+/', '', trim($in['phone'] ?? $user['phone']));
    $email = trim($in['email'] ?? ($user['email'] ?? ''));
    $location = trim($in['location'] ?? ($user['location'] ?? ''));
    $bio = trim($in['bio'] ?? ($user['bio'] ?? ''));
    $avatarColor = trim($in['avatar_color'] ?? $user['avatar_color']);
    $allowedColors = ['#f59e0b', '#059669', '#2563eb', '#7c3aed', '#db2777', '#0891b2'];
    if (!in_array($avatarColor, $allowedColors, true)) {
        $avatarColor = $user['avatar_color'] ?: '#f59e0b';
    }

    if ($fullName === '' || mb_strlen($fullName, 'UTF-8') < 2) {
        api_error('အမည်အပြည့်အစုံ ထည့်သွင်းပါ။', 422);
    }
    if ($phone === '' || !preg_match('/^[0-9+\-]{7,18}$/', $phone)) {
        api_error('မှန်ကန်သော ဖုန်းနံပါတ် ထည့်သွင်းပါ။', 422);
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        api_error('Email လိပ်စာ ပုံစံ မမှန်ကန်ပါ။', 422);
    }

    $chk = $pdo->prepare("SELECT id FROM users WHERE phone = ? AND id != ?");
    $chk->execute([$phone, $uid]);
    if ($chk->fetch()) {
        api_error('ဤဖုန်းနံပါတ်ကို အခြားအကောင့်တစ်ခုက အသုံးပြုနေပါသည်။', 409);
    }

    $pdo->prepare("
        UPDATE users SET full_name = ?, phone = ?, email = ?, location = ?, bio = ?, avatar_color = ?
        WHERE id = ?
    ")->execute([
        $fullName,
        $phone,
        $email !== '' ? $email : null,
        $location !== '' ? $location : null,
        $bio !== '' ? $bio : null,
        $avatarColor,
        $uid,
    ]);

    $uStmt = $pdo->prepare("SELECT id, full_name, phone, email, location, bio, avatar_color, role, status, created_at, last_login_at FROM users WHERE id = ?");
    $uStmt->execute([$uid]);
    api_json([
        'ok'   => true,
        'user' => $uStmt->fetch(),
    ]);
}

api_error('Method not allowed.', 405);
