<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_Comment extends Controller_Admin {

    public function before() {
        parent::before();
        $this->use_tabler_layout('comment', 'Bình luận');
    }

    private function comment() {
        $comment = (new Model_Service_Comment())->find($this->request->post('id'));
        if (!$comment) throw new Controller_Helper_BlogHttpException(404, 'Không tìm thấy bình luận.');
        return $comment;
    }

    private function return_url() {
        return $this->list_return_url('admin/comment/list', array('searchtext', 'status', 'page'));
    }

    public function action_list() {
        $query = array_filter($this->request->query(), 'is_string');
        $params = array(
            'searchtext' => mb_substr(trim($query['searchtext'] ?? ''), 0, 200),
            'status' => in_array($query['status'] ?? '', array('0', '1'), true) ? $query['status'] : '',
        );
        $result = (new Model_Service_Comment())->page($params['status'], $params['searchtext'], max(1, (int) ($query['page'] ?? 1)), 20);
        $this->template->content = View::factory('admin/comment/list', $result)
            ->set('params', $params)->set('permissions', $this->permissions('comment', array('active', 'deleted')));
    }

    public function action_active() {
        $this->require_post();
        $comment = $this->comment();
        $active = $comment['active'] == 1 ? 0 : 1;
        (new Model_Service_Comment())->set_active((int) $comment['id'], $active);
        Controller_Helper_Message::get_instance()->set_success($active ? 'Đã duyệt bình luận.' : 'Đã ẩn bình luận.');
        $this->redirect($this->return_url());
    }

    public function action_deleted() {
        $this->require_post();
        (new Model_Service_Comment())->delete((int) $this->comment()['id']);
        Controller_Helper_Message::get_instance()->set_success('Đã xóa bình luận.');
        $this->redirect($this->return_url());
    }
}
