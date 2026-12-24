<?php
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/xml; charset=utf-8');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base = $scheme . '://' . $host . (BASE_URL === '' ? '' : BASE_URL);

$staticUrls = [
    $base . '/index.php',
    $base . '/generators.php',
    $base . '/calculator.php',
    $base . '/contact.php',
];

$gens = db()->query("SELECT id FROM generators ORDER BY id DESC")->fetchAll(PDO::FETCH_COLUMN);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($staticUrls as $u): ?>
  <url>
    <loc><?= h($u) ?></loc>
    <changefreq>weekly</changefreq>
  </url>
<?php endforeach; ?>
<?php foreach ($gens as $gid): ?>
  <url>
    <loc><?= h($base . '/detail.php?id=' . (int)$gid) ?></loc>
    <changefreq>weekly</changefreq>
  </url>
<?php endforeach; ?>
</urlset>
