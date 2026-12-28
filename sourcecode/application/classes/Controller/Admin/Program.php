<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_Program extends Controller_Admin {

    public function before() {
        parent::before();
        $this->use_tabler_layout('program', 'Chương trình học');
    }

    private function categories() {
        return array_column(Model_Service_Page::categories(), 'label', 'slug');
    }

    private function program($id) {
        $program = (new Model_Service_Program())->find($id);
        if (!$program) throw new Controller_Helper_BlogHttpException(404, 'Không tìm thấy chương trình.');
        return $program;
    }

    private function return_url() {
        return $this->list_return_url('admin/program/list', array('searchtext', 'category'));
    }

    public function action_list() {
        $query = array_filter($this->request->query(), 'is_string');
        $params = array('searchtext' => mb_substr(trim($query['searchtext'] ?? ''), 0, 200), 'category' => $query['category'] ?? '');
        $this->template->content = View::factory('admin/program/list')
            ->set('programs', (new Model_Service_Program())->listing($params['searchtext'], $params['category']))
            ->set('categories', $this->categories())->set('statuses', Kohana::$config->load('content')->get('program_status'))
            ->set('params', $params)->set('permissions', $this->permissions('program', array('add', 'edit', 'active', 'deleted')));
    }

    public function action_add() { $this->form(null); }

    public function action_edit() { $this->form($this->program($this->request->post('id') ?: $this->request->query('id'))); }

    private function form($program) {
        $id = $program ? (int) $program['id'] : 0;
        $columns = Kohana::$config->load('content')->get('program_columns');
        $columns['category']['options'] = $this->categories();
        if (!$columns['category']['options']) throw new Controller_Helper_BlogHttpException(400, 'Hãy thêm bậc học ở Nội dung trang → Chương trình trước.');
        $details = Model_Service_Program::schema();
        $fields = $columns + $details;
        $errors = array();
        if ($this->request->method() === HTTP_Request::POST) {
            $this->require_post();
            $data = $this->posted_content($fields, $errors);
            $service = new Model_Service_Program();
            if (!$errors && $service->alias_taken($data['category'], $data['alias'], $id)) $errors[] = 'Đường dẫn đã có trong bậc học này. Vui lòng chọn đường dẫn khác.';
            if (!$errors) {
                $values = array_intersect_key($data, $columns);
                $values['active'] = (int) $values['active'];
                $service->save($values, array_intersect_key($data, $details), $id);
                Controller_Helper_Message::get_instance()->set_success($id ? 'Đã cập nhật chương trình.' : 'Đã tạo chương trình.');
                $this->redirect($this->return_url());
            }
        } else {
            $data = $program ? array_intersect_key($program, $columns) + $program['data'] : array();
            if ($program) $data['active'] = $program['active'] == 1;
        }
        $this->show_content_form($id ? 'Sửa chương trình' : 'Thêm chương trình', $fields, $data, $errors, array(
            'action' => URL::site('admin/program/' . ($id ? 'edit' : 'add')), 'folder' => 'program', 'id' => $id,
            'back_url' => $this->return_url(), 'back_label' => 'Danh sách chương trình',
            'preview_url' => $id && $program['active'] == 1 ? '/program/' . $program['category'] . '/detail/' . $program['alias'] : '',
        ));
    }

    public function action_active() {
        $this->require_post();
        $program = $this->program($this->request->post('id'));
        $active = $program['active'] == 1 ? 0 : 1;
        (new Model_Service_Program())->set_active((int) $program['id'], $active);
        Controller_Helper_Message::get_instance()->set_success($active ? 'Đã hiện chương trình.' : 'Đã ẩn chương trình.');
        $this->redirect($this->return_url());
    }

    public function action_deleted() {
        $this->require_post();
        $program = $this->program($this->request->post('id'));
        (new Model_Service_Program())->delete((int) $program['id']);
        Controller_Helper_Message::get_instance()->set_success('Đã xóa chương trình.');
        $this->redirect($this->return_url());
    }
}
