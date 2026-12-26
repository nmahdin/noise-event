<?php
$page = 'home';
$title = 'خانه';
require __DIR__ . '/inc/top.php';
?>
<main id="main">
  <section class="hero">
    <div class="copy">
      <h1>همه دنبال توجه تو اند!<br><strong>تو کدام را انتخاب می‌کنی؟</strong></h1>
      <p class="lead">بین این همه اعلان، یک دعوت برای تو هست. جای خودت را انتخاب کن و کارت ورودت را بگیر.</p>
      <div class="actions">
        <a class="btn primary" href="#paths">انتخاب مسیر ثبت‌نام</a>
        <a class="btn ghost" href="./lookup.php">کارت‌های من</a>
      </div>
      <p><small>جمعه ۲۵ دی ۱۴۰۵ · حضور از ساعت ۱۸:۰۰ · ورود با کارت یا کد</small></p>
    </div>
    <figure>
      <div class="buzz" aria-hidden="true">
        <span>خبر فوری!</span><span>۱۲ نفر پستت رو پسندیدن!</span><span>کجایی؟ چرا جواب نمی‌دی؟</span>
        <span>جایزهٔ امروزت رو بگیر!</span><span>زوم‌پلاس ویدیوی جدیدی منتشر کرد<br>«۵ تکنولوژی که آینده رو تغییر می‌دن!»</span>
        <span>امشب میای؟</span><span>فقط ۱۰ دقیقه تا پایان تخفیف!</span><span>این فرصت رو از دست نده!</span>
      </div>
      <img src="./a.webp" alt="پاکت دعوت سبز میان اعلان‌ها">
    </figure>
  </section>

  <div class="notice" id="inviteBanner" hidden>
    <b>با لینک اختصاصی دعوت آمده‌ای.</b>
    هر مسیری را انتخاب کنی، ثبت‌نامت به همین دعوت‌کننده وصل می‌شود.
  </div>

  <section class="block" id="paths">
    <h2>کدام مسیر مال توست؟</h2>
    <p>اول به این سؤال جواب بده: <strong>کودک ۴ سال به بالا همراه داری؟</strong></p>
    <div class="actions">
      <a class="btn" href="./kids.php">بله، کودک همراه دارم</a>
      <a class="btn ghost" href="./register.php">نه، فقط بزرگسال</a>
    </div>

    <div class="hub">
      <a class="card" href="./register.php">
        <span class="kicker">پذیرش عمومی</span>
        <b>خودم و همراهان بزرگسال</b>
        <small>ثبت‌نام فردی یا گروهی برای بزرگسالانی که کارت ورود جدا می‌خواهند.</small>
        <span class="go">ورود به پذیرش عمومی ←</span>
      </a>
      <a class="card" href="./kids.php">
        <span class="kicker">غرفه کودک</span>
        <b>ثبت‌نام کودکان ۴ سال به بالا</b>
        <small>سرپرست ثبت‌نام می‌کند؛ تحویل کودک فقط با حضور و تأیید سرپرست است.</small>
        <span class="go">ورود به غرفه کودک ←</span>
      </a>
      <a class="card" href="./game.php">
        <span class="kicker">بازی</span>
        <b>حراج توجه</b>
        <small>۳ اعلان، بودجهٔ ۱۰۰ واحد توجه. فقط بازی است؛ پرداخت واقعی ندارد.</small>
        <span class="go">دو دقیقه بازی ←</span>
      </a>
      <a class="card" href="./lookup.php">
        <span class="kicker">بعد از ثبت‌نام</span>
        <b>کارت‌های من</b>
        <small>با کد کارت و شمارهٔ موبایل، کارت‌های ثبت‌نامت را دوباره بگیر.</small>
        <span class="go">بازیابی کارت ←</span>
      </a>
    </div>
  </section>

  <section class="block mid">
    <div class="panel">
      <h2>قبل از ثبت‌نام بدان</h2>
      <ul>
        <li>هر شمارهٔ موبایل یک پروندهٔ ثبت‌نام دارد؛ برای خانواده یک بار ثبت‌نام کن.</li>
        <li>هر نفر (سرپرست، همراه بزرگسال و کودک) کارت و کد جدا دارد.</li>
        <li>نشانی دقیق بعد از ثبت‌نام روی کارت نمایش داده می‌شود.</li>
        <li>برای تغییر یا حذف ثبت‌نام با برگزارکننده تماس بگیر.</li>
      </ul>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/bottom.php'; ?>
