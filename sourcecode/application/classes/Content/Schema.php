<?php

defined('SYSPATH') or die('No direct script access.');

/**
 * Đọc/kiểm tra nội dung JSON theo khai báo trong config/content.php.
 * Mọi trường ngoài khai báo đều bị bỏ, nên dữ liệu gửi từ form luôn đúng khuôn trước khi vào CSDL.
 *
 * Kiểu trường: text, area, html, image, video, url, icon, slug, bool, select, number, date, checks (chọn nhiều), group, list.
 */
class Content_Schema {
    const LIMITS = array('text' => 300, 'area' => 5000, 'html' => 200000, 'image' => 400, 'video' => 400, 'url' => 1000, 'icon' => 80, 'slug' => 120);

    /** Bù các trường còn thiếu để template không phải kiểm tra từng khoá. */
    public static function fill(array $fields, $data) {
        $data = is_array($data) ? $data : array();
        $result = array();
        foreach ($fields as $key => $field) $result[$key] = self::fill_value($field, $data[$key] ?? null);
        return $result;
    }

    private static function fill_value(array $field, $value) {
        switch ($field['type']) {
            case 'group':
                return self::fill($field['fields'], $value);
            case 'list':
                $rows = array();
                foreach (is_array($value) ? array_values($value) : array() as $row) {
                    $rows[] = isset($field['fields']) ? self::fill($field['fields'], $row) : self::fill_value($field['of'], $row);
                }
                return $rows;
            case 'bool':
                return $value === null ? (bool) ($field['default'] ?? true) : (bool) $value;
            case 'select':
                return is_string($value) && isset($field['options'][$value]) ? $value : (string) key($field['options']);
            case 'checks':
                return array_values(array_map('intval', array_filter(is_array($value) ? $value : array(), 'is_scalar')));
            case 'number':
                return is_numeric($value) ? (int) $value : 0;
        }
        return is_scalar($value) ? (string) $value : '';
    }

    /** @param string[] $errors Nhận lỗi tiếng Việt kèm vị trí trường. */
    public static function clean(array $fields, $input, array &$errors, $path = '') {
        $input = is_array($input) ? $input : array();
        $result = array();
        foreach ($fields as $key => $field) {
            $label = $path . ($field['label'] ?? $key);
            $result[$key] = self::clean_value($field, $input[$key] ?? null, $errors, $label);
        }
        return $result;
    }

    private static function clean_value(array $field, $value, array &$errors, $label) {
        $type = $field['type'];
        if ($type === 'group') return self::clean($field['fields'], $value, $errors, $label . ' › ');
        if ($type === 'list') {
            $value = is_array($value) ? array_values($value) : array();
            $max = $field['max'] ?? 60;
            if (count($value) > $max) {
                $errors[] = $label . ': tối đa ' . $max . ' mục.';
                $value = array_slice($value, 0, $max);
            }
            $rows = array();
            foreach ($value as $index => $row) {
                $name = $label . ' #' . ($index + 1);
                $rows[] = isset($field['fields']) ? self::clean($field['fields'], $row, $errors, $name . ' › ')
                    : self::clean_value($field['of'], $row, $errors, $name);
            }
            return $rows;
        }
        if ($type === 'checks') {
            $ids = array_values(array_unique(array_map('intval', array_filter(is_array($value) ? $value : array(), 'is_scalar'))));
            if (array_diff($ids, array_keys($field['options']))) $errors[] = $label . ': lựa chọn không hợp lệ.';
            return array_values(array_intersect($ids, array_keys($field['options'])));
        }
        if ($type === 'bool') return $value === true || $value === 1 || $value === '1';
        if ($type === 'number') {
            if ($value === null || $value === '') return 0;
            if (!is_scalar($value) || !ctype_digit((string) $value) || $value > 1000000) {
                $errors[] = $label . ': cần là số nguyên từ 0 đến 1.000.000.';
                return 0;
            }
            return (int) $value;
        }
        $value = is_scalar($value) && !is_bool($value) ? trim(str_replace("\r\n", "\n", (string) $value)) : '';
        if (!mb_check_encoding($value, 'UTF-8')) $value = '';
        if ($type !== 'area' && $type !== 'html') $value = trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $value));
        if ($type === 'select') {
            if (!isset($field['options'][$value])) {
                $errors[] = $label . ': lựa chọn không hợp lệ.';
                return (string) key($field['options']);
            }
            return $value;
        }
        if ($value === '') {
            if (!empty($field['required'])) $errors[] = $label . ': vui lòng nhập.';
            return '';
        }
        if ($type === 'date') {
            $date = DateTime::createFromFormat('!Y-m-d', $value);
            if (!$date || $date->format('Y-m-d') !== $value) {
                $errors[] = $label . ': ngày không hợp lệ.';
                return date('Y-m-d');
            }
            return $value;
        }
        $limit = $field['max'] ?? self::LIMITS[$type];
        if (mb_strlen($value) > $limit) {
            $errors[] = $label . ': tối đa ' . number_format($limit, 0, ',', '.') . ' ký tự.';
            return mb_substr($value, 0, $limit);
        }
        if ($type === 'html') return Controller_Helper_BlogContent::clean($value);
        if ($type === 'image' && !Controller_Helper_Upload::is_image($value)) $errors[] = $label . ': ảnh không hợp lệ hoặc không còn trên máy chủ.';
        if ($type === 'video' && !Controller_Helper_Upload::is_video($value)) $errors[] = $label . ': video không hợp lệ hoặc không còn trên máy chủ.';
        if ($type === 'url' && !self::is_url($value)) $errors[] = $label . ': đường dẫn cần bắt đầu bằng /, #, https://, mailto: hoặc tel:.';
        if ($type === 'icon' && !preg_match('/^fa[a-z-]*(?: fa-[a-z0-9-]+)+$/D', $value)) $errors[] = $label . ': tên icon Font Awesome không hợp lệ (ví dụ: fa-solid fa-users).';
        if ($type === 'slug' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $value)) $errors[] = $label . ': chỉ gồm chữ thường không dấu, số và dấu gạch nối.';
        return $value;
    }

    public static function is_url($value) {
        if (preg_match('/[\x00-\x20"\'<>\\\\]/', $value)) return false;
        if (preg_match('~^(?:/(?!/)|#)~', $value)) return true;
        if (preg_match('~^https?://~i', $value)) return filter_var($value, FILTER_VALIDATE_URL) !== false;
        return (bool) preg_match('~^(?:mailto:[^\s@]+@[^\s@]+|tel:\+?[0-9().-]+)$~iD', $value);
    }
}
