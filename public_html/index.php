<?php
$root = './';
$title = 'صفحهٔ اول';
require __DIR__ . '/inc/top.php';
?>
<main id="main">
  <section class="hero">
    <div class="copy">
      <h1>همه دنبال توجه تو اند!<br><strong>تو کدام را انتخاب می‌کنی؟</strong></h1>
      <p class="lead">بین این همه اعلان، یک دعوت برای تو هست. مسیرت را انتخاب کن و کارت ورودت را بگیر.</p>
      <p><small>ورود با کارت یا کد · هر نفر یک کارت جدا</small></p>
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

  <div class="notice" id="inviteBanner" hidden></div>

  <section class="block" id="paths">
    <h2>مسیرت را انتخاب کن</h2>
    <p>هر مسیر یک فرم جدا دارد؛ فقط همان را پر کن که به تو مربوط است.</p>

    <div class="hub">
      <a class="card" href="./register/" data-rsvp-link>
        <span class="kicker">پذیرش</span>
        <b>خودم و همراهانم</b>
        <small>ثبت‌نام فردی یا گروهی؛ هر نفر کارت و کد جدا می‌گیرد.</small>
        <span class="go">ورود به پذیرش ←</span>
      </a>
      <a class="card" href="./kids/" data-rsvp-link>
        <span class="kicker">غرفه کودک</span>
        <b>کودکان ۴ سال به بالا</b>
        <small>سرپرست و همراهان با هم ثبت می‌شوند؛ تحویل کودک با تأیید سرپرست است.</small>
        <span class="go">ورود به غرفه کودک ←</span>
      </a>
      <a class="card" href="./game/">
        <span class="kicker">بازی</span>
        <b>حراج توجه</b>
        <small>۳ اعلان، بودجهٔ ۱۰۰ واحد توجه. فقط بازی است؛ پرداخت واقعی ندارد.</small>
        <span class="go">دو دقیقه بازی ←</span>
      </a>
      <a class="card" href="./lookup/">
        <span class="kicker">بعد از ثبت‌نام</span>
        <b>کارت‌های من</b>
        <small>با کد پذیرش و شمارهٔ موبایل، کارت‌های ثبت‌نامت را دوباره بگیر.</small>
        <span class="go">بازیابی کارت ←</span>
      </a>
    </div>
  </section>

  <section class="block mid">
    <div class="panel">
      <h2>قبل از ثبت‌نام بدان</h2>
      <ul>
        <li>هر شمارهٔ موبایل یک پروندهٔ ثبت‌نام دارد؛ برای خانواده یک بار ثبت‌نام کن.</li>
        <li>هر نفر (ثبت‌کننده، همراه و کودک) کارت و کد جدا دارد.</li>
        <li>نشانی دقیق بعد از ثبت‌نام روی کارت نمایش داده می‌شود.</li>
        <li>برای تغییر یا حذف ثبت‌نام با برگزارکننده تماس بگیر.</li>
      </ul>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/bottom.php'; ?>
