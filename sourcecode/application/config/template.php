<?php

defined('SYSPATH') or die('No direct access allowed.');

// CSS/JS của trang quản trị nằm trong media/themes/admin/default/css; của website nằm trong assets/.
return array(
    'admin' => array(
        'layout' => '../template/admin/default/document',
        'title' => 'Quản trị H.A.I Learning',
        'url_base_theme' => '/media/themes/admin/default',
    ),
    'portal' => array(
        'layout' => '../template/portal/default/layout',
        'title' => 'H.A.I Learning',
        'url_base_theme' => '/assets',
    ),
    'admin_login' => array(
        'array_css' => array('tabler.min', 'admin-login-brand', 'admin-login'),
        'array_script' => array('admin-login'),
    ),
    'admin_shell' => array(
        'array_css' => array('tabler.min', 'admin-login-brand', 'admin-shell'),
        'array_script' => array('tabler.min'),
    ),
    'admin_blog' => array(
        'array_css' => array('admin-blog'),
        'array_script' => array('admin-blog'),
    ),
    'admin_content' => array(
        'array_css' => array('admin-content'),
        'array_script' => array('../js/tinymce/tinymce.min', 'admin-image-upload', 'admin-content'),
    ),
);
