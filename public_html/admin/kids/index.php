<?php
$root = '../../';
$title = 'غرفه کودک';
$page = 'kids';
$pageLibs = ['scan.js'];
$pageScript = 'admin/kids.js';
require __DIR__ . '/../inc/top.php';
?>
<h1>غرفه کودک</h1>
<p class="muted">کودکان ۴ تا ۱۰ سال در این صفحه ثبت و تحویل می‌شوند. ثبت‌کننده و همراهان او در بخش <a href="../">پذیرش</a> هستند.</p>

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
    <div class="tile" title="همهٔ کودکانی که در فهرست فعلی هستند"><b id="countKids">۰</b><span>کودک ثبت‌شده</span></div>
    <div class="tile" title="ورود کودک به برنامه (در پذیرش یا همین‌جا) ثبت شده است"><b id="countEvent">۰</b><span>وارد برنامه</span></div>
    <div class="tile" title="کودک تحویل غرفه داده شده و هنوز تحویل گرفته نشده است"><b id="countIn">۰</b><span>داخل غرفه</span></div>
    <div class="tile" title="کودک از غرفه تحویل گرفته شده؛ ورودش به برنامه محفوظ است"><b id="countOut">۰</b><span>تحویل از غرفه</span></div>
  </div>

  <div class="panel">
    <h2>ثبت ورود و تحویل کودک</h2>
    <form class="bar" id="check">
      <input aria-label="کد کودک" required maxlength="4" placeholder="123" inputmode="numeric" autocomplete="off">
      <button type="submit">باز کردن پرونده</button>
      <button type="button" class="ghost" id="scan">اسکن با دوربین</button>
      <button type="button" class="ghost" onclick="document.getElementById('file').click()">خواندن عکس کارت</button>
      <input hidden type="file" accept="image/*" id="file">
    </form>
    <small>کد کودک سه رقم است. ورود کودک به برنامه با ورودش به غرفه جدا ثبت می‌شود: ممکن است کودک وارد برنامه شده باشد ولی هنوز به غرفه نیامده، یا از غرفه تحویل گرفته شده باشد و همچنان در برنامه باشد.</small>
    <video id="preview" hidden muted playsinline></video>
    <output id="notice" role="status" aria-live="polite"></output>
  </div>

  <div class="panel">
    <h2>ثبت کودک مهمان</h2>
    <form class="form-row" id="guestKid">
      <label class="field"><span>نام کودک</span>
        <input name="kfirst" required maxlength="64" placeholder="نام" autocomplete="off">
      </label>
      <label class="field"><span>نام خانوادگی کودک</span>
        <input name="klast" required maxlength="64" placeholder="نام خانوادگی" autocomplete="off">
      </label>
      <div class="field">
        <span>جنسیت کودک</span>
        <div class="choices" role="radiogroup" aria-label="جنسیت کودک">
          <label class="choice"><input type="radio" name="kgender" value="f" required><span>دختر</span></label>
          <label class="choice"><input type="radio" name="kgender" value="m" required><span>پسر</span></label>
        </div>
      </div>
      <label class="field"><span>شمارهٔ تماس همراه</span>
        <input name="kphone" required maxlength="14" inputmode="numeric" placeholder="09121234567" autocomplete="off">
      </label>
      <div class="field field-action">
        <span aria-hidden="true">&nbsp;</span>
        <button type="submit">ثبت کودک مهمان</button>
      </div>
    </form>
    <small>برای کودکی که از پیش ثبت‌نام نشده است. نام و نام خانوادگی کودک، دختر یا پسر بودن او و شمارهٔ تماس همراه را وارد کنید؛ کد سه‌رقمی خودکار ساخته می‌شود و پس از ثبت می‌توانید ورود یا تحویل او را در همین صفحه ثبت کنید. اگر همین شماره پیش‌تر پرونده داشته باشد، کودک به همان پرونده افزوده می‌شود.</small>
    <output id="guestKidNotice" role="status" aria-live="polite"></output>
  </div>

  <div class="panel">
    <div class="bar">
      <input type="search" id="search" aria-label="جست‌وجو" placeholder="نام کودک، کد یا سرپرست">
      <select id="room" aria-label="وضعیت کودک">
        <option value="">همهٔ کودکان</option>
        <option>وارد برنامه نشده</option>
        <option>به غرفه نیامده</option>
        <option>داخل غرفه</option>
        <option>تحویل از غرفه</option>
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
            <th>کودک</th><th>کد</th><th>ورود به برنامه</th><th>وضعیت غرفه</th><th>سرپرست</th><th>موبایل</th>
            <th>ساعت ورود</th><th>ساعت غرفه</th><th>عملیات</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<dialog id="dialog">
  <h2 id="dlgName"></h2>
  <p id="dlgState"></p>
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
<?php require __DIR__ . '/../inc/bottom.php'; ?>
