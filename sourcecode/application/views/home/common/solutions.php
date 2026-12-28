<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $solutions */
$e = array('HTML', 'chars');
?>
<div class="service-section section-padding fix"><div class="container"><div class="section-title text-center"><span class="sub-title wow fadeInUp home-copy-break"><?= $e($solutions['subheading']) ?></span><h2 class="home-section-heading home-copy-break"><?= $e($solutions['heading']) ?></h2></div></div>
<?php foreach ($solutions['items'] as $index => $item): ?>
<div class="service-wrapper <?= $index === 1 ? 'active' : '' ?>"><div class="container"><div class="service-item"><div class="left-item home-service-left"><h5 class="number"><?= sprintf('%02d', $index + 1) ?></h5>
<h3 class="home-copy-break"><span><?= $e($item['title']) ?></span></h3></div>
<div class="right-item home-service-right"><p class="home-copy-break"><?= Site::lines($item['text']) ?></p></div></div></div></div>
<?php endforeach ?>
</div>
