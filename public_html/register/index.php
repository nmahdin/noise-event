<?php
$root = '../';
$title = 'پذیرش';
$pageLibs = ['qr.js'];
$pageScript = 'js/register.js';
require __DIR__ . '/../inc/top.php';
?>
<main id="main">
  <div class="narrow">
    <p class="crumbs"><a href="<?= $root ?>">صفحهٔ اول</a> ← پذیرش</p>

    <h1>پذیرش</h1>
    <p class="lead">این فرم برای <strong>خودت و همراهانت</strong> است. هر نفر یک کارت و کد جدا می‌گیرد.</p>

    <div class="notice warn">
      <b>کودک ۴ سال به بالا همراه داری؟</b>
      ثبت‌نام کودکان در «غرفه کودک» انجام می‌شود تا کارت و تحویلشان جدا ثبت شود.
      <a href="<?= $root ?>kids/">رفتن به غرفه کودک ←</a>
    </div>

    <form class="panel stacked" id="join" data-rsvp novalidate>
      <div class="grid2">
        <label class="field"><span>نام</span>
          <input type="text" name="first" autocomplete="given-name" required maxlength="45">
        </label>
        <label class="field"><span>نام خانوادگی</span>
          <input type="text" name="last" autocomplete="family-name" required maxlength="65">
        </label>
      </div>
      <label class="field"><span>شمارهٔ موبایل</span>
        <input type="tel" name="phone" inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxxx" required maxlength="20">
        <small>یک شماره برای کل ثبت‌نام کافی است؛ کارت‌ها بعد از ثبت روی همین شماره قابل بازیابی‌اند.</small>
      </label>

      <fieldset>
        <legend>همراهان</legend>
        <label class="field"><span>چند نفر همراه داری؟ (بدون خودت)</span>
          <input type="number" name="count" id="count" min="0" max="49" inputmode="numeric" value="0" required>
        </label>
        <small>هر همراه یک کارت و کد جدا می‌گیرد. کودک را در این فرم ثبت نکن؛ برای کودک از غرفه کودک استفاده کن.</small>
        <p><strong id="total">تعداد کل: ۱ نفر</strong></p>
      </fieldset>

      <button class="btn primary" type="submit">ثبت‌نام و دریافت کارت‌ها</button>
      <output role="status" aria-live="polite"></output>
    </form>

    <p><small>اطلاعات فقط برای هماهنگی و ورود به همین برنامه ذخیره می‌شود.</small></p>
  </div>

  <?php require __DIR__ . '/../inc/ticket.php'; ?>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
