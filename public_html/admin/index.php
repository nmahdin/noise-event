<?php
$root = '../';
$title = 'مهمان‌ها';
$page = 'admission';
$pageLibs = ['admin/exceljs.min.js'];
$pageScript = 'admin/admission.js';
require __DIR__ . '/inc/top.php';
?>
<h1>مهمان‌ها</h1>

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
    <div class="tile" title="هر پرونده (هر شمارهٔ ثبت‌شده) یک ثبت‌نام است، حتی اگر همراه داشته باشد."><b id="countSignups">۰</b><span>ثبت‌نام</span></div>
    <div class="tile" title="ثبت‌کننده + همراهان: کسانی که کد کارت دارند. کودکان این‌جا نمی‌آیند."><b id="countPeople">۰</b><span>نفر با کارت</span></div>
    <div class="tile" title="همهٔ حاضرها؛ کودکانِ واردشدهٔ غرفه هم شمرده می‌شوند."><b id="countIn">۰</b><span>حاضر شده</span></div>
    <div class="tile" title="کودکان ثبت‌شده در پرونده‌ها؛ ورودشان در غرفهٔ کودک ثبت می‌شود."><b id="countKids">۰</b><span>کودک ثبت‌شده</span></div>
  </div>
  <p><small id="rsvpMode"></small></p>

  <div class="panel">
    <div class="bar">
      <input type="search" id="search" aria-label="جست‌وجو" placeholder="نام، شماره یا کد">
      <select id="date" aria-label="تاریخ ثبت"></select>
      <select id="ref" aria-label="دعوت‌کننده"></select>
      <select id="status" aria-label="وضعیت پیگیری">
        <option value="">همهٔ پیگیری‌ها</option>
      </select>
      <select id="presence" aria-label="وضعیت حضور">
        <option value="">همهٔ مهمان‌ها</option>
        <option value="in">فقط حاضران</option>
        <option value="out">فقط واردنشده‌ها</option>
      </select>
      <button type="button" id="refresh">تازه‌سازی</button>
      <button type="button" class="ghost" id="export">اکسل پذیرش</button>
    </div>
    <p id="summary" class="muted"></p>
    <div class="scroll">
      <table class="data">
        <thead>
          <tr>
            <th>نام</th><th>کد</th><th>شماره</th><th>پیگیری</th><th>تاریخ ثبت</th>
            <th>ساعت ورود</th><th>نوع</th><th>کودکان</th><th>دعوت‌کننده</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
    <output id="notice" role="status" aria-live="polite"></output>
  </div>

  <div class="panel report-panel" id="reportPanel">
    <h2>گزارش دعوت‌کننده‌ها</h2>
    <p id="inviterNote" class="muted"></p>
    <div class="scroll">
      <table class="data compact" id="inviterReport">
        <thead>
          <tr>
            <th>دعوت‌کننده</th>
            <th title="تعداد پرونده‌ها (هر شمارهٔ ثبت‌شده یک ثبت‌نام است)">ثبت‌نام</th>
            <th title="ثبت‌کننده + همراهان؛ کودکان این‌جا نیستند">نفر</th>
            <th title="همهٔ کسانی که وارد شده‌اند، همراه کودکان">حاضر</th>
            <th title="همهٔ کسانی که وارد نشده‌اند، همراه کودکان">وارد نشده</th>
            <th title="کودکان ثبت‌شده در پرونده‌های این دعوت‌کننده">کودک</th>
            <th title="حاضر تقسیم بر (نفر + کودک)">نسبت حضور</th>
          </tr>
        </thead>
        <tbody></tbody>
        <tfoot></tfoot>
      </table>
    </div>
    <output id="reportNotice" role="status" aria-live="polite"></output>
  </div>
</div>
<?php require __DIR__ . '/inc/bottom.php'; ?>
