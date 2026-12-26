<?php
/* سربرگ مشترک صفحه‌های مدیریت. $title و $page پیش از include تعیین می‌شوند. */
if (!isset($title, $page)) {
    http_response_code(404);
    exit;
}
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');
$navItems = [
    'admission' => ['index.php', 'پذیرش اصلی'],
    'kids' => ['kids.php', 'غرفه کودک'],
    'invite' => ['invite.php', 'لینک‌های دعوت'],
];
?><!doctype html>
<html dir="rtl" lang="fa">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#171c23">
<link rel="icon" type="image/svg+xml" href="../favicon.svg">
<link rel="stylesheet" href="./admin.css">
<title><?= htmlspecialchars($title, ENT_NOQUOTES, 'UTF-8') ?> | مدیریت نویز</title>
</head>
<body>
<nav class="top" aria-label="ناوبری مدیریت">
  <a class="brand" href="./index.php"><img src="../n.svg" alt="نویز"></a>
  <div class="links">
    <?php foreach ($navItems as $key => $item): ?>
      <a href="./<?= $item[0] ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= $item[1] ?></a>
    <?php endforeach; ?>
  </div>
  <img class="mark" src="../m.svg" alt="ممتد">
</nav>
<main>
