// Ko Zaw Mg မီးစက် — Client-side helpers
document.addEventListener('DOMContentLoaded', () => {
  // Image preview on admin upload input
  const photoInput = document.getElementById('photoInput');
  const photoPreview = document.getElementById('photoPreview');
  if (photoInput && photoPreview) {
    photoInput.addEventListener('change', () => {
      const file = photoInput.files && photoInput.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (e) => {
        photoPreview.src = e.target.result;
        photoPreview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });
  }

  // Password show/hide toggles
  document.querySelectorAll('.pw-toggle').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-target');
      const input = targetId ? document.getElementById(targetId) : null;
      if (!input) return;
      const isPw = input.type === 'password';
      input.type = isPw ? 'text' : 'password';
      btn.textContent = isPw ? '🙈' : '👁';
    });
  });

  // Toast helper
  const toastBox = document.getElementById('toastBox');
  function showToast(msg, isError = false) {
    if (!toastBox) return;
    const el = document.createElement('div');
    el.className = 'toast-item' + (isError ? ' toast-error' : '');
    el.textContent = msg;
    toastBox.appendChild(el);
    requestAnimationFrame(() => el.classList.add('show'));
    setTimeout(() => {
      el.classList.remove('show');
      setTimeout(() => el.remove(), 250);
    }, 2800);
  }

  // Favorite toggle buttons
  document.querySelectorAll('.fav-btn').forEach((btn) => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      e.stopPropagation();
      const genId = btn.getAttribute('data-gen-id');
      const endpoint = window.KZM_FAV_URL || 'favorite_toggle.php';
      if (!genId) return;

      btn.disabled = true;
      try {
        const body = new URLSearchParams({ generator_id: genId });
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body,
        });
        const data = await res.json().catch(() => ({}));
        if (res.status === 401 && data.login_url) {
          showToast('သိမ်းဆည်းရန် အကောင့်ဝင်ရောက်ပေးပါ...', true);
          setTimeout(() => { window.location.href = data.login_url; }, 800);
          return;
        }
        if (data.ok) {
          btn.classList.toggle('is-fav', data.saved);
          btn.textContent = data.saved ? '★' : '☆';
          btn.title = data.saved ? 'သိမ်းဆည်းမှုမှ ဖယ်ရှားရန်' : 'သိမ်းဆည်းရန်';
          showToast(data.saved ? 'မီးစက်ကို သိမ်းဆည်းပြီးပါပြီ ★' : 'သိမ်းဆည်းမှုမှ ဖယ်ရှားပြီးပါပြီ');
        } else {
          showToast('လုပ်ဆောင်မှု မအောင်မြင်ပါ', true);
        }
      } catch {
        showToast('Network ချိတ်ဆက်မှု အဆင်မပြေပါ', true);
      } finally {
        btn.disabled = false;
      }
    });
  });

  // Back to top button
  const backTop = document.getElementById('backToTop');
  if (backTop) {
    window.addEventListener('scroll', () => {
      backTop.classList.toggle('visible', window.scrollY > 360);
    }, { passive: true });
    backTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Detail page gallery thumbnail switcher
  const mainImg = document.getElementById('detailMainImg');
  document.querySelectorAll('.detail-thumb-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const src = btn.getAttribute('data-src');
      if (mainImg && src) {
        mainImg.src = src;
        document.querySelectorAll('.detail-thumb-btn').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
      }
    });
  });

  // Detail page inline favorite button
  document.querySelectorAll('.fav-btn-inline').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const genId = btn.getAttribute('data-gen-id');
      const endpoint = window.KZM_FAV_URL || 'favorite_toggle.php';
      if (!genId) return;
      btn.disabled = true;
      try {
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          body: new URLSearchParams({ generator_id: genId }),
        });
        const data = await res.json().catch(() => ({}));
        if (res.status === 401 && data.login_url) {
          showToast('သိမ်းဆည်းရန် အကောင့်ဝင်ရောက်ပေးပါ...', true);
          setTimeout(() => { window.location.href = data.login_url; }, 800);
          return;
        }
        if (data.ok) {
          btn.classList.toggle('is-fav', data.saved);
          btn.textContent = data.saved ? '★ သိမ်းဆည်းပြီး' : '☆ သိမ်းဆည်းရန်';
          showToast(data.saved ? 'မီးစက်ကို သိမ်းဆည်းပြီးပါပြီ ★' : 'သိမ်းဆည်းမှုမှ ဖယ်ရှားပြီးပါပြီ');
        }
      } catch {
        showToast('Network ချိတ်ဆက်မှု အဆင်မပြေပါ', true);
      } finally {
        btn.disabled = false;
      }
    });
  });

  // Copy KZM message button
  document.querySelectorAll('.copy-kzm-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const text = btn.getAttribute('data-copy') || '';
      if (!text) return;
      try {
        await navigator.clipboard.writeText(text);
        showToast('မေးမြန်းစာ Copy ကူးပြီးပါပြီ 📋');
      } catch {
        showToast('Copy ကူး၍ မရပါ', true);
      }
    });
  });

  // Separate Sale Form / Rental Form tab switchers (Contact & Detail pages)
  function activateFormTab(targetId) {
    const pane = document.getElementById(targetId);
    if (!pane) return;
    const container = pane.parentElement;
    if (!container) return;
    container.querySelectorAll('.kzm-form-pane').forEach((p) => {
      p.classList.toggle('active', p.id === targetId);
    });
    container.querySelectorAll('.kzm-form-tab[data-form-target]').forEach((t) => {
      t.classList.toggle('active', t.getAttribute('data-form-target') === targetId);
    });
  }

  document.querySelectorAll('.kzm-form-tab[data-form-target]').forEach((tab) => {
    tab.addEventListener('click', () => {
      const targetId = tab.getAttribute('data-form-target');
      if (targetId) activateFormTab(targetId);
    });
  });

  // Detail page top CTA buttons jumping directly to Sale Form or Rental Form
  document.querySelectorAll('.jump-inquiry-tab[data-open-form]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-open-form');
      if (targetId) activateFormTab(targetId);
    });
  });

  // Admin Generator Edit Form: Separate Sale Form vs Rental Form switcher
  const adminSwitcher = document.getElementById('adminListingSwitcher');
  if (adminSwitcher) {
    const listingInput = document.getElementById('listingTypeInput');
    const listingBadge = document.getElementById('listingTypeBadge');
    const saleSection = document.getElementById('adminSaleSection');
    const rentSection = document.getElementById('adminRentSection');
    const statusSelect = document.getElementById('statusSelect');

    adminSwitcher.querySelectorAll('[data-listing-val]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.getAttribute('data-listing-val') || 'ရောင်း / ငှား';
        adminSwitcher.querySelectorAll('[data-listing-val]').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        if (listingInput) listingInput.value = val;
        if (listingBadge) listingBadge.value = val;

        const showSale = val !== 'ငှားရန်';
        const showRent = val === 'ငှားရန်' || val === 'ရောင်း / ငှား';
        if (saleSection) saleSection.style.display = showSale ? '' : 'none';
        if (rentSection) rentSection.style.display = showRent ? '' : 'none';
        if (statusSelect && val === 'ရောင်းချလိုသော') {
          statusSelect.value = 'Consignment';
        }
      });
    });
  }
});
