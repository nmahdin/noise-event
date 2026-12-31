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
    <p class="lead">اگر قبلاً ثبت‌نام کرده‌اید، شمارهٔ موبایلی را که با آن ثبت‌نام کرده‌اید وارد کنید تا کارت‌ها دوباره نمایش داده شوند.</p>

    <form class="panel stacked" id="retrieve">
      <label class="field"><span>شمارهٔ موبایل ثبت‌نام</span>
        <input name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxxx" required>
        <small>همان شماره‌ای که هنگام ثبت‌نام وارد شده است. کد پذیرش لازم نیست؛ کارت سرپرست، همراهان و کودکان با هم نمایش داده می‌شوند.</small>
      </label>
      <button class="btn primary" type="submit">نمایش کارت‌ها</button>
      <output role="status" aria-live="polite" id="lookupStatus"></output>
    </form>

    <div class="notice">
      اگر شماره پیدا نشد، با برگزارکننده تماس بگیرید. برای ثبت‌نام تازه به
      <a href="<?= $root ?>register/">صفحهٔ پذیرش</a> مراجعه کنید.
    </div>
  </div>

  <?php require __DIR__ . '/../inc/ticket.php'; ?>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
