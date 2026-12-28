<?php

defined('SYSPATH') or die('No direct access allowed.');

/** Đếm số lần thực hiện trong 15 phút gần nhất: chặn dò mật khẩu và gửi form liên tục. */
class Model_Service_Throttle {
    const SECONDS = 900;

    private static function key($name) {
        return hash('sha256', $name);
    }

    public static function exceeded($name, $limit) {
        $since = date('Y-m-d H:i:s', time() - self::SECONDS);
        DB::delete('throttle_hits')->where('created', '<', $since)->execute('slave');
        return (int) DB::select(array(DB::expr('COUNT(*)'), 'total'))->from('throttle_hits')
            ->where('hit_key', '=', self::key($name))->execute('slave')->get('total') >= $limit;
    }

    public static function hit($name) {
        DB::insert('throttle_hits', array('hit_key', 'created'))->values(array(self::key($name), date('Y-m-d H:i:s')))->execute('slave');
    }

    public static function clear($name) {
        DB::delete('throttle_hits')->where('hit_key', '=', self::key($name))->execute('slave');
    }
}
