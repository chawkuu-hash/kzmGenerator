<?php
require_once __DIR__ . '/bootstrap.php';

api_json([
    'ok'       => true,
    'app'      => SITE_NAME,
    'tagline'  => SITE_TAGLINE,
    'version'  => '1.0.0',
    'base_url' => api_base_url() . '/api',
    'endpoints' => [
        'GET  /api/home.php'                => 'Home stats, featured generators, contact info',
        'GET  /api/generators.php'          => 'List/search/filter generators (?q=&brand=&range=&status=&page=&limit=)',
        'GET  /api/generator_detail.php'    => 'Single generator full specs + gallery (?id=)',
        'GET|POST /api/calculator.php'      => 'kVA Load Calculator (ac_1..ac_3, mt_1..mt_3, extra_kw)',
        'POST /api/auth.php?action=signup'  => 'User Sign Up (returns Bearer token)',
        'POST /api/auth.php?action=login'   => 'User Login (returns Bearer token)',
        'POST /api/auth.php?action=logout'  => 'User Logout (revokes Bearer token)',
        'GET|POST /api/profile.php'         => 'Get/Update User Profile & Change Password (Bearer)',
        'GET|POST /api/favorites.php'       => 'List/Toggle User Favorites (Bearer)',
        'GET|POST /api/inquiries.php'       => 'Submit Inquiry (Public/Bearer) & List My Inquiries (Bearer)',
        'POST /api/admin.php?action=login'  => 'Admin Login (returns Admin Bearer token)',
        'GET|POST /api/admin.php'           => 'Admin Dashboard, Generators, Inquiries & Users (Admin Bearer)',
    ],
]);
