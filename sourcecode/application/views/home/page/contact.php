<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $page */
$e = array('HTML', 'chars');
$links = array('email' => static function ($line) { return 'mailto:' . $line; }, 'phone' => array('Site', 'tel'));
?>
<?= View::factory('home/common/hero', array('hero' => $page['hero'])) ?>
<section class="contact-us-section-3 section-padding fix"><div class="container"><div class="row g-4">
<?php foreach ($page['cards'] as $card): $last = count($card['lines']) - 1; ?>
<div class="col-xl-4 col-lg-6 col-md-6"><div class="contact-icon-item"><div class="icon"><i class="<?= $e($card['icon']) ?>"></i></div>
<div class="content"><p><?= $e($card['title']) ?></p>
<h6><?php foreach ($card['lines'] as $index => $line): ?><span><?php if (isset($links[$card['kind']])): ?><a href="<?= $e($links[$card['kind']]($line)) ?>"><?= $e($line) ?></a><?php else: echo $e($line); endif ?><?= $index < $last ? '<br>' : '' ?></span><?php endforeach ?></h6></div></div></div>
<?php endforeach ?>
</div></div></section>
<section class="contact-section-3 section-padding fix pt-0"><div class="container"><div class="contact-from-wrapper"><h5 class="text-center"><?= $e($page['form']['heading']) ?></h5>
<p class="text-center mt-3 mb-5"><?= Site::lines($page['form']['text']) ?></p>
<div class="row g-4"><div class="col-xl-12"><form class="contact-form-items"><div class="row g-4"><div class="col-lg-4"><div class="form-clt"><span>Họ và tên *</span><input placeholder="Họ và tên" required="" type="text" maxlength="150" value="" name="name"></div></div>
<div class="col-lg-4"><div class="form-clt"><span>Email *</span><input placeholder="Email" required="" type="email" maxlength="150" value="" name="email"></div></div>
<div class="col-lg-4"><div class="form-clt"><span>Điện thoại *</span><input placeholder="Điện thoại" required="" type="tel" maxlength="20" value="" name="phone"></div></div>
<div class="col-lg-6"><div class="form-clt"><span>Địa chỉ</span><input placeholder="Địa chỉ" type="text" maxlength="250" value="" name="address"></div></div>
<div class="col-lg-6"><div class="form-clt"><span>Ngày nhận tư vấn *</span><input placeholder="Ngày" required="" type="date" value="" name="date"></div></div>
<div class="col-lg-12"><div class="form-clt"><span>Ghi chú *</span><textarea name="message" maxlength="5000" placeholder="Nội dung" required=""></textarea></div></div>
<div class="col-lg-4"><button type="submit" class="theme-btn style-2" disabled=""><?= $e($page['form']['button']) ?><i class="fa-solid fa-arrow-right"></i></button></div>
<div class="col-lg-12"><?= View::factory('home/common/consent', array('id' => 'contact-agree-terms')) ?></div></div></form></div></div></div></div></section>
<?php if ($page['map'] !== ''): ?>
<div class="map-section section-padding pt-0"><div class="map-items"><div class="googpemap"><iframe src="<?= $e($page['map']) ?>" title="Bản đồ" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="border:0"></iframe></div></div></div>
<?php endif ?>
