<?php
$title = 'غرفه کودک';
$page = 'kids';
$pageLibs = ['./exceljs.min.js', '../scan.js'];
$pageScript = './kids.js';
require __DIR__ . '/inc/top.php';
?>
<h1>غرفه کودک</h1>
<p class="muted">این صفحه فقط برای <b>کودکان ۴ سال به بالا</b> است. ثبت‌کننده و همراهان بزرگسال در <a href="./index.php">پذیرش اصلی</a> ثبت می‌شوند.</p>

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
  <div class="tiles">
    <div class="tile"><b id="countKids">۰</b><span>کودک ثبت‌شده</span></div>
    <div class="tile"><b id="countIn">۰</b><span>داخل غرفه</span></div>
    <div class="tile"><b id="countOut">۰</b><span>تحویل شده</span></div>
    <div class="tile"><b id="countNone">۰</b><span>وارد نشده</span></div>
  </div>

  <div class="panel">
    <div class="row">
      <h2>ثبت ورود و تحویل کودک</h2>
      <button type="button" class="ghost" id="exit">خروج از حساب</button>
    </div>
    <form class="bar" id="check">
      <input aria-label="کد کودک" required maxlength="3" placeholder="123" inputmode="numeric" autocomplete="off">
      <button type="submit">باز کردن پرونده</button>
      <button type="button" class="ghost" id="scan">اسکن با دوربین</button>
      <button type="button" class="ghost" onclick="document.getElementById('file').click()">خواندن عکس کارت</button>
      <input hidden type="file" accept="image/*" id="file">
    </form>
    <small>کد کودک سه رقم است. با باز کردن پرونده، هویت سرپرست را حضوری بررسی کنید و بعد ورود یا تحویل را ثبت کنید.</small>
    <video id="preview" hidden muted playsinline></video>
    <output id="notice" role="status" aria-live="polite"></output>
  </div>

  <div class="panel">
    <div class="bar">
      <input type="search" id="search" aria-label="جست‌وجو" placeholder="نام کودک، کد یا سرپرست">
      <select id="room" aria-label="وضعیت کودک">
        <option value="">همهٔ کودکان</option>
        <option>داخل غرفه</option>
        <option>وارد نشده</option>
        <option>تحویل شده</option>
      </select>
      <select id="date" aria-label="تاریخ ثبت"></select>
      <button type="button" id="refresh">تازه‌سازی</button>
      <button type="button" class="ghost" id="export">اکسل غرفه کودک</button>
    </div>
    <p id="summary" class="muted"></p>
    <div class="scroll">
      <table class="data">
        <thead>
          <tr>
            <th>کودک</th><th>کد</th><th>وضعیت</th><th>سرپرست</th><th>موبایل</th>
            <th>ساعت ورود</th><th>ساعت تحویل</th><th>عملیات</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<dialog id="dialog">
  <h2 id="dlgName"></h2>
  <p id="dlgGuardian"></p>
  <small id="dlgHistory"></small>
  <form id="handover" style="margin-block-start:14px">
    <label class="check">
      <input id="verified" type="checkbox" required>
      <span>هویت سرپرست و ارتباط او با کودک را حضوری بررسی کردم.</span>
    </label>
    <small>در صورت مغایرت یا نبود سرپرست، کودک را تحویل ندهید.</small>
    <div class="bar">
      <button type="submit" id="move">ثبت</button>
      <button type="button" class="ghost" id="close">بستن</button>
    </div>
  </form>
</dialog>
<?php require __DIR__ . '/inc/bottom.php'; ?>
