<?php

defined('SYSPATH') or die('No direct access allowed.');

/** Chương trình học: cột chính trong bảng programs, phần chi tiết là JSON theo config/content.php. */
class Model_Service_Program {
    const COLUMNS = array('category', 'title', 'alias', 'university', 'logo', 'image', 'status', 'active', 'order_no');

    public static function schema() {
        return Kohana::$config->load('content')->get('program');
    }

    private static function decode($row) {
        $row['data'] = Content_Schema::fill(self::schema(), json_decode((string) $row['data'], true));
        return $row;
    }

    private function published() {
        return DB::select()->from('programs')->where('active', '=', 1)
            ->order_by('order_no', 'desc')->order_by('id', 'asc');
    }

    public function published_all() {
        return array_map(array(__CLASS__, 'decode'), $this->published()->execute('master')->as_array());
    }

    public function published_in($category) {
        return array_map(array(__CLASS__, 'decode'), $this->published()->where('category', '=', $category)->execute('master')->as_array());
    }

    public function published_one($category, $alias) {
        $row = $this->published()->where('category', '=', $category)->where('alias', '=', $alias)->execute('master')->current();
        return $row ? self::decode($row) : null;
    }

    public function find($id) {
        $row = is_scalar($id) && ctype_digit((string) $id) ? DB::select()->from('programs')->where('id', '=', $id)->execute('slave')->current() : null;
        return $row ? self::decode($row) : null;
    }

    public function listing($search, $category) {
        $query = DB::select('id', 'category', 'title', 'alias', 'university', 'logo', 'status', 'active', 'order_no', 'created')->from('programs');
        if ($category !== '') $query->where('category', '=', $category);
        if ($search !== '') {
            $like = '%' . addcslashes($search, '\\%_') . '%';
            $query->where_open()->where('title', 'LIKE', $like)->or_where('university', 'LIKE', $like)->where_close();
        }
        return $query->order_by('category')->order_by('order_no', 'desc')->order_by('id')->execute('master')->as_array();
    }

    public function alias_taken($category, $alias, $id) {
        return (bool) DB::select('id')->from('programs')->where('category', '=', $category)->where('alias', '=', $alias)
            ->where('id', '!=', (int) $id)->execute('slave')->count();
    }

    public function save(array $values, array $data, $id) {
        $values['data'] = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $values[$id ? 'modified' : 'created'] = date('Y-m-d H:i:s');
        return Model_AdminAudit::write('program', $id ? 'update' : 'create', $id, function () use ($values, $id) {
            if ($id) {
                DB::update('programs')->set($values)->where('id', '=', $id)->execute('slave');
                return $id;
            }
            return DB::insert('programs', array_keys($values))->values(array_values($values))->execute('slave')[0];
        });
    }

    public function set_active($id, $active) {
        Model_AdminAudit::write('program', 'status', $id, function () use ($id, $active) {
            DB::update('programs')->set(array('active' => $active, 'modified' => date('Y-m-d H:i:s')))->where('id', '=', $id)->execute('slave');
            return $id;
        });
    }

    public function delete($id) {
        Model_AdminAudit::write('program', 'delete', $id, function () use ($id) {
            return DB::delete('programs')->where('id', '=', $id)->execute('slave') ? $id : 0;
        });
    }
}
