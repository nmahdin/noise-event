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
    <form class="bar align" id="check">
      <label class="inline-field"><span>کد پذیرش</span>
        <input aria-label="کد پذیرش" required maxlength="4" placeholder="A123" autocapitalize="characters" autocomplete="off">
      </label>
      <button type="submit">ثبت ورود</button>
      <button type="button" class="ghost" id="scan">اسکن با دوربین</button>
      <button type="button" class="ghost" onclick="document.getElementById('file').click()">خواندن عکس کارت</button>
      <input hidden type="file" accept="image/*" id="file">
    </form>
    <small>کد را وارد کنید و «ثبت ورود» را بفشارید. اگر کد متعلق به یک نفر تنها باشد، همان لحظه ثبت می‌شود؛ اگر سرپرست همراه یا کودک داشته باشد، پنجره‌ای باز می‌شود تا حضور هر نفر را تعیین کنید.</small>

    <dialog id="familyDialog" aria-labelledby="familyTitle">
      <h2 id="familyTitle">ثبت ورود</h2>
      <p class="muted" id="familyNote"></p>
      <ul class="entry-people" id="familyList"></ul>
      <div class="bar align">
        <button type="button" id="familyConfirm">ثبت ورود</button>
        <button type="button" class="ghost" id="familyCancel">انصراف</button>
      </div>
      <output id="familyOutput" role="status" aria-live="polite"></output>
    </dialog>
    <video id="preview" hidden muted playsinline></video>

    <div class="entry-search" id="searchPanel">
      <h3>جست‌وجوی نام</h3>
      <label class="inline-field"><span>نام، نام خانوادگی یا شمارهٔ تماس</span>
        <input id="findName" type="search" placeholder="مثلاً سارا، احمدی یا ۰۹۱۲" autocomplete="off" enterkeyhint="go">
      </label>
      <small id="findHint">فهرست همان لحظه فیلتر می‌شود؛ نام و شماره با هم جست‌وجو می‌شوند. دکمهٔ «ثبت ورود» هر ردیف را بفشارید، یا کلید Enter را بزنید تا ورود نخستین نتیجه ثبت شود.</small>
      <ul class="find-list" id="findList"></ul>
      <output id="findOutput" role="status" aria-live="polite"></output>
    </div>
    <output id="notice" role="status" aria-live="polite"></output>
    <h3>۷ ورود آخر</h3>
    <ul class="recent" id="recent"></ul>
  </div>

  <div class="panel">
    <h2>ثبت مهمان بدون کد</h2>
    <form class="form-row" id="guestForm">
      <label class="field"><span>نام</span>
        <input name="gfirst" required maxlength="64" placeholder="نام مهمان" autocomplete="off">
      </label>
      <label class="field"><span>نام خانوادگی</span>
        <input name="glast" required maxlength="64" placeholder="نام خانوادگی مهمان" autocomplete="off">
      </label>
      <div class="field">
        <span>جنسیت مهمان</span>
        <div class="choices" role="radiogroup" aria-label="جنسیت مهمان">
          <label class="choice"><input type="radio" name="ggender" value="f" required><span>خانم</span></label>
          <label class="choice"><input type="radio" name="ggender" value="m" required><span>آقا</span></label>
        </div>
      </div>
      <label class="field"><span>دعوت‌کننده</span>
        <select id="ginviter" aria-label="دعوت‌کننده"></select>
      </label>
      <div class="field field-action">
        <span aria-hidden="true">&nbsp;</span>
        <button type="submit">ثبت مهمان</button>
      </div>
    </form>
    <small>برای کسی که کارت و کد ندارد؛ نام و نام خانوادگی و خانم/آقا لازم است. دعوت‌کننده را از فهرست انتخاب کنید؛ گزینهٔ آخر «Z» یعنی دعوت عمومی و آزاد. ورود این مهمان همان لحظه ثبت می‌شود.</small>
    <output id="guestNotice" role="status" aria-live="polite"></output>
  </div>
</div>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
