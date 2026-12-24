  </main>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <div class="footer-brand">
          <span class="brand-mark">⚡</span>
          <div>
            <strong><?= h(SITE_NAME) ?></strong>
            <div class="muted"><?= h(SITE_TAGLINE) ?></div>
          </div>
        </div>
        <p class="footer-desc"><?= h(SITE_DESC) ?></p>
      </div>
      <div>
        <h4>ကဏ္ဍများ</h4>
        <ul class="footer-links">
          <li><a href="<?= h(url('index.php')) ?>">ပင်မစာမျက်နှာ</a></li>
          <li><a href="<?= h(url('generators.php')) ?>">မီးစက်အားလုံး ကြည့်ရန်</a></li>
          <li><a href="<?= h(url('calculator.php')) ?>">kVA ဝန်အား တွက်ချက်ရန်</a></li>
          <li><a href="<?= h(url('generators.php?range=home')) ?>">အိမ်သုံး (3 – 15 kVA)</a></li>
          <li><a href="<?= h(url('generators.php?range=biz')) ?>">လုပ်ငန်းသုံး (20 – 30 kVA)</a></li>
          <li><a href="<?= h(url('generators.php?range=ind')) ?>">စက်ရုံသုံး (40 – 100 kVA)</a></li>
        </ul>
      </div>
      <div>
        <h4>ဆက်သွယ်ရန်</h4>
        <ul class="footer-links">
          <li>ဖုန်း - <?= h(CONTACT_PHONE) ?></li>
          <li>Viber - <?= h(CONTACT_VIBER) ?></li>
          <li>လိပ်စာ - <?= h(CONTACT_ADDRESS) ?></li>
          <li>ဖွင့်ချိန် - <?= h(CONTACT_HOURS) ?></li>
        </ul>
      </div>
    </div>
    <div class="container footer-bottom">
      <span>© <?= date('Y') ?> <?= h(SITE_NAME) ?>. All rights reserved.</span>
      <div style="display:flex;gap:14px;flex-wrap:wrap;">
        <?php if (is_logged_in()): ?>
          <a href="<?= h(url('profile.php')) ?>" class="muted">My Profile</a>
        <?php else: ?>
          <a href="<?= h(url('login.php')) ?>" class="muted">Login</a>
          <a href="<?= h(url('signup.php')) ?>" class="muted">Sign Up</a>
        <?php endif; ?>
        <a href="<?= h(url('admin/index.php')) ?>" class="muted">Admin Panel</a>
      </div>
    </div>
  </footer>
  <button type="button" id="backToTop" class="back-to-top" aria-label="အပေါ်သို့ ပြန်တက်ရန်">↑</button>
  <div id="toastBox" class="toast-box" aria-live="polite"></div>
  <script>window.KZM_FAV_URL = <?= json_encode(url('favorite_toggle.php')) ?>;</script>
  <script src="<?= h(url('assets/js/main.js')) ?>"></script>
</body>
</html>
