<?php
defined('SYSPATH') or die('No direct script access.');

$connection = array(
    'type' => 'MySQLi',
    'connection' => array(
        'hostname' => Environment::get('DB_HOST', '127.0.0.1'),
        'username' => Environment::get('DB_USERNAME'),
        'password' => Environment::get('DB_PASSWORD'),
        'persistent' => FALSE,
        'database' => Environment::get('DB_DATABASE'),
    ),
    'table_prefix' => '',
    'charset' => 'utf8mb4',
    'profiling' => FALSE,
);

// Mã nguồn đọc qua 'master' và ghi qua 'slave'; website này dùng chung một CSDL.
return array('master' => $connection, 'slave' => $connection);
