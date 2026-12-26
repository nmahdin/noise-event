<?php
/* سربرگ مشترک صفحه‌های مدیریت. $title، $page و $root پیش از include تعیین می‌شوند. */
if (!isset($title, $page, $root)) {
    http_response_code(404);
    exit;
}
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');
$adminUrls = [
    'admission' => ['index.php', 'پذیرش'],
    'kids' => ['kids/', 'غرفه کودک'],
    'invite' => ['invite/', 'لینک‌های دعوت'],
    'settings' => ['settings/', 'تنظیمات'],
];
?><!doctype html>
<html dir="rtl" lang="fa">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#171c23">
<link rel="icon" type="image/svg+xml" href="<?= $root ?>favicon.svg">
<link rel="stylesheet" href="<?= $root ?>admin/admin.css">
<link rel="stylesheet" href="<?= $root ?>ui.css">
<title><?= htmlspecialchars($title, ENT_NOQUOTES, 'UTF-8') ?> | مدیریت نویز</title>
</head>
<body data-base="<?= $root ?>" data-admin="<?= $root ?>admin/">
<nav class="top" aria-label="سربرگ">
  <a class="brand" href="<?= $root ?>"><img src="<?= $root ?>n.svg" alt="نویز — صفحهٔ اول"></a>
  <p class="slogan">یک انتخاب متفاوت در نیمه‌شعبان</p>
  <img class="mark" src="<?= $root ?>m.svg" alt="ممتد">
</nav>
<nav class="panels" aria-label="بخش‌های مدیریت">
  <?php foreach ($adminUrls as $key => $item): ?>
    <?php if ($key === $page): ?>
      <span aria-current="page"><?= $item[1] ?></span>
    <?php else: ?>
      <a href="<?= $item[0] ?>"><?= $item[1] ?></a>
    <?php endif; ?>
  <?php endforeach; ?>
</nav>
<main>
