<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_Home extends Controller_Admin {

    public function action_index()
    {
        $this->use_tabler_layout('home', 'Tổng quan');
        $this->template->content = View::factory('admin/home/index')
            ->set('new_contacts', $this->waiting('contact', 'contacts', 'process'))
            ->set('new_comments', $this->waiting('comment', 'blog_comments', 'active'));
    }

    private function waiting($module, $table, $column)
    {
        if (!Controller_Helper_Authentication::check_permission_admin('admin', $module, 'list')) return null;
        return (int) DB::select(array(DB::expr('COUNT(*)'), 'total'))->from($table)->where($column, '=', 0)->execute('master')->get('total');
    }
}
