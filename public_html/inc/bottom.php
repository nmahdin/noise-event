<?php
if (!isset($title)) {
    http_response_code(404);
    exit;
}
$root = $root ?? './';
?>
<footer class="site">
  <span>نویز · جمعه ۲۵ دی ۱۴۰۵ · حضور از ساعت ۱۸:۰۰</span>
  <nav aria-label="پیوند صفحه‌ها">
    <a href="<?= $root ?>">صفحهٔ اول</a>
    <a href="<?= $root ?>register/">پذیرش</a>
    <a href="<?= $root ?>kids/">غرفه کودک</a>
    <a href="<?= $root ?>game/">بازی توجه</a>
    <a href="<?= $root ?>lookup/">کارت‌های من</a>
  </nav>
</footer>
<script src="<?= $root ?>ui.js"></script>
<script src="<?= $root ?>app.js"></script>
<?php foreach (($pageLibs ?? []) as $lib): ?>
<script src="<?= $root . $lib ?>"></script>
<?php endforeach; ?>
<?php if (isset($pageScript)): ?>
<script src="<?= $root . $pageScript ?>"></script>
<?php endif; ?>
</body>
</html>
