<?php

defined('SYSPATH') or die('No direct script access.');

/** Dữ liệu cho ô tìm kiếm và sitemap, tự cập nhật theo nội dung quản trị. */
class Controller_Home_Feed extends Controller {

    const PAGES = array('about' => '/about', 'service' => '/services', 'program' => '/program', 'blog' => '/blog', 'contact' => '/contact', 'appointment' => '/appointment', 'legal' => '/legal');

    public function action_search() {
        $items = array();
        foreach (self::PAGES as $key => $url) {
            $items[] = array('g' => 'Trang thông tin', 't' => Model_Service_Page::schema($key)['label'], 'u' => $url);
        }
        $categories = Model_Service_Page::categories();
        foreach ($categories as $slug => $category) {
            $items[] = array('g' => 'Chương trình học', 't' => $category['label'], 'u' => '/program/' . $slug);
        }
        foreach ((new Model_Service_Program())->published_all() as $program) {
            if (!isset($categories[$program['category']])) continue;
            $items[] = array('g' => 'Chương trình học', 't' => $program['title'], 'u' => '/program/' . $program['category'] . '/detail/' . $program['alias']);
        }
        foreach ((new Model_Service_Blog())->published_all() as $post) {
            $items[] = array('g' => 'Tin tức', 't' => $post['title'], 'u' => '/blog/' . $post['alias'], 'img' => $post['image'], 'd' => Site::date($post['published_at']), 'a' => $post['author']);
        }
        $this->response->headers('Content-Type', 'application/json; charset=utf-8')->headers('Cache-Control', 'public, max-age=300')
            ->body(json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public function action_sitemap() {
        $urls = array_merge(array('/'), array_values(self::PAGES));
        $categories = Model_Service_Page::categories();
        foreach ($categories as $slug => $category) $urls[] = '/program/' . $slug;
        foreach ((new Model_Service_Program())->published_all() as $program) {
            if (isset($categories[$program['category']])) $urls[] = '/program/' . $program['category'] . '/detail/' . $program['alias'];
        }
        foreach ((new Model_Service_Blog())->published_all() as $post) $urls[] = '/blog/' . $post['alias'];
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) $xml .= '<url><loc>' . HTML::chars(Site::host() . $url) . "</loc></url>\n";
        $this->response->headers('Content-Type', 'application/xml; charset=utf-8')->body($xml . '</urlset>');
    }
}
