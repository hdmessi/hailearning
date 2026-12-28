<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $page @var array $solutions @var array $program */
$e = array('HTML', 'chars');
$form = $page['form'];
?>
<div class="inter_32e2911c-module__C8nk0a__className service-font-scope">
<?= View::factory('home/common/hero', array('hero' => $page['hero'])) ?>
<?= View::factory('home/common/solutions', array('solutions' => $solutions)) ?>
<?= View::factory('home/common/programs', array('program' => $program)) ?>
<section class="service-module__hqH50W__ctaSection"><div class="container"><div class="contact-from-wrapper" style="max-width:800px;margin:0 auto"><div class="section-title text-center mb-5"><h2 style="font-size:36px;color:var(--theme-2);font-family:var(--font-heading);font-weight:700"><?= $e($form['heading']) ?></h2>
<p class="text-muted mt-2" style="font-size:15px"><?= Site::lines($form['text']) ?></p></div>
<form class="contact-form-items"><div class="row g-4"><div class="col-lg-6"><div class="form-clt"><span>Họ và tên *</span><input type="text" placeholder="Nhập họ và tên" required="" name="name" maxlength="150" value=""></div></div>
<div class="col-lg-6"><div class="form-clt"><span>Số điện thoại *</span><input type="tel" placeholder="Nhập số điện thoại" required="" name="phone" maxlength="20" value=""></div></div>
<div class="col-lg-12"><div class="form-clt"><span>Email</span><input type="email" placeholder="Nhập địa chỉ email" name="email" maxlength="150" value=""></div></div>
<div class="col-lg-12"><div class="form-clt"><span>Nội dung tư vấn</span><textarea name="message" maxlength="5000" placeholder="Bạn muốn tư vấn về chủ đề gì?" rows="4"></textarea></div></div>
<div class="col-lg-4"><button type="submit" class="theme-btn style-2" disabled=""><?= $e($form['button']) ?><i class="fa-solid fa-arrow-right"></i></button></div>
<div class="col-lg-12" style="margin-top:10px"><?= View::factory('home/common/consent', array('id' => 'servicecta-agree-terms')) ?></div></div></form></div></div></section>
</div>
