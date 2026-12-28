<?php

defined('SYSPATH') or die('No direct script access.');

/** Khách chỉ thấy trang báo lỗi chung; chi tiết lỗi nằm trong application/logs. */
class Kohana_Exception extends Kohana_Kohana_Exception {

    public static function response(Exception $e) {
        $status = $e instanceof HTTP_Exception ? $e->getCode() : 500;
        return Response::factory()->status($status)
            ->headers('Content-Type', 'text/html; charset=utf-8')->headers('Cache-Control', 'no-store')
            ->body('<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Hệ thống đang gián đoạn</title></head>'
                . '<body style="font-family:sans-serif;text-align:center;padding:15vh 20px;color:#0c1830"><h1>Hệ thống đang gián đoạn</h1><p>Vui lòng thử lại sau ít phút.</p><p><a href="/">Về trang chủ</a></p></body></html>');
    }
}
