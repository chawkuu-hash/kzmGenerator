<?php
require_once __DIR__ . '/db.php';
$pageTitle = $pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$activePage = $activePage ?? 'home';
$authUser = current_user();
$isAdmin = is_admin();
$isAnyLoggedIn = ($authUser !== null) || $isAdmin;

$isHttpsReq = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
$reqSchemeHost = ($isHttpsReq ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$ogUrl = $ogUrl ?? ($reqSchemeHost . ($_SERVER['REQUEST_URI'] ?? url('index.php')));
$defaultOgRel = file_exists(__DIR__ . '/../assets/images/og-cover.jpg')
    ? 'assets/images/og-cover.jpg'
    : 'assets/images/generators/gen_2.jpg';
$ogImage = $ogImage ?? full_url($defaultOgRel);
?>
<!DOCTYPE html>
<html lang="my">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?></title>
  <meta name="description" content="<?= h(SITE_DESC) ?>">
  <meta name="theme-color" content="#0b1f3a">
  <link rel="icon" href="<?= h(url('favicon.ico')) ?>?v=3" sizes="any">
  <link rel="icon" type="image/png" sizes="64x64" href="<?= h(url('assets/images/favicon.png')) ?>?v=3">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= h(url('assets/images/apple-touch-icon.png')) ?>?v=3">
  <link rel="manifest" href="<?= h(url('manifest.php')) ?>">
  <link rel="canonical" href="<?= h($ogUrl) ?>">
  <meta property="og:title" content="<?= h($pageTitle) ?>">
  <meta property="og:description" content="<?= h(SITE_DESC) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= h($ogUrl) ?>">
  <meta property="og:image" content="<?= h($ogImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Myanmar:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="<?= h(url('assets/css/style.css')) ?>?v=5.5">
</head>
<body>
  <header class="site-header sticky-top">
    <nav class="navbar navbar-expand-xl navbar-dark py-2">
      <div class="container">
        <a href="<?= h(url('index.php')) ?>" class="navbar-brand brand m-0 p-0" aria-label="<?= h(SITE_NAME) ?>">
          <picture>
            <source srcset="<?= h(url('assets/images/logo-dark.webp')) ?>?v=3" type="image/webp">
            <img src="<?= h(url('assets/images/logo-dark.png')) ?>?v=3" alt="<?= h(SITE_NAME) ?> Logo" class="brand-logo-img" width="176" height="44">
          </picture>
        </a>

        <button class="navbar-toggler border-secondary shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-controls="mobileNavDrawer" aria-label="မီနူးဖွင့်ရန်">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Desktop Boxed Navigation -->
        <div class="collapse navbar-collapse" id="desktopNavbar">
          <div class="nav-menu-box mx-xl-auto my-2 my-xl-0">
            <a href="<?= h(url('index.php')) ?>" class="<?= $activePage === 'home' ? 'active' : '' ?>"><i class="bi bi-house-door"></i> ပင်မ</a>
            <a href="<?= h(url('generators.php?type=sale')) ?>" class="<?= $activePage === 'sale_gen' ? 'active' : '' ?>"><i class="bi bi-bag-check"></i> ရောင်းရန်</a>
            <a href="<?= h(url('generators.php?type=rent')) ?>" class="<?= $activePage === 'rent_gen' ? 'active' : '' ?>"><i class="bi bi-calendar2-check"></i> ငှားရန်</a>
            <a href="<?= h(url('generators.php?type=want_to_sell')) ?>" class="<?= $activePage === 'sell_gen' ? 'active' : '' ?>"><i class="bi bi-arrow-repeat"></i> ရောင်းချလိုသော</a>
            <a href="<?= h(url('calculator.php')) ?>" class="<?= $activePage === 'calculator' ? 'active' : '' ?>"><i class="bi bi-calculator"></i> kVA တွက်ရန်</a>
            <a href="<?= h(url('contact.php')) ?>" class="<?= $activePage === 'contact' ? 'active' : '' ?>"><i class="bi bi-telephone"></i> ဆက်သွယ်ရန်</a>
          </div>

          <div class="nav-actions-box">
            <?php if ($authUser): ?>
              <div class="dropdown">
                <button class="nav-user dropdown-toggle border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <span class="nav-avatar" style="background:<?= h($authUser['avatar_color'] ?: '#f59e0b') ?>;"><?= h(user_initials($authUser['full_name'])) ?></span>
                  <span><?= h($authUser['full_name']) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 rounded-3">
                  <li><a class="dropdown-item py-2" href="<?= h(url('profile.php?tab=info')) ?>"><i class="bi bi-person me-2 text-primary"></i>ပရိုဖိုင်</a></li>
                  <li><a class="dropdown-item py-2" href="<?= h(url('profile.php?tab=favorites')) ?>"><i class="bi bi-star me-2 text-warning"></i>သိမ်းဆည်းထားသော မီးစက်များ</a></li>
                  <li><a class="dropdown-item py-2" href="<?= h(url('profile.php?tab=inquiries')) ?>"><i class="bi bi-card-checklist me-2 text-success"></i>မေးမြန်းချက် မှတ်တမ်း</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item py-2 text-danger" href="<?= h(url('logout.php')) ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
              </div>
            <?php endif; ?>

            <?php if ($isAdmin): ?>
              <a href="<?= h(url('admin/index.php')) ?>" class="nav-admin <?= $activePage === 'admin' ? 'active' : '' ?>"><i class="bi bi-shield-lock"></i> Admin</a>
            <?php endif; ?>

            <?php if ($isAnyLoggedIn): ?>
              <a href="<?= h(url($authUser ? 'logout.php' : 'admin/logout.php')) ?>" class="nav-logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
            <?php else: ?>
              <a href="<?= h(url('login.php')) ?>" class="nav-box-outline <?= $activePage === 'login' ? 'active' : '' ?>"><i class="bi bi-box-arrow-in-right"></i> ဝင်ရန်</a>
              <a href="<?= h(url('signup.php')) ?>" class="nav-signup <?= $activePage === 'signup' ? 'active' : '' ?>"><i class="bi bi-person-plus-fill"></i> အကောင့်ဖွင့်</a>
              <a href="<?= h(url('admin/index.php')) ?>" class="nav-admin <?= $activePage === 'admin' ? 'active' : '' ?>"><i class="bi bi-shield-lock"></i> Admin</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <!-- Mobile Bootstrap 5 Offcanvas Boxed Menu -->
  <div class="offcanvas offcanvas-end kzm-offcanvas text-bg-dark" tabindex="-1" id="mobileNavDrawer" aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
      <div class="d-flex align-items-center gap-2" id="mobileNavLabel">
        <picture>
          <source srcset="<?= h(url('assets/images/logo-dark.webp')) ?>?v=3" type="image/webp">
          <img src="<?= h(url('assets/images/logo-dark.png')) ?>?v=3" alt="<?= h(SITE_NAME) ?>" style="height:36px;width:auto;">
        </picture>
      </div>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-3">
      <div class="small text-uppercase text-secondary fw-semibold">မီနူး ကဏ္ဍများ</div>
      <div class="row g-2">
        <div class="col-6">
          <a href="<?= h(url('index.php')) ?>" class="mobile-menu-tile <?= $activePage === 'home' ? 'active' : '' ?>">
            <i class="bi bi-house-door fs-5"></i><span>ပင်မ</span>
          </a>
        </div>
        <div class="col-6">
          <a href="<?= h(url('generators.php?type=sale')) ?>" class="mobile-menu-tile <?= $activePage === 'sale_gen' ? 'active' : '' ?>">
            <i class="bi bi-bag-check fs-5"></i><span>ရောင်းရန်</span>
          </a>
        </div>
        <div class="col-6">
          <a href="<?= h(url('generators.php?type=rent')) ?>" class="mobile-menu-tile <?= $activePage === 'rent_gen' ? 'active' : '' ?>">
            <i class="bi bi-calendar2-check fs-5"></i><span>ငှားရန်</span>
          </a>
        </div>
        <div class="col-6">
          <a href="<?= h(url('generators.php?type=want_to_sell')) ?>" class="mobile-menu-tile <?= $activePage === 'sell_gen' ? 'active' : '' ?>">
            <i class="bi bi-arrow-repeat fs-5"></i><span>ရောင်းချလိုသော</span>
          </a>
        </div>
        <div class="col-6">
          <a href="<?= h(url('calculator.php')) ?>" class="mobile-menu-tile <?= $activePage === 'calculator' ? 'active' : '' ?>">
            <i class="bi bi-calculator fs-5"></i><span>kVA တွက်ရန်</span>
          </a>
        </div>
        <div class="col-6">
          <a href="<?= h(url('contact.php')) ?>" class="mobile-menu-tile <?= $activePage === 'contact' ? 'active' : '' ?>">
            <i class="bi bi-telephone fs-5"></i><span>ဆက်သွယ်ရန်</span>
          </a>
        </div>
      </div>

      <hr class="border-secondary border-opacity-25 my-1">
      <div class="small text-uppercase text-secondary fw-semibold">အကောင့် နှင့် စီမံခန့်ခွဲမှု</div>
      <div class="d-grid gap-2">
        <?php if ($authUser): ?>
          <a href="<?= h(url('profile.php')) ?>" class="btn btn-primary"><i class="bi bi-person-circle me-1"></i> <?= h($authUser['full_name']) ?> (Profile)</a>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
          <a href="<?= h(url('admin/index.php')) ?>" class="btn btn-outline-warning"><i class="bi bi-shield-lock me-1"></i> Admin Dashboard</a>
        <?php endif; ?>
        <?php if ($isAnyLoggedIn): ?>
          <a href="<?= h(url($authUser ? 'logout.php' : 'admin/logout.php')) ?>" class="btn btn-danger"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
        <?php else: ?>
          <a href="<?= h(url('signup.php')) ?>" class="btn btn-primary"><i class="bi bi-person-plus-fill me-1"></i> အကောင့်အသစ် ဖွင့်ရန်</a>
          <a href="<?= h(url('login.php')) ?>" class="btn btn-outline-light"><i class="bi bi-box-arrow-in-right me-1"></i> အကောင့်ဝင်ရန်</a>
          <a href="<?= h(url('admin/index.php')) ?>" class="btn btn-outline-warning"><i class="bi bi-shield-lock me-1"></i> Admin Dashboard</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <main>
