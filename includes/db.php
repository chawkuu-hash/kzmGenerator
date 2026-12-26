<?php
require_once __DIR__ . '/../config.php';

/**
 * Get PDO SQLite connection and run safe migrations once.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    if (defined('DB_DRIVER') && DB_DRIVER === 'mysql') {
        $dsn = 'mysql:host=' . MYSQL_HOST . ';dbname=' . MYSQL_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, MYSQL_USER, MYSQL_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        migrate_schema_mysql($pdo);
        return $pdo;
    }

    $dataDir = dirname(DB_PATH);
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0775, true);
    }

    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    migrate_schema($pdo);
    return $pdo;
}

/**
 * Safely add web-specific columns & tables without losing existing Excel data.
 */
function migrate_schema(PDO $pdo): void
{
    // Ensure base table exists if db file was empty
    $hasGen = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='generators'")->fetchColumn();
    if (!$hasGen) {
        return;
    }

    $cols = [];
    foreach ($pdo->query("PRAGMA table_info(generators)") as $row) {
        $cols[$row['name']] = true;
    }

    $additions = [
        'image_path'        => "TEXT",
        'status'            => "TEXT NOT NULL DEFAULT 'In Stock'",
        'listing_type'      => "TEXT NOT NULL DEFAULT 'ရောင်း / ငှား'",
        'rental_rate_day'   => "TEXT",
        'rental_rate_month' => "TEXT",
        'notes'             => "TEXT",
    ];
    foreach ($additions as $col => $def) {
        if (!isset($cols[$col])) {
            $pdo->exec("ALTER TABLE generators ADD COLUMN {$col} {$def}");
        }
    }

    // Create inquiries table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS inquiries (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            generator_id    INTEGER,
            user_id         INTEGER,
            kzm_no          TEXT,
            inquiry_type    TEXT NOT NULL DEFAULT 'ဝယ်ယူရန်',
            customer_name   TEXT NOT NULL,
            phone           TEXT NOT NULL,
            location        TEXT,
            message         TEXT,
            status          TEXT NOT NULL DEFAULT 'New',
            created_at      TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
            FOREIGN KEY (generator_id) REFERENCES generators(id) ON DELETE SET NULL
        )
    ");

    // Add user_id & separate Sale/Rent structured fields to existing inquiries table if missing
    $inqCols = [];
    foreach ($pdo->query("PRAGMA table_info(inquiries)") as $row) {
        $inqCols[$row['name']] = true;
    }
    $inqAdditions = [
        'user_id'           => 'INTEGER',
        'rental_start_date' => 'TEXT',
        'rental_duration'   => 'TEXT',
        'needed_kva'        => 'TEXT',
        'budget_or_price'   => 'TEXT',
    ];
    foreach ($inqAdditions as $iCol => $iDef) {
        if (!isset($inqCols[$iCol])) {
            $pdo->exec("ALTER TABLE inquiries ADD COLUMN {$iCol} {$iDef}");
        }
    }

    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name       TEXT NOT NULL,
            phone           TEXT NOT NULL UNIQUE,
            email           TEXT,
            password_hash   TEXT NOT NULL,
            location        TEXT,
            bio             TEXT,
            avatar_color    TEXT NOT NULL DEFAULT '#f59e0b',
            role            TEXT NOT NULL DEFAULT 'user',
            status          TEXT NOT NULL DEFAULT 'active',
            created_at      TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
            last_login_at   TEXT
        )
    ");

    // Create user_favorites table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS user_favorites (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id         INTEGER NOT NULL,
            generator_id    INTEGER NOT NULL,
            created_at      TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
            UNIQUE(user_id, generator_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (generator_id) REFERENCES generators(id) ON DELETE CASCADE
        )
    ");

    // Create generator_images table for multi-photo gallery
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS generator_images (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            generator_id    INTEGER NOT NULL,
            image_path      TEXT NOT NULL,
            created_at      TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
            FOREIGN KEY (generator_id) REFERENCES generators(id) ON DELETE CASCADE
        )
    ");

    // Create api_tokens table for Android / mobile Bearer authentication
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS api_tokens (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id         INTEGER NOT NULL DEFAULT 0,
            is_admin        INTEGER NOT NULL DEFAULT 0,
            token           TEXT NOT NULL UNIQUE,
            device_name     TEXT,
            expires_at      TEXT,
            created_at      TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
        )
    ");

    // Populate image_path for existing generated photos if not set
    $imgDir = __DIR__ . '/../assets/images/generators';
    if (is_dir($imgDir)) {
        $stmt = $pdo->query("SELECT id, image_path FROM generators");
        $upd = $pdo->prepare("UPDATE generators SET image_path = ? WHERE id = ?");
        foreach ($stmt as $r) {
            if (empty($r['image_path'])) {
                $candidate = "assets/images/generators/gen_{$r['id']}.jpg";
                if (file_exists(__DIR__ . '/../' . $candidate)) {
                    $upd->execute([$candidate, $r['id']]);
                }
            }
        }
    }
}

/**
 * Ensure MySQL tables & columns exist when DB_DRIVER === 'mysql'.
 */
function migrate_schema_mysql(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT NOT NULL AUTO_INCREMENT,
            `full_name` VARCHAR(150) NOT NULL,
            `phone` VARCHAR(80) NOT NULL UNIQUE,
            `email` VARCHAR(150) NULL,
            `password_hash` VARCHAR(255) NOT NULL,
            `location` VARCHAR(200) NULL,
            `bio` TEXT NULL,
            `avatar_color` VARCHAR(30) NOT NULL DEFAULT '#f59e0b',
            `role` VARCHAR(30) NOT NULL DEFAULT 'user',
            `status` VARCHAR(30) NOT NULL DEFAULT 'active',
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `last_login_at` DATETIME NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `user_favorites` (
            `id` INT NOT NULL AUTO_INCREMENT,
            `user_id` INT NOT NULL,
            `generator_id` INT NOT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uq_user_gen` (`user_id`, `generator_id`),
            CONSTRAINT `fk_fav_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_fav_gen` FOREIGN KEY (`generator_id`) REFERENCES `generators`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `generator_images` (
            `id` INT NOT NULL AUTO_INCREMENT,
            `generator_id` INT NOT NULL,
            `image_path` VARCHAR(255) NOT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            CONSTRAINT `fk_gal_gen` FOREIGN KEY (`generator_id`) REFERENCES `generators`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `api_tokens` (
            `id` INT NOT NULL AUTO_INCREMENT,
            `user_id` INT NOT NULL DEFAULT 0,
            `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
            `token` VARCHAR(128) NOT NULL UNIQUE,
            `device_name` VARCHAR(120) NULL,
            `expires_at` DATETIME NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $inqCols = [];
    foreach ($pdo->query("SHOW COLUMNS FROM `inquiries`") as $row) {
        $inqCols[$row['Field']] = true;
    }
    $mysqlInqCols = [
        'user_id'           => 'INT NULL AFTER `generator_id`',
        'rental_start_date' => 'VARCHAR(50) NULL',
        'rental_duration'   => 'VARCHAR(100) NULL',
        'needed_kva'        => 'VARCHAR(120) NULL',
        'budget_or_price'   => 'VARCHAR(120) NULL',
    ];
    foreach ($mysqlInqCols as $col => $def) {
        if (!isset($inqCols[$col])) {
            $pdo->exec("ALTER TABLE `inquiries` ADD COLUMN `{$col}` {$def}");
        }
    }
}

/** HTML escape helper */
function h(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

/** URL builder helper */
function url(string $path = ''): string
{
    $prefix = BASE_URL === '' ? '' : BASE_URL;
    return $prefix . '/' . ltrim($path, '/');
}

/** Parse numeric KVA from text like "25 KVA" or "3.5 kW" */
function parse_kva(?string $text): float
{
    if (!$text) return 0.0;
    if (preg_match('/([0-9]+(?:\.[0-9]+)?)/', $text, $m)) {
        return (float)$m[1];
    }
    return 0.0;
}

/** Clean display value (returns fallback dash if null/empty) */
function val(?string $s, string $fallback = '-'): string
{
    $t = trim($s ?? '');
    return $t === '' ? $fallback : $t;
}

/** Status badge CSS class */
function status_class(?string $status): string
{
    return match ($status) {
        'In Stock'    => 'badge-instock',
        'Rented'      => 'badge-rented',
        'Sold'        => 'badge-sold',
        'Consignment' => 'badge-consign',
        default       => 'badge-instock',
    };
}

/** Status Myanmar label */
function status_label(?string $status): string
{
    return match ($status) {
        'In Stock'    => 'အဆင်သင့်ရှိသည်',
        'Rented'      => 'ငှားထားသည်',
        'Sold'        => 'ရောင်းပြီး',
        'Consignment' => 'Consignment',
        default       => $status ?? 'အဆင်သင့်ရှိသည်',
    };
}

/** Check admin session */
function is_admin(): bool
{
    return !empty($_SESSION['kzm_admin_logged_in']);
}

/** Require admin login */
function require_admin(): void
{
    if (!is_admin()) {
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}

/** CSRF token helper */
function csrf_token(): string
{
    if (empty($_SESSION['kzm_csrf_token'])) {
        $_SESSION['kzm_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['kzm_csrf_token'];
}

/** Verify CSRF token */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['kzm_csrf_token']) || !$token) {
        return false;
    }
    return hash_equals($_SESSION['kzm_csrf_token'], $token);
}

/** Get current logged-in user (or null) */
function current_user(bool $refresh = false): ?array
{
    static $cached = null;
    static $loaded = false;
    if ($loaded && !$refresh) {
        return $cached;
    }
    $loaded = true;
    $uid = (int)($_SESSION['kzm_user_id'] ?? 0);
    if ($uid <= 0) {
        $cached = null;
        return null;
    }
    $stmt = db()->prepare("SELECT id, full_name, phone, email, location, bio, avatar_color, role, status, created_at, last_login_at FROM users WHERE id = ?");
    $stmt->execute([$uid]);
    $user = $stmt->fetch();
    if (!$user || ($user['status'] ?? 'active') !== 'active') {
        unset($_SESSION['kzm_user_id']);
        $cached = null;
        return null;
    }
    $cached = $user;
    return $cached;
}

/** Check if user is logged in */
function is_logged_in(): bool
{
    return current_user() !== null;
}

/** Require user login, redirecting to login.php */
function require_user(): array
{
    $user = current_user();
    if (!$user) {
        $next = $_SERVER['REQUEST_URI'] ?? '';
        $loginUrl = url('login.php') . ($next ? '?next=' . urlencode($next) : '');
        header('Location: ' . $loginUrl);
        exit;
    }
    return $user;
}

/** Set user session on login/signup */
function login_user_session(array $user): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    $_SESSION['kzm_user_id'] = (int)$user['id'];
    db()->prepare("UPDATE users SET last_login_at = ? WHERE id = ?")->execute([date('Y-m-d H:i:s'), (int)$user['id']]);
}

/** Build full absolute URL for SEO/OpenGraph/Sitemap */
function full_url(string $path = ''): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . url($path);
}

/** Delete a generator and safely clean up its cover & gallery image files from disk */
function delete_generator_with_files(PDO $pdo, int $genId): bool
{
    if ($genId <= 0) {
        return false;
    }
    $stmt = $pdo->prepare("SELECT image_path FROM generators WHERE id = ?");
    $stmt->execute([$genId]);
    $coverPath = $stmt->fetchColumn();
    if ($coverPath === false) {
        return false;
    }

    $galStmt = $pdo->prepare("SELECT image_path FROM generator_images WHERE generator_id = ?");
    $galStmt->execute([$genId]);
    $galleryPaths = $galStmt->fetchAll(PDO::FETCH_COLUMN);

    $pdo->prepare("DELETE FROM generators WHERE id = ?")->execute([$genId]);
    $pdo->prepare("DELETE FROM generator_images WHERE generator_id = ?")->execute([$genId]);

    $rootDir = realpath(__DIR__ . '/..');
    $safeUnlink = function (?string $relPath) use ($pdo, $rootDir): void {
        if (!$relPath || !$rootDir) return;
        $relPath = ltrim($relPath, '/');
        if (!str_starts_with($relPath, 'assets/images/generators/')) return;
        // Do not delete if another generator still references this file
        $chk1 = $pdo->prepare("SELECT COUNT(*) FROM generators WHERE image_path = ?");
        $chk1->execute([$relPath]);
        $chk2 = $pdo->prepare("SELECT COUNT(*) FROM generator_images WHERE image_path = ?");
        $chk2->execute([$relPath]);
        if ((int)$chk1->fetchColumn() > 0 || (int)$chk2->fetchColumn() > 0) {
            return;
        }
        $full = $rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);
        if (is_file($full)) {
            @unlink($full);
        }
    };

    if (is_string($coverPath) && $coverPath !== '') {
        $safeUnlink($coverPath);
    }
    foreach ($galleryPaths as $gp) {
        if (is_string($gp) && $gp !== '') {
            $safeUnlink($gp);
        }
    }
    return true;
}

/** Get initials from user name */
function user_initials(string $name): string
{
    $name = trim($name);
    if ($name === '') return 'U';
    $parts = preg_split('/\s+/u', $name);
    if (count($parts) >= 2) {
        return mb_strtoupper(mb_substr($parts[0], 0, 1, 'UTF-8') . mb_substr($parts[1], 0, 1, 'UTF-8'), 'UTF-8');
    }
    return mb_strtoupper(mb_substr($name, 0, 2, 'UTF-8'), 'UTF-8');
}

/** Return map of favorited generator IDs for current user */
function user_favorite_ids(): array
{
    static $favMap = null;
    if ($favMap !== null) {
        return $favMap;
    }
    $user = current_user();
    if (!$user) {
        $favMap = [];
        return $favMap;
    }
    $stmt = db()->prepare("SELECT generator_id FROM user_favorites WHERE user_id = ?");
    $stmt->execute([(int)$user['id']]);
    $favMap = [];
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $gid) {
        $favMap[(int)$gid] = true;
    }
    return $favMap;
}

function is_favorite(int $genId): bool
{
    $favs = user_favorite_ids();
    return isset($favs[$genId]);
}

/** Fetch summary statistics for home & admin */
function get_site_stats(): array
{
    $pdo = db();
    $total = (int)$pdo->query("SELECT COUNT(*) FROM generators")->fetchColumn();
    $withPhoto = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE image_path IS NOT NULL AND image_path != ''")->fetchColumn();
    $brands = (int)$pdo->query("SELECT COUNT(DISTINCT gen_brand) FROM generators WHERE gen_brand IS NOT NULL AND gen_brand != '-'")->fetchColumn();
    $inStock = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE status = 'In Stock'")->fetchColumn();
    $rented = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE status = 'Rented'")->fetchColumn();
    $sold = (int)$pdo->query("SELECT COUNT(*) FROM generators WHERE status = 'Sold'")->fetchColumn();
    $newInq = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'New'")->fetchColumn();
    $usersCount = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

    return [
        'total'       => $total,
        'with_photo'  => $withPhoto,
        'brands'      => $brands,
        'in_stock'    => $inStock,
        'rented'      => $rented,
        'sold'        => $sold,
        'new_inq'     => $newInq,
        'users_count' => $usersCount,
    ];
}

/** Get unique non-empty brands sorted alphabetically */
function get_brands(): array
{
    $pdo = db();
    return $pdo->query("
        SELECT DISTINCT gen_brand FROM generators
        WHERE gen_brand IS NOT NULL AND gen_brand != '' AND gen_brand != '-'
        ORDER BY gen_brand ASC
    ")->fetchAll(PDO::FETCH_COLUMN);
}

/** Safe SVG data/file check for generator image */
function gen_img_url(array $g): ?string
{
    $p = $g['image_path'] ?? '';
    if ($p && file_exists(__DIR__ . '/../' . $p)) {
        return url($p);
    }
    return null;
}

/** Format display title for a generator */
function gen_title(array $g): string
{
    $brand = val($g['gen_brand'], 'Generator');
    $kva = val($g['rated_kva'], '');
    return trim($brand . ($kva !== '-' ? ' ' . $kva : ''));
}
