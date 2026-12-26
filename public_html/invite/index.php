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
        <p>اگر با پیام یا کارت دعوت آمده‌ای، لینک کامل را از دعوت‌کننده بگیر.</p>
        <div class="actions">
          <a class="btn primary" href="<?= $root ?>">صفحهٔ اول</a>
        </div>
      </div>
    <?php else: ?>
      <p class="kicker">دعوت اختصاصی — حرف <?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?></p>
      <h1>دعوتت رسید</h1>
      <p class="lead" id="hostLine">با لینک اختصاصی دعوت آمده‌ای. ثبت‌نامت به همین دعوت‌کننده وصل می‌شود.</p>
      <p><small id="hostName"></small></p>

      <div class="panel">
        <h2>یک قدم مانده</h2>
        <p>کارت ورودت را بگیر؛ خودت، همراهان و کودکانت را در همان فرم ثبت کن.</p>
        <p class="cta"><a class="btn primary big" data-rsvp-link href="<?= $root ?>register/?ref=<?= rawurlencode($ref) ?>">ثبت‌نام</a></p>
      </div>

      <div class="notice">
        <b>جمعه ۲۵ دی ۱۴۰۵ — حضور از ساعت ۱۸:۰۰</b>
        نشانی دقیق بعد از ثبت‌نام روی کارت ورودت نمایش داده می‌شود.
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/../inc/bottom.php'; ?>
