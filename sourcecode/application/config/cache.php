<?php
defined('SYSPATH') or die('No direct script access.');

return array(
    'file' => array(
        'driver' => 'file',
        'cache_dir' => APPPATH . 'cache',
        'default_expire' => 864000,
        'ignore_on_delete' => array('.gitignore'),
    ),
);
