<?php

defined('SYSPATH') or die('No direct script access.');

class Controller_Admin_Blog extends Controller_Admin {

    public function before() {
        parent::before();
        $this->use_tabler_layout('blog', 'Tin tức');
    }

    private function blog($id) {
        $model = is_string($id) && ctype_digit($id) && (int) $id > 0 ? (new Model_Service_Blog())->load((int) $id) : null;
        $entity = $model ? $model->get_data() : null;
        if (!$entity || !$entity->getId()) throw new Controller_Helper_BlogHttpException(404, 'Không tìm thấy bài viết.');
        return clone $entity;
    }

    private function return_url() {
        return $this->list_return_url('admin/blog/list', array('searchtext', 'status', 'tag', 'size', 'page'));
    }

    /** @return array id => tên thẻ */
    private function tag_options() {
        return DB::select('id', 'name')->from('tags')->order_by('name')->order_by('id')->execute('master')->as_array('id', 'name');
    }

    public function action_list() {
        $assets = Kohana::$config->load('template')->get('admin_blog');
        $this->add_css($assets['array_css']);
        $this->add_js($assets['array_script']);
        $query = array_filter($this->request->query(), 'is_string');
        $search = mb_substr(trim($query['searchtext'] ?? ''), 0, 200);
        $status = in_array($query['status'] ?? '', array('0', '1'), true) ? $query['status'] : '';
        $tag = ctype_digit($query['tag'] ?? '') && (int) $query['tag'] <= 4294967295 ? (int) $query['tag'] : 0;
        $size = in_array((int) ($query['size'] ?? 10), array(10, 20, 50), true) ? (int) ($query['size'] ?? 10) : 10;
        $page = max(1, (int) ($query['page'] ?? 1));
        $filter = array();
        if ($status !== '') $filter['active'] = $status;
        if ($tag) $filter['id'] = array('IN' => DB::select('blog_id')->from('blog_tags')->where('tag_id', '=', $tag));
        if ($search !== '') {
            $filter['where open'] = '';
            $filter['title'] = array('like' => $search);
            $filter['short_description'] = array('or like' => $search);
            $filter['where close'] = '';
        }
        $service = new Model_Service_Blog();
        $total = $service->load_all(true, null, null, $filter);
        $pages = max(1, (int) ceil($total / $size));
        $page = min($page, $pages);
        $rows = $service->load_all(false, ($page - 1) * $size, $size, $filter, array('order_no' => 'desc', 'published_at' => 'desc', 'id' => 'desc'));
        if ($total === null || $rows === null) throw new Controller_Helper_BlogHttpException(500, 'Không tải được danh sách bài viết.');
        $ids = array();
        foreach ($rows as $row) $ids[] = (int) $row->get_data()->getId();
        $this->template->content = View::factory('admin/blog/list')
            ->set('a_blog', $rows)->set('total', (int) $total)->set('page', $page)->set('pages', $pages)->set('size', $size)
            ->set('tag_options', $this->tag_options())->set('tags_by_blog', (new Model_Service_Blog_Tag())->names_by_blog_ids($ids))
            ->set('params', array('searchtext' => $search, 'status' => $status, 'tag' => $tag, 'size' => $size, 'page' => $page))
            ->set('permissions', $this->permissions('blog', array('add', 'edit', 'active', 'deleted')));
    }

    public function action_add() { $this->form(new Domain_Entities_Blog()); }

    public function action_edit() { $this->form($this->blog($this->request->post('id') ?: $this->request->query('id'))); }

    private function form(Domain_Entities_Blog $entity) {
        $id = (int) $entity->getId();
        $fields = Kohana::$config->load('content')->get('blog');
        $fields['tags']['options'] = $this->tag_options();
        $errors = array();
        if ($this->request->method() === HTTP_Request::POST) {
            $this->require_post();
            $data = $this->posted_content($fields, $errors);
            if (!$errors && (new Model_Service_Blog())->load_all(true, null, null, array('alias' => $data['alias'], 'id' => array('!=' => $id)))) {
                $errors[] = 'Đường dẫn đã tồn tại. Vui lòng chọn đường dẫn khác.';
            }
            if (!$errors && $this->save($entity, $data)) {
                Controller_Helper_Message::get_instance()->set_success($id ? 'Đã cập nhật bài viết.' : 'Đã tạo bài viết.');
                $this->redirect($this->return_url());
            }
            if (!$errors) $errors[] = 'Hệ thống chưa lưu được bài viết. Vui lòng thử lại.';
        } elseif ($id) {
            $data = array(
                'title' => $entity->getTitle(), 'alias' => $entity->getAlias(), 'short_description' => $entity->getShort_Description(),
                'description' => $entity->getDescription(), 'gallery' => json_decode((string) $entity->getGallery(), true),
                'quote' => $entity->getQuote(), 'description_after' => $entity->getDescription_After(), 'image' => $entity->getImage(),
                'author' => $entity->getAuthor(), 'published_at' => substr($entity->getPublished_At(), 0, 10),
                'active' => $entity->getActive() == 1, 'order_no' => $entity->getOrder_No(),
                'tags' => DB::select('tag_id')->from('blog_tags')->where('blog_id', '=', $id)->execute('master')->as_array(null, 'tag_id'),
            );
        } else {
            $data = array('author' => 'Admin', 'published_at' => date('Y-m-d'));
        }
        $this->show_content_form($id ? 'Sửa bài viết' : 'Thêm bài viết', $fields, $data, $errors, array(
            'action' => URL::site('admin/blog/' . ($id ? 'edit' : 'add')), 'folder' => 'blog', 'id' => $id,
            'back_url' => $this->return_url(), 'back_label' => 'Danh sách bài viết',
            'preview_url' => $id && $entity->getActive() == 1 ? '/blog/' . $entity->getAlias() : '',
        ));
    }

    private function save(Domain_Entities_Blog $entity, array $data) {
        $id = (int) $entity->getId();
        $published = (string) $entity->getPublished_At();
        if (substr($published, 0, 10) !== $data['published_at']) {
            $published = $data['published_at'] . ($data['published_at'] === date('Y-m-d') ? date(' H:i:s') : ' 00:00:00');
        }
        $values = array(
            'title' => $data['title'], 'alias' => $data['alias'], 'short_description' => $data['short_description'],
            'description' => $data['description'], 'gallery' => json_encode($data['gallery'], JSON_UNESCAPED_SLASHES),
            'quote' => $data['quote'], 'description_after' => $data['description_after'], 'image' => $data['image'],
            'author' => $data['author'], 'published_at' => $published, 'active' => (int) $data['active'], 'order_no' => $data['order_no'],
        );
        $now = date('Y-m-d H:i:s');
        $values += $id ? array('modified' => $now) : array('created' => $now, 'user_id' => $this->_user->getId());
        try {
            Model_AdminAudit::write('blog', $id ? 'update' : 'create', $id, function () use ($id, $values, $data) {
                if ($id) DB::update('blogs')->set($values)->where('id', '=', $id)->execute('slave');
                else $id = DB::insert('blogs', array_keys($values))->values(array_values($values))->execute('slave')[0];
                (new Model_Service_Blog_Tag())->replace_for_blog($id, $data['tags']);
                return $id;
            });
            return true;
        } catch (Exception $exception) {
            Kohana_Exception::log($exception);
            return false;
        }
    }

    public function action_active() {
        $this->require_post();
        $entity = $this->blog($this->request->post('id'));
        $id = (int) $entity->getId();
        $active = $entity->getActive() == 1 ? 0 : 1;
        Model_AdminAudit::write('blog', 'status', $id, function () use ($id, $active) {
            DB::update('blogs')->set(array('active' => $active))->where('id', '=', $id)->execute('slave');
            return $id;
        });
        Controller_Helper_Message::get_instance()->set_success($active ? 'Đã xuất bản bài viết.' : 'Đã ẩn bài viết.');
        $this->redirect($this->return_url());
    }

    public function action_deleted() {
        $this->require_post();
        $ids = array_values(array_unique((array) $this->request->post('id'), SORT_REGULAR));
        if (!$ids || count($ids) > 50) throw new Controller_Helper_BlogHttpException(400, 'Chọn từ 1 đến 50 bài viết.');
        foreach ($ids as $index => $id) $ids[$index] = (int) $this->blog($id)->getId();
        sort($ids);
        $db = Model_AdminAudit::begin();
        try {
            foreach ($ids as $id) {
                $before = Model_AdminAudit::snapshot($db, 'blog', $id);
                DB::delete('blog_tags')->where('blog_id', '=', $id)->execute($db);
                DB::delete('blog_comments')->where('blog_id', '=', $id)->execute($db);
                DB::delete('blogs')->where('id', '=', $id)->execute($db);
                Model_AdminAudit::record($db, 'blog', 'delete', $id, $before, null);
            }
            Model_AdminAudit::commit($db);
        } catch (Exception $exception) {
            $db->rollback();
            Kohana_Exception::log($exception);
            throw new Controller_Helper_BlogHttpException(500, 'Không xóa được bài viết.');
        }
        // Giữ lại tệp ảnh vì bài viết hoặc trang khác có thể đang dùng chung.
        Controller_Helper_Message::get_instance()->set_success('Đã xóa ' . count($ids) . ' bài viết.');
        $this->redirect($this->return_url());
    }
}
