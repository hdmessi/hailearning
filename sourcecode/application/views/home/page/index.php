<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $page @var array $posts */
$e = array('HTML', 'chars');
$j = 'jsx-deab94a7f342639b'; // Lớp gốc mà assets/css/home-hero.css đang dùng.
?>
<?php if ($page['slides']): ?>
<section style="background:linear-gradient(135deg, #8e1b1b 0%, #b72222 45%, #7d1414 100%);border-radius:32px;margin:0 40px;overflow:hidden;position:relative;height:clamp(260px, 40vw, 1280px);z-index:9" class="<?= $j ?> hero-section hero-1 fix home-hero-shell "><div style="height:clamp(260px, 40vw, 1280px);display:flex;align-items:center;padding:0" class="<?= $j ?> container-fluid home-hero-frame"><div style="position:relative;width:100%;height:clamp(260px, 40vw, 1280px)" class="<?= $j ?> home-hero-stage">
<?php foreach ($page['slides'] as $index => $slide): $active = $index === 0; ?>
<div style="position:absolute;inset:0;opacity:<?= $active ? 1 : 0 ?>;pointer-events:<?= $active ? 'auto' : 'none' ?>;transform:scale(<?= $active ? '1' : '1.03' ?>);transition:opacity 0.7s ease, transform 0.9s ease" class="<?= $j ?> home-hero-slide <?= $active ? 'is-active' : '' ?>"><img src="<?= $e($slide['image']) ?>" alt="<?= $e($slide['alt']) ?>" class="<?= $j ?> home-hero-mobile-img"><div aria-hidden="<?= $active ? 'false' : 'true' ?>" style="position:absolute;inset:0;<?= Site::background($slide['image']) ?>background-position:center center;background-repeat:no-repeat;background-size:cover" class="<?= $j ?> home-hero-media"><div style="position:absolute;inset:0;background:linear-gradient(90deg, rgba(16, 19, 31, 0.34) 0%, rgba(16, 19, 31, 0.12) 26%, rgba(16, 19, 31, 0.02) 58%, rgba(16, 19, 31, 0) 100%)" class="<?= $j ?> home-hero-overlay"></div></div></div>
<?php endforeach ?>
<?php if (count($page['slides']) > 1): foreach (array('prev' => array('left', 'Ảnh trước'), 'next' => array('right', 'Ảnh sau')) as $name => list($side, $label)): ?>
<button type="button" aria-label="<?= $label ?>" style="position:absolute;<?= $side ?>:18px;top:50%;transform:translateY(-50%);width:52px;height:52px;border-radius:999px;border:1px solid rgba(173, 63, 50, 0.75);background:rgba(173, 63, 50, 0.18);color:#fff;backdrop-filter:blur(10px);z-index:2" class="<?= $j ?> home-hero-nav home-hero-nav-<?= $name ?>"><i class="<?= $j ?> fa-solid fa-arrow-<?= $side ?>"></i></button>
<?php endforeach ?>
<div style="position:absolute;left:50%;bottom:20px;transform:translateX(-50%);display:flex;gap:10px;z-index:2" class="<?= $j ?> home-hero-dots"><?php foreach ($page['slides'] as $index => $slide): ?><button type="button" aria-label="Ảnh <?= $index + 1 ?>" style="width:<?= $index ? 10 : 28 ?>px;height:10px;border-radius:999px;border:none;background:<?= $index ? 'rgba(255,255,255,0.45)' : '#AD3F32' ?>;transition:all 0.3s ease" class="<?= $j ?> home-hero-dot"></button><?php endforeach ?></div>
<?php endif ?>
</div></div></section>
<?php endif ?>

<?php $why = $page['why']; if ($why['enabled']): ?>
<section class="about-section section-padding fix pb-0"><div class="top-shape"><img src="/assets/img/home-1/about/globe.png" alt="img"></div>
<div class="container"><div class="about-wrapper"><div class="row g-4"><div class="col-lg-6"><div class="about-image why-choose-visual" style="max-width:100%">
<?php if ($why['image'] !== ''): ?><div class="why-choose-main-frame wow img-custom-anim-left"><a href="<?= $e($why['image']) ?>" class="img-popup d-block w-100 h-100"><img src="<?= $e($why['image']) ?>" alt="img"></a></div><?php endif ?>
<?php if ($why['image_2'] !== ''): ?><div class="why-choose-secondary-frame wow img-custom-anim-right"><a href="<?= $e($why['image_2']) ?>" class="img-popup d-block w-100 h-100"><img src="<?= $e($why['image_2']) ?>" alt="img"></a></div><?php endif ?>
<div class="bg-shape why-choose-map-shape"><img src="/assets/img/home-1/about/Vector.png" alt="img"></div></div></div>
<div class="col-lg-6" style="position:relative;z-index:2"><div class="about-content"><div class="section-title mb-0"><span class="sub-title wow fadeInUp home-copy-break"><?= $e($why['subheading']) ?></span><h2 class="home-section-heading home-copy-break"><?= Site::highlight($why['heading'], $why['highlight']) ?></h2></div>
<p class="text wow fadeInUp home-copy-break" data-wow-delay=".3s"><?= Site::lines($why['text']) ?></p>
<div class="about-item wow fadeInUp" data-wow-delay=".5s"><?php foreach ($why['items'] as $item): ?><div class="content"><span class="home-copy-break"><?php if ($item['icon'] !== ''): ?><img src="<?= $e($item['icon']) ?>" alt=""><?php endif ?> <?= $e($item['title']) ?></span><p class="home-copy-break"><?= Site::lines($item['text']) ?></p></div>
<?php endforeach ?></div>
<ul class="list wow fadeInUp" data-wow-delay=".3s"><?php foreach ($why['features'] as $feature): ?><li><i class="fa-solid fa-chevrons-right"></i><span class="home-copy-break"><?= $e($feature) ?></span></li>
<?php endforeach ?></ul></div></div></div></div></div></section>
<?php endif ?>

<?php if ($page['solutions']['enabled']) echo View::factory('home/common/solutions', array('solutions' => $page['solutions'])) ?>

<?php $reasons = $page['reasons']; if ($reasons['enabled']): ?>
<section class="feature-section section-padding fix bg-cover" style="background-image:url('/assets/img/home-1/feature/bg.png')"><div class="container"><div class="feature-wrapper"><div class="row g-4"><div class="col-lg-6"><div class="feature-content"><div class="section-title mb-0"><span class="sub-title bg-2 wow fadeInUp home-copy-break"><?= $e($reasons['subheading']) ?></span><h2 class="text-white home-section-heading home-copy-break"><?= $e($reasons['heading']) ?></h2></div>
<p class="text wow fadeInUp home-copy-break" data-wow-delay=".3s"><?= Site::lines($reasons['text']) ?></p>
<div class="feature-list-item wow fadeInUp" data-wow-delay=".5s"><?php foreach ($reasons['items'] ? array_chunk($reasons['items'], (int) ceil(count($reasons['items']) / 2)) : array() as $column): ?><ul class="list"><?php foreach ($column as $item): ?><li><i class="fa-solid fa-arrow-right"></i><span class="home-copy-break"><?= $e($item) ?></span></li>
<?php endforeach ?></ul>
<?php endforeach ?></div>
<?php if ($reasons['button'] !== ''): ?><button type="button" class="theme-btn" style="cursor:pointer"><?= $e($reasons['button']) ?><i class="fa-solid fa-arrow-right"></i></button><?php endif ?></div></div>
<div class="col-lg-6"><div class="feature-image"><?php if ($reasons['image'] !== ''): ?><img src="<?= $e($reasons['image']) ?>" alt="img" style="animation:none"><?php endif ?></div></div></div></div></div></section>
<?php endif ?>

<?php $reviews = $page['testimonials']; if ($reviews['enabled']): ?>
<section class="testimonial-section section-padding pb-0 fix"><div class="container"><div class="section-title text-center"><span class="sub-title wow fadeInUp home-copy-break"><?= $e($reviews['subheading']) ?></span><h2 class="home-section-heading home-copy-break"><?= $e($reviews['heading']) ?></h2></div>
<div class="testimonial-wrapper"><div class="row g-4"><div class="col-lg-4"><div class="testimonia-image tp-clip-anim p-relative"><?php if ($reviews['image'] !== ''): ?><img src="<?= $e($reviews['image']) ?>" alt="img" class="tp-anim-img" data-animate="true"><?php endif ?><?php if ($reviews['video'] !== ''): ?><a href="<?= $e($reviews['video']) ?>" class="video-btn video-popup" aria-label="Xem video"><i class="fa-solid fa-play"></i></a><?php endif ?>
<h5 class="home-copy-break"><?= $e($reviews['caption']) ?></h5></div></div>
<div class="col-lg-8"><div class="swiper testimonial-slider"><div class="swiper-wrapper">
<?php foreach ($reviews['items'] as $item): ?>
<div class="swiper-slide"><div class="testimonial-box"><div class="star"><?= str_repeat('<i class="fa-solid fa-star"></i>', (int) $item['rating']) ?></div>
<p class="home-copy-break"><?= Site::lines($item['text']) ?></p>
<div class="info-item"><div class="client-image"><?php if ($item['image'] !== ''): ?><img src="<?= $e($item['image']) ?>" alt="img"><?php endif ?></div>
<div class="content"><h5 class="home-copy-break"><?= $e($item['name']) ?></h5>
<span class="home-copy-break"><?= $e($item['place']) ?></span></div></div></div></div>
<?php endforeach ?>
</div></div></div></div></div></div></section>
<?php endif ?>

<?php $video = $page['video']; if ($video['enabled'] && $video['video'] !== ''): ?>
<section class="video-section bg-cover"><video autoplay="" loop="" muted="" playsinline="" class="video-bg"><source src="<?= $e($video['video']) ?>" type="video/mp4"></video><div class="container-fluid px-4 px-lg-5"><div class="video-content"><h2 class="home-section-heading home-copy-break"><?= $e($video['heading']) ?></h2></div></div></section>
<?php endif ?>

<?php $faq = $page['faq']; if ($faq['enabled']): ?>
<section class="faq-section section-padding fix"><div class="container"><div class="faq-wrapper"><div class="row g-4"><div class="col-lg-5"><div class="faq-content"><div class="section-title mb-0"><?php if ($faq['subheading'] !== ''): ?><span class="sub-title wow fadeInUp home-copy-break"><?= $e($faq['subheading']) ?></span><?php endif ?><h2 class="home-section-heading home-copy-break"><?= $e($faq['heading']) ?></h2></div>
<p class="text home-copy-break"><?= Site::lines($faq['text']) ?></p>
<?php if ($faq['button'] !== ''): ?><button type="button" class="theme-btn" style="cursor:pointer"><?= $e($faq['button']) ?><i class="fa-solid fa-arrow-right"></i></button><?php endif ?></div></div>
<div class="col-lg-7"><div class="faq-items"><div class="accordion" id="accordionExample">
<?php foreach ($faq['items'] as $index => $item): ?>
<div class="accordion-item wow fadeInUp" data-wow-delay=".<?= ($index + 1) * 2 ?>s"><h5 class="accordion-header" id="heading<?= $index ?>"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $index ?>" aria-expanded="false" aria-controls="collapse<?= $index ?>"><span class="home-copy-break"><?= $e($item['title']) ?></span></button></h5>
<div id="collapse<?= $index ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $index ?>" data-bs-parent="#accordionExample"><div class="accordion-body"><p class="home-copy-break"><?= Site::lines($item['text']) ?></p></div></div></div>
<?php endforeach ?>
</div></div></div></div></div></div></section>
<?php endif ?>

<?php $partners = $page['partners']; if ($partners['enabled']): ?>
<section class="visa-consultency-section section-padding fix"><div class="container"><div class="row g-4">
<?php foreach ($partners['items'] as $item): ?>
<div class="col-xl-3 col-lg-4 col-md-6"><div class="visa-consultency-item"><div class="image d-flex justify-content-center"><?php if ($item['icon'] !== ''): ?><img src="<?= $e($item['icon']) ?>" alt="<?= $e($item['title']) ?>"><?php endif ?></div>
<h3><?= $e($item['title']) ?></h3>
<h6><?= Site::lines($item['text']) ?></h6></div></div>
<?php endforeach ?>
</div></div></section>
<?php if ($partners['brands']): ?>
<div class="brand-section fix"><div class="container"><div class="brand-wrapper style-1"><div class="brand-item"><div class="swiper brand-slider"><div class="swiper-wrapper">
<?php foreach ($partners['brands'] as $logo): ?>
<div class="swiper-slide"><div class="brand-image d-flex justify-content-center"><img src="<?= $e($logo) ?>" alt="brand-logo"></div></div>
<?php endforeach ?>
</div></div></div></div></div></div>
<?php endif; endif ?>

<?php $news = $page['news']; if ($news['enabled'] && $posts): $m = 'blog-preview-module__qsdGCG__'; ?>
<section class="news-section section-padding fix"><div class="container"><div class="section-title-area <?= $m ?>newsHeader"><div class="section-title <?= $m ?>newsTitleBlock"><span class="sub-title wow fadeInUp home-copy-break"><?= $e($news['subheading']) ?></span><h2 class="home-section-heading home-copy-break"><?= $e($news['heading']) ?></h2></div>
<?php if ($news['button']['label'] !== ''): ?><a class="theme-btn wow fadeInUp <?= $m ?>newsButton" data-wow-delay=".3s" <?= Site::href($news['button']['href']) ?>><?= $e($news['button']['label']) ?><i class="fa-solid fa-arrow-right"></i></a><?php endif ?></div>
<div class="row">
<?php foreach ($posts as $index => $post): $url = '/blog/' . $post['alias']; ?>
<div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".<?= 3 + $index * 2 ?>s"><div class="news-card-item <?= $m ?>newsCard"><div class="news-image <?= $m ?>newsImageFrame"><img src="<?= $e($post['image']) ?>" alt="<?= $e($post['title']) ?>"><?php if ($news['label'] !== ''): ?><span><?= $e($news['label']) ?></span><?php endif ?></div>
<div class="news-content <?= $m ?>newsContent"><div class="list <?= $m ?>newsMeta"><span>Comment (<?= sprintf('%02d', $post['comments']) ?>)</span><span>_ <?= Site::date($post['published_at'], 'F j, Y') ?></span></div>
<h3><a class="home-copy-break" href="<?= $e($url) ?>"><?= $e($post['title']) ?></a></h3>
<div class="news-bottom <?= $m ?>newsBottom"><div class="info-item <?= $m ?>newsAuthor"><div style="width:32px;height:32px;background-color:#d1d5db;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:bold;color:#374151;margin-right:10px"><?= $e(mb_strtoupper(mb_substr($post['author'], 0, 1))) ?></div>
<span>By <?= $e($post['author']) ?></span></div>
<a class="link-btn" href="<?= $e($url) ?>">View Articles<i class="fa-solid fa-arrow-right"></i></a></div></div></div></div>
<?php endforeach ?>
</div></div></section>
<?php endif ?>
