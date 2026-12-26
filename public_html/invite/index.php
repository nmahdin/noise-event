<?php
$root = '../';
$title = 'دعوت اختصاصی';
$pageScript = 'js/invite.js';
$ref = strtoupper(trim((string)($_GET['ref'] ?? '')));
$valid = (bool)preg_match('/^[A-Z]$/D', $ref);
require __DIR__ . '/../inc/top.php';
?>
<main id="main">
  <div class="narrow">
    <p class="crumbs"><a href="<?= $root ?>">صفحهٔ اول</a> ← دعوت</p>

    <?php if (!$valid): ?>
      <div class="panel">
        <h1>این نشانی لینک دعوت نیست</h1>
        <p>لینک دعوت اختصاصی با یک حرف مشخص می‌شود؛ مثل <code>invite/?ref=A</code>.</p>
        <p>اگر با پیام یا کارت دعوت آمده‌ای، لینک کامل را از دعوت‌کننده بگیر یا از صفحهٔ اول شروع کن.</p>
        <div class="actions">
          <a class="btn" href="<?= $root ?>">صفحهٔ اول</a>
          <a class="btn ghost" href="<?= $root ?>register/">پذیرش</a>
        </div>
      </div>
    <?php else: ?>
      <p class="kicker">دعوت اختصاصی · حرف <?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?></p>
      <h1>دعوتت رسید</h1>
      <p class="lead" id="hostLine">با لینک اختصاصی دعوت آمده‌ای. ثبت‌نامت به همین دعوت‌کننده وصل می‌شود.</p>
      <p><small id="hostName"></small></p>

      <div class="panel">
        <h2>یک قدم مانده</h2>
        <p>بگو کدام مسیر مال توست تا کارت ورودت صادر شود.</p>
        <div class="hub">
          <a class="card" href="<?= $root ?>register/?ref=<?= rawurlencode($ref) ?>" data-rsvp-link>
            <span class="kicker">پذیرش</span>
            <b>خودم و همراهانم</b>
            <small>بدون کودک ۴ سال به بالا</small>
            <span class="go">ثبت‌نام ←</span>
          </a>
          <a class="card" href="<?= $root ?>kids/?ref=<?= rawurlencode($ref) ?>" data-rsvp-link>
            <span class="kicker">غرفه کودک</span>
            <b>کودک ۴ سال به بالا</b>
            <small>سرپرست و همراهان با هم ثبت می‌شوند</small>
            <span class="go">ثبت‌نام کودک ←</span>
          </a>
          <a class="card" href="<?= $root ?>game/?ref=<?= rawurlencode($ref) ?>">
            <span class="kicker">بازی</span>
            <b>حراج توجه</b>
            <small>۳ اعلان، بودجهٔ ۱۰۰ واحد، بدون پرداخت واقعی</small>
            <span class="go">شروع بازی ←</span>
          </a>
        </div>
      </div>

      <div class="notice">
        <b>جمعه ۲۵ دی ۱۴۰۵ · حضور از ساعت ۱۸:۰۰</b>
        نشانی دقیق بعد از ثبت‌نام روی کارت ورودت نمایش داده می‌شود.
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
