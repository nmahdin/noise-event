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
    <?php if (!$valid): ?>
      <div class="panel">
        <h1>این نشانی لینک دعوت نیست</h1>
        <p>لینک دعوت اختصاصی با یک حرف مشخص می‌شود؛ مثل <code>invite/?ref=A</code>.</p>
        <p>اگر با پیام یا کارت دعوت وارد شده‌اید، لینک کامل را از دعوت‌کننده دریافت کنید.</p>
        <div class="actions">
          <a class="btn primary" href="<?= $root ?>">صفحهٔ اول</a>
        </div>
      </div>
    <?php else: ?>
      <p class="kicker">دعوت اختصاصی — حرف <?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?></p>
      <h1>دعوت شما رسید</h1>
      <p class="lead" id="hostLine">شما با لینک اختصاصی دعوت وارد شده‌اید. ثبت‌نام شما به همین دعوت‌کننده متصل می‌شود.</p>
      <p><small id="hostName"></small></p>

      <div class="panel">
        <h2>یک گام باقی مانده است</h2>
        <p>کارت ورود خود را دریافت کنید؛ مشخصات خودتان، همراهان و کودکانتان را در همان فرم ثبت کنید.</p>
        <p class="cta"><a class="btn primary big" data-rsvp-link href="<?= $root ?>register/?ref=<?= rawurlencode($ref) ?>">ثبت‌نام</a></p>
      </div>

      <div class="notice">
        <b>جمعه ۲۵ دی ۱۴۰۵ — حضور از ساعت ۱۸:۰۰</b>
        نشانی دقیق پس از ثبت‌نام روی کارت ورود شما نمایش داده می‌شود.
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
