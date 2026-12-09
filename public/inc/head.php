<?php
/** @var string $pageTitle @var string $pageDesc */
$fullTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle . '｜' . SITE_NAME . '｜' . COMPANY_NAME : SITE_NAME . '｜' . COMPANY_NAME;
$desc = $pageDesc ?? 'M&A・事業承継、不動産、高齢者身元引受・生活支援、AI・WEB、農業・地域創生、経営支援。人と企業、地域の未来をつなぐ総合ポータル。' . COMPANY_NAME;
?><!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($fullTitle) ?></title>
<meta name="description" content="<?= h($desc) ?>">
<?php if (IS_PREVIEW): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<meta property="og:title" content="<?= h($fullTitle) ?>">
<meta property="og:description" content="<?= h($desc) ?>">
<meta property="og:type" content="website">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Noto+Sans+JP:wght@400;500;700&family=Zen+Old+Mincho:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
<script src="/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>" defer></script>
</head>
<body class="<?= h($bodyClass ?? '') ?>">
