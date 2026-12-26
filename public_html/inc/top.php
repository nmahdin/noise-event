<?php
/* سربرگ مشترک صفحه‌های عمومی. هر صفحه پیش از include کردن، $title را تعیین می‌کند. */
if (!isset($title)) {
    http_response_code(404);
    exit;
}
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html dir="rtl" lang="fa">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#171c23">
<link rel="icon" type="image/svg+xml" href="./favicon.svg">
<link rel="stylesheet" href="./style.css">
<title><?= htmlspecialchars($title, ENT_NOQUOTES, 'UTF-8') ?> | نویز</title>
</head>
<body>
<a class="jump" href="#main">رفتن به محتوا</a>
<nav class="top" aria-label="ناوبری اصلی">
  <a class="brand" href="./index.php"><img src="./n.svg" alt="نویز — خانه"></a>
  <div class="links">
    <?php foreach ([
        'register' => ['./register.php', 'پذیرش عمومی'],
        'kids' => ['./kids.php', 'غرفه کودک'],
        'game' => ['./game.php', 'بازی توجه'],
        'lookup' => ['./lookup.php', 'کارت‌های من'],
    ] as $key => $item): ?>
      <a href="<?= $item[0] ?>"<?= ($page ?? '') === $key ? ' aria-current="page"' : '' ?>><?= $item[1] ?></a>
    <?php endforeach; ?>
  </div>
  <img class="mark" src="./m.svg" alt="ممتد">
</nav>
