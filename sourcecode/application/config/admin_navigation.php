<?php
defined('SYSPATH') or die('No direct script access.');

// Menu quản trị. Quyền thật sự do Controller_Admin kiểm tra ở từng thao tác.
return array(
    'sidebar_hidden' => array(),
    'sidebar_disabled' => array(),
    'items' => array(
        array('key' => 'home', 'label' => 'Tổng quan', 'path' => 'admin/home/index', 'icon' => 'home', 'section' => 'KHÔNG GIAN LÀM VIỆC', 'permission' => null),
        array('key' => 'page', 'label' => 'Nội dung trang', 'path' => 'admin/page/list', 'icon' => 'book', 'section' => 'QUẢN LÝ NỘI DUNG', 'permission' => array('page', 'list'), 'description' => 'Sửa chữ, hình ảnh, menu, chân trang của từng trang.', 'tone' => 'gold'),
        array('key' => 'program', 'label' => 'Chương trình học', 'path' => 'admin/program/list', 'icon' => 'grid', 'section' => 'QUẢN LÝ NỘI DUNG', 'permission' => array('program', 'list'), 'description' => 'Thêm, sửa chương trình đào tạo, học phí, lộ trình học.', 'tone' => 'sage'),
        array('key' => 'blog', 'label' => 'Tin tức', 'path' => 'admin/blog/list', 'icon' => 'file', 'section' => 'QUẢN LÝ NỘI DUNG', 'permission' => array('blog', 'list'), 'description' => 'Soạn và xuất bản bài viết.', 'tone' => 'clay'),
        array('key' => 'tag', 'label' => 'Thẻ bài viết', 'path' => 'admin/tag/list', 'icon' => 'tag', 'section' => 'QUẢN LÝ NỘI DUNG', 'permission' => array('tag', 'list')),
        array('key' => 'contact', 'label' => 'Liên hệ & đặt lịch', 'path' => 'admin/contact/list', 'icon' => 'message', 'section' => 'KHÁCH HÀNG', 'permission' => array('contact', 'list'), 'description' => 'Yêu cầu tư vấn và lịch hẹn khách gửi từ website.', 'tone' => 'gold'),
        array('key' => 'comment', 'label' => 'Bình luận', 'path' => 'admin/comment/list', 'icon' => 'bell', 'section' => 'KHÁCH HÀNG', 'permission' => array('comment', 'list'), 'description' => 'Duyệt bình luận trước khi hiện trên bài viết.', 'tone' => 'sage'),
        array('key' => 'user', 'label' => 'Tài khoản quản trị', 'path' => 'admin/user/list', 'icon' => 'lock', 'section' => 'HỆ THỐNG', 'permission' => array('user', 'list')),
        array('key' => 'audit', 'label' => 'Nhật ký thay đổi', 'path' => 'admin/audit/list', 'icon' => 'clock', 'section' => 'HỆ THỐNG', 'permission' => null),
    ),
);
