<?php
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function api_json(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function api_error(string $message, int $status = 400, array $extra = []): void
{
    api_json(array_merge(['ok' => false, 'error' => $message], $extra), $status);
}

/**
 * Parse JSON request body or fallback to $_POST.
 */
function api_input(): array
{
    static $parsed = null;
    if ($parsed !== null) {
        return $parsed;
    }
    $raw = file_get_contents('php://input');
    if ($raw !== false && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $parsed = $decoded;
            return $parsed;
        }
    }
    $parsed = $_POST ?: [];
    return $parsed;
}

/**
 * Build absolute URL (for Android Glide/Coil image loading).
 */
function api_base_url(): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $rootDir = preg_replace('#/api$#', '', $scriptDir);
    if ($rootDir === '/' || $rootDir === '.' || $rootDir === '\\') {
        $rootDir = '';
    }
    return $scheme . '://' . $host . rtrim($rootDir, '/');
}

function api_abs_url(?string $relPath): ?string
{
    if (!$relPath) return null;
    $relPath = ltrim($relPath, '/');
    if (!is_file(__DIR__ . '/../' . $relPath)) {
        return null;
    }
    return api_base_url() . '/' . $relPath;
}

/**
 * Extract Bearer token from Authorization header (Apache/Bluehost compatible).
 */
function api_bearer_token(): ?string
{
    $hdr = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';
    if ($hdr === '' && function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        foreach ($headers as $k => $v) {
            if (strcasecmp($k, 'Authorization') === 0) {
                $hdr = $v;
                break;
            }
        }
    }
    if (preg_match('/Bearer\s+([a-f0-9]{32,128})/i', $hdr, $m)) {
        return $m[1];
    }
    return null;
}

/**
 * Create a new Bearer token in api_tokens.
 */
function api_create_token(int $userId, bool $isAdmin = false, string $deviceName = 'Android'): string
{
    $token = bin2hex(random_bytes(32));
    $expiresAt = date('Y-m-d H:i:s', strtotime('+90 days'));
    $stmt = db()->prepare("
        INSERT INTO api_tokens (user_id, is_admin, token, device_name, expires_at)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $isAdmin ? 1 : 0, $token, $deviceName, $expiresAt]);
    return $token;
}

/**
 * Authenticate regular user via Bearer token.
 */
function api_auth_user(bool $required = false): ?array
{
    $token = api_bearer_token();
    if (!$token) {
        if ($required) api_error('Authentication token required.', 401);
        return null;
    }

    $stmt = db()->prepare("
        SELECT t.user_id, t.is_admin, t.expires_at, u.id, u.full_name, u.phone, u.email, u.location, u.bio, u.avatar_color, u.role, u.status, u.created_at, u.last_login_at
        FROM api_tokens t
        JOIN users u ON u.id = t.user_id
        WHERE t.token = ? AND t.is_admin = 0
        LIMIT 1
    ");
    $stmt->execute([$token]);
    $row = $stmt->fetch();

    if (!$row) {
        if ($required) api_error('Invalid or expired token.', 401);
        return null;
    }
    if (!empty($row['expires_at']) && strtotime($row['expires_at']) < time()) {
        db()->prepare("DELETE FROM api_tokens WHERE token = ?")->execute([$token]);
        if ($required) api_error('Token expired. Please login again.', 401);
        return null;
    }
    if (($row['status'] ?? 'active') !== 'active') {
        if ($required) api_error('Account is suspended.', 403);
        return null;
    }
    return $row;
}

/**
 * Authenticate admin via Bearer token.
 */
function api_require_admin(): array
{
    $token = api_bearer_token();
    if (!$token) {
        api_error('Admin token required.', 401);
    }
    $stmt = db()->prepare("SELECT * FROM api_tokens WHERE token = ? AND is_admin = 1 LIMIT 1");
    $stmt->execute([$token]);
    $row = $stmt->fetch();
    if (!$row || (!empty($row['expires_at']) && strtotime($row['expires_at']) < time())) {
        api_error('Invalid or expired admin token.', 401);
    }
    return $row;
}

/**
 * Format generator row cleanly for Android JSON.
 */
function api_format_generator(array $g, array $favMap = []): array
{
    $gid = (int)$g['id'];
    return [
        'id'                 => $gid,
        'kzm_no'             => $g['kzm_no'] ?? null,
        'title'              => gen_title($g),
        'status'             => $g['status'] ?? 'In Stock',
        'status_label'       => status_label($g['status'] ?? 'In Stock'),
        'listing_type'       => $g['listing_type'] ?? 'ရောင်း / ငှား',
        'gen_brand'          => $g['gen_brand'] ?? null,
        'gen_country_make'   => $g['gen_country_make'] ?? null,
        'gen_model'          => $g['gen_model'] ?? null,
        'rated_kva'          => $g['rated_kva'] ?? null,
        'rated_kw'           => $g['rated_kw'] ?? null,
        'kva_numeric'        => parse_kva($g['rated_kva'] ?? ''),
        'phase_type'         => $g['phase_type'] ?? null,
        'eng_brand'          => $g['eng_brand'] ?? null,
        'eng_model'          => $g['eng_model'] ?? null,
        'fuel_tank_capacity' => $g['fuel_tank_capacity'] ?? null,
        'fuel_consumption'   => $g['fuel_consumption'] ?? null,
        'ctrl_start_up_type' => $g['ctrl_start_up_type'] ?? null,
        'price'              => $g['price'] ?? null,
        'rental_rate_day'    => $g['rental_rate_day'] ?? null,
        'rental_rate_month'  => $g['rental_rate_month'] ?? null,
        'image_url'          => api_abs_url($g['image_path'] ?? null),
        'is_favorite'        => isset($favMap[$gid]),
    ];
}
