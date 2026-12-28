<?php
defined('SYSPATH') or die('No direct script access.');
$e = array('HTML', 'chars');
$footer = $general['footer'];
$contact = $general['contact'];
?>
<footer class="footer-section fix bg-cover" style="<?= Site::background($footer['image']) ?>background-size:cover;background-position:center center;background-repeat:no-repeat;min-height:clamp(280px, 30vw, 420px);background-color:rgb(24, 29, 36)"><div class="container"><div class="footer-wrapper"><div class="row"><div class="col-xl-12"><div class="footer-item"><h2><a href="<?= $e(Site::tel($contact['phone'])) ?>"><?= $e($contact['phone']) ?></a></h2><h2 class="text"><?= $e($contact['address']) ?></h2><div class="footer-list-item" style="justify-content:space-around"><div class="footer-logo-box"><a class="footer-logo-link" href="/"><?php if ($footer['logo'] !== ''): ?><img alt="logo" loading="lazy" decoding="async" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;object-fit:contain;object-position:left center;color:transparent" src="<?= $e($footer['logo']) ?>"><?php endif ?></a></div><ul class="footer-list">
<?php foreach ($footer['links'] as $link): ?>
    <li><a <?= Site::href($link['url']) ?>><?= $e($link['title']) ?></a></li>
<?php endforeach ?>
</ul><div class="social-icon"><?php foreach ($general['social'] as $social): ?><a <?= Site::href($social['href']) ?> aria-label="<?= $e($social['label']) ?>"><?= Site::social_icon($social['icon']) ?></a><?php endforeach ?></div></div></div></div></div></div></div></footer>
<div class="footer-bottom"><div class="container"><div class="footer-wrapper"><p><?= $e($footer['copyright']) ?> <span><?= $e($footer['brand']) ?></span> <?= $e($footer['rights']) ?></p><?php if ($footer['certificate_image'] !== ''): ?><a <?= Site::href($footer['certificate_url']) ?> class="footer-bottom-bct-link"><img src="<?= $e($footer['certificate_image']) ?>" alt="Đã thông báo Bộ Công Thương" style="height:48px;width:auto;object-fit:contain"></a><?php endif ?></div><div class="footer-policy-row"><ul class="footer-policy-list">
<?php foreach ($footer['policies'] as $link): ?>
    <li><a <?= Site::href($link['url']) ?>><?= $e($link['title']) ?></a></li>
<?php endforeach ?>
</ul></div></div></div>
