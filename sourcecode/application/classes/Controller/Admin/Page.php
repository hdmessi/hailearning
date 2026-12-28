<?php

defined('SYSPATH') or die('No direct script access.');

/** Nội dung các trang cố định. Ô nhập khai báo trong config/content.php. */
class Controller_Admin_Page extends Controller_Admin {

    public function before() {
        parent::before();
        $this->use_tabler_layout('page', 'Nội dung trang');
    }

    public function action_list() {
        $this->template->content = View::factory('admin/page/list')
            ->set('pages', Kohana::$config->load('content')->get('pages'))
            ->set('rows', (new Model_Service_Page())->all())
            ->set('permissions', $this->permissions('page', array('edit')));
    }

    public function action_edit() {
        $key = $this->request->param('id');
        $schema = Model_Service_Page::schema($key);
        if (!$schema) throw new Controller_Helper_BlogHttpException(404, 'Không tìm thấy trang.');
        $errors = array();
        if ($this->request->method() === HTTP_Request::POST) {
            $this->require_post();
            $data = $this->posted_content($schema['fields'], $errors);
            if ($key === 'program') $this->check_categories($data['categories'], $errors);
            if ($key === 'legal') $this->check_unique($data['items'], 'Chính sách', $errors);
            if (!$errors) {
                (new Model_Service_Page())->save($key, $data);
                Controller_Helper_Message::get_instance()->set_success('Đã lưu trang ' . $schema['label'] . '.');
                $this->redirect(URL::site('admin/page/edit/' . $key));
            }
        } else {
            $data = Model_Service_Page::get($key);
        }
        $this->show_content_form($schema['label'], $schema['fields'], $data, $errors, array(
            'action' => URL::site('admin/page/edit/' . $key), 'folder' => 'page',
            'back_url' => URL::site('admin/page/list'), 'back_label' => 'Nội dung trang', 'preview_url' => $schema['url'],
        ));
    }

    /** Không cho xoá/đổi đường dẫn bậc học đang có chương trình, tránh làm chương trình biến mất khỏi website. */
    private function check_categories(array $categories, array &$errors) {
        $this->check_unique($categories, 'Bậc học', $errors);
        $used = DB::select('category')->distinct(true)->from('programs')->execute('slave')->as_array(null, 'category');
        foreach (array_diff($used, array_column($categories, 'slug')) as $slug) {
            $errors[] = 'Bậc học "' . $slug . '" đang có chương trình học. Hãy chuyển các chương trình đó sang bậc học khác trước.';
        }
    }

    private function check_unique(array $items, $label, array &$errors) {
        $slugs = array_column($items, 'slug');
        if (count($slugs) !== count(array_unique($slugs))) $errors[] = $label . ': đường dẫn bị trùng.';
    }
}
