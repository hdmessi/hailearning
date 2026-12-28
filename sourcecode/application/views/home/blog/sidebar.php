<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $recent @var array $tags */
$e = array('HTML', 'chars');
?>
<div class="col-lg-4 col-12"><div class="main-sideber"><div class="news-sideber-box"><div class="search-widget"><form><input type="text" placeholder="Search Blog" value=""><button type="submit" aria-label="Tìm bài viết"><i class="fa-solid fa-magnifying-glass"></i></button></form></div></div>
<div class="news-sideber-box"><div class="wid-title"><h3>Recent Post</h3></div>
<div class="recent-post-area">
<?php foreach ($recent as $post): $url = '/blog/' . $post['alias']; ?>
<div class="recent-items" style="align-items:flex-start"><div class="recent-thumb blog-recent-thumb" style="position:relative;width:7vw;min-width:112px;aspect-ratio:16 / 10;overflow:hidden;border-radius:10px;background:#eef2f7;flex-shrink:0"><img alt="<?= $e($post['title']) ?>" loading="lazy" decoding="async" class="blog-recent-thumb__img" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;object-fit:fill;color:transparent" src="<?= $e($post['image']) ?>"></div>
<div class="recent-content" style="flex:1;min-width:0"><h6><a href="<?= $e($url) ?>"><?= $e($post['title']) ?></a></h6>
<ul><li><?= Site::date($post['published_at']) ?></li></ul></div></div>
<?php endforeach ?>
</div></div>
<?php if ($tags): ?><div class="news-sideber-box mb-0"><div class="wid-title"><h3>Tag Cloud</h3></div>
<div class="news-widget-categories"><div class="tagcloud"><?php foreach ($tags as $tag): ?><a <?= Site::href($tag['url']) ?>><?= $e($tag['title']) ?></a>
<?php endforeach ?></div></div></div><?php endif ?></div></div>
