<?php
defined('SYSPATH') or die('No direct script access.');
$e = array('HTML', 'chars');
$contact = $general['contact'];
$header = $general['header'];
$socials = static function ($labelled) use ($general, $e) {
    foreach ($general['social'] as $social) {
        echo '<a ' . Site::href($social['href']) . ($labelled ? ' aria-label="' . $e($social['label']) . '"' : '') . '>' . Site::social_icon($social['icon']) . '</a>';
    }
};
$submenu = static function (array $items) use (&$submenu, $e) {
    echo '<ul class="submenu">';
    foreach ($items as $item) {
        $children = $item['children'] ?? array();
        echo '<li class="' . ($children ? 'has-dropdown' : '') . '"><a ' . Site::href($item['url']) . '>' . $e($item['title']) . ($children ? '<i class="fas fa-angle-right"></i>' : '') . '</a>';
        if ($children) $submenu($children);
        echo '</li>';
    }
    echo '</ul>';
};
$mobile = static function (array $items, $level) use (&$mobile, $e) {
    foreach ($items as $item) {
        $children = $item['children'] ?? array();
        echo '<li class="mobile-menu-item mobile-menu-level-' . $level . '"><div class="mobile-menu-item-wrapper">';
        if ($children) {
            echo '<span class="mobile-menu-link">' . $e($item['title']) . '</span><button class="mobile-menu-toggle" aria-label="Mở menu ' . $e($item['title']) . '"><i class="fas fa-plus"></i></button></div>';
            echo '<ul class="mobile-submenu mobile-submenu-level-' . ($level + 1) . ' ">';
            $mobile($children, $level + 1);
            echo '</ul></li>';
        } else {
            echo '<a class="mobile-menu-link" ' . Site::href($item['url']) . '>' . $e($item['title']) . '</a></div></li>';
        }
    }
};
?>
<button id="back-top" class="back-to-top show" aria-label="Lên đầu trang"><i class="fa-regular fa-arrow-up"></i></button><div class="mouseCursor cursor-outer"></div><div class="mouseCursor cursor-inner"></div>
<div class="header-top-section"><div class="container-fluid"><div class="header-top-wrapper"><div class="header-left"><ul class="list d-flex align-items-center mb-0 p-0 list-unstyled">
    <li class="style-2 d-flex align-items-center me-4"><span class="me-2">Hotline</span><i class="fa-solid fa-phone me-2"></i><a href="<?= $e(Site::tel($contact['phone'])) ?>"><?= $e($contact['phone']) ?></a></li>
    <li class="d-flex align-items-center me-4"><i class="fa-solid fa-location-dot me-2"></i><?= $e($contact['address']) ?></li>
    <li class="d-flex align-items-center"><i class="fa-solid fa-envelope me-2"></i><a href="mailto:<?= $e($contact['email']) ?>"><?= $e($contact['email']) ?></a></li>
</ul></div><div class="header-right"><div class="social-item"><?php $socials(true) ?></div></div></div></div></div>
<header id="header-sticky" class="header-1"><div class="container-fluid"><div class="mega-menu-wrapper"><div class="header-main"><div class="header-left"><div class="logo"><a class="header-logo-2" href="/"><img src="<?= $e($header['logo']) ?>" alt="<?= $e($header['logo_alt']) ?>" style="max-height:4rem"></a></div><div class="mean__menu-wrapper"><div class="main-menu"><nav id="mobile-menu"><ul>
<?php foreach ($general['menu'] as $item): $children = $item['children']; ?>
    <li class="<?= $children ? 'has-dropdown' : '' ?> "><a class="border-none" <?= Site::href($item['url']) ?>><?= $e($item['title']) ?><?= $children ? '<i class="fas fa-angle-down"></i>' : '' ?></a><?php if ($children) $submenu($children) ?></li>
<?php endforeach ?>
</ul></nav></div></div></div><div class="header-right d-flex align-items-center mt-0"><div class="header-call-item"><button class="main-header__search search-toggler mobile-search-icon" aria-label="Tìm kiếm"><i class="fa-regular fa-magnifying-glass"></i></button><button class="main-header__search search-toggler desktop-search-icon" aria-label="Tìm kiếm"><i class="fa-regular fa-magnifying-glass"></i></button><?php if ($header['button']['label'] !== ''): ?><a class="theme-btn" <?= Site::href($header['button']['href']) ?>><?= $e($header['button']['label']) ?><i class="fa-solid fa-arrow-right"></i></a><?php endif ?><div class="header__hamburger my-auto mobile-hamburger"><div class="sidebar__toggle" style="cursor:pointer"><i class="fa-solid fa-bars"></i></div></div><div class="header__hamburger my-auto desktop-hamburger"><div class="sidebar__toggle" style="cursor:pointer"><i class="fa-solid fa-bars-staggered"></i></div></div></div></div></div></div></div></header>
<div class="mobile-slide-menu "><div class="offcanvas__wrapper"><div class="offcanvas__content"><div class="mobile-menu-header"><div class="mobile-menu-logo"><a href="/"><img alt="<?= $e($header['logo_alt']) ?>" loading="lazy" width="150" height="40" decoding="async" style="color:transparent;max-height:35px;width:auto;height:auto" src="<?= $e($header['logo']) ?>"></a></div><button class="mobile-menu-close" aria-label="Đóng menu"><i class="fas fa-times"></i></button></div>
<nav class="mobile-menu-nav"><ul class="mobile-menu-list"><?php $mobile($general['menu'], 0) ?></ul></nav>
<div class="offcanvas__contact d-xl-block"><h4>Thông tin liên lạc</h4><ul>
    <li class="d-flex align-items-center"><div class="offcanvas__contact-icon"><i class="fal fa-map-marker-alt"></i></div><div class="offcanvas__contact-text"><a target="_blank" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($contact['address']) ?>" rel="noopener noreferrer"><?= $e($contact['address']) ?></a></div></li>
    <li class="d-flex align-items-center"><div class="offcanvas__contact-icon mr-15"><i class="fal fa-envelope"></i></div><div class="offcanvas__contact-text"><a href="mailto:<?= $e($contact['email']) ?>"><span><?= $e($contact['email']) ?></span></a></div></li>
    <li class="d-flex align-items-center"><div class="offcanvas__contact-icon mr-15"><i class="fal fa-clock"></i></div><div class="offcanvas__contact-text"><span><?= $e($contact['hours']) ?></span></div></li>
    <li class="d-flex align-items-center"><div class="offcanvas__contact-icon mr-15"><i class="far fa-phone"></i></div><div class="offcanvas__contact-text"><a href="<?= $e(Site::tel($contact['phone'])) ?>"><?= $e($contact['phone']) ?></a></div></li>
</ul><div class="social-icon d-flex align-items-center"><?php $socials(true) ?></div></div></div></div></div><div class="mobile-menu-overlay "></div>
<div class="search-popup "><div class="search-popup__overlay search-toggler"></div><div class="search-popup__content" style="position:relative"><form class="search-popup__form"><input type="text" id="search" placeholder="Search Here..." autocomplete="off" value=""><button type="submit" aria-label="search submit" class="search-btn"><span><i class="fa-regular fa-magnifying-glass"></i></span></button></form></div></div>
