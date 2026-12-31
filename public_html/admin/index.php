<?php
$root = '../';
$title = 'مهمان‌ها';
$page = 'admission';
$pageLibs = [];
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
    <div class="tile" title="تعداد پرونده؛ هر شمارهٔ ثبت‌شده یک ثبت‌نام است، حتی اگر همراه و کودک داشته باشد."><b id="countSignups">۰</b><span>ثبت‌نام</span></div>
    <div class="tile" title="همهٔ کسانی که قرار است بیایند: سرپرست + همراه + کودک."><b id="countExpected">۰</b><span>افراد</span></div>
    <div class="tile" title="سرپرست‌ها و همراه‌ها، یعنی بزرگسال‌هایی که کد کارت دارند."><b id="countAdults">۰</b><span>بزرگسال</span></div>
    <div class="tile" title="کودکان ثبت‌شده؛ ورودشان در غرفهٔ کودک ثبت می‌شود."><b id="countKids">۰</b><span>کودک</span></div>
    <div class="tile" title="همهٔ حاضرها؛ کودکانِ واردشدهٔ غرفه هم شمرده می‌شوند."><b id="countIn">۰</b><span>حاضر شده</span></div>
  </div>
  <p><small id="rsvpMode"></small></p>

  <div class="panel">
    <div class="bar">
      <input type="search" id="search" aria-label="جست‌وجو" placeholder="نام، شماره یا کد">
      <select id="date" aria-label="تاریخ ثبت"></select>
      <select id="ref" aria-label="دعوت‌کننده"></select>
      <select id="status" aria-label="وضعیت">
        <option value="">همهٔ وضعیت‌ها</option>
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
            <th>نام</th><th>کد</th><th>شماره</th><th>وضعیت</th><th>تاریخ ثبت</th>
            <th>ساعت ورود</th><th>نوع</th><th>کودکان</th><th>دعوت‌کننده</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
    <output id="notice" role="status" aria-live="polite"></output>
  </div>

  <div class="panel report-panel" id="reportPanel">
    <div class="report-head">
      <h2>گزارش دعوت‌کننده‌ها</h2>
      <div class="report-tools">
        <button class="btn ghost" id="reportExcel" type="button">اکسل گزارش</button>
      </div>
    </div>
    <p id="inviterNote" class="muted"></p>
    <div class="report-chart" id="reportChart"></div>
    <div class="scroll">
      <table class="data compact" id="inviterReport">
        <thead>
          <tr>
            <th data-key="name" class="sortable" aria-sort="none">دعوت‌کننده</th>
            <th data-key="everyone" class="sortable" aria-sort="descending" title="همهٔ کسانی که با این دعوت‌کننده قرار است بیایند: سرپرست + همراه + کودک">افراد</th>
            <th data-key="women" class="sortable" aria-sort="none" title="سرپرست‌ها و همراهان خانم">خانم</th>
            <th data-key="men" class="sortable" aria-sort="none" title="سرپرست‌ها و همراهان آقا">آقا</th>
            <th data-key="girls" class="sortable" aria-sort="none" title="کودکان دختر">دختر</th>
            <th data-key="boys" class="sortable" aria-sort="none" title="کودکان پسر">پسر</th>
            <th data-key="present" class="sortable" aria-sort="none" title="همهٔ کسانی که وارد شده‌اند، همراه کودکان">حاضر</th>
            <th data-key="absent" class="sortable" aria-sort="none" title="همهٔ کسانی که وارد نشده‌اند، همراه کودکان">وارد نشده</th>
            <th data-key="adultShare" class="sortable" aria-sort="none" title="حاضر تقسیم بر بزرگسالان این دعوت">حضور بزرگسال</th>
            <th data-key="kidShare" class="sortable" aria-sort="none" title="حاضر تقسیم بر کودکان این دعوت">حضور کودک</th>
            <th data-key="shareTotal" class="sortable" aria-sort="none" title="سهم این دعوت از کل افراد فهرست">سهم از کل</th>
            <th data-key="share" class="sortable" aria-sort="none" title="حاضر تقسیم بر افراد">نسبت حضور</th>
            <th data-key="diff" class="sortable" aria-sort="none" title="اختلاف با میانگین حضور کل">نسبت به میانگین</th>
            <th title="متن آمادهٔ پیگیری برای ارسال به دعوت‌کننده">پیام</th>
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
