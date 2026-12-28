<?php
defined('SYSPATH') or die('No direct script access.');

/** Simple Blog error response: legacy Kohana's debug renderer fails on PHP 8. */
class Controller_Helper_BlogHttpException extends HTTP_Exception_Expected {
    public function __construct($status, $message = 'Không thực hiện được yêu cầu.') {
        $this->_code = $status;
        parent::__construct($message);
        $this->_response->headers('Content-Type', 'text/plain; charset=utf-8')->headers('Cache-Control', 'no-store')->body($message);
    }
}
