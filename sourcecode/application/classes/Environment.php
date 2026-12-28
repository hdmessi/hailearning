<?php

defined('SYSPATH') or die('No direct script access.');

/** Đọc cấu hình KEY=value trong tệp .env (cạnh thư mục sourcecode); biến môi trường của máy được ưu tiên. */
class Environment {
    private static $values;

    /** Bỏ trống $default nghĩa là cấu hình bắt buộc phải có. */
    public static function get($name, $default = null) {
        $value = getenv($name);
        if ($value !== false && $value !== '') return $value;

        if (self::$values === null) {
            $path = dirname(APPPATH, 2) . DIRECTORY_SEPARATOR . '.env';
            self::$values = is_file($path) ? @parse_ini_file($path, false, INI_SCANNER_RAW) : array();
            if (self::$values === false) {
                throw new RuntimeException('Không đọc được tệp .env.');
            }
        }
        if (($value = self::$values[$name] ?? '') !== '') return $value;
        if ($default === null) throw new RuntimeException('Thiếu cấu hình ' . $name . ' trong tệp .env.');
        return $default;
    }
}
