<?php
if (!isset($title)) {
    http_response_code(404);
    exit;
}
$root = $root ?? './';
?>
<footer class="site">
  <span>نویز · جمعه ۲۵ دی ۱۴۰۵ · حضور از ساعت ۱۸:۰۰</span>
  <span>برگزارکننده: <a href="https://momtad.morvarid-daron.ir/" target="_blank" rel="noopener">گروه ممتد</a></span>
  <nav aria-label="پیوند صفحه‌ها">
    <a href="<?= $root ?>">صفحهٔ اول</a>
    <a href="<?= $root ?>register/">پذیرش</a>
    <a href="<?= $root ?>kids/">غرفه کودک</a>
    <a href="<?= $root ?>game/">بازی توجه</a>
    <a href="<?= $root ?>lookup/">کارت‌های من</a>
  </nav>
</footer>
<script src="<?= $asset('ui.js') ?>"></script>
<script src="<?= $asset('app.js') ?>"></script>
<?php foreach (($pageLibs ?? []) as $lib): ?>
<script src="<?= $asset($lib) ?>"></script>
<?php endforeach; ?>
<?php if (isset($pageScript)): ?>
<script src="<?= $asset($pageScript) ?>"></script>
<?php endif; ?>
</body>
</html>
