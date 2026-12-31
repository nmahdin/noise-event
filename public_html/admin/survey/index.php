<?php
$root = '../../';
$title = 'نظرسنجی';
$page = 'survey';
$pageLibs = ['admin/exceljs.min.js'];
$pageScript = 'admin/survey.js';
require __DIR__ . '/../inc/top.php';
?>
<h1>نظرسنجی</h1>
<p class="muted">سؤال‌ها را در همین صفحه می‌سازید، نظرسنجی را باز و بسته می‌کنید و نتیجه‌ها را می‌بینید. نشانی عمومی نظرسنجی <code>/survey/</code> است.</p>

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
  <div class="panel">
    <h2>وضعیت نظرسنجی</h2>
    <div class="switch-list">
      <div class="switch">
        <label>
          <input type="checkbox" role="switch" id="open">
          <span>نظرسنجی باز است</span>
        </label>
        <small>وقتی خاموش باشد، صفحهٔ <code>/survey/</code> پیام «نظرسنجی بسته است» نشان می‌دهد و سرور پاسخ تازه را رد می‌کند. بستن نظرسنجی روی ثبت‌نام و پذیرش اثری ندارد.</small>
      </div>
    </div>
    <div class="bar">
      <button type="button" id="saveOpen">ذخیرهٔ وضعیت</button>
      <button type="button" class="ghost" id="reload">بازخوانی از سرور</button>
    </div>
    <div class="share">
      <input type="text" id="surveyUrl" readonly aria-label="لینک عمومی نظرسنجی">
      <button type="button" class="ghost" id="copyUrl">کپی لینک</button>
      <a class="btn small ghost" id="openUrl" href="../../survey/" target="_blank" rel="noopener">باز کردن</a>
    </div>
    <output id="surveyNotice" role="status" aria-live="polite"></output>
  </div>

  <div class="tiles">
    <div class="tile"><b id="countAnswers">۰</b><span>پاسخ ثبت‌شده</span></div>
    <div class="tile"><b id="avgAll">—</b><span>میانگین امتیازها</span></div>
    <div class="tile"><b id="countCode">۰</b><span>با کد پذیرش</span></div>
    <div class="tile"><b id="countAnon">۰</b><span>بی‌نام</span></div>
  </div>

  <div class="panel">
    <h2>سؤال‌ها</h2>
    <div class="bar">
      <button type="button" id="newQuestion">افزودن سؤال</button>
      <small>برای سؤال چندگزینه‌ای دست‌کم دو گزینه بنویسید و آن‌ها را با «،» جدا کنید. حداکثر ۲۰ سؤال.</small>
    </div>
    <div id="questionList" class="q-list"></div>
    <output id="questionNotice" role="status" aria-live="polite"></output>

    <dialog id="questionDialog" aria-labelledby="questionDialogTitle">
      <h2 id="questionDialogTitle">سؤال تازه</h2>
      <form id="addQuestion" class="dialog-form" novalidate>
        <label class="field"><span>نوع سؤال</span>
          <select id="kind">
            <option value="rating">امتیاز ۱ تا ۵</option>
            <option value="choice">چندگزینه‌ای</option>
            <option value="text">متن آزاد</option>
          </select>
        </label>
        <label class="field"><span>متن سؤال</span>
          <input id="prompt" type="text" maxlength="160" placeholder="مثلاً: پذیرش چقدر روان بود؟">
        </label>
        <label class="field" id="optionsField" hidden><span>گزینه‌ها</span>
          <input id="options" type="text" maxlength="300" placeholder="پذیرش، غرفه کودک، فضای رویداد">
          <small>دست‌کم دو گزینه و جدا شده با «،».</small>
        </label>
        <label class="check"><input type="checkbox" id="required"><span>پاسخ اجباری</span></label>
        <div class="bar">
          <button type="submit" id="addQuestionBtn">ذخیرهٔ سؤال</button>
          <button type="button" class="ghost" id="cancelEdit">انصراف</button>
        </div>
        <output id="formNotice" role="status" aria-live="polite"></output>
      </form>
    </dialog>
  </div>

  <div class="panel">
    <h2>نتیجه‌ها</h2>
    <p class="muted">هر نمودار از پاسخ‌های ثبت‌شده ساخته می‌شود؛ با کم شدن پاسخ‌ها همه‌چیز خودکار به‌روز می‌شود.</p>
    <div id="results"></div>
  </div>

  <div class="panel">
    <div class="bar">
      <input type="search" id="search" aria-label="جست‌وجو" placeholder="کد پذیرش یا متن پاسخ">
      <select id="who" aria-label="نوع پاسخ‌دهنده">
        <option value="">همهٔ پاسخ‌ها</option>
        <option value="code">با کد پذیرش</option>
        <option value="anon">بی‌نام</option>
      </select>
      <button type="button" id="refresh">تازه‌سازی</button>
      <button type="button" class="ghost" id="export">اکسل نظرسنجی</button>
    </div>
    <p id="summary" class="muted"></p>
    <div class="scroll">
      <table class="data" id="answersTable">
        <thead></thead>
        <tbody></tbody>
      </table>
    </div>
    <output id="notice" role="status" aria-live="polite"></output>
  </div>
</div>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
