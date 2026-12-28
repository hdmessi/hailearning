<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $general @var array $seo @var string|null $canonical @var string[] $styles @var View $content */
$e = array('HTML', 'chars');
$site_title = $seo['title'] !== '' ? $seo['title'] : $general['header']['logo_alt'];
$libraries = array('bootstrap.min', 'all.min', 'animate', 'magnific-popup', 'meanmenu', 'odometer', 'swiper-bundle.min', 'nice-select');
$scripts = array('jquery-3.7.1.min', 'viewport.jquery', 'bootstrap.bundle.min', 'jquery.nice-select.min', 'jquery.waypoints', 'odometer.min', 'swiper-bundle.min', 'jquery.meanmenu.min', 'jquery.magnific-popup.min', 'wow.min', 'gsap', 'lenis.min', 'ScrollTrigger.min', 'SplitText.min', 'main', 'site');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="/assets/app/chunks/64665ac837342ae7.css">
<?php foreach ($styles as $style): ?>
<link rel="stylesheet" href="<?= $e(Site::asset($style)) ?>">
<?php endforeach ?>
<link rel="shortcut icon" href="/assets/img/favicon.png">
<title><?= $e($site_title) ?></title>
<?php if ($seo['description'] !== ''): ?>
<meta name="description" content="<?= $e($seo['description']) ?>">
<?php endif ?>
<?php if ($canonical === null): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<link rel="canonical" href="<?= $e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="vi_VN">
<meta property="og:url" content="<?= $e($canonical) ?>">
<meta property="og:title" content="<?= $e($site_title) ?>">
<meta property="og:description" content="<?= $e($seo['description']) ?>">
<meta property="og:image" content="<?= $e(Site::host() . ($seo['image'] ?: $general['header']['logo'])) ?>">
<?php endif ?>
<?php foreach ($libraries as $library): ?>
<link rel="stylesheet" href="/assets/css/<?= $library ?>.css">
<?php endforeach ?>
<link rel="stylesheet" href="<?= $e(Site::asset('/assets/css/main.css')) ?>">
<link rel="stylesheet" href="<?= $e(Site::asset('/assets/css/site.css')) ?>">
</head>
<body class="smooth-scroll-yes">
<?= View::factory('home/common/header') ?>
<?= $content ?>
<?= View::factory('home/common/footer') ?>
<?= View::factory('home/common/floating') ?>
<?php foreach ($scripts as $script): ?>
<script src="<?= $e(Site::asset('/assets/js/' . $script . '.js')) ?>"></script>
<?php endforeach ?>
</body>
</html>
