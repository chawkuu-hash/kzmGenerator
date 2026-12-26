<?php
/** Expects $g (generator row array) */
$imgUrl = gen_img_url($g);
$title = gen_title($g);
$kzm = val($g['kzm_no'], '');
$status = $g['status'] ?? 'In Stock';
$phase = val($g['phase_type'], '-');
$eng = trim(val($g['eng_brand'], '') . ' ' . (val($g['eng_model'], '') !== '-' ? val($g['eng_model'], '') : ''));
$fuel = val($g['fuel_tank_capacity'], '-');
$ctrl = val($g['ctrl_start_up_type'], '-');
$isFav = is_favorite((int)$g['id']);
?>
<article class="card gen-card border-0">
  <div class="gen-media-wrap">
    <a href="<?= h(url('detail.php?id=' . (int)$g['id'])) ?>" class="gen-media">
      <?php if ($imgUrl): ?>
        <img src="<?= h($imgUrl) ?>" alt="<?= h($title) ?>" loading="lazy">
      <?php else: ?>
        <div class="gen-placeholder">
          <img src="<?= h(url('assets/images/logo-mark.png')) ?>" alt="KZM" style="width:54px;height:54px;object-fit:contain;margin-bottom:6px;">
          <span><?= h($title) ?></span>
        </div>
      <?php endif; ?>
      <div class="badge-row">
        <span class="badge badge-kzm"><?= $kzm !== '-' && $kzm !== '' ? 'KZM - ' . h($kzm) : 'KZM Stock' ?></span>
        <span class="badge <?= h(status_class($status)) ?>"><?= h(status_label($status)) ?></span>
      </div>
    </a>
    <button
      type="button"
      class="fav-btn <?= $isFav ? 'is-fav' : '' ?>"
      data-gen-id="<?= (int)$g['id'] ?>"
      title="<?= $isFav ? 'သိမ်းဆည်းမှုမှ ဖယ်ရှားရန်' : 'သိမ်းဆည်းရန်' ?>"
      aria-label="Favorite"
    ><?= $isFav ? '★' : '☆' ?></button>
  </div>
  <div class="gen-body">
    <h3><a href="<?= h(url('detail.php?id=' . (int)$g['id'])) ?>"><?= h($title) ?></a></h3>
    <div class="gen-sub"><i class="bi bi-gear-fill me-1 opacity-75"></i><?= h($eng !== '' ? $eng : '-') ?> • <?= h(val($g['gen_country_make'], '-')) ?></div>
    <div class="gen-specs">
      <div><span>Phase</span><strong><?= h($phase) ?></strong></div>
      <div><span>Rated KW</span><strong><?= h(val($g['rated_kw'], '-')) ?></strong></div>
      <div><span>ဆီတိုင်ကီ</span><strong><?= h($fuel) ?></strong></div>
      <div><span>Start စနစ်</span><strong><?= h($ctrl) ?></strong></div>
    </div>
    <?php
      $cardPrice = val($g['price'] ?? '', '');
      $cardRentDay = val($g['rental_rate_day'] ?? '', '');
      $cardRentMonth = val($g['rental_rate_month'] ?? '', '');
      $cardLt = val($g['listing_type'] ?? '', 'ရောင်း / ငှား');
    ?>
    <?php if ($cardPrice !== '-' || $cardRentDay !== '-' || $cardRentMonth !== '-'): ?>
      <div class="gen-card-rates">
        <?php if ($cardPrice !== '-' && $cardLt !== 'ငှားရန်'): ?>
          <span class="rate-chip chip-sale"><i class="bi bi-tag-fill"></i> <?= h($cardPrice) ?></span>
        <?php endif; ?>
        <?php if (($cardRentDay !== '-' || $cardRentMonth !== '-') && !in_array($cardLt, ['ရောင်းရန်', 'ရောင်းချလိုသော'], true)): ?>
          <span class="rate-chip chip-rent"><i class="bi bi-calendar2-week"></i> <?= h($cardRentDay !== '-' ? $cardRentDay : $cardRentMonth) ?></span>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <div class="gen-foot">
      <span class="gen-type"><?= h($cardLt) ?></span>
      <a href="<?= h(url('detail.php?id=' . (int)$g['id'])) ?>" class="btn btn-dark btn-sm">အသေးစိတ် <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</article>
