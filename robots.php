<?php
require_once __DIR__ . '/includes/db.php';

header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /data/\n";
echo "Disallow: /includes/\n\n";
echo "Sitemap: " . full_url('sitemap.xml') . "\n";
