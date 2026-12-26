<?php
$root = '../../';
$title = 'تنظیمات ثبت‌نام';
$page = 'settings';
$pageScript = 'admin/settings.js';
require __DIR__ . '/../inc/top.php';
?>
<h1>تنظیمات ثبت‌نام</h1>
<p class="muted">از این صفحه می‌توانید ثبت‌نام تازه را ببندید. کارهای پذیرش، غرفه و بازیابی کارت‌های قبلی در هر حالت کار می‌کنند.</p>

<form class="panel gate" id="gate">
  <label for="pin">رمز مدیریت</label>
  <div class="bar">
    <input id="pin" type="password" autocomplete="current-password" required placeholder="رمز مدیریت" style="flex:1 1 200px">
    <button type="submit">ورود</button>
  </div>
  <small>رمز در همین مرورگر و تا بسته شدن نشست نگه داشته می‌شود؛ بین بخش‌های مدیریت دوباره پرسیده نمی‌شود.</small>
  <output id="gateOutput" role="status" aria-live="polite"></output>
</form>

<div id="desk" hidden>
  <p class="muted">وضعیت فعلی: <b id="currentMode">—</b></p>

  <form class="panel" id="settings">
    <h2>بستن ثبت‌نام</h2>
    <div class="switch-list">
      <div class="switch">
        <label>
          <input type="checkbox" id="full">
          <span>تکمیل ظرفیت</span>
        </label>
        <small>برای وقتی که ظرفیت یا شمارهٔ کارت‌ها به پایان رسیده است. صفحه‌های ثبت‌نام پیام «ظرفیت تکمیل شده است» نشان می‌دهند و ثبت‌نام تازه پذیرفته نمی‌شود.</small>
      </div>
      <div class="switch">
        <label>
          <input type="checkbox" id="ended">
          <span>پایان برنامه</span>
        </label>
        <small>برای بعد از پایان رویداد. بر تکمیل ظرفیت اولویت دارد و پیام «برنامه به پایان رسیده است» نمایش داده می‌شود.</small>
      </div>
    </div>
    <div class="bar">
      <button type="submit">ذخیرهٔ تنظیمات</button>
      <button type="button" class="ghost" id="reload">بازخوانی از سرور</button>
    </div>
    <output id="notice" role="status" aria-live="polite"></output>
  </form>

  <div class="notice">
    ثبت‌نام بسته هم یعنی: صفحه‌های پذیرش و غرفه کودک دکمهٔ ثبت را غیرفعال نشان می‌دهند و سرور هم درخواست تازه را رد می‌کند. ثبت ورود، تحویل کودک و بازیابی کارت‌های قبلی قطع نمی‌شود.
  </div>
</div>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
