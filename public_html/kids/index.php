<?php
$root = '../';
$title = 'غرفه کودک';
$pageLibs = ['qr.js'];
$pageScript = 'js/kids.js';
require __DIR__ . '/../inc/top.php';
?>
<main id="main">
  <div class="narrow">
    <p class="crumbs"><a href="<?= $root ?>">صفحهٔ اول</a> ← غرفه کودک</p>

    <h1>غرفه کودک</h1>
    <p class="lead">ویژهٔ کودکان <strong>۴ سال به بالا</strong>. سرپرست همراه کودکان ثبت‌نام می‌کند و تحویل کودک فقط با حضور خود او انجام می‌شود.</p>

    <div class="notice">
      <b>همه با هم، یک ثبت‌نام.</b>
      سرپرست، همراهان و کودکان در همین فرم ثبت می‌شوند؛ هر نفر کارت و کد جدا می‌گیرد.
      <a href="<?= $root ?>register/">اگر کودک همراه نداری، از پذیرش استفاده کن ←</a>
    </div>

    <div class="panel">
      <h2>قواعد غرفه</h2>
      <ul>
        <li>کد کودک سه‌رقمی است و فقط برای ورود، تحویل و پروندهٔ غرفه به کار می‌رود.</li>
        <li>ورود و تحویل کودک با بررسی حضوری سرپرست ثبت می‌شود.</li>
        <li>کودک زیر ۴ سال: لطفاً همراه خودت بمان؛ غرفه برای او نیست.</li>
      </ul>
    </div>

    <form class="panel stacked" id="kids" data-rsvp novalidate>
      <fieldset>
        <legend>سرپرست</legend>
        <div class="grid2">
          <label class="field"><span>نام سرپرست</span>
            <input type="text" name="first" autocomplete="given-name" required maxlength="45">
          </label>
          <label class="field"><span>نام خانوادگی</span>
            <input type="text" name="last" autocomplete="family-name" required maxlength="65">
          </label>
        </div>
        <label class="field"><span>شمارهٔ موبایل سرپرست</span>
          <input type="tel" name="phone" inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxxx" required maxlength="20">
          <small>کارت‌ها فقط با همین شماره و کد سرپرست بازیابی می‌شوند.</small>
        </label>
      </fieldset>

      <fieldset>
        <legend>همراهان سرپرست</legend>
        <label class="field"><span>چند نفر همراه داری؟ (بدون خودت و کودکان)</span>
          <input type="number" name="count" id="adults" min="0" max="49" inputmode="numeric" value="0">
        </label>
        <small>همراهان همراه سرپرست یکجا ثبت می‌شوند و هر نفر کارت و کد جدا می‌گیرد.</small>
      </fieldset>

      <fieldset>
        <legend>کودکان</legend>
        <label class="field"><span>چند کودک ۴ سال به بالا ثبت می‌کنی؟</span>
          <input type="number" name="kids" id="kidsCount" min="1" max="20" inputmode="numeric" value="1" required>
        </label>
        <div id="names"></div>
        <small>نام هر کودک روی کارت خودش چاپ می‌شود.</small>
      </fieldset>

      <label class="check">
        <input type="checkbox" id="agree" name="agree" required>
        <span>سرپرست این کودکان هستم، مشخصاتشان را درست وارد کردم و با ثبت‌نام آن‌ها برای غرفه کودک موافقم.</span>
      </label>

      <p><strong id="total">تعداد کل: ۱ سرپرست + ۱ کودک</strong></p>

      <button class="btn primary" type="submit">ثبت‌نام و دریافت کارت‌ها</button>
      <output role="status" aria-live="polite"></output>
    </form>

    <p><small>اطلاعات فقط برای هماهنگی، ورود و تحویل کودک در همین برنامه ذخیره می‌شود.</small></p>
  </div>

  <?php require __DIR__ . '/../inc/ticket.php'; ?>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
