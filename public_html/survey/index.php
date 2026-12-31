<?php
$root = '../';
$title = 'نظرسنجی';
$pageScript = 'js/survey.js';
require __DIR__ . '/../inc/top.php';
?>
<main id="main">
  <div class="narrow">

    <h1>نظر شما دربارهٔ نویز</h1>
    <p class="lead">چند سؤال کوتاه، کمتر از یک دقیقه. پاسخ‌ها فقط برای بهبود برنامهٔ بعدی بررسی می‌شوند.</p>

    <div class="notice warn" id="surveyClosed" hidden>
      <b>نظرسنجی بسته است.</b> در حال حاضر پاسخ تازه ثبت نمی‌شود. اگر تصور می‌کنید اشتباهی رخ داده است، با برگزارکننده تماس بگیرید.
    </div>

    <form class="panel stacked" id="survey" novalidate>
      <div id="questions" class="survey-questions"></div>

      <label class="field"><span>کد پذیرش (اختیاری)</span>
        <input type="text" id="code" maxlength="4" placeholder="A123" autocapitalize="characters" autocomplete="off" spelling="false">
        <small>اگر کد خانواده را وارد کنید، پاسخ به همان ثبت‌نام متصل می‌شود و هر خانواده یک بار پاسخ می‌دهد. بدون کد نیز می‌توانید پاسخ دهید.</small>
      </label>

      <button class="btn primary" type="submit">ثبت نظر</button>
      <output role="status" aria-live="polite"></output>
    </form>

    <section class="panel" id="done" hidden>
      <h2 id="doneTitle">پاسخ شما ثبت شد</h2>
      <p>از وقتی که اختصاص دادید سپاسگزاریم. نظر شما در گزارش رویداد به برگزارکننده می‌رسد.</p>
      <p><a class="btn ghost" href="<?= $root ?>">بازگشت به صفحهٔ اول</a></p>
    </section>

    <p><small>هیچ شماره و نامی از شما ذخیره نمی‌شود؛ کد پذیرش فقط برای یک‌بار پاسخ دادن و مقایسهٔ کلی است.</small></p>
  </div>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
