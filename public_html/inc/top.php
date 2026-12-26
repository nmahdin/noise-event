<?php
/* سربرگ مشترک صفحه‌های عمومی. هر صفحه پیش از include مقدار $title و $root را تعیین می‌کند. */
if (!isset($title)) {
    http_response_code(404);
    exit;
}
$root = $root ?? './';
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html dir="rtl" lang="fa">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#171c23">
<link rel="icon" type="image/svg+xml" href="<?= $root ?>favicon.svg">
<link rel="stylesheet" href="<?= $root ?>style.css">
<link rel="stylesheet" href="<?= $root ?>ui.css">
<title><?= htmlspecialchars($title, ENT_NOQUOTES, 'UTF-8') ?> | نویز</title>
</head>
<body data-base="<?= $root ?>">
<a class="jump" href="#main">رفتن به محتوا</a>
<nav class="top" aria-label="سربرگ">
  <a class="brand" href="<?= $root ?>"><img src="<?= $root ?>n.svg" alt="نویز — صفحهٔ اول"></a>
  <p class="slogan">یک انتخاب متفاوت در نیمه‌شعبان</p>
  <img class="mark" src="<?= $root ?>m.svg" alt="ممتد">
</nav>
<div id="rsvpBanner" class="notice warn" role="status" hidden></div>
