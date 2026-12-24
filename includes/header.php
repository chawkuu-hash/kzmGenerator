<?php
require_once __DIR__ . '/db.php';
$pageTitle = $pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$activePage = $activePage ?? 'home';
$authUser = current_user();
?>
<!DOCTYPE html>
<html lang="my">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?></title>
  <meta name="description" content="<?= h(SITE_DESC) ?>">
  <meta property="og:title" content="<?= h($pageTitle) ?>">
  <meta property="og:description" content="<?= h(SITE_DESC) ?>">
  <meta property="og:type" content="website">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Myanmar:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= h(url('assets/css/style.css')) ?>">
</head>
<body>
  <header class="site-header">
    <div class="container nav-wrap">
      <a href="<?= h(url('index.php')) ?>" class="brand">
        <span class="brand-mark" aria-hidden="true">⚡</span>
        <span class="brand-text">
          <strong>Ko Zaw Mg</strong>
          <small>မီးစက် Second ရောင်း • ဝယ် • ငှား</small>
        </span>
      </a>

      <button class="nav-toggle" id="navToggle" type="button" aria-label="မီနူးဖွင့်ရန်" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <nav class="site-nav" id="siteNav">
        <div class="nav-menu-box">
          <a href="<?= h(url('index.php')) ?>" class="<?= $activePage === 'home' ? 'active' : '' ?>">🏠 ပင်မ</a>
          <a href="<?= h(url('generators.php?type=sale')) ?>" class="<?= $activePage === 'sale_gen' ? 'active' : '' ?>">💰 ရောင်းရန်</a>
          <a href="<?= h(url('generators.php?type=rent')) ?>" class="<?= $activePage === 'rent_gen' ? 'active' : '' ?>">📅 ငှားရန်</a>
          <a href="<?= h(url('generators.php?type=want_to_sell')) ?>" class="<?= $activePage === 'sell_gen' ? 'active' : '' ?>">🔄 ရောင်းချလိုသော</a>
          <a href="<?= h(url('calculator.php')) ?>" class="<?= $activePage === 'calculator' ? 'active' : '' ?>">⚡ kVA တွက်ရန်</a>
          <a href="<?= h(url('contact.php')) ?>" class="<?= $activePage === 'contact' ? 'active' : '' ?>">📞 ဆက်သွယ်ရန်</a>
        </div>
        <div class="nav-actions-box">
          <?php if ($authUser): ?>
            <a href="<?= h(url('profile.php')) ?>" class="nav-user <?= $activePage === 'profile' ? 'active' : '' ?>">
              <span class="nav-avatar" style="background:<?= h($authUser['avatar_color'] ?: '#f59e0b') ?>;"><?= h(user_initials($authUser['full_name'])) ?></span>
              <span><?= h($authUser['full_name']) ?></span>
            </a>
          <?php else: ?>
            <a href="<?= h(url('login.php')) ?>" class="nav-box-outline <?= $activePage === 'login' ? 'active' : '' ?>">🔑 ဝင်ရန်</a>
            <a href="<?= h(url('signup.php')) ?>" class="nav-signup <?= $activePage === 'signup' ? 'active' : '' ?>">✨ အကောင့်ဖွင့်ရန်</a>
          <?php endif; ?>
          <a href="<?= h(url('admin/index.php')) ?>" class="nav-admin <?= $activePage === 'admin' ? 'active' : '' ?>">⚙️ Admin</a>
        </div>
      </nav>
    </div>
  </header>
  <main>
