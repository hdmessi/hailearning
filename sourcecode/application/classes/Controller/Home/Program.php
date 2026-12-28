<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Home_Program extends Controller_Portal {

    public function action_index() {
        $page = Model_Service_Page::get('program');
        $this->show('program/index', array('page' => $page), $page['seo'], array('/assets/app/chunks/bfaa4391e8565ad2.css'));
    }

    public function action_category() {
        $category = $this->category();
        $page = Model_Service_Page::get('program');
        $this->show('program/category', array(
            'page' => $page, 'category' => $category,
            'programs' => (new Model_Service_Program())->published_in($category['slug']),
        ), array(
            'title' => 'Chương Trình ' . $category['label'] . ' - H.A.I Education',
            'description' => $page['category_hero']['text'], 'image' => $category['image'],
        ));
    }

    public function action_detail() {
        $category = $this->category();
        $program = (new Model_Service_Program())->published_one($category['slug'], $this->request->param('alias'));
        if (!$program) $this->not_found();
        $this->show('program/detail', array('category' => $category, 'program' => $program, 'data' => $program['data']), array(
            'title' => $program['data']['seo_title'] ?: $program['title'] . ' - H.A.I Education',
            'description' => $program['data']['seo_description'] ?: $program['data']['description'],
            'image' => $program['image'],
        ));
    }

    private function category() {
        $category = Model_Service_Page::categories()[$this->request->param('category')] ?? null;
        if (!$category) $this->not_found();
        return $category;
    }
}
