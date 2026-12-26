<?php
$root = '../';
$title = 'حراج توجه';
$pageScript = 'js/game.js';
require __DIR__ . '/../inc/top.php';
?>
<main id="main" class="game">
  <p class="crumbs"><a href="<?= $root ?>">صفحهٔ اول</a> ← بازی</p>

  <section id="intro">
    <h1>حراج توجه</h1>
    <p class="lead">سه اعلان پشت سر هم می‌آید. برای هر کدام از «بودجهٔ توجهت» پیشنهاد می‌دهی و می‌بینی چقدر از حواست را برده‌اند.</p>

    <div class="notice">
      <b>این فقط یک بازی است.</b> هیچ پولی رد و بدل نمی‌شود و ثبت‌نامت به بازی وابسته نیست.
    </div>

    <div class="panel">
      <h2>قانون بازی</h2>
      <ol>
        <li>بودجهٔ تو <strong>۱۰۰ واحد توجه</strong> است.</li>
        <li>سه اعلان می‌آید. برای هر اعلان یکی از پیشنهادها را انتخاب می‌کنی.</li>
        <li>هر اعلان یک <strong>قیمت پایهٔ مخفی</strong> دارد که تا بعد از پیشنهادت معلوم نمی‌شود.</li>
        <li>اگر پیشنهادت <strong>برابر یا بیشتر</strong> از قیمت پایه باشد، اعلان باز می‌شود و همان مبلغ پیشنهادت از بودجه کم می‌شود.</li>
        <li>اگر پیشنهادت <strong>کمتر</strong> باشد، اعلان بسته می‌ماند و چیزی از بودجه‌ات کم نمی‌شود.</li>
        <li>«رد می‌کنم» یعنی پیشنهاد ۰ واحد؛ همان بسته ماندن اعلان است.</li>
      </ol>
      <div class="actions">
        <button class="btn primary" id="start" type="button">شروع بازی</button>
        <a class="btn ghost" href="<?= $root ?>register/">رفتن به پذیرش</a>
      </div>
    </div>
  </section>

  <section id="play" hidden>
    <div class="step">
      <span id="stepText">اعلان ۱ از ۳</span>
      <span id="stepState">مرحلهٔ پیشنهاد</span>
    </div>
    <div class="progress" role="progressbar" aria-label="پیشرفت بازی" aria-valuemin="0" aria-valuemax="3" aria-valuenow="1">
      <i id="bar" style="width:33%"></i>
    </div>

    <div class="budget">
      <span>بودجهٔ باقی‌مانده</span>
      <b><span id="balance">۱۰۰</span> از ۱۰۰ واحد</b>
    </div>

    <div id="bid">
      <div class="ad">
        <span class="src" id="src"></span>
        <h3 id="adTitle"></h3>
        <p id="adDesc"></p>
      </div>
      <p id="ask">برای باز کردن این اعلان چند واحد پیشنهاد می‌دهی؟</p>
      <div class="options" id="options"></div>
      <small>قیمت پایهٔ این اعلان را نمی‌دانی؛ اگر پیشنهادت کمتر باشد، چیزی از بودجه‌ات کم نمی‌شود.</small>
    </div>

    <div id="outcome" hidden>
      <div class="result-box" id="resultCard" aria-live="polite">
        <b id="resTitle"></b>
        <p id="resText"></p>
        <div class="line"><span>پیشنهاد تو</span><span id="resBid"></span></div>
        <div class="line"><span>قیمت پایهٔ اعلان</span><span id="resPrice"></span></div>
        <div class="line"><span>هزینه از بودجه</span><span id="resCost"></span></div>
        <div class="line"><span>بودجهٔ باقی‌مانده</span><span id="resLeft"></span></div>
      </div>
      <div class="actions">
        <button class="btn primary" id="next" type="button">اعلان بعدی</button>
        <a class="btn plain" href="<?= $root ?>register/">رد کردن ادامه و رفتن به ثبت‌نام</a>
      </div>
    </div>
  </section>

  <section id="summary" hidden>
    <h2>حواست کجا رفت؟</h2>
    <p>این نتیجهٔ حراج توست: هر اعلان چقدر از بودجهٔ توجهت را گرفت.</p>
    <div class="panel">
      <div class="table-wrap">
        <table class="summary">
          <thead>
            <tr><th>اعلان</th><th>پیشنهاد تو</th><th>قیمت پایه</th><th>نتیجه</th><th>هزینه</th></tr>
          </thead>
          <tbody id="log"></tbody>
          <tfoot>
            <tr><td colspan="4">جمع هزینه</td><td id="sumCost"></td></tr>
            <tr><td colspan="4">بودجهٔ باقی‌مانده</td><td id="sumLeft"></td></tr>
          </tfoot>
        </table>
      </div>
      <p id="reflection"></p>
      <div class="actions">
        <a class="btn primary" href="<?= $root ?>register/">ادامه برای ثبت‌نام</a>
        <a class="btn ghost" href="<?= $root ?>kids/">ثبت کودک در غرفه</a>
        <button class="btn plain" id="again" type="button">یک بار دیگر بازی کن</button>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
