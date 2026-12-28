<?php
defined('SYSPATH') or die('No direct script access.');

return array(
    'password' => array(
        'not_empty' => 'Tên đăng nhập hoặc mật khẩu không đúng.',
    ),
    'username' => array(
        'not_empty' => 'Tên đăng nhập hoặc mật khẩu không đúng.',
        'Model_Service_User::username_available' => 'Tên đăng nhập hoặc mật khẩu không đúng.',
    ),
);
?>
