<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $post Nội dung html đã lọc khi lưu. @var array $comments @var string $url @var View $sidebar */
$e = array('HTML', 'chars');
$total = count($comments);
$title = $post['title'];
$share = array(
    array('Share on Twitter', 'fab fa-twitter', 'https://twitter.com/intent/tweet?url=' . rawurlencode($url) . '&text=' . rawurlencode($title)),
    array('Share on Facebook', 'fab fa-facebook-f', 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($url)),
    array('Share on LinkedIn', 'fab fa-linkedin-in', 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($url)),
    array('Open blog post', 'fa-solid fa-link', $url),
);
?>
<?= View::factory('home/common/hero', array('hero' => array('title' => $title, 'crumb' => 'Blog Details', 'image' => ''))) ?>
<section class="news-standard-section section-padding fix"><div class="container"><div class="news-details-wrapper"><div class="row g-4"><div class="col-lg-8 col-12"><div class="news-details-post"><?php if ($post['image'] !== ''): ?><div class="news-details-image"><img src="<?= $e($post['image']) ?>" alt="<?= $e($title) ?>"></div><?php endif ?>
<div class="details-content"><ul class="news-list"><li><i class="fa-solid fa-user"></i> By <?= $e($post['author']) ?></li>
<li><i class="fa-solid fa-calendar-days"></i> <?= Site::date($post['published_at']) ?></li>
<li><i class="fa-solid fa-comments"></i> <?= $total ?> Comments</li></ul>
<h2><?= $e($title) ?></h2>
<div class="editorjs-render"><?= $post['description'] ?></div>
<?php if ($post['gallery']): ?><div class="row g-4 gallery-images-row"><?php foreach ($post['gallery'] as $index => $image): ?><div class="col-lg-6 gallery-item"><div class="thumb"><img src="<?= $e($image) ?>" alt="<?= $e($title . ' - Image ' . ($index + 1)) ?>"></div></div>
<?php endforeach ?></div><?php endif ?>
<?php if ((string) $post['quote'] !== ''): ?><div class="sideber mt-4 mb-3"><h5>"<?= Site::lines($post['quote']) ?>"</h5></div><?php endif ?>
<?php if ((string) $post['description_after'] !== ''): ?><div class="editorjs-render"><?= $post['description_after'] ?></div><?php endif ?>
<div class="row tag-share-wrap mt-4 mb-5"><div class="col-lg-8 col-12"><?php if ($post['tags']): ?><div class="tagcloud"><span>Tags:</span><?php foreach ($post['tags'] as $tag): ?><a href="/blog/tag/<?= $e($tag['alias']) ?>"><?= $e($tag['name']) ?></a>
<?php endforeach ?></div><?php endif ?></div>
<div class="col-lg-4 col-12 mt-3 mt-lg-0 text-lg-end"><div class="social-share"><?php foreach ($share as list($label, $icon, $link)): ?><a <?= Site::href($link) ?> aria-label="<?= $label ?>"><i class="<?= $icon ?>"></i></a>
<?php endforeach ?></div></div></div>
<div class="comments-area"><div class="comments-heading"><h3><?= $total ?> Comments</h3></div>
<?php foreach ($comments as $comment): ?>
<div class="blog-comment"><strong><?= $e($comment['fullname']) ?></strong><time><?= Site::date($comment['created'], 'd/m/Y') ?></time><p><?= $e($comment['content']) ?></p></div>
<?php endforeach ?>
<div class="mt-5"><div><h3 class="mb-3">Leave A Comment</h3>
<form class="contact-form-items"><div class="row g-4"><div class="col-lg-4"><div class="form-clt"><span>Your Name</span><input type="text" placeholder="Your name" required="" name="authorName" maxlength="150" value=""></div></div>
<div class="col-lg-4"><div class="form-clt"><span>Your Email</span><input type="email" placeholder="Your email" name="authorEmail" maxlength="150" value=""></div></div>
<div class="col-lg-4"><div class="form-clt"><span>Your Phone</span><input type="text" placeholder="Phone Number" name="authorPhone" maxlength="20" value=""></div></div>
<div class="col-lg-12"><div class="form-clt"><span>Your Address</span><input type="text" placeholder="Address Now" name="authorAddress" maxlength="250" value=""></div></div>
<div class="col-lg-12"><div class="form-clt"><textarea name="content" maxlength="3000" placeholder="Type your comment" required=""></textarea></div></div>
<div class="col-lg-12 wow fadeInUp" data-wow-delay=".3s"><button type="submit" class="theme-btn">Send Comment<i class="fa-solid fa-arrow-right"></i></button></div></div></form></div></div></div></div></div></div>
<?= $sidebar ?></div></div></div></section>
