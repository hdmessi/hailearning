<?php

defined('SYSPATH') or die('No direct script access.');

/** Lớp nền của website: nạp thông tin chung (menu, chân trang) và SEO. */
class Controller_Portal extends Controller_WebInterface {

    public function before() {
        $this->setTemplate('portal');
        parent::before();
        $this->response->headers('X-Content-Type-Options', 'nosniff');
        $this->response->headers('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->response->headers('X-Frame-Options', 'SAMEORIGIN');
    }

    /**
     * @param array $seo title, description, image
     * @param string[] $styles CSS riêng của trang (đường dẫn trong /assets)
     */
    protected function show($view, array $data, array $seo, array $styles = array()) {
        View::set_global('general', Model_Service_Page::get('general'));
        $path = '/' . ltrim($this->request->uri(), '/');
        $this->template->set('seo', $seo + array('title' => '', 'description' => '', 'image' => ''))
            ->set('canonical', Site::host() . $path)
            ->set('styles', $styles)
            ->set('content', View::factory('home/' . $view, $data));
    }

    protected function not_found() {
        throw HTTP_Exception::factory(404, 'Không tìm thấy trang.');
    }

    public static function layout(View $content, array $seo) {
        $settings = Kohana::$config->load('template')->get('portal');
        View::set_global('general', Model_Service_Page::get('general'));
        return View::factory($settings['layout'], array(
            'seo' => $seo + array('image' => ''), 'canonical' => null, 'styles' => array(), 'content' => $content,
        ));
    }
}
