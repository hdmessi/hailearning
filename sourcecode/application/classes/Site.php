<?php

defined('SYSPATH') or die('No direct script access.');

/** Hàm nhỏ dùng trong các view của website. */
class Site {
    const HOST = 'https://www.hailearning.edu.vn';

    /** Địa chỉ gốc của website; máy thử nghiệm đặt APP_URL trong .env. */
    public static function host() {
        return rtrim(Environment::get('APP_URL', self::HOST), '/');
    }

    /** Chữ nhiều dòng: giữ xuống dòng, mã hoá HTML. */
    public static function lines($text) {
        return nl2br(HTML::chars($text), false);
    }

    public static function tel($phone) {
        return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
    }

    /** Thuộc tính href đã mã hoá; liên kết ra ngoài mở tab mới. */
    public static function href($url) {
        $url = $url === '' ? '#' : $url;
        return 'href="' . HTML::chars($url) . '"'
            . (preg_match('~^https?://~i', $url) ? ' target="_blank" rel="noopener noreferrer"' : '');
    }

    /** Giá trị background-image an toàn trong thuộc tính style. */
    public static function background($path) {
        return $path === '' ? '' : 'background-image:url(' . HTML::chars(str_replace(array('(', ')', ' ', "'"), array('%28', '%29', '%20', '%27'), $path)) . ');';
    }

    /** Bọc phần chữ nổi bật nằm trong tiêu đề. */
    public static function highlight($text, $part) {
        $text = HTML::chars($text);
        $part = HTML::chars($part);
        return $part === '' ? $text : preg_replace('/' . preg_quote($part, '/') . '/u', '<span>$0</span>', $text, 1);
    }

    public static function date($value, $format = 'd F Y') {
        return Controller_Helper_Format::format_date($value, $format);
    }

    /** Biểu tượng mạng xã hội; Zalo không có trong Font Awesome nên dùng SVG riêng. */
    public static function social_icon($icon) {
        return strpos($icon, 'zalo') !== false ? View::factory('home/common/zalo')->render()
            : '<i class="' . HTML::chars($icon) . '"></i>';
    }

    public static function asset($path) {
        $file = DOCROOT . ltrim($path, '/');
        return $path . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}
