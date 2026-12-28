<?php

defined('SYSPATH') or die('No direct script access.');

/** Các trang cố định; nội dung sửa ở Quản trị → Nội dung trang. */
class Controller_Home_Page extends Controller_Portal {

    public function action_index() {
        $page = Model_Service_Page::get('home');
        $this->show('page/index', array(
            'page' => $page,
            'posts' => $page['news']['enabled'] ? (new Model_Service_Blog())->published_latest(3) : array(),
        ), $page['seo'], array('/assets/app/chunks/28b1fac1112f85c8.css', '/assets/css/home-hero.css'));
    }

    public function action_about() {
        $page = Model_Service_Page::get('about');
        $this->show('page/about', array('page' => $page, 'posts' => (new Model_Service_Blog())->published_latest(3)), $page['seo'],
            array('/assets/app/chunks/db71b0e1578e55f3.css', '/assets/app/chunks/fbe12e31bd621f59.css'));
    }

    public function action_services() {
        $page = Model_Service_Page::get('service');
        $this->show('page/services', array(
            'page' => $page, 'solutions' => Model_Service_Page::get('home')['solutions'], 'program' => Model_Service_Page::get('program'),
        ), $page['seo'], array('/assets/app/chunks/db71b0e1578e55f3.css', '/assets/app/chunks/bfaa4391e8565ad2.css'));
    }

    public function action_contact() {
        $page = Model_Service_Page::get('contact');
        $this->show('page/contact', array('page' => $page), $page['seo']);
    }

    public function action_appointment() {
        $page = Model_Service_Page::get('appointment');
        $this->show('page/appointment', array('page' => $page), $page['seo']);
    }

    public function action_legal() {
        $page = Model_Service_Page::get('legal');
        $this->show('page/legal', array('page' => $page), $page['seo'], array('/assets/css/legal.css'));
    }
}
