<?php
$root = '../';
$title = 'کارت‌های من';
$pageLibs = ['qr.js'];
$pageScript = 'js/lookup.js';
require __DIR__ . '/../inc/top.php';
?>
<main id="main">
  <div class="narrow">

    <h1>کارت‌های من</h1>
    <p class="lead">اگر قبلاً ثبت‌نام کرده‌ای، فقط شمارهٔ موبایلی که با آن ثبت‌نام کردی را بزن تا کارت‌ها دوباره بیایند.</p>

    <form class="panel stacked" id="retrieve">
      <label class="field"><span>شمارهٔ موبایل ثبت‌نام</span>
        <input name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxxx" required>
        <small>همان شماره‌ای که هنگام ثبت‌نام وارد شد. کد پذیرش لازم نیست؛ کارت سرپرست و همراه‌ها و کودکان با هم نمایش داده می‌شوند.</small>
      </label>
      <button class="btn primary" type="submit">نمایش کارت‌ها</button>
      <output role="status" aria-live="polite" id="lookupStatus"></output>
    </form>

    <div class="notice">
      اگر شماره را پیدا نمی‌کنی، با برگزارکننده تماس بگیر. برای ثبت‌نام تازه به
      <a href="<?= $root ?>register/">پذیرش</a> برو.
    </div>
  </div>

  <?php require __DIR__ . '/../inc/ticket.php'; ?>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
