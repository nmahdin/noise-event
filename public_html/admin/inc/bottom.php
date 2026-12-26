<?php
if (!isset($title, $page)) {
    http_response_code(404);
    exit;
}
?>
</main>
<footer class="site">
  <span>مدیریت نویز · <a href="../index.php">بازگشت به دعوت‌نامه</a></span>
</footer>
<script src="./admin.js"></script>
<?php foreach (($pageLibs ?? []) as $lib): ?>
<script src="<?= htmlspecialchars($lib, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
<?php if (isset($pageScript)): ?>
<script src="<?= htmlspecialchars($pageScript, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endif; ?>
</body>
</html>
