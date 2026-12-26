<?php
if (!isset($title, $root)) {
    http_response_code(404);
    exit;
}
?></main>
<footer class="site">
  <span>نویز — جمعه ۲۵ دی ۱۴۰۵ — حضور از ساعت ۱۸:۰۰</span>
  <span class="org">برگزارکننده: <a href="https://momtad.morvarid-daron.ir/" target="_blank" rel="noopener">گروه ممتد</a></span>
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
