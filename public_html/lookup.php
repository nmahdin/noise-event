<?php
$page = 'lookup';
$title = 'کارت‌های من';
$pageLibs = ['./qr.js'];
$pageScript = './js/lookup.js';
require __DIR__ . '/inc/top.php';
?>
<main id="main">
  <div class="narrow">
    <h1>کارت‌های من</h1>
    <p class="lead">اگر قبلاً ثبت‌نام کرده‌ای، با کد کارت و همان شمارهٔ موبایل، کارت‌ها را دوباره بگیر.</p>

    <form class="panel stacked" id="retrieve">
      <label class="field"><span>کد کارت سرپرست یا ثبت‌کننده</span>
        <input name="code" maxlength="4" placeholder="A123" required autocapitalize="characters" autocomplete="off">
        <small>کد بزرگسال یک حرف و سه رقم است. کد سه‌رقمی مخصوص کودک است و اینجا کار نمی‌کند؛ کارت سرپرست را وارد کن.</small>
      </label>
      <label class="field"><span>شمارهٔ موبایل ثبت‌نام</span>
        <input name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxxx" required>
      </label>
      <button class="btn primary" type="submit">نمایش کارت‌ها</button>
      <output role="status" aria-live="polite" id="lookupStatus"></output>
    </form>

    <div class="notice">
      اگر شماره یا کد را پیدا نمی‌کنی، با برگزارکننده تماس بگیر. برای ثبت‌نام تازه به
      <a href="./register.php">پذیرش عمومی</a> یا <a href="./kids.php">غرفه کودک</a> برو.
    </div>
  </div>

  <?php require __DIR__ . '/inc/ticket.php'; ?>
</main>
<?php require __DIR__ . '/inc/bottom.php'; ?>
