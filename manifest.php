<?php
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/manifest+json; charset=utf-8');
echo json_encode([
    'name'             => SITE_NAME . ' — ' . SITE_TAGLINE,
    'short_name'       => 'Ko Zaw Mg',
    'description'      => SITE_DESC,
    'start_url'        => url('index.php'),
    'display'          => 'standalone',
    'background_color' => '#0b1f3a',
    'theme_color'      => '#0b1f3a',
    'icons'            => [
        [
            'src'   => url('assets/images/favicon.png') . '?v=3',
            'sizes' => '64x64',
            'type'  => 'image/png',
        ],
        [
            'src'   => url('assets/images/apple-touch-icon.png') . '?v=3',
            'sizes' => '180x180',
            'type'  => 'image/png',
        ],
        [
            'src'     => url('assets/images/icon-512.png') . '?v=3',
            'sizes'   => '512x512',
            'type'    => 'image/png',
            'purpose' => 'any maskable',
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
