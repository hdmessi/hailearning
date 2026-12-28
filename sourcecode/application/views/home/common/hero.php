<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $hero title, crumb, image */
$e = array('HTML', 'chars');
?>
<section class="breadcrumb-wrapper fix bg-cover" style="<?= Site::background($hero['image']) ?>background-position:center center;background-repeat:no-repeat;background-size:cover;background-color:#0C1830;height:clamp(400px, 50vw, 680px);max-height:680px;position:relative;overflow:hidden"><div style="position:absolute;inset:0;background:linear-gradient(180deg, rgba(5, 12, 24, 0.22), rgba(5, 12, 24, 0.68)), linear-gradient(90deg, rgba(8, 20, 42, 0.5), rgba(8, 20, 42, 0.18));z-index:0"></div>
<div class="container" style="position:relative;z-index:1"><div class="page-heading" style="height:100%;min-height:clamp(400px, 50vw, 680px);max-height:680px;padding:clamp(40px, 7vw, 88px) 0;display:flex;flex-direction:column;justify-content:center;align-items:center;gap:14px"><h1 class="breadcrumb-title" style="text-align:center"><?= $e($hero['title']) ?></h1>
<ul class="breadcrumb-list" style="justify-content:center"><li><a href="/">Trang chủ</a>
<i class="fa-solid fa-chevron-right ms-2 me-2"></i></li>
<li><?= $e($hero['crumb'] ?: $hero['title']) ?></li></ul></div></div></section>
