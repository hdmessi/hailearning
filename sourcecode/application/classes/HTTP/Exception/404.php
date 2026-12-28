<?php

defined('SYSPATH') or die('No direct script access.');

class HTTP_Exception_404 extends Kohana_HTTP_Exception_404 {
    public function get_response() {
        $body = Controller_Portal::layout(View::factory('home/error404'), array('title' => 'Không tìm thấy trang - H.A.I Learning', 'description' => ''));
        return Response::factory()->status(404)
            ->headers('Content-Type', 'text/html; charset=utf-8')->headers('Cache-Control', 'no-store')
            ->body($body->render());
    }
}
