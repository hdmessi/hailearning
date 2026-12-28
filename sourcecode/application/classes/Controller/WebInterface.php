<?php

defined('SYSPATH') or die('No direct script access.');

/** Lớp nền chung cho website và trang quản trị: chọn giao diện, CSS/JS và biến toàn cục cho view. */
abstract class Controller_WebInterface extends Controller_Template {

    protected $_title;
    protected $_array_css = array();
    protected $_array_script = array();
    protected $_language = 'vn';

    public function setTemplate($name) {
        $settings = Kohana::$config->load('template')->get($name);
        $this->template = $settings['layout'];
        $this->_title = $settings['title'];
        View::bind_global('title', $this->_title);
        View::bind_global('array_css', $this->_array_css);
        View::bind_global('array_script', $this->_array_script);
        View::set_global('url_base_theme', $settings['url_base_theme']);
    }

    /** Dùng cho getter/setter dạng $this->setTitle('...') hoặc $this->getLanguage(). */
    public function __call($name, $arguments) {
        $property = '_' . strtolower(substr($name, 3));
        $action = strtolower(substr($name, 0, 3));
        if (!property_exists($this, $property) || !in_array($action, array('get', 'set'), true)) {
            throw new BadMethodCallException('Unknown method ' . $name);
        }
        if ($action === 'get') return $this->$property;
        $this->$property = $arguments[0];
    }

    public function add_js(array $scripts) {
        $this->_array_script = array_merge($this->_array_script, $scripts);
    }

    public function add_css(array $styles) {
        $this->_array_css = array_merge($this->_array_css, $styles);
    }
}
