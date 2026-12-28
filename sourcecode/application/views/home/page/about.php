<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $page @var array $posts */
$e = array('HTML', 'chars');
$m = 'about-module__1iwvMG__'; // Tiền tố lớp CSS của bộ giao diện gốc.
$intro = $page['intro'];
$button = static function ($button, $class = '') use ($e) {
    if ($button['label'] !== '') echo '<a class="theme-btn' . $class . '" ' . Site::href($button['href']) . '>' . $e($button['label']) . '<i class="fa-solid fa-arrow-right"></i></a>';
};
?>
<div class="inter_32e2911c-module__C8nk0a__className about-font-scope">
<section class="breadcrumb-wrapper fix bg-cover <?= $m ?>heroSection" style="<?= Site::background($page['hero']['image']) ?>background-position:center center;background-repeat:no-repeat;background-size:cover;background-color:#0f172a;height:clamp(400px, 50vw, 680px);min-height:clamp(400px, 50vw, 680px);max-height:680px"><div class="container"><div class="page-heading <?= $m ?>heroHeading" style="height:100%;min-height:clamp(400px, 50vw, 680px);max-height:680px;padding:clamp(40px, 7vw, 88px) 0;display:flex;flex-direction:column;justify-content:center;align-items:center;gap:14px"><h1 class="breadcrumb-title <?= $m ?>heroTitle"><?= $e($page['hero']['title']) ?></h1>
<ul class="breadcrumb-list <?= $m ?>heroBreadcrumb"><li><a href="/">Trang chủ</a>
<i class="fa-solid fa-chevron-right ms-2 me-2"></i></li>
<li><?= $e($page['hero']['crumb'] ?: $page['hero']['title']) ?></li></ul></div></div></section>

<section class="section-padding fix <?= $m ?>introSection"><div class="container"><div class="<?= $m ?>introGrid"><div class="<?= $m ?>introLeft"><span class="<?= $m ?>introBadge"><span class="<?= $m ?>introBadgeDot"></span><?= $e($intro['badge']) ?></span><h2 class="<?= $m ?>introHeadingNew"><?= $e($intro['heading']) ?> <em class="<?= $m ?>introHeadingHighlight"><?= $e($intro['highlight']) ?></em></h2>
<p class="<?= $m ?>introDescNew"><?= Site::lines($intro['text']) ?></p>
<div class="<?= $m ?>introActions"><?php $button($intro['button']) ?></div></div>
<div class="<?= $m ?>introRight"><div class="<?= $m ?>introImageWrap"><?php if ($intro['image'] !== ''): ?><img src="<?= $e($intro['image']) ?>" alt="<?= $e($intro['badge']) ?>" class="<?= $m ?>introImg"><?php endif ?><?php if ($intro['number'] !== ''): ?><div class="<?= $m ?>introBadgeStat"><span class="<?= $m ?>introBadgeStatNumber"><?= $e($intro['number']) ?></span><span class="<?= $m ?>introBadgeStatLabel"><?= $e($intro['number_label']) ?></span><span class="<?= $m ?>introBadgeStatLine"></span></div><?php endif ?></div></div></div></div></section>

<section class="<?= $m ?>vmSection"><div class="container"><div class="<?= $m ?>vmGrid">
<?php foreach ($page['mission'] as $item): ?>
<div class="<?= $m ?>vmCard"><h3 class="<?= $m ?>vmHeading"><?= $e($item['title']) ?></h3>
<span class="<?= $m ?>vmLine"></span><p class="<?= $m ?>vmText"><?= Site::lines($item['text']) ?></p></div>
<?php endforeach ?>
</div></div></section>

<section class="<?= $m ?>coreValuesSection"><div class="container"><div class="<?= $m ?>coreValuesHeader"><h2 class="<?= $m ?>coreValuesHeading"><?= $e($page['values']['heading']) ?></h2>
<p class="<?= $m ?>coreValuesSubtitle"><?= Site::lines($page['values']['text']) ?></p></div>
<div class="<?= $m ?>coreValuesGrid">
<?php foreach ($page['values']['items'] as $index => $item): ?>
<div class="<?= $m ?>coreValuesCard"><span class="<?= $m ?>coreValuesNumber"><?= sprintf('%02d', $index + 1) ?></span><h4 class="<?= $m ?>coreValuesCardTitle"><?= $e($item['title']) ?></h4>
<p class="<?= $m ?>coreValuesCardText"><?= Site::lines($item['text']) ?></p></div>
<?php endforeach ?>
</div></div></section>

<section class="<?= $m ?>whySection"><div class="container"><div class="<?= $m ?>whyHeader"><h2 class="<?= $m ?>whyHeading"><?= $e($page['why']['heading']) ?><br><em class="<?= $m ?>whyHeadingHighlight"><?= $e($page['why']['highlight']) ?></em></h2>
<p class="<?= $m ?>whySubtitle"><?= Site::lines($page['why']['text']) ?></p></div>
<div class="<?= $m ?>whyList">
<?php foreach ($page['why']['items'] as $item): ?>
<div class="<?= $m ?>whyRow"><div class="<?= $m ?>whyRowLeft"><span class="<?= $m ?>whyRowTitle"><?= $e($item['title']) ?></span></div>
<ul class="<?= $m ?>whyRowBullets"><?php foreach ($item['points'] as $point): ?><li class="<?= $m ?>whyRowBulletItem"><span class="<?= $m ?>whyRowBulletDash">—</span><?= $e($point) ?></li>
<?php endforeach ?></ul></div>
<?php endforeach ?>
</div></div></section>

<?php $quote = $page['quote']; if ($quote['text'] !== ''): ?>
<section class="<?= $m ?>quoteSection"><div class="container"><div class="<?= $m ?>quoteGrid"><div class="<?= $m ?>quoteAuthor"><?php if ($quote['image'] !== ''): ?><div class="<?= $m ?>quoteAvatarWrap"><img src="<?= $e($quote['image']) ?>" alt="<?= $e($quote['name']) ?>" class="<?= $m ?>quoteAvatar"></div><?php endif ?>
<div class="<?= $m ?>quoteAuthorInfo"><span class="<?= $m ?>quoteAuthorName"><?= $e($quote['name']) ?></span><?php if ($quote['role'] !== ''): ?><span class="<?= $m ?>quoteAuthorTitle"><?= $e($quote['role']) ?></span><?php endif ?></div></div>
<div class="<?= $m ?>quoteContent"><span class="<?= $m ?>quoteMark">“</span><blockquote class="<?= $m ?>quoteText"><?= Site::lines($quote['text']) ?></blockquote></div></div></div></section>
<?php endif ?>

<?php if ($posts): $news = $page['news']; ?>
<section class="news-section section-padding fix pt-0"><div class="container"><div class="section-title-area <?= $m ?>newsHeader"><div class="section-title <?= $m ?>newsTitleBlock"><span class="sub-title"><?= $e($news['subheading']) ?></span><h2><?= $e($news['heading']) ?></h2></div>
<?php $button($news['button'], ' ' . $m . 'newsButton') ?></div>
<div class="row">
<?php foreach ($posts as $post): $url = '/blog/' . $post['alias']; ?>
<div class="col-xl-4 col-lg-6 col-md-6"><div class="news-card-item <?= $m ?>newsCard"><div class="news-image <?= $m ?>newsImageFrame"><img src="<?= $e($post['image']) ?>" alt="<?= $e($post['title']) ?>"><?php if ($news['label'] !== ''): ?><span><?= $e($news['label']) ?></span><?php endif ?><div class="news-layer-wrapper"><?= str_repeat('<div class="news-layer-image" style="' . Site::background($post['image']) . '"></div>', 4) ?></div></div>
<div class="news-content <?= $m ?>newsContent"><div class="list <?= $m ?>newsMeta"><span>Comment (<?= (int) $post['comments'] ?>)</span><span>_ <?= Site::date($post['published_at']) ?></span></div>
<h3><a href="<?= $e($url) ?>"><?= $e($post['title']) ?></a></h3>
<div class="news-bottom <?= $m ?>newsBottom"><div class="info-item <?= $m ?>newsAuthor"><img src="/cms/assets/img/home-1/news/client.png" alt="img"><span>By <?= $e($post['author']) ?></span></div>
<a class="link-btn" href="<?= $e($url) ?>">View Articles<i class="fa-solid fa-arrow-right"></i></a></div></div></div></div>
<?php endforeach ?>
</div></div></section>
<?php endif ?>
</div>
