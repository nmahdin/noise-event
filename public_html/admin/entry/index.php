<?php
$root = '../../';
$title = 'پذیرش';
$page = 'entry';
$pageLibs = ['scan.js'];
$pageScript = 'admin/entry.js';
require __DIR__ . '/../inc/top.php';
?>
<h1>پذیرش</h1>
<p class="muted">این صفحه فقط برای ثبت ورود مهمان‌هاست. فهرست ثبت‌نام‌ها و پیگیری در بخش <a href="../">مهمان‌ها</a> و کودکان در <a href="../kids/">غرفه کودک</a> است.</p>

<form class="panel gate" id="gate">
  <label for="pin">رمز مدیریت</label>
  <div class="bar">
    <input id="pin" type="password" autocomplete="current-password" required placeholder="رمز مدیریت" style="flex:1 1 200px">
    <button type="submit">ورود</button>
  </div>
  <small>رمز در همین مرورگر و تا بسته شدن نشست نگه داشته می‌شود.</small>
  <output id="gateOutput" role="status" aria-live="polite"></output>
</form>

<div id="desk" hidden>
  <div class="tiles">
    <div class="tile"><b id="countIn">۰</b><span>حاضر شده</span></div>
    <div class="tile"><b id="countWait">۰</b><span>هنوز وارد نشده</span></div>
    <div class="tile"><b id="countPeople">۰</b><span>نفر با کارت</span></div>
    <div class="tile"><b id="countGuests">۰</b><span>مهمان بدون کد</span></div>
  </div>

  <div class="panel entry" id="entryPanel">
    <h2>ورود مهمان‌ها</h2>
    <form class="bar" id="check">
      <input aria-label="کد پذیرش" required maxlength="4" placeholder="A123" autocapitalize="characters" autocomplete="off">
      <button type="submit">ثبت ورود یک نفر</button>
      <button type="button" id="familyIn">ثبت ورود همهٔ خانواده</button>
      <button type="button" class="ghost" id="scan">اسکن با دوربین</button>
      <button type="button" class="ghost" onclick="document.getElementById('file').click()">خواندن عکس کارت</button>
      <input hidden type="file" accept="image/*" id="file">
    </form>
    <small>کد پذیرش یک حرف و سه رقم است. «ثبت ورود همهٔ خانواده» ثبت‌کننده و همهٔ همراهان یک کد را با یک کلیک وارد می‌کند؛ لازم نیست کارت‌ها را تک‌به‌تک اسکن کنی. کد سه‌رقمی مخصوص کودک است و این‌جا ثبت نمی‌شود.</small>
    <video id="preview" hidden muted playsinline></video>
    <output id="notice" role="status" aria-live="polite"></output>
    <h3>آخرین ورودها</h3>
    <ul class="recent" id="recent"></ul>
  </div>

  <div class="panel">
    <h2>ثبت مهمان بدون کد</h2>
    <form class="bar" id="guestForm">
      <input name="gfirst" aria-label="نام مهمان" required maxlength="64" placeholder="نام" autocomplete="off">
      <input name="glast" aria-label="نام خانوادگی مهمان" required maxlength="64" placeholder="نام خانوادگی" autocomplete="off">
      <label class="guest-inviter"><span>دعوت‌کننده</span>
        <select id="ginviter" aria-label="دعوت‌کننده"></select>
      </label>
      <button type="submit">ثبت مهمان</button>
    </form>
    <small>برای کسی که کارت و کد ندارد؛ فقط نام و نام خانوادگی لازم است. دعوت‌کننده را از فهرست انتخاب کن؛ گزینهٔ آخر «Z» یعنی دعوت عمومی و آزاد. ورود این مهمان همان لحظه ثبت می‌شود.</small>
    <output id="guestNotice" role="status" aria-live="polite"></output>
  </div>
</div>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
