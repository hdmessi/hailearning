<?php

defined('SYSPATH') or die('No direct script access.');

/** Nhận form liên hệ, đặt lịch và bình luận từ website; luôn trả JSON {success, message|error}. */
class Controller_Home_Api extends Controller {
    private $input = array();
    private $errors = array();

    public function action_contact() {
        if (!$this->accept()) return;
        $program = $this->field('programName', 'Chương trình', 250);
        $values = array(
            'source' => $program !== '' ? 'program' : 'contact', 'program' => $program,
            'fullname' => $this->field('name', 'Họ và tên', 150, true), 'phone' => $this->phone('phone', true),
            'email' => $this->email('email'), 'address' => $this->field('address', 'Địa chỉ', 250),
            'appointment_date' => $this->date('date'), 'message' => $this->field('message', 'Nội dung', 5000),
        );
        $this->store_contact($values, 'Cảm ơn bạn! Chúng tôi sẽ liên hệ sớm.');
    }

    public function action_appointment() {
        if (!$this->accept()) return;
        $options = Model_Service_Page::get('appointment')['options'];
        $topics = array_filter(array_slice((array) ($this->input['visaTypes'] ?? array()), 0, 60), function ($topic) use ($options) {
            return in_array($topic, $options, true);
        });
        $values = array(
            'source' => 'appointment', 'fullname' => $this->field('name', 'Họ và tên', 150, true),
            'phone' => $this->phone('phone', false), 'email' => $this->email('email', true),
            'address' => $this->field('address', 'Địa chỉ', 250), 'appointment_date' => $this->date('appointmentDate'),
            'topics' => implode("\n", array_unique($topics)), 'message' => $this->field('message', 'Nội dung', 5000),
        );
        $this->store_contact($values, 'Đặt lịch thành công! Chúng tôi sẽ liên hệ sớm.');
    }

    public function action_comment() {
        if (!$this->accept()) return;
        $post = (new Model_Service_Blog())->published_by_alias($this->request->param('alias'));
        if (!$post) return $this->answer(404, 'Không tìm thấy bài viết.');
        $values = array(
            'fullname' => $this->field('authorName', 'Tên', 150, true), 'email' => $this->email('authorEmail'),
            'phone' => $this->phone('authorPhone', false), 'address' => $this->field('authorAddress', 'Địa chỉ', 250),
            'content' => $this->field('content', 'Bình luận', 3000, true),
        );
        if ($this->errors) return $this->answer(400, $this->errors[0]);
        (new Model_Service_Comment())->add($post['id'], $values);
        $this->answer(200, 'Cảm ơn bạn! Bình luận sẽ hiển thị sau khi được duyệt.');
    }

    private function store_contact(array $values, $message) {
        if ($this->errors) return $this->answer(400, $this->errors[0]);
        $values += array('code' => 'HAI-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4))), 'process' => 0, 'created' => date('Y-m-d H:i:s'));
        DB::insert('contacts', array_keys($values))->values(array_values($values))->execute('slave');
        $this->answer(200, $message);
    }

    /** Chỉ nhận JSON gửi từ chính website và giới hạn số lần gửi. */
    private function accept() {
        if ($this->request->method() !== HTTP_Request::POST) return $this->answer(405, 'Yêu cầu không hợp lệ.');
        $origin = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
        $host = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        if (!$origin || !$host || strcasecmp($origin, $host) !== 0 || strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
            return $this->answer(403, 'Yêu cầu không hợp lệ.');
        }
        $body = $this->request->body();
        $this->input = strlen($body) <= 65536 ? json_decode($body, true) : null;
        if (!is_array($this->input)) return $this->answer(400, 'Dữ liệu gửi lên không hợp lệ.');
        $name = 'form|' . Request::$client_ip;
        if (Model_Service_Throttle::exceeded($name, 10)) return $this->answer(429, 'Bạn đã gửi quá nhiều lần. Vui lòng thử lại sau 15 phút.');
        Model_Service_Throttle::hit($name);
        return true;
    }

    private function field($key, $label, $limit, $required = false) {
        $value = $this->input[$key] ?? '';
        $value = is_string($value) ? trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value)) : '';
        if ($required && $value === '') $this->errors[] = 'Vui lòng nhập ' . mb_strtolower($label) . '.';
        if (mb_strlen($value) > $limit) $this->errors[] = $label . ' tối đa ' . $limit . ' ký tự.';
        return $value;
    }

    private function phone($key, $required) {
        $value = $this->field($key, 'Số điện thoại', 20, $required);
        if ($value !== '' && !preg_match('/^\+?(?:[ ().-]*\d){8,15}[ ().-]*$/D', $value)) $this->errors[] = 'Số điện thoại không hợp lệ.';
        return $value;
    }

    private function email($key, $required = false) {
        $value = $this->field($key, 'Email', 150, $required);
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) $this->errors[] = 'Email không hợp lệ.';
        return $value;
    }

    private function date($key) {
        $value = $this->field($key, 'Ngày', 10);
        if ($value === '') return null;
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) $this->errors[] = 'Ngày không hợp lệ.';
        return $value;
    }

    private function answer($status, $text) {
        $ok = $status === 200;
        $this->response->status($status)->headers('Content-Type', 'application/json; charset=utf-8')->headers('Cache-Control', 'no-store')
            ->body(json_encode(array('success' => $ok, $ok ? 'message' : 'error' => $text), JSON_UNESCAPED_UNICODE));
        return false;
    }
}
