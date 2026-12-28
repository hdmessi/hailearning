<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $program Nội dung trang Chương trình */
$e = array('HTML', 'chars');
?>
<section class="service-section section-padding fix section-bg-1"><div class="container"><div class="section-title text-center"><span class="sub-title-2 wow fadeInUp"><?= $e($program['subheading']) ?></span><h2 class="split-text-right split-text-in-right"><?= $e($program['heading']) ?></h2></div>
<div class="row"><div class="col-xl-12">
<?php foreach ($program['categories'] as $index => $item):
    $url = '/program/' . $item['slug'];
    $image = '<div class="service-image">' . ($item['image'] === '' ? '' : '<img src="' . $e($item['image']) . '" alt="' . $e($item['label']) . '">') . '</div>';
    $text = '<div class="content"><h3><a href="' . $e($url) . '">' . $e($item['label']) . '</a></h3><p>' . Site::lines($item['text']) . '</p></div>';
    $button = '<div class="service-button"><a href="' . $e($url) . '" class="theme-btn">Xem thêm <i class="fa-solid fa-arrow-right"></i></a></div>';
    $reverse = $index % 2 === 1; ?>
<div class="service-main-item-3 <?= $reverse ? 'style-2' : '' ?> fade-up-anim"><?= $reverse
    ? $button . '<div class="service-left">' . $text . $image . '</div>'
    : '<div class="service-left">' . $image . $text . '</div>' . $button ?></div>
<?php endforeach ?>
</div></div></div></section>
