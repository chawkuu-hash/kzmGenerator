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
    $formKind = trim($in['form_kind'] ?? '');
    $saleSubtype = trim($in['sale_subtype'] ?? 'ဝယ်ယူရန်');
    $defaultInqType = match ($formKind) {
        'rent'  => 'ငှားရမ်းရန်',
        'sell'  => 'ရောင်းချရန်',
        'sale'  => (in_array($saleSubtype, ['ဝယ်ယူရန်', 'လဲလှယ်ရန်'], true) ? $saleSubtype : 'ဝယ်ယူရန်'),
        default => 'ဝယ်ယူရန်',
    };
    $type = trim($in['inquiry_type'] ?? '') ?: $defaultInqType;
    $location = trim($in['location'] ?? ($user['location'] ?? ''));
    $genId = isset($in['generator_id']) && (int)$in['generator_id'] > 0 ? (int)$in['generator_id'] : null;
    $kzmNo = trim($in['kzm_no'] ?? '');
    $message = trim($in['message'] ?? '');
    $rentalStart = trim($in['rental_start_date'] ?? '');
    $rentalDuration = trim($in['rental_duration'] ?? '');
    if ($rentalDuration === '') {
        $rentalPlan = trim($in['rental_plan'] ?? '');
        $rentalQty = trim($in['rental_qty'] ?? '');
        $rentalDuration = implode(' — ', array_filter([$rentalQty, $rentalPlan]));
    }
    $neededKva = trim($in['needed_kva'] ?? '');
    $budgetOrPrice = trim($in['budget_or_price'] ?? '');

    if ($name === '' || $phone === '') {
        api_error('အမည်နှင့် ဖုန်းနံပါတ် ထည့်သွင်းပါ။', 422);
    }
    if ($formKind === 'rent' && $rentalDuration === '' && $rentalStart === '') {
        api_error('ငှားရမ်းလိုသည့် ကာလ သို့မဟုတ် စတင်သုံးမည့်ရက် ထည့်သွင်းပါ။', 422);
    }
    if ($formKind === 'sell' && $neededKva === '') {
        api_error('ရောင်းချလိုသော မီးစက် Brand / kVA ထည့်သွင်းပါ။', 422);
    }

    if ($genId !== null && $kzmNo === '') {
        $kStmt = $pdo->prepare("SELECT kzm_no FROM generators WHERE id = ?");
        $kStmt->execute([$genId]);
        $foundKzm = $kStmt->fetchColumn();
        if ($foundKzm) $kzmNo = (string)$foundKzm;
    }

    $stmt = $pdo->prepare("
        INSERT INTO inquiries (
            generator_id, user_id, kzm_no, inquiry_type, customer_name, phone,
            location, message, rental_start_date, rental_duration, needed_kva, budget_or_price
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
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
        $rentalStart !== '' ? $rentalStart : null,
        $rentalDuration !== '' ? $rentalDuration : null,
        $neededKva !== '' ? $neededKva : null,
        $budgetOrPrice !== '' ? $budgetOrPrice : null,
    ]);

    api_json([
        'ok'         => true,
        'inquiry_id' => (int)$pdo->lastInsertId(),
        'message'    => 'မေးမြန်းချက်ကို အောင်မြင်စွာ ပေးပို့ပြီးပါပြီ။',
    ], 201);
}

api_error('Method not allowed.', 405);
