<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $hero @var array $posts @var string $base @var View $sidebar */
$e = array('HTML', 'chars');
$last = count($posts['rows']) - 1;
?>
<?= View::factory('home/common/hero', array('hero' => $hero)) ?>
<section class="news-standard-section section-padding fix"><div class="container"><div class="news-standard-wrapper"><div class="row g-4"><div class="col-lg-8 col-12">
<?php foreach ($posts['rows'] as $index => $post): $url = '/blog/' . $post['alias']; ?>
<div class="news-standard-post <?= $index === $last ? 'mb-0' : '' ?>"><div class="news-image blog-list-image" style="position:relative;aspect-ratio:16 / 9;overflow:hidden;border-radius:16px;background:#eef2f7"><img alt="<?= $e($post['title']) ?>" loading="lazy" decoding="async" class="blog-list-image__img" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;object-fit:cover;color:transparent" src="<?= $e($post['image']) ?>"></div>
<div class="news-content"><ul class="news-list"><li><i class="fa-solid fa-user"></i> By <?= $e($post['author']) ?></li>
<li><i class="fa-solid fa-calendar-days"></i> <?= Site::date($post['published_at']) ?></li>
<li><i class="fa-solid fa-comments"></i> <?= (int) $post['comments'] ?> Comments</li></ul>
<h3><a href="<?= $e($url) ?>"><?= $e($post['title']) ?></a></h3>
<p><?= $e($post['short_description']) ?></p>
<a class="theme-btn" href="<?= $e($url) ?>">VIEW MORE <i class="fa-solid fa-arrow-right"></i></a></div></div>
<?php endforeach ?>
<?php if (!$posts['rows']): ?><p>Chưa có bài viết.</p><?php endif ?>
</div>
<?= $sidebar ?></div>
<?= View::factory('home/blog/pagination', array('page' => $posts['page'], 'pages' => $posts['pages'], 'base' => $base)) ?>
</div></div></section>
