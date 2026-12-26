<?php
/* سربرگ مشترک صفحه‌های عمومی. هر صفحه پیش از include مقدار $title و $root را تعیین می‌کند. */
if (!isset($title)) {
    http_response_code(404);
    exit;
}
$root = $root ?? './';
/**
 * نشانی فایل‌های ثابت با نسخهٔ زمان تغییر؛ با هر ویرایش CSS یا JS، مرورگر نسخهٔ تازه را می‌گیرد.
 */
$asset = static function (string $path) use ($root): string {
    $full = __DIR__ . '/../' . $path;
    $version = is_file($full) ? filemtime($full) : false;
    return $root . $path . ($version ? '?v=' . $version : '');
};
header('Cache-Control: no-store');
header('Expires: 0');
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html dir="rtl" lang="fa">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#171c23">
<link rel="icon" type="image/svg+xml" href="<?= $asset('favicon.svg') ?>">
<link rel="stylesheet" href="<?= $asset('style.css') ?>">
<link rel="stylesheet" href="<?= $asset('ui.css') ?>">
<title><?= htmlspecialchars($title, ENT_NOQUOTES, 'UTF-8') ?> | نویز</title>
</head>
<body data-base="<?= $root ?>">
<a class="jump" href="#main">رفتن به محتوا</a>
<nav class="top" aria-label="سربرگ">
  <a class="brand" href="<?= $root ?>"><img src="<?= $asset('n.svg') ?>" alt="نویز — صفحهٔ اول"></a>
  <p class="slogan">یک انتخاب متفاوت در نیمه‌شعبان</p>
  <a class="mark" href="https://momtad.morvarid-daron.ir/" target="_blank" rel="noopener" aria-label="سایت گروه ممتد">
    <img src="<?= $asset('m.svg') ?>" alt="ممتد">
  </a>
</nav>
<div id="rsvpBanner" class="notice warn" role="status" hidden></div>
<div id="inviteBanner" class="notice" hidden></div>
