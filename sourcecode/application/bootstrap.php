<?php
defined('SYSPATH') or die('No direct script access.');

require SYSPATH . 'classes/Kohana/Core' . EXT;
if (is_file(APPPATH . 'classes/Kohana' . EXT)) {
    require APPPATH . 'classes/Kohana' . EXT;
} else {
    require SYSPATH . 'classes/Kohana' . EXT;
}

date_default_timezone_set('Asia/Ho_Chi_Minh');
setlocale(LC_ALL, 'en_US.utf-8');
mb_internal_encoding('UTF-8');

spl_autoload_register(array('Kohana', 'auto_load'));
ini_set('unserialize_callback_func', 'spl_autoload_call');

I18n::lang('vn');

Kohana::$environment = Kohana::PRODUCTION;

Kohana::init(array(
    'base_url' => '/',
    'index_file' => FALSE,
    'errors' => TRUE,
));

// Thêm mã còn thiếu trong danh sách trạng thái của Kohana 3.3.
Response::$messages[429] = 'Too Many Requests';

Kohana::$log->attach(new Log_File(APPPATH . 'logs'));
Kohana::$config->attach(new Config_File);

// Khoá ký cookie: đặt APP_COOKIE_SALT trong .env (chuỗi ngẫu nhiên, mỗi máy chủ một giá trị).
Cookie::$salt = Environment::get('APP_COOKIE_SALT');
Cookie::$httponly = TRUE;
session_set_cookie_params(array(
    'httponly' => TRUE,
    'samesite' => 'Lax',
    'secure' => ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
));

Kohana::modules(array(
    'cache' => MODPATH . 'cache',
    'database' => MODPATH . 'database',
    'minion' => MODPATH . 'minion',
    'orm' => MODPATH . 'orm',
));

// ---- Đường dẫn -------------------------------------------------------------
Route::set('admin', 'admin(/<controller>(/<action>(/<id>)))')->defaults(array(
    'directory' => 'admin', 'controller' => 'home', 'action' => 'index',
));

$slug = '[a-z0-9]+(?:-[a-z0-9]+)*';
$home = function ($controller, $action) {
    return array('directory' => 'home', 'controller' => $controller, 'action' => $action);
};
Route::set('sitemap', 'sitemap.xml')->defaults($home('feed', 'sitemap'));
Route::set('search-index', 'search-index.json')->defaults($home('feed', 'search'));

Route::set('api-contact', 'api/contact/submit')->defaults($home('api', 'contact'));
Route::set('api-appointment', 'api/appointment/submit')->defaults($home('api', 'appointment'));
Route::set('api-comment', 'api/blog/<alias>/comments', array('alias' => $slug))->defaults($home('api', 'comment'));

Route::set('program-detail', 'program/<category>/detail/<alias>', array('category' => $slug, 'alias' => $slug))
    ->defaults($home('program', 'detail'));
Route::set('program-category', 'program/<category>', array('category' => $slug))->defaults($home('program', 'category'));
Route::set('program', 'program')->defaults($home('program', 'index'));

Route::set('blog-page', 'blog/page/<page>', array('page' => '[1-9][0-9]{0,5}'))->defaults($home('blog', 'index'));
Route::set('blog-tag', 'blog/tag/<alias>(/page/<page>)', array('alias' => $slug, 'page' => '[1-9][0-9]{0,5}'))
    ->defaults($home('blog', 'tag'));
Route::set('blog-detail', 'blog/<alias>', array('alias' => $slug))->defaults($home('blog', 'detail'));
Route::set('blog', 'blog')->defaults($home('blog', 'index'));

Route::set('page', '<action>', array('action' => 'about|services|contact|appointment|legal'))->defaults(array(
    'directory' => 'home', 'controller' => 'page',
));
Route::set('home', '')->defaults($home('page', 'index'));
