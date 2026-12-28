<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $page Các trường kiểu html đã được lọc khi lưu. */
$e = array('HTML', 'chars');
$company = $page['company'];
$email = $e($company['email'] ?: $general['contact']['email']);
$phone = $e($company['phone'] ?: $general['contact']['phone']);
$tel = $e(Site::tel($company['phone'] ?: $general['contact']['phone']));
$row = static function ($icon, $label, $html) {
    if ($html !== '') echo '<p><i class="fa-solid ' . $icon . ' me-2 text-primary"></i><strong>' . $label . ':</strong> ' . $html . "</p>\n";
};
?>
<?= View::factory('home/common/hero', array('hero' => $page['hero'])) ?>
<section class="legal-section section-padding fix"><div class="container"><div class="legal-page-header text-center mb-5"><span class="sub-title-2"><?= $e($page['subheading']) ?></span><h2 class="mt-2"><?= $e($page['heading']) ?></h2>
<div class="mt-3" style="max-width:640px;margin:12px auto 0"><?= $page['text'] ?></div></div>
<div class="legal-company-card mb-5"><div class="row g-3"><div class="col-md-6"><?php
    $row('fa-building', 'Đơn vị', $e($company['name']));
    $row('fa-id-card', 'MST', $e($company['tax']));
    $row('fa-location-dot', 'Địa chỉ', $e($company['address'])); ?></div>
<div class="col-md-6"><?php
    $row('fa-phone', 'Điện thoại', '<a href="' . $tel . '">' . $phone . '</a>');
    $row('fa-envelope', 'Email', '<a href="mailto:' . $email . '">' . $email . '</a>');
    $row('fa-globe', 'Website', $e($company['website'])); ?></div></div></div>
<div class="legal-accordion" data-acc-group="legal">
<?php foreach ($page['items'] as $index => $item): $open = $index === 0; ?>
<div id="<?= $e($item['slug']) ?>" class="legal-accordion-item<?= $open ? ' is-open' : '' ?>" data-acc-item=""><button class="legal-accordion-trigger" aria-expanded="<?= $open ? 'true' : 'false' ?>" data-acc=""><span><?= ($index + 1) . '. ' . $e($item['title']) ?></span><i class="fa-solid fa-chevron-<?= $open ? 'up' : 'down' ?> legal-accordion-icon"></i></button><div class="legal-accordion-body"<?= $open ? '' : ' hidden=""' ?>><div class="policy-content"><?php if ($item['updated'] !== ''): ?><p class="policy-updated"><strong>Cập nhật lần cuối:</strong> <?= $e($item['updated']) ?></p><?php endif ?>
<?= $item['html'] ?></div></div></div>
<?php endforeach ?>
</div>
<div class="legal-footer-note text-center mt-5"><p>Mọi thắc mắc về chính sách, vui lòng liên hệ: <a href="mailto:<?= $email ?>"><?= $email ?></a> hoặc <a href="<?= $tel ?>"><?= $phone ?></a></p></div></div></section>
