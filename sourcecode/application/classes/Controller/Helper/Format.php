<?php
defined('SYSPATH') or die('No direct script access.');

class Controller_Helper_Format {
    /** Ngày trong CSDL sang dạng hiển thị; trả chuỗi rỗng khi không đọc được. */
    public static function format_date($value, $format = 'd/m/Y') {
        $time = $value ? strtotime((string) $value) : false;
        return $time === false ? '' : date($format, $time);
    }
}
