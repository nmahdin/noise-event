<?php
$root = './';
$title = 'صفحهٔ اول';
require __DIR__ . '/inc/top.php';
?>
<main id="main">
  <section class="hero">
    <div class="copy">
      <h1>همه دنبال توجه تو اند!<br><strong>تو کدام را انتخاب می‌کنی؟</strong></h1>
      <p class="lead">بین این همه اعلان، یک دعوت برای تو هست. کارت ورودت را بگیر.</p>
      <p class="cta"><a class="btn primary big" href="./game/">ثبت‌نام</a></p>
      <p><small>اول دو دقیقه بازی «حراج توجه»، بعد فرم پذیرش. اگر نخواستی، در همان صفحه بازی را رد کن و مستقیم به پذیرش برو.</small></p>
    </div>
    <figure>
      <div class="buzz" aria-hidden="true">
        <span>خبر فوری!</span><span>۱۲ نفر پستت رو پسندیدن!</span><span>کجایی؟ چرا جواب نمی‌دی؟</span>
        <span>جایزهٔ امروزت رو بگیر!</span><span>زوم‌پلاس ویدیوی جدیدی منتشر کرد<br>«۵ تکنولوژی که آینده رو تغییر می‌دن!»</span>
        <span>امشب میای؟</span><span>فقط ۱۰ دقیقه تا پایان تخفیف!</span><span>این فرصت رو از دست نده!</span>
      </div>
      <img src="<?= $asset('a.webp') ?>" alt="پاکت دعوت سبز میان اعلان‌ها">
    </figure>
  </section>
</main>
<?php require __DIR__ . '/inc/bottom.php'; ?>
