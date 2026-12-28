<?php
defined('SYSPATH') or die('No direct script access.');

return array(
    'password' => array('not_empty' => 'Vui lòng nhập mật khẩu.'),
    'username' => array(
        'not_empty' => 'Vui lòng nhập tên đăng nhập.',
        'Model_Service_User::username_add_available' => 'Tên đăng nhập đã tồn tại.',
        'Model_Service_User::username_edit_available' => 'Tên đăng nhập đã tồn tại.',
    ),
    'email' => array(
        'Model_Service_User::email_add_available' => 'Email đã được dùng cho tài khoản khác.',
        'Model_Service_User::email_edit_available' => 'Email đã được dùng cho tài khoản khác.',
    ),
    'fullname' => array('not_empty' => 'Vui lòng nhập họ và tên.'),
);
