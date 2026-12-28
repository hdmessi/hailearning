<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Home_Blog extends Controller_Portal {
    const PAGE_SIZE = 3;

    public function action_index() {
        $page = Model_Service_Page::get('blog');
        $number = (int) $this->request->param('page', 1);
        if ($this->request->param('page') === '1') $this->redirect('/blog', 301);
        $posts = (new Model_Service_Blog())->published_page($number, self::PAGE_SIZE);
        if ($number > $posts['pages']) $this->not_found();
        $seo = $page['seo'];
        if ($number > 1) $seo['title'] .= ' - Trang ' . $number;
        $this->show('blog/index', array('hero' => $page['hero'], 'posts' => $posts, 'base' => '/blog', 'sidebar' => $this->sidebar()), $seo);
    }

    public function action_tag() {
        $service = new Model_Service_Blog();
        $tag = $service->tag_by_alias($this->request->param('alias'));
        if (!$tag) $this->not_found();
        $number = (int) $this->request->param('page', 1);
        $posts = $service->published_page($number, self::PAGE_SIZE, (int) $tag['id']);
        if ($number > $posts['pages']) $this->not_found();
        $this->show('blog/index', array(
            'hero' => array('title' => $tag['name'], 'crumb' => 'Blog Tag', 'image' => ''),
            'posts' => $posts, 'base' => '/blog/tag/' . $tag['alias'], 'sidebar' => $this->sidebar(),
        ), array('title' => $tag['name'] . ' - Tin tức H.A.I Learning', 'description' => 'Bài viết về ' . $tag['name'] . ' của H.A.I Learning.'));
    }

    public function action_detail() {
        $service = new Model_Service_Blog();
        $post = $service->published_by_alias($this->request->param('alias'));
        if (!$post) $this->not_found();
        $summary = trim($post['short_description']);
        $this->show('blog/detail', array(
            'post' => $post, 'comments' => (new Model_Service_Comment())->approved($post['id']),
            'url' => Site::host() . '/blog/' . $post['alias'], 'sidebar' => $this->sidebar(),
        ), array(
            'title' => $post['title'], 'image' => $post['image'],
            'description' => mb_strlen($summary) > 10 ? $summary : Text::limit_chars(trim(html_entity_decode(strip_tags($post['description']), ENT_QUOTES, 'UTF-8')), 160, '…', true),
        ));
    }

    private function sidebar() {
        return View::factory('home/blog/sidebar', array(
            'recent' => (new Model_Service_Blog())->published_latest(5), 'tags' => Model_Service_Page::get('blog')['tags'],
        ));
    }
}
