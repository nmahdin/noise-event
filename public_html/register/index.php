<?php
$root = '../';
$title = 'پذیرش';
$pageLibs = ['qr.js'];
$pageScript = 'js/register.js';
require __DIR__ . '/../inc/top.php';
?>
<main id="main">
  <div class="narrow">
    <h1>پذیرش</h1>
    <p class="lead">این فرم برای <strong>خودت، همراهانت و کودکانت</strong> است. هر نفر یک کارت و کد جدا می‌گیرد.</p>

    <form class="panel stacked" id="join" data-rsvp novalidate>
      <fieldset>
        <legend>خودم</legend>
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
      </fieldset>

      <fieldset>
        <legend>همراهان</legend>
        <label class="field"><span>چند نفر همراه داری؟ (بدون خودت و کودکان)</span>
          <input type="number" name="count" id="count" min="0" max="49" inputmode="numeric" value="0" required>
        </label>
        <small>هر همراه یک کارت و کد جدا می‌گیرد.</small>
      </fieldset>

      <fieldset>
        <legend>کودکان ۴ سال به بالا</legend>
        <label class="field"><span>چند کودک ثبت می‌کنی؟</span>
          <input type="number" name="kids" id="kidsCount" min="0" max="20" inputmode="numeric" value="0">
        </label>
        <div id="names"></div>
        <small>کد کودک سه‌رقمی است و فقط در غرفه کودک برای ورود و تحویل به کار می‌رود. کودک زیر ۴ سال را ثبت نکن؛ همراه خودت بماند.</small>
      </fieldset>

      <label class="check" id="agreeWrap" hidden>
        <input type="checkbox" id="agree" name="agree">
        <span>سرپرست این کودکان هستم و مشخصاتشان را درست وارد کردم.</span>
      </label>

      <div class="count-box">
        <p><strong id="total">تعداد کل: ۱ نفر</strong></p>
        <p><small id="breakdown">فقط خودت</small></p>
      </div>

      <button class="btn primary" type="submit">ثبت‌نام و دریافت کارت‌ها</button>
      <output role="status" aria-live="polite"></output>
    </form>

    <p><small>اطلاعات فقط برای هماهنگی، ورود و تحویل کودک در همین برنامه ذخیره می‌شود.</small></p>
  </div>

  <?php require __DIR__ . '/../inc/ticket.php'; ?>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
