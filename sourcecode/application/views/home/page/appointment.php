<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $page */
$e = array('HTML', 'chars');
$columns = $page['options'] ? array_chunk($page['options'], (int) ceil(count($page['options']) / 2), true) : array();
?>
<?= View::factory('home/common/hero', array('hero' => $page['hero'])) ?>
<section class="appointment-section section-padding fix"><div class="container"><div class="appointment-wrapper"><div class="row g-4"><div class="col-lg-6"><div class="appointment-content"><div class="section-title mb-0"><span class="sub-title-2"><?= $e($page['subheading']) ?></span><h2 class="split-text-right split-text-in-right"><?= $e($page['heading']) ?></h2></div>
<p><?= Site::lines($page['text']) ?></p></div></div>
<div class="col-lg-6"><div class="calendar"><div class="calendar-header"><h2 id="month-year"></h2>
<div><button type="button" aria-label="Tháng trước">&lt;</button><button type="button" aria-label="Tháng sau">&gt;</button></div></div>
<div class="days"><?php foreach (array('T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN') as $day): ?><div><?= $day ?></div>
<?php endforeach ?></div>
<div class="dates" id="dates"></div></div></div></div></div></div></section>
<div class="contact-section section-padding fix pt-0"><div class="container"><div class="contact-from-wrapper"><form class="contact-form-items"><div class="row g-4"><div class="col-xl-12"><div class="row g-4"><div class="col-lg-4"><div class="form-clt"><span>Họ và Tên *</span><input placeholder="Họ và tên của bạn" required="" type="text" maxlength="150" value="" name="name"></div></div>
<div class="col-lg-4"><div class="form-clt"><span>Địa chỉ Email *</span><input placeholder="Địa chỉ email của bạn" required="" type="email" maxlength="150" value="" name="email"></div></div>
<div class="col-lg-4"><div class="form-clt"><span>Số Điện Thoại</span><input placeholder="Số điện thoại liên hệ" type="tel" maxlength="20" value="" name="phone"></div></div>
<div class="col-lg-6"><div class="form-clt"><span>Địa Chỉ</span><input placeholder="Địa chỉ của bạn" type="text" maxlength="250" value="" name="address"></div></div>
<div class="col-lg-6"><div class="form-clt"><span>Ngày Hẹn</span><input type="date" value="" name="appointmentDate"></div></div>
<div class="col-lg-12"><div class="form-clt"><textarea name="message" maxlength="5000" placeholder="Nhập nội dung bạn cần tư vấn chi tiết..."></textarea></div></div></div>
<div class="cheak-list-item">
<?php foreach ($columns as $number => $column): ?>
<div class="cheak-list<?= $number ? ' mb-0' : '' ?>"><?php foreach ($column as $index => $option): ?><div class="form-check"><input class="form-check-input" id="visa-<?= $index ?>" type="checkbox"><label class="form-check-label" for="visa-<?= $index ?>"><?= $e($option) ?></label></div>
<?php endforeach ?></div>
<?php endforeach ?>
</div>
<button type="submit" class="theme-btn" disabled=""><?= $e($page['button']) ?><i class="fa-solid fa-arrow-right"></i></button><div class="col-lg-12" style="margin-top:12px"><?= View::factory('home/common/consent', array('id' => 'appointment-agree-terms')) ?></div></div></div></form></div></div></div>
