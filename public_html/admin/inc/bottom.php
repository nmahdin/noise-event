<?php
if (!isset($title, $page, $root)) {
    http_response_code(404);
    exit;
}
?>
</main>
<footer class="site">
  <span>مدیریت نویز — <a href="<?= $root ?>">صفحهٔ اول سایت</a></span>
  <span class="org">برگزارکننده: <a href="https://momtad.morvarid-daron.ir/" target="_blank" rel="noopener">گروه ممتد</a></span>
</footer>
<script src="<?= $asset('ui.js') ?>"></script>
<script src="<?= $asset('admin/admin.js') ?>"></script>
<?php foreach (($pageLibs ?? []) as $lib): ?>
<script src="<?= $asset($lib) ?>"></script>
<?php endforeach; ?>
<?php if (isset($pageScript)): ?>
<script src="<?= $asset($pageScript) ?>"></script>
<?php endif; ?>
</body>
</html>
