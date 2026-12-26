<?php
/* سربرگ مشترک صفحه‌های مدیریت. $title، $page و $root پیش از include تعیین می‌شوند. */
if (!isset($title, $page, $root)) {
    http_response_code(404);
    exit;
}
$asset = static function (string $path) use ($root): string {
    $full = __DIR__ . '/../../' . $path;
    $version = is_file($full) ? filemtime($full) : false;
    return $root . $path . ($version ? '?v=' . $version : '');
};
header('Cache-Control: no-store');
header('Expires: 0');
header('Content-Type: text/html; charset=utf-8');
// همهٔ آدرس‌ها با $root ساخته می‌شوند تا از هر عمقی به همان صفحه برسند و index.php در نشانی نباشد.
$adminUrls = [
    'entry' => [$root . 'admin/entry/', 'پذیرش'],
    'admission' => [$root . 'admin/', 'مهمان‌ها'],
    'kids' => [$root . 'admin/kids/', 'غرفه کودک'],
    'invite' => [$root . 'admin/invite/', 'لینک‌های دعوت'],
    'survey' => [$root . 'admin/survey/', 'نظرسنجی'],
    'settings' => [$root . 'admin/settings/', 'تنظیمات'],
];
?><!doctype html>
<html dir="rtl" lang="fa">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#171c23">
<link rel="icon" type="image/svg+xml" href="<?= $asset('favicon.svg') ?>">
<link rel="stylesheet" href="<?= $asset('admin/admin.css') ?>">
<link rel="stylesheet" href="<?= $asset('ui.css') ?>">
<title><?= htmlspecialchars($title, ENT_NOQUOTES, 'UTF-8') ?> | مدیریت نویز</title>
</head>
<body data-base="<?= $root ?>" data-admin="<?= $root ?>admin/" data-excel="<?= $asset('admin/exceljs.min.js') ?>">
<nav class="top" aria-label="سربرگ">
  <a class="brand" href="<?= $root ?>"><img src="<?= $asset('n.svg') ?>" alt="نویز — صفحهٔ اول"></a>
  <p class="slogan">یک انتخاب متفاوت در نیمه‌شعبان</p>
  <a class="mark" href="https://momtad.morvarid-daron.ir/" target="_blank" rel="noopener" aria-label="سایت گروه ممتد">
    <img src="<?= $asset('m.svg') ?>" alt="ممتد">
  </a>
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
