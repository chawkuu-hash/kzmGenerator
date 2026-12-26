  </main>
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4 pb-4 border-bottom border-light border-opacity-10">
        <div class="col-lg-5">
          <div class="footer-brand flex-column align-items-start gap-2">
            <a href="<?= h(url('index.php')) ?>" aria-label="<?= h(SITE_NAME) ?>">
              <picture>
                <source srcset="<?= h(url('assets/images/logo-dark.webp')) ?>?v=3" type="image/webp">
                <img src="<?= h(url('assets/images/logo-dark.png')) ?>?v=3" alt="<?= h(SITE_NAME) ?> Logo" class="footer-logo-img" width="208" height="52">
              </picture>
            </a>
            <div class="text-warning small fw-semibold"><?= h(SITE_NAME) ?> — <?= h(SITE_TAGLINE) ?></div>
          </div>
          <p class="footer-desc text-light text-opacity-75 mb-3"><?= h(SITE_DESC) ?></p>
          <div class="d-flex gap-2 flex-wrap">
            <a href="<?= h(url('calculator.php')) ?>" class="btn btn-primary btn-sm"><i class="bi bi-calculator me-1"></i>kVA တွက်ချက်ရန်</a>
            <a href="<?= h(url('contact.php')) ?>" class="btn btn-outline-light btn-sm"><i class="bi bi-chat-dots me-1"></i>ဆက်သွယ်ရန်</a>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <h4 class="h6 text-white fw-bold mb-3">မီးစက် ကဏ္ဍများ</h4>
          <ul class="footer-links">
            <li><a href="<?= h(url('index.php')) ?>"><i class="bi bi-chevron-right small me-1 text-warning"></i>ပင်မစာမျက်နှာ</a></li>
            <li><a href="<?= h(url('generators.php?type=sale')) ?>"><i class="bi bi-chevron-right small me-1 text-warning"></i>ရောင်းရန်မီးစက်များ</a></li>
            <li><a href="<?= h(url('generators.php?type=rent')) ?>"><i class="bi bi-chevron-right small me-1 text-warning"></i>ငှားရန်မီးစက်များ</a></li>
            <li><a href="<?= h(url('generators.php?type=want_to_sell')) ?>"><i class="bi bi-chevron-right small me-1 text-warning"></i>ရောင်းချလိုသော မီးစက်များ</a></li>
            <li><a href="<?= h(url('calculator.php')) ?>"><i class="bi bi-chevron-right small me-1 text-warning"></i>kVA ဝန်အား တွက်ချက်ရန်</a></li>
          </ul>
        </div>
        <div class="col-sm-6 col-lg-4">
          <h4 class="h6 text-white fw-bold mb-3">ဆက်သွယ်ရန် အချက်အလက်</h4>
          <ul class="footer-links">
            <li><i class="bi bi-telephone-fill text-warning me-2"></i>ဖုန်း - <?= h(CONTACT_PHONE) ?></li>
            <li><i class="bi bi-chat-fill text-warning me-2"></i>Viber - <?= h(CONTACT_VIBER) ?></li>
            <li><i class="bi bi-geo-alt-fill text-warning me-2"></i>လိပ်စာ - <?= h(CONTACT_ADDRESS) ?></li>
            <li><i class="bi bi-clock-fill text-warning me-2"></i>ဖွင့်ချိန် - <?= h(CONTACT_HOURS) ?></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom pt-3">
        <span>© <?= date('Y') ?> <?= h(SITE_NAME) ?>. All rights reserved.</span>
        <div class="d-flex gap-3 flex-wrap">
          <?php if (is_logged_in()): ?>
            <a href="<?= h(url('profile.php')) ?>" class="text-light text-opacity-75">My Profile</a>
            <a href="<?= h(url('logout.php')) ?>" class="text-danger">Logout</a>
          <?php elseif (is_admin()): ?>
            <a href="<?= h(url('admin/index.php')) ?>" class="text-warning">Admin Panel</a>
            <a href="<?= h(url('admin/logout.php')) ?>" class="text-danger">Logout</a>
          <?php else: ?>
            <a href="<?= h(url('login.php')) ?>" class="text-light text-opacity-75">Login</a>
            <a href="<?= h(url('signup.php')) ?>" class="text-light text-opacity-75">Sign Up</a>
            <a href="<?= h(url('admin/index.php')) ?>" class="text-warning">Admin Panel</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </footer>

  <button type="button" id="backToTop" class="back-to-top" aria-label="အပေါ်သို့ ပြန်တက်ရန်">
    <i class="bi bi-arrow-up"></i>
  </button>
  <div id="toastBox" class="toast-box" aria-live="polite"></div>
  <script>window.KZM_FAV_URL = <?= json_encode(url('favorite_toggle.php')) ?>;</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="<?= h(url('assets/js/main.js')) ?>?v=5.4"></script>
</body>
</html>
