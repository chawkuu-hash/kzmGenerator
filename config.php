<?php
/**
 * Ko Zaw Mg မီးစက် ရောင်းဝယ်ငှား — Website Configuration (Bluehost Ready)
 */

define('SITE_NAME', 'Ko Zaw Mg မီးစက်');
define('SITE_TAGLINE', 'Second ရောင်း • ဝယ် • ငှား');
define('SITE_DESC', 'ဂျပန်၊ UK နှင့် တရုတ် အမှတ်တံဆိပ် စစ်မှန်သော မီးစက် Second များကို စစ်ဆေးမှုအပြည့်အစုံဖြင့် ရောင်းချခြင်း၊ ဝယ်ယူခြင်းနှင့် ငှားရမ်းခြင်း။');

// Contact info (update with your real phone & address before going live)
define('CONTACT_PHONE', '09-XXX-XXXXXX');
define('CONTACT_PHONE_2', '09-XXX-XXXXXX');
define('CONTACT_VIBER', '09-XXX-XXXXXX');
define('CONTACT_ADDRESS', 'ရန်ကုန်မြို့ (Yangon, Myanmar)');
define('CONTACT_HOURS', 'နေ့စဉ် နံနက် ၈:၃၀ မှ ညနေ ၅:၃၀ အထိ');

// ---------------------------------------------------------------
// Database Configuration
// Default: 'sqlite' (zero-config on Bluehost, uses data/zm_generators.db)
// Optional: 'mysql'  (import data/mysql_import.sql via Bluehost phpMyAdmin)
// ---------------------------------------------------------------
define('DB_DRIVER', 'sqlite');
define('DB_PATH', __DIR__ . '/data/zm_generators.db');

// Only used when DB_DRIVER === 'mysql'
define('MYSQL_HOST', 'localhost');
define('MYSQL_NAME', 'your_bluehost_dbname');
define('MYSQL_USER', 'your_bluehost_dbuser');
define('MYSQL_PASS', 'your_bluehost_dbpass');

// Admin login credentials
// Default: admin / kzm2026  (IMPORTANT: change password before public launch!)
// To generate a new hash: php -r "echo password_hash('NEW_PASSWORD', PASSWORD_DEFAULT);"
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', '$2y$10$/18yy7c.JFEQ5.IIooXcVuw6I6fOpm/e1c/YeNPy3C3uJxoQcflXm');

// Base URL auto-detection (works at https://yourdomain.com/ or /kzmweb/)
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$scriptDir = preg_replace('#/(admin|api)$#', '', $scriptDir);
if ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '\\') {
    $scriptDir = '';
}
define('BASE_URL', rtrim($scriptDir, '/'));

// Secure session settings (safe on both HTTP localhost and HTTPS Bluehost)
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Hide PHP errors from public visitors in production (log them instead)
$isLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
if (!$isLocal && PHP_SAPI !== 'cli') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}
