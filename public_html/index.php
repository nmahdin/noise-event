<?php
$root = './';
$title = 'صفحهٔ اول';
require __DIR__ . '/inc/top.php';
?>
<main id="main">
  <section class="hero">
    <div class="copy">
      <h1>همه در پی جلب توجه شما هستند.<br><strong>شما کدام را انتخاب می‌کنید؟</strong></h1>
      <p class="lead">میان این همه اعلان، یک دعوت برای شما وجود دارد. کارت ورود خود را دریافت کنید.</p>
      <p class="cta"><a class="btn primary big" href="./register/">ثبت‌نام</a></p>
      <p><small>ثبت‌نام در یک فرم انجام می‌شود: مشخصات خودتان، همراهان و کودکان. کارت ورود هر نفر همان لحظه ساخته می‌شود.</small></p>
    </div>
    <figure>
      <div class="buzz" aria-hidden="true">
        <span>خبر فوری!</span><span>۱۲ نفر نوشتهٔ شما را پسندیدند.</span><span>کجا هستید؟ چرا پاسخ نمی‌دهید؟</span>
        <span>جایزهٔ امروز خود را دریافت کنید.</span><span>زوم‌پلاس ویدیوی تازه‌ای منتشر کرد<br>«۵ تکنولوژی که آینده را تغییر می‌دهند»</span>
        <span>امشب می‌آیید؟</span><span>فقط ۱۰ دقیقه تا پایان تخفیف</span><span>این فرصت را از دست ندهید.</span>
      </div>
      <img src="<?= $asset('a.webp') ?>" alt="پاکت دعوت سبز میان اعلان‌ها">
    </figure>
  </section>
</main>
<?php require __DIR__ . '/inc/bottom.php'; ?>
