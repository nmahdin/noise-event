<?php
if (!isset($title)) {
    http_response_code(404);
    exit;
}
?>
<footer class="site">
  <span>نویز — یک انتخاب متفاوت در نیمه‌شعبان</span>
  <span>جمعه ۲۵ دی ۱۴۰۵ · حضور از ساعت ۱۸:۰۰</span>
</footer>
<?php foreach (($pageLibs ?? []) as $lib): ?>
<script src="<?= htmlspecialchars($lib, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
<script src="./app.js"></script>
<?php if (isset($pageScript)): ?>
<script src="<?= htmlspecialchars($pageScript, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endif; ?>
</body>
</html>
