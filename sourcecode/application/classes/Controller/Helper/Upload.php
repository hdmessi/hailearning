<?php

defined('SYSPATH') or die('No direct script access.');

/** Nhận tệp tải lên từ trang quản trị và kiểm tra đường dẫn ảnh/video đã lưu. */
class Controller_Helper_Upload {
    const IMAGE_TYPES = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp');

    private static function exists($path, $extensions) {
        // svg chỉ có sẵn trong bộ giao diện, không cho tải lên.
        return is_string($path)
            && preg_match('~^/(?:uploads|assets|cms/assets)/(?:[\w.-]+/)*[\w.-]+\.(?:' . $extensions . ')$~iD', $path)
            && strpos($path, '..') === false && is_file(DOCROOT . ltrim($path, '/'));
    }

    public static function is_image($path) { return self::exists($path, 'jpe?g|png|webp|gif|svg'); }

    public static function is_video($path) { return self::exists($path, 'mp4|webm'); }

    /** @return string Đường dẫn công khai /uploads/... @throws InvalidArgumentException khi tệp không hợp lệ. */
    public static function save_image($file, $folder) {
        self::check($file, 20, 'Vui lòng chọn ảnh JPG, PNG hoặc WebP hợp lệ, không quá 20 MB.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $size = @getimagesize($file['tmp_name']);
        if (!isset(self::IMAGE_TYPES[$mime]) || !$size || $size['mime'] !== $mime) {
            throw new InvalidArgumentException('Vui lòng chọn ảnh JPG, PNG hoặc WebP hợp lệ.');
        }
        if ($size[0] * $size[1] > 40000000) throw new InvalidArgumentException('Ảnh vượt quá 40 triệu pixel. Vui lòng thu nhỏ ảnh.');
        return self::move($file, $folder, self::IMAGE_TYPES[$mime]);
    }

    public static function save_video($file, $folder) {
        self::check($file, 20, 'Vui lòng chọn video MP4 không quá 20 MB.');
        if ((new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) !== 'video/mp4') {
            throw new InvalidArgumentException('Vui lòng chọn video MP4 hợp lệ.');
        }
        return self::move($file, $folder, 'mp4');
    }

    private static function check($file, $megabytes, $message) {
        if (!is_array($file) || !is_string($file['tmp_name'] ?? null) || ($file['error'] ?? null) !== UPLOAD_ERR_OK
            || $file['size'] < 1 || $file['size'] > $megabytes * 1048576 || !is_uploaded_file($file['tmp_name'])) {
            throw new InvalidArgumentException($message);
        }
    }

    private static function move($file, $folder, $extension) {
        $relative = 'uploads/' . $folder . '/' . date('Y/m/d');
        $directory = DOCROOT . $relative;
        if (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Không tạo được thư mục lưu tệp.');
        }
        $name = $relative . '/' . bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], DOCROOT . $name)) throw new RuntimeException('Không lưu được tệp.');
        chmod(DOCROOT . $name, 0644);
        return '/' . $name;
    }
}
