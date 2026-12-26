<?php
$root = '../';
$title = 'نظرسنجی';
$pageScript = 'js/survey.js';
require __DIR__ . '/../inc/top.php';
?>
<main id="main">
  <div class="narrow">
    <p class="crumbs"><a href="<?= $root ?>">صفحهٔ اول</a> ← نظرسنجی</p>

    <h1>نظرت دربارهٔ نویز</h1>
    <p class="lead">چند سؤال کوتاه، کمتر از یک دقیقه. پاسخ‌ها فقط برای بهتر شدن برنامهٔ بعدی خوانده می‌شوند.</p>

    <div class="notice warn" id="surveyClosed" hidden>
      <b>نظرسنجی بسته است.</b> الان پاسخ تازه ثبت نمی‌شود. اگر فکر می‌کنی اشتباهی رخ داده، با برگزارکننده تماس بگیر.
    </div>

    <form class="panel stacked" id="survey" novalidate>
      <div id="questions" class="survey-questions"></div>

      <label class="field"><span>کد پذیرش (اختیاری)</span>
        <input type="text" id="code" maxlength="4" placeholder="A123" autocapitalize="characters" autocomplete="off" spelling="false">
        <small>اگر کد خانواده‌ات را بزنی، پاسخ به همان ثبت‌نام وصل می‌شود و هر خانواده یک‌بار پاسخ می‌دهد. بدون کد هم می‌توانی پاسخ بدهی.</small>
      </label>

      <button class="btn primary" type="submit">ثبت نظر</button>
      <output role="status" aria-live="polite"></output>
    </form>

    <section class="panel" id="done" hidden>
      <h2 id="doneTitle">پاسخ تو ثبت شد</h2>
      <p>ممنون که وقت گذاشتی. نظرت در گزارش رویداد به برگزارکننده می‌رسد.</p>
      <p><a class="btn ghost" href="<?= $root ?>">بازگشت به صفحهٔ اول</a></p>
    </section>

    <p><small>هیچ شماره و نامی از تو ذخیره نمی‌شود؛ کد پذیرش فقط برای یک‌بار پاسخ دادن و مقایسهٔ کلی است.</small></p>
  </div>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
