<?php
if (!isset($title, $page, $root)) {
    http_response_code(404);
    exit;
}
?>
</main>
<footer class="site">
  <span>مدیریت نویز · <a href="<?= $root ?>">صفحهٔ اول سایت</a></span>
</footer>
<script src="<?= $root ?>ui.js"></script>
<script src="<?= $root ?>admin/admin.js"></script>
<?php foreach (($pageLibs ?? []) as $lib): ?>
<script src="<?= $root . $lib ?>"></script>
<?php endforeach; ?>
<?php if (isset($pageScript)): ?>
<script src="<?= $root . $pageScript ?>"></script>
<?php endif; ?>
</body>
</html>
