<?php
require_once __DIR__ . '/bootstrap.php';

api_json([
    'ok'       => true,
    'app'           => SITE_NAME,
    'tagline'       => SITE_TAGLINE,
    'logo_url'      => api_abs_url('assets/images/logo.png'),
    'logo_dark_url' => api_abs_url('assets/images/logo-dark.png'),
    'logo_mark_url' => api_abs_url('assets/images/logo-mark.png'),
    'app_icon_url'  => api_abs_url('assets/images/icon-512.png'),
    'version'       => '1.2.2',
    'base_url' => api_base_url() . '/api',
    'endpoints' => [
        'GET  /api/home.php'                       => 'Home stats, listing_categories (with counts), featured generators, contact info',
        'GET  /api/generators.php'                 => 'List/search/filter generators (?q=&type=sale|rent|want_to_sell&brand=&range=&status=&phase=&photo=1&page=&limit=)',
        'GET  /api/generator_detail.php'           => 'Single generator full specs, notes, load capacities, multi-photo gallery & related (?id=)',
        'GET|POST /api/calculator.php'             => 'kVA Load Calculator (ac_1..ac_3, mt_1..mt_3, extra_kw)',
        'POST /api/auth.php?action=signup'         => 'User Sign Up (returns Bearer token)',
        'POST /api/auth.php?action=login'          => 'User Login (returns Bearer token)',
        'POST /api/auth.php?action=logout'         => 'User Logout (revokes Bearer token)',
        'GET|POST /api/profile.php'                => 'Get/Update User Profile & Change Password (Bearer)',
        'GET|POST /api/favorites.php'              => 'List/Toggle User Favorites (Bearer)',
        'GET|POST /api/inquiries.php'              => 'Submit Separate Sale/Rent/Sell Form Inquiry (Public/Bearer) & List My Inquiries (Bearer)',
        'POST /api/admin.php?action=login'         => 'Admin Login (returns Admin Bearer token)',
        'GET|POST /api/admin.php'                  => 'Admin Dashboard, Generators (save + gallery_upload + file-safe delete), Inquiries & Users (Admin Bearer)',
        'GET  /api/backup.php?type=excel_photos'   => 'Download Excel (.xlsx) with embedded photos or SQLite DB (?type=db) (Admin Bearer)',
    ],
]);
