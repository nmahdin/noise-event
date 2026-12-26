<?php
$title = 'لینک‌های دعوت';
$page = 'invite';
$pageScript = './invite.js';
require __DIR__ . '/inc/top.php';
?>
<h1>لینک‌های اختصاصی دعوت</h1>
<p class="muted">هر دعوت‌کننده یک حرف ثابت دارد و لینکش به شکل <code>invite.php?ref=A</code> است. ثبت‌نام هر نفر با همان حرف به دعوت‌کننده‌اش وصل می‌شود. حرف <b>Z</b> برای دعوت عمومی و بدون نام است.</p>

<form class="panel gate" id="gate">
  <label for="pin">رمز مدیریت</label>
  <div class="bar">
    <input id="pin" type="password" autocomplete="current-password" required placeholder="رمز مدیریت" style="flex:1 1 200px">
    <button type="submit">ورود</button>
  </div>
  <small>رمز در همین مرورگر و تا بسته شدن نشست نگه داشته می‌شود؛ بین سه صفحهٔ مدیریت دوباره پرسیده نمی‌شود.</small>
  <output id="gateOutput" role="status" aria-live="polite"></output>
</form>

<div id="desk" hidden>
  <div class="panel">
    <div class="row">
      <h2>ساخت لینک تازه</h2>
      <button type="button" class="ghost" id="exit">خروج از حساب</button>
    </div>
    <form class="bar" id="make">
      <input id="label" type="text" required minlength="2" maxlength="65" placeholder="نام دعوت‌کننده" style="flex:1 1 220px">
      <select id="letter" aria-label="حرف اختصاصی"></select>
      <button type="submit">ساخت لینک</button>
    </form>
    <small id="lettersNote"></small>
    <output id="notice" role="status" aria-live="polite"></output>
  </div>

  <div class="panel">
    <h2>لینک‌های ساخته‌شده</h2>
    <small>لینک هر دعوت‌کننده را کپی کنید و برای خودش بفرستید. او می‌تواند همان لینک را برای مهمان‌هایش بفرستد.</small>
    <div class="links-list" id="list"></div>
  </div>
</div>
<?php require __DIR__ . '/inc/bottom.php'; ?>
