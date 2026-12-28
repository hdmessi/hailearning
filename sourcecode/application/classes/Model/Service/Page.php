<?php

defined('SYSPATH') or die('No direct access allowed.');

/** Nội dung các trang cố định: mỗi trang một dòng trong bảng page_contents, dữ liệu dạng JSON. */
class Model_Service_Page {
    private static $loaded = array();

    public static function schema($key) {
        return Kohana::$config->load('content')->get('pages')[$key] ?? null;
    }

    public static function get($key) {
        if (!isset(self::$loaded[$key])) {
            $data = DB::select('data')->from('page_contents')->where('page_key', '=', $key)->execute('master')->get('data');
            self::$loaded[$key] = Content_Schema::fill(self::schema($key)['fields'], json_decode((string) $data, true));
        }
        return self::$loaded[$key];
    }

    public function all() {
        return DB::select('id', 'page_key', 'modified')->from('page_contents')->execute('master')->as_array('page_key');
    }

    public function save($key, array $data) {
        $row = DB::select('id')->from('page_contents')->where('page_key', '=', $key)->execute('slave')->current();
        if (!$row) throw new RuntimeException('Missing page row: ' . $key);
        $id = (int) $row['id'];
        Model_AdminAudit::write('page', 'update', $id, function () use ($id, $key, $data) {
            DB::update('page_contents')->set(array(
                'title' => self::schema($key)['label'],
                'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                'modified' => date('Y-m-d H:i:s'),
            ))->where('id', '=', $id)->execute('slave');
            return $id;
        });
        unset(self::$loaded[$key]);
    }

    /** @return array Bậc học theo slug, đúng thứ tự khai báo trong trang Chương trình. */
    public static function categories() {
        return array_column(self::get('program')['categories'], null, 'slug');
    }
}
